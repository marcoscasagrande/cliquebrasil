<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login · Admin Clique Brasil</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css?v=<?= (int) @filemtime(ROOT_PATH . '/public/assets/css/admin.css') ?>">
</head>
<body class="admin">
<div class="login-wrap">
  <div class="login-box">
    <h1>Clique Brasil</h1>
    <p class="sub">Acesso ao painel administrativo</p>

    <?php if (!empty($error)): ?>
      <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['senha_redefinida'])): ?>
      <div class="flash flash-success">Senha redefinida com sucesso! Já pode entrar com a nova senha.</div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/admin/login" class="form-grid">
      <div class="field">
        <label for="username">Usuário</label>
        <input type="text" id="username" name="username" required autofocus>
      </div>
      <div class="field">
        <label for="password">Senha</label>
        <input type="password" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Entrar</button>
    </form>
    <p style="text-align:center; margin-top:16px;">
      <a href="<?= BASE_URL ?>/admin/esqueci-senha" style="font-size:0.85rem; color:var(--a-muted);">Esqueci minha senha</a>
    </p>
  </div>
</div>
</body>
</html>
