<?php
require_once 'config.php';


// Se já estiver logado, redireciona
if(isset($_SESSION['user'])){
header('Location: dashboard.php'); exit;
}


$err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
$user = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);


if($user === USER_LOGIN && $pass === USER_PASS){
$_SESSION['user'] = $user;
if($remember){
setcookie('remember_user', $user, time()+30*24*3600, '/'); // 30 dias
} else {
setcookie('remember_user', '', time()-3600, '/');
}
header('Location: dashboard.php'); exit;
} else {
$err = 'Login ou senha incorretos.';
}
}


$remembered = $_COOKIE['remember_user'] ?? '';
?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login - Cinema Reservas</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="centered">
<div class="card">
<h2>Entrar no Sistema</h2>
<?php if($err): ?><div class="error"><?=htmlspecialchars($err)?></div><?php endif; ?>
<form method="post">
<label>Usuário<br><input name="username" value="<?=htmlspecialchars($remembered)?:'admin'?>"></label>
<label>Senha<br><input name="password" type="password" value=""></label>
<label><input type="checkbox" name="remember" <?= $remembered ? 'checked' : '' ?>> Lembrar-me</label>
<button type="submit">Entrar</button>
</form>
<p class="muted">Usuário padrão: <strong>admin</strong> / Senha: <strong>senha123</strong></p>
</div>
</body>
</html>