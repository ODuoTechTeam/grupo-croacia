<?php
// admin/actions/upload-action.php — helper de upload com GD resize + thumb
// Uso: process_upload($_FILES['campo'], 'equipamentos', $slug) -> ['imagem' => 'xxx.jpg', 'imagem_thumb' => 'xxx-thumb.jpg']

function process_upload(array $file, string $folder, string $slugBase): array {
    if (empty($file) || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return [];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Erro no upload (código ' . $file['error'] . ').');
    }
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        throw new RuntimeException('Arquivo excede 5MB.');
    }
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']) ?: '';
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Formato inválido. Use JPG, PNG ou WebP.');
    }
    $ext = $allowed[$mime];

    $slug = slugify($slugBase) ?: 'imagem';
    $base = time() . '-' . substr($slug, 0, 80);

    $folderPath = UPLOAD_DIR . '/' . $folder;
    if (!is_dir($folderPath)) {
        mkdir($folderPath, 0755, true);
    }

    $mainName  = $base . '.' . $ext;
    $thumbName = $base . '-thumb.' . $ext;
    $mainPath  = $folderPath . '/' . $mainName;
    $thumbPath = $folderPath . '/' . $thumbName;

    if (!extension_loaded('gd')) {
        // Sem GD: salva como veio
        if (!move_uploaded_file($file['tmp_name'], $mainPath)) {
            throw new RuntimeException('Falha ao mover arquivo.');
        }
        return ['imagem' => $mainName, 'imagem_thumb' => $mainName];
    }

    $src = match ($ext) {
        'jpg'  => imagecreatefromjpeg($file['tmp_name']),
        'png'  => imagecreatefrompng($file['tmp_name']),
        'webp' => imagecreatefromwebp($file['tmp_name']),
    };
    if (!$src) {
        throw new RuntimeException('Não foi possível abrir a imagem.');
    }
    $w = imagesx($src);
    $h = imagesy($src);

    // Main: max 1200x1200 mantendo aspecto
    $maxMain = 1200;
    if ($w > $maxMain || $h > $maxMain) {
        $ratio = $w / $h;
        if ($w > $h) { $nw = $maxMain; $nh = (int)round($maxMain / $ratio); }
        else         { $nh = $maxMain; $nw = (int)round($maxMain * $ratio); }
        $main = imagecreatetruecolor($nw, $nh);
        if ($ext === 'png' || $ext === 'webp') {
            imagealphablending($main, false);
            imagesavealpha($main, true);
            $transparent = imagecolorallocatealpha($main, 0, 0, 0, 127);
            imagefilledrectangle($main, 0, 0, $nw, $nh, $transparent);
        }
        imagecopyresampled($main, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    } else {
        $main = $src;
    }

    // Thumb: 600x600 com crop center
    $thumbSize = 600;
    $minSide   = min($w, $h);
    $cropX = (int)(($w - $minSide) / 2);
    $cropY = (int)(($h - $minSide) / 2);
    $thumb = imagecreatetruecolor($thumbSize, $thumbSize);
    if ($ext === 'png' || $ext === 'webp') {
        imagealphablending($thumb, false);
        imagesavealpha($thumb, true);
        $transparent = imagecolorallocatealpha($thumb, 0, 0, 0, 127);
        imagefilledrectangle($thumb, 0, 0, $thumbSize, $thumbSize, $transparent);
    }
    imagecopyresampled($thumb, $src, 0, 0, $cropX, $cropY, $thumbSize, $thumbSize, $minSide, $minSide);

    $saveMain = match ($ext) {
        'jpg'  => imagejpeg($main, $mainPath, 85),
        'png'  => imagepng($main, $mainPath, 6),
        'webp' => imagewebp($main, $mainPath, 85),
    };
    $saveThumb = match ($ext) {
        'jpg'  => imagejpeg($thumb, $thumbPath, 85),
        'png'  => imagepng($thumb, $thumbPath, 6),
        'webp' => imagewebp($thumb, $thumbPath, 85),
    };
    imagedestroy($thumb);
    if ($main !== $src) imagedestroy($main);
    imagedestroy($src);

    if (!$saveMain || !$saveThumb) {
        throw new RuntimeException('Falha ao salvar imagem processada.');
    }

    return ['imagem' => $mainName, 'imagem_thumb' => $thumbName];
}

function delete_upload(?string $filename, string $folder): void {
    if (!$filename) return;
    $path = UPLOAD_DIR . '/' . $folder . '/' . $filename;
    if (is_file($path)) @unlink($path);
}

function flash(string $msg, string $type = 'success'): void {
    if ($type === 'error') $_SESSION['flash_error'] = $msg;
    else                   $_SESSION['flash']       = $msg;
}
