<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Esqueci minha senha · Admin Clique Brasil</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css?v=<?= (int) @filemtime(ROOT_PATH . '/public/assets/css/admin.css') ?>">
</head>
<body class="admin">
<div class="login-wrap">
  <div class="login-box">
    <h1>Esqueci minha senha</h1>
    <p class="sub">Informe o e-mail cadastrado no seu usuário</p>

    <?php if ($sent): ?>
      <div class="flash flash-success">
        Se esse e-mail estiver cadastrado em algum usuário, enviamos um link de redefinição
        (válido por 1 hora). Confira sua caixa de entrada e o spam.
      </div>
      <p style="text-align:center; margin-top:16px;">
        <a href="<?= BASE_URL ?>/admin/login" style="font-size:0.85rem; color:var(--a-muted);">← Voltar ao login</a>
      </p>
    <?php else: ?>
      <form method="POST" action="<?= BASE_URL ?>/admin/esqueci-senha" class="form-grid">
        <div class="field">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email" required autofocus>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Enviar link de redefinição</button>
      </form>
      <p style="text-align:center; margin-top:16px;">
        <a href="<?= BASE_URL ?>/admin/login" style="font-size:0.85rem; color:var(--a-muted);">← Voltar ao login</a>
      </p>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
