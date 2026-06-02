<?php
// pages/trabalhe-conosco.php
$pageTitle       = 'Trabalhe Conosco — ' . SITE_NAME;
$pageDescription = 'Faça parte do Grupo Croácia. Cadastre seu currículo e participe dos nossos processos seletivos.';
$activeNav       = '';

$alert  = null;
$errors = [];
$old    = ['nome'=>'','email'=>'','telefone'=>'','assunto'=>'Trabalhe Conosco','mensagem'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate($_POST['_csrf'] ?? '')) {
        $alert = ['type' => 'error', 'msg' => 'Sessão expirada. Atualize a página e tente novamente.'];
    } else {
        $old['nome']     = trim($_POST['nome'] ?? '');
        $old['email']    = trim($_POST['email'] ?? '');
        $old['telefone'] = trim($_POST['telefone'] ?? '');
        $old['assunto']  = trim($_POST['cargo'] ?? '');
        $old['mensagem'] = trim($_POST['mensagem'] ?? '');

        if ($old['nome'] === '')                              $errors['nome']     = 'Informe seu nome';
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors['email']    = 'Email inválido';
        if ($old['telefone'] === '')                          $errors['telefone'] = 'Informe seu telefone';
        if ($old['assunto']  === '')                          $errors['assunto']  = 'Informe a área de interesse';

        if (!$errors) {
            $stmt = $pdo->prepare('INSERT INTO contatos (nome, email, telefone, assunto, mensagem, unidade) VALUES (:n,:e,:t,:a,:m,:u)');
            $stmt->execute([
                ':n' => $old['nome'], ':e' => $old['email'],
                ':t' => $old['telefone'],
                ':a' => '[Trabalhe Conosco] ' . $old['assunto'],
                ':m' => $old['mensagem'] ?: 'Currículo enviado pelo formulário.',
                ':u' => 'indefinido',
            ]);
            $alert = ['type' => 'success', 'msg' => 'Recebemos seu cadastro! Entraremos em contato caso haja oportunidade compatível com seu perfil.'];
            $old   = ['nome'=>'','email'=>'','telefone'=>'','assunto'=>'','mensagem'=>''];
        }
    }
}

$breadcrumbs = [
    ['label' => 'Home', 'url' => url('')],
    ['label' => 'Trabalhe Conosco'],
];

include __DIR__ . '/../includes/header.php';
?>

<section class="inner-hero">
  <div class="container">
    <?php include __DIR__ . '/../includes/breadcrumb.php'; ?>
    <h1>Trabalhe Conosco</h1>
    <p>Faça parte de um grupo com mais de 30 anos de tradição no centro-oeste. Envie seus dados — entramos em contato quando houver oportunidade.</p>
  </div>
</section>

<section class="section work-with-us">
  <div class="container">
    <div class="form-card">
      <?php if ($alert): ?><div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div><?php endif; ?>
      <form method="post" action="<?= url('trabalhe-conosco') ?>" novalidate>
        <h2>Cadastre seu currículo</h2>
        <p class="form-sub">Preencha os campos abaixo. Caso queira anexar o currículo em PDF, envie por e-mail para <strong><?= e(EMPRESA_EMAIL) ?></strong>.</p>
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <div class="form-row">
          <div class="form-field">
            <label>Nome completo</label>
            <input name="nome" class="<?= isset($errors['nome'])?'invalid':'' ?>" value="<?= e($old['nome']) ?>">
            <?php if (isset($errors['nome'])): ?><span class="err"><?= e($errors['nome']) ?></span><?php endif; ?>
          </div>
          <div class="form-field">
            <label>Email</label>
            <input type="email" name="email" class="<?= isset($errors['email'])?'invalid':'' ?>" value="<?= e($old['email']) ?>">
            <?php if (isset($errors['email'])): ?><span class="err"><?= e($errors['email']) ?></span><?php endif; ?>
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <label>Telefone</label>
            <input name="telefone" class="<?= isset($errors['telefone'])?'invalid':'' ?>" value="<?= e($old['telefone']) ?>">
            <?php if (isset($errors['telefone'])): ?><span class="err"><?= e($errors['telefone']) ?></span><?php endif; ?>
          </div>
          <div class="form-field">
            <label>Área de interesse</label>
            <input name="cargo" class="<?= isset($errors['assunto'])?'invalid':'' ?>" value="<?= e($old['assunto']) ?>" placeholder="Ex: mecânico, operador, vendedor…">
            <?php if (isset($errors['assunto'])): ?><span class="err"><?= e($errors['assunto']) ?></span><?php endif; ?>
          </div>
        </div>
        <div class="form-field">
          <label>Conte um pouco sobre sua experiência</label>
          <textarea name="mensagem" placeholder="Descreva brevemente sua trajetória e habilidades…"><?= e($old['mensagem']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-block" style="padding:16px; font-size:15px; text-transform:uppercase; letter-spacing:1px;">Enviar Cadastro</button>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
