<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/upload-action.php';
admin_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_validate($_POST['_csrf'] ?? '')) {
    flash('Sessão expirada. Tente novamente.', 'error');
    header('Location: ' . url('admin/?section=guindastes'));
    exit;
}

$action = $_POST['action'] ?? '';
$id     = (int)($_POST['id'] ?? 0);

try {
    if ($action === 'save') {
        $nome  = trim($_POST['nome'] ?? '');
        if ($nome === '') throw new RuntimeException('Nome é obrigatório.');

        $catId = (int)($_POST['categoria_id'] ?? 0);
        if (!$catId) throw new RuntimeException('Selecione uma categoria.');

        $linha = in_array($_POST['linha'] ?? '', ['pk','md'], true) ? $_POST['linha'] : 'pk';
        $slug  = slugify($_POST['slug'] ?? '') ?: slugify($nome);

        $stmt = $pdo->prepare('SELECT id FROM guindastes WHERE slug = ? AND id <> ?');
        $stmt->execute([$slug, $id]);
        if ($stmt->fetch()) $slug = $slug . '-' . substr(bin2hex(random_bytes(2)), 0, 4);

        $subtitulo      = trim($_POST['subtitulo']       ?? '');
        $descricao      = trim($_POST['descricao']       ?? '');
        $caracteristicas= trim($_POST['caracteristicas'] ?? '');
        $disponibilidade= trim($_POST['disponibilidade'] ?? '');
        $especificacoes = trim($_POST['especificacoes']  ?? '');
        $dadosTecnicos  = trim($_POST['dados_tecnicos']  ?? '');
        $capacidade     = trim($_POST['capacidade']      ?? '');
        $momento        = trim($_POST['momento_carga']   ?? '');
        $alcance        = trim($_POST['alcance']         ?? '');
        $peso           = trim($_POST['peso']            ?? '');
        $destaque       = !empty($_POST['destaque']) ? 1 : 0;
        $ativo          = !empty($_POST['ativo'])    ? 1 : 0;

        // Tecnologias (3 abas) → JSON
        $tecnologias = [];
        foreach (['hpsc','paltronic','remoto'] as $k) {
            $titulo = trim($_POST["tec_{$k}_titulo"] ?? '');
            $texto  = trim($_POST["tec_{$k}"]        ?? '');
            if ($texto !== '') {
                $tecnologias[$k] = ['titulo' => $titulo, 'texto' => $texto];
            }
        }
        $tecnologiasJson = $tecnologias ? json_encode($tecnologias, JSON_UNESCAPED_UNICODE) : null;

        $imgFields = [];
        if (!empty($_FILES['imagem']['name'])) {
            $up = process_upload($_FILES['imagem'], 'guindastes', $slug);
            if ($up) $imgFields = $up;
        }
        $graficoFile = null;
        if (!empty($_FILES['grafico_carga']['name'])) {
            $up = process_upload($_FILES['grafico_carga'], 'guindastes', $slug . '-grafico');
            if ($up) $graficoFile = $up['imagem']; // só imagem grande, sem thumb
        }

        if ($id) {
            $oldStmt = $pdo->prepare('SELECT imagem, imagem_thumb, grafico_carga FROM guindastes WHERE id = ?');
            $oldStmt->execute([$id]);
            $old = $oldStmt->fetch();

            $sql = 'UPDATE guindastes SET
                      categoria_id=:cat, nome=:n, subtitulo=:sub, slug=:s, linha=:l,
                      descricao=:d, caracteristicas=:car, disponibilidade=:dis,
                      especificacoes=:esp, dados_tecnicos=:dt, tecnologias=:tec,
                      capacidade=:c, momento_carga=:mc, alcance=:al, peso=:pe,
                      destaque=:dq, ativo=:a';
            $params = [
                ':cat'=>$catId, ':n'=>$nome, ':sub'=>$subtitulo, ':s'=>$slug, ':l'=>$linha,
                ':d'=>$descricao, ':car'=>$caracteristicas, ':dis'=>$disponibilidade,
                ':esp'=>$especificacoes, ':dt'=>$dadosTecnicos, ':tec'=>$tecnologiasJson,
                ':c'=>$capacidade, ':mc'=>$momento, ':al'=>$alcance, ':pe'=>$peso,
                ':dq'=>$destaque, ':a'=>$ativo, ':id'=>$id,
            ];
            if ($imgFields) {
                $sql .= ', imagem=:img, imagem_thumb=:thumb';
                $params[':img']   = $imgFields['imagem'];
                $params[':thumb'] = $imgFields['imagem_thumb'];
            }
            if ($graficoFile) {
                $sql .= ', grafico_carga=:gr';
                $params[':gr'] = $graficoFile;
            }
            $sql .= ' WHERE id=:id';
            $pdo->prepare($sql)->execute($params);

            if ($imgFields && $old) {
                if (!empty($old['imagem']))       delete_upload($old['imagem'], 'guindastes');
                if (!empty($old['imagem_thumb']) && $old['imagem_thumb'] !== $old['imagem']) delete_upload($old['imagem_thumb'], 'guindastes');
            }
            if ($graficoFile && $old && !empty($old['grafico_carga'])) {
                delete_upload($old['grafico_carga'], 'guindastes');
            }
            flash('Guindaste atualizado com sucesso.');
        } else {
            $sql = 'INSERT INTO guindastes (
                      categoria_id, nome, subtitulo, slug, linha,
                      descricao, caracteristicas, disponibilidade,
                      especificacoes, dados_tecnicos, tecnologias,
                      capacidade, momento_carga, alcance, peso,
                      imagem, imagem_thumb, grafico_carga,
                      destaque, ativo
                    ) VALUES (
                      :cat, :n, :sub, :s, :l,
                      :d, :car, :dis,
                      :esp, :dt, :tec,
                      :c, :mc, :al, :pe,
                      :img, :thumb, :gr,
                      :dq, :a
                    )';
            $pdo->prepare($sql)->execute([
                ':cat'=>$catId, ':n'=>$nome, ':sub'=>$subtitulo, ':s'=>$slug, ':l'=>$linha,
                ':d'=>$descricao, ':car'=>$caracteristicas, ':dis'=>$disponibilidade,
                ':esp'=>$especificacoes, ':dt'=>$dadosTecnicos, ':tec'=>$tecnologiasJson,
                ':c'=>$capacidade, ':mc'=>$momento, ':al'=>$alcance, ':pe'=>$peso,
                ':img'=>$imgFields['imagem'] ?? null, ':thumb'=>$imgFields['imagem_thumb'] ?? null, ':gr'=>$graficoFile,
                ':dq'=>$destaque, ':a'=>$ativo,
            ]);
            flash('Guindaste criado com sucesso.');
        }
        header('Location: ' . url('admin/?section=guindastes'));
        exit;
    }

    if ($action === 'delete' && $id) {
        $stmt = $pdo->prepare('SELECT imagem, imagem_thumb, grafico_carga FROM guindastes WHERE id = ?');
        $stmt->execute([$id]);
        $old = $stmt->fetch();
        $pdo->prepare('DELETE FROM guindastes WHERE id = ?')->execute([$id]);
        if ($old) {
            if (!empty($old['imagem']))        delete_upload($old['imagem'], 'guindastes');
            if (!empty($old['imagem_thumb']) && $old['imagem_thumb'] !== $old['imagem']) delete_upload($old['imagem_thumb'], 'guindastes');
            if (!empty($old['grafico_carga'])) delete_upload($old['grafico_carga'], 'guindastes');
        }
        flash('Guindaste excluído.');
        header('Location: ' . url('admin/?section=guindastes'));
        exit;
    }
} catch (Throwable $ex) {
    flash($ex->getMessage(), 'error');
}

header('Location: ' . url('admin/?section=guindastes'));
exit;
