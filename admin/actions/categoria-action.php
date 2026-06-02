<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/upload-action.php';
admin_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_validate($_POST['_csrf'] ?? '')) {
    flash('Sessão expirada.', 'error');
    header('Location: ' . url('admin/?section=categorias'));
    exit;
}

$tab = in_array($_POST['tab'] ?? '', ['equipamentos','guindastes','blog'], true) ? $_POST['tab'] : 'equipamentos';
$action = $_POST['action'] ?? '';
$id = (int)($_POST['id'] ?? 0);

$tableMap = [
    'equipamentos' => ['table' => 'categorias_equipamentos', 'fkTable' => 'equipamentos', 'fk' => 'categoria_id', 'extra' => ['ordem','tipo']],
    'guindastes'   => ['table' => 'categorias_guindastes',   'fkTable' => 'guindastes',   'fk' => 'categoria_id', 'extra' => ['ordem']],
    'blog'         => ['table' => 'categorias_blog',         'fkTable' => 'blog_posts',   'fk' => 'categoria_id', 'extra' => []],
];
$cfg = $tableMap[$tab];

try {
    if ($action === 'save') {
        $nome = trim($_POST['nome'] ?? '');
        if ($nome === '') throw new RuntimeException('Nome é obrigatório.');
        $slug = slugify($_POST['slug'] ?? '') ?: slugify($nome);

        $stmt = $pdo->prepare("SELECT id FROM {$cfg['table']} WHERE slug = ? AND id <> ?");
        $stmt->execute([$slug, $id]);
        if ($stmt->fetch()) throw new RuntimeException('Já existe uma categoria com este slug.');

        $extraCols = [];
        $extraVals = [];
        if (in_array('ordem', $cfg['extra'], true)) {
            $extraCols[] = 'ordem'; $extraVals[':ordem'] = (int)($_POST['ordem'] ?? 0);
        }
        if (in_array('tipo', $cfg['extra'], true)) {
            $tipo = in_array($_POST['tipo'] ?? '', ['linha_leve','linha_profissional'], true) ? $_POST['tipo'] : 'linha_profissional';
            $extraCols[] = 'tipo'; $extraVals[':tipo'] = $tipo;
        }

        if ($id) {
            $sets = ['nome=:n','slug=:s'];
            $params = [':n'=>$nome, ':s'=>$slug, ':id'=>$id];
            foreach ($extraCols as $col) { $sets[] = "{$col}=:{$col}"; $params[":{$col}"] = $extraVals[":{$col}"]; }
            $pdo->prepare("UPDATE {$cfg['table']} SET " . implode(', ', $sets) . " WHERE id=:id")->execute($params);
            flash('Categoria atualizada.');
        } else {
            $cols = ['nome','slug'];
            $vals = [':n',':s'];
            $params = [':n'=>$nome, ':s'=>$slug];
            foreach ($extraCols as $col) { $cols[] = $col; $vals[] = ":{$col}"; $params[":{$col}"] = $extraVals[":{$col}"]; }
            $pdo->prepare("INSERT INTO {$cfg['table']} (" . implode(',', $cols) . ") VALUES (" . implode(',', $vals) . ")")->execute($params);
            flash('Categoria criada.');
        }
        header('Location: ' . url('admin/?section=categorias&tab=' . urlencode($tab)));
        exit;
    }

    if ($action === 'delete' && $id) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM {$cfg['fkTable']} WHERE {$cfg['fk']} = ?");
        $stmt->execute([$id]);
        if ((int)$stmt->fetchColumn() > 0) {
            throw new RuntimeException('Não é possível excluir: existem itens vinculados a esta categoria.');
        }
        $pdo->prepare("DELETE FROM {$cfg['table']} WHERE id = ?")->execute([$id]);
        flash('Categoria excluída.');
        header('Location: ' . url('admin/?section=categorias&tab=' . urlencode($tab)));
        exit;
    }
} catch (Throwable $ex) {
    flash($ex->getMessage(), 'error');
}

header('Location: ' . url('admin/?section=categorias&tab=' . urlencode($tab)));
exit;
