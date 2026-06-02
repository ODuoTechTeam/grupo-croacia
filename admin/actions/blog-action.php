<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/upload-action.php';
admin_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_validate($_POST['_csrf'] ?? '')) {
    flash('Sessão expirada. Tente novamente.', 'error');
    header('Location: ' . url('admin/?section=blog'));
    exit;
}

$action = $_POST['action'] ?? '';
$id     = (int)($_POST['id'] ?? 0);
$user   = admin_user();

try {
    if ($action === 'save') {
        $titulo = trim($_POST['titulo'] ?? '');
        if ($titulo === '') throw new RuntimeException('Título é obrigatório.');

        $catId = (int)($_POST['categoria_id'] ?? 0);
        if (!$catId) throw new RuntimeException('Selecione uma categoria.');

        $slug = slugify($_POST['slug'] ?? '') ?: slugify($titulo);
        $stmt = $pdo->prepare('SELECT id FROM blog_posts WHERE slug = ? AND id <> ?');
        $stmt->execute([$slug, $id]);
        if ($stmt->fetch()) $slug = $slug . '-' . substr(bin2hex(random_bytes(2)), 0, 4);

        $resumo    = trim($_POST['resumo'] ?? '');
        $conteudo  = $_POST['conteudo'] ?? ''; // HTML do TinyMCE; admin é confiável
        $tags      = trim($_POST['tags']     ?? '');
        $publicado = !empty($_POST['publicado']) ? 1 : 0;

        $imgFields = [];
        if (!empty($_FILES['imagem_capa']['name'])) {
            $up = process_upload($_FILES['imagem_capa'], 'blog', $slug);
            if ($up) $imgFields = $up;
        }

        if ($id) {
            $oldStmt = $pdo->prepare('SELECT imagem_capa, imagem_thumb FROM blog_posts WHERE id = ?');
            $oldStmt->execute([$id]);
            $old = $oldStmt->fetch();

            $sql = 'UPDATE blog_posts SET categoria_id=:cat, titulo=:t, slug=:s, resumo=:r, conteudo=:c, tags=:tg, publicado=:p';
            $params = [':cat'=>$catId, ':t'=>$titulo, ':s'=>$slug, ':r'=>$resumo, ':c'=>$conteudo, ':tg'=>$tags, ':p'=>$publicado, ':id'=>$id];
            if ($imgFields) {
                $sql .= ', imagem_capa=:img, imagem_thumb=:thumb';
                $params[':img']   = $imgFields['imagem'];
                $params[':thumb'] = $imgFields['imagem_thumb'];
            }
            $sql .= ' WHERE id=:id';
            $pdo->prepare($sql)->execute($params);

            if ($imgFields && $old) {
                if (!empty($old['imagem_capa']))   delete_upload($old['imagem_capa'], 'blog');
                if (!empty($old['imagem_thumb']) && $old['imagem_thumb'] !== $old['imagem_capa']) delete_upload($old['imagem_thumb'], 'blog');
            }
            flash('Post atualizado com sucesso.');
        } else {
            $sql = 'INSERT INTO blog_posts (categoria_id, usuario_id, titulo, slug, resumo, conteudo, imagem_capa, imagem_thumb, tags, publicado)
                    VALUES (:cat, :u, :t, :s, :r, :c, :img, :thumb, :tg, :p)';
            $pdo->prepare($sql)->execute([
                ':cat'=>$catId, ':u'=>$user['id'], ':t'=>$titulo, ':s'=>$slug, ':r'=>$resumo,
                ':c'=>$conteudo,
                ':img'=>$imgFields['imagem'] ?? null, ':thumb'=>$imgFields['imagem_thumb'] ?? null,
                ':tg'=>$tags, ':p'=>$publicado,
            ]);
            flash('Post criado com sucesso.');
        }
        header('Location: ' . url('admin/?section=blog'));
        exit;
    }

    if ($action === 'delete' && $id) {
        $stmt = $pdo->prepare('SELECT imagem_capa, imagem_thumb FROM blog_posts WHERE id = ?');
        $stmt->execute([$id]);
        $old = $stmt->fetch();
        $pdo->prepare('DELETE FROM blog_posts WHERE id = ?')->execute([$id]);
        if ($old) {
            if (!empty($old['imagem_capa']))   delete_upload($old['imagem_capa'], 'blog');
            if (!empty($old['imagem_thumb']) && $old['imagem_thumb'] !== $old['imagem_capa']) delete_upload($old['imagem_thumb'], 'blog');
        }
        flash('Post excluído.');
        header('Location: ' . url('admin/?section=blog'));
        exit;
    }
} catch (Throwable $ex) {
    flash($ex->getMessage(), 'error');
}

header('Location: ' . url('admin/?section=blog'));
exit;
