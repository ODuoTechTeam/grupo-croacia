<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/upload-action.php';
admin_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_validate($_POST['_csrf'] ?? '')) {
    flash('Sessão expirada. Tente novamente.', 'error');
    header('Location: ' . url('admin/?section=equipamentos'));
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

        $tipo = in_array($_POST['tipo'] ?? '', ['locacao','venda','ambos'], true) ? $_POST['tipo'] : 'locacao';
        $slug = slugify($_POST['slug'] ?? '') ?: slugify($nome);

        // Garantia de unicidade do slug
        $stmt = $pdo->prepare('SELECT id FROM equipamentos WHERE slug = ? AND id <> ?');
        $stmt->execute([$slug, $id]);
        if ($stmt->fetch()) $slug = $slug . '-' . substr(bin2hex(random_bytes(2)), 0, 4);

        $descricao      = trim($_POST['descricao']      ?? '');
        $especificacoes = trim($_POST['especificacoes'] ?? '');
        $destaque       = !empty($_POST['destaque']) ? 1 : 0;
        $ativo          = !empty($_POST['ativo'])    ? 1 : 0;

        $imgFields = [];
        if (!empty($_FILES['imagem']['name'])) {
            $up = process_upload($_FILES['imagem'], 'equipamentos', $slug);
            if ($up) $imgFields = $up;
        }

        if ($id) {
            // Pega imagem antiga para limpar
            $oldStmt = $pdo->prepare('SELECT imagem, imagem_thumb FROM equipamentos WHERE id = ?');
            $oldStmt->execute([$id]);
            $old = $oldStmt->fetch();

            $sql = 'UPDATE equipamentos SET categoria_id=:cat, nome=:n, slug=:s, descricao=:d, especificacoes=:esp, destaque=:dq, tipo=:t, ativo=:a';
            $params = [':cat'=>$catId, ':n'=>$nome, ':s'=>$slug, ':d'=>$descricao, ':esp'=>$especificacoes, ':dq'=>$destaque, ':t'=>$tipo, ':a'=>$ativo, ':id'=>$id];
            if ($imgFields) {
                $sql .= ', imagem=:img, imagem_thumb=:thumb';
                $params[':img']   = $imgFields['imagem'];
                $params[':thumb'] = $imgFields['imagem_thumb'];
            }
            $sql .= ' WHERE id=:id';
            $pdo->prepare($sql)->execute($params);

            // Limpa imagens antigas se substituiu
            if ($imgFields && $old) {
                if (!empty($old['imagem']))       delete_upload($old['imagem'], 'equipamentos');
                if (!empty($old['imagem_thumb']) && $old['imagem_thumb'] !== $old['imagem']) delete_upload($old['imagem_thumb'], 'equipamentos');
            }
            flash('Equipamento atualizado com sucesso.');
        } else {
            $sql = 'INSERT INTO equipamentos (categoria_id, nome, slug, descricao, especificacoes, imagem, imagem_thumb, destaque, tipo, ativo)
                    VALUES (:cat, :n, :s, :d, :esp, :img, :thumb, :dq, :t, :a)';
            $pdo->prepare($sql)->execute([
                ':cat'=>$catId, ':n'=>$nome, ':s'=>$slug, ':d'=>$descricao, ':esp'=>$especificacoes,
                ':img'=>$imgFields['imagem'] ?? null, ':thumb'=>$imgFields['imagem_thumb'] ?? null,
                ':dq'=>$destaque, ':t'=>$tipo, ':a'=>$ativo,
            ]);
            flash('Equipamento criado com sucesso.');
        }
        header('Location: ' . url('admin/?section=equipamentos'));
        exit;
    }

    if ($action === 'delete' && $id) {
        $stmt = $pdo->prepare('SELECT imagem, imagem_thumb FROM equipamentos WHERE id = ?');
        $stmt->execute([$id]);
        $old = $stmt->fetch();
        $pdo->prepare('DELETE FROM equipamentos WHERE id = ?')->execute([$id]);
        if ($old) {
            if (!empty($old['imagem']))       delete_upload($old['imagem'], 'equipamentos');
            if (!empty($old['imagem_thumb']) && $old['imagem_thumb'] !== $old['imagem']) delete_upload($old['imagem_thumb'], 'equipamentos');
        }
        flash('Equipamento excluído.');
        header('Location: ' . url('admin/?section=equipamentos'));
        exit;
    }
} catch (Throwable $ex) {
    flash($ex->getMessage(), 'error');
}

header('Location: ' . url('admin/?section=equipamentos'));
exit;
