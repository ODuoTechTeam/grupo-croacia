<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/upload-action.php';
admin_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_validate($_POST['_csrf'] ?? '')) {
    flash('Sessão expirada. Tente novamente.', 'error');
    header('Location: ' . url('admin/?section=usuarios'));
    exit;
}

$action = $_POST['action'] ?? '';
$id     = (int)($_POST['id'] ?? 0);
$me     = admin_user();

try {
    if ($action === 'save') {
        $nome  = trim($_POST['nome']  ?? '');
        $email = trim($_POST['email'] ?? '');
        $role  = in_array($_POST['role'] ?? '', ['admin','editor'], true) ? $_POST['role'] : 'editor';
        $senha  = (string)($_POST['senha']  ?? '');
        $senha2 = (string)($_POST['senha2'] ?? '');

        if ($nome === '')                                       throw new RuntimeException('Nome é obrigatório.');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))         throw new RuntimeException('Email inválido.');

        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? AND id <> ?');
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) throw new RuntimeException('Já existe um usuário com este email.');

        if ($id) {
            $sql = 'UPDATE usuarios SET nome = :n, email = :e, role = :r';
            $params = [':n' => $nome, ':e' => $email, ':r' => $role, ':id' => $id];
            if ($senha !== '' || $senha2 !== '') {
                if (mb_strlen($senha) < 8) throw new RuntimeException('A senha deve ter pelo menos 8 caracteres.');
                if ($senha !== $senha2)    throw new RuntimeException('As senhas não coincidem.');
                $sql .= ', senha = :s';
                $params[':s'] = password_hash($senha, PASSWORD_BCRYPT, ['cost' => 10]);
            }
            $sql .= ' WHERE id = :id';
            $pdo->prepare($sql)->execute($params);
            flash('Usuário atualizado com sucesso.');
        } else {
            if (mb_strlen($senha) < 8) throw new RuntimeException('A senha deve ter pelo menos 8 caracteres.');
            if ($senha !== $senha2)    throw new RuntimeException('As senhas não coincidem.');
            $hash = password_hash($senha, PASSWORD_BCRYPT, ['cost' => 10]);
            $pdo->prepare('INSERT INTO usuarios (nome, email, senha, role) VALUES (:n,:e,:s,:r)')
                ->execute([':n' => $nome, ':e' => $email, ':s' => $hash, ':r' => $role]);
            flash('Usuário criado com sucesso.');
        }
        header('Location: ' . url('admin/?section=usuarios'));
        exit;
    }

    if ($action === 'delete' && $id) {
        if ($id === (int)$me['id']) {
            throw new RuntimeException('Você não pode excluir o próprio usuário.');
        }
        // Posts ficam órfãos? FK fk_post_user impede delete se houver posts. Tratar mensagem.
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM blog_posts WHERE usuario_id = ?');
        $stmt->execute([$id]);
        if ((int)$stmt->fetchColumn() > 0) {
            throw new RuntimeException('Este usuário possui posts no blog vinculados. Reatribua-os antes de excluir.');
        }
        $pdo->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$id]);
        flash('Usuário excluído.');
        header('Location: ' . url('admin/?section=usuarios'));
        exit;
    }
} catch (Throwable $ex) {
    flash($ex->getMessage(), 'error');
}

header('Location: ' . url('admin/?section=usuarios'));
exit;
