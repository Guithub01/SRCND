<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href=".\public\styles\main.css">
</head>
<body>
  <div class="login-container">
    <div class="login-box">
      <h2>Login</h2>
      <form action="./actions/login.php" method="POST">
        <input type="text" placeholder="Usuário" name="user" required>
        <input type="password" placeholder="Senha" name="password" required>
        <button type="submit">Entrar</button>
      </form>
    </div>
  </div>
</body>
</html>
