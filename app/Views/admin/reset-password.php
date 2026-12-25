<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Redefinir senha · Admin Clique Brasil</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css?v=<?= (int) @filemtime(ROOT_PATH . '/public/assets/css/admin.css') ?>">
</head>
<body class="admin">
<div class="login-wrap">
  <div class="login-box">
    <h1>Nova senha</h1>

    <?php if ($invalid): ?>
      <p class="sub">Este link é inválido ou já expirou.</p>
      <div class="flash flash-error">
        Peça um novo link em "Esqueci minha senha", na tela de login.
      </div>
      <p style="text-align:center; margin-top:16px;">
        <a href="<?= BASE_URL ?>/admin/esqueci-senha" style="font-size:0.85rem; color:var(--a-muted);">Pedir novo link</a>
      </p>
    <?php else: ?>
      <p class="sub">Escolha sua nova senha</p>
      <?php if (!empty($error)): ?>
        <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="POST" action="<?= BASE_URL ?>/admin/redefinir-senha" class="form-grid">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        <div class="field">
          <label for="new_password">Nova senha</label>
          <input type="password" id="new_password" name="new_password" minlength="8" required autofocus>
        </div>
        <div class="field">
          <label for="confirm_password">Confirmar nova senha</label>
          <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Salvar nova senha</button>
      </form>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
