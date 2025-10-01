<?php
require 'conexion.php';
session_start();

if ($_SERVER['REQUEST_METHOD']==='POST'){
  // Consulta preparada para prevenir SQL Injection
  $stmt=$pdo->prepare("SELECT * FROM usuarios WHERE email=?");
  $stmt->execute([$_POST['email']]);
  $user=$stmt->fetch();


  // Verificar contraseña hasheada 
  if ($user && password_verify($_POST['clave'],$user['clave'])){
    $_SESSION['user']=$user;
    header('Location: index.php');
    exit;
  }
  $error="Credenciales inválidas";
}
?>

<!doctype html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Login</title>
<link rel="stylesheet" href="css/styles.css"></head>
<body>
  <form method="POST" class="login">
    <h2>Iniciar sesión</h2>
    <?php if(isset($error)) echo "<p>$error</p>"; ?>
    <input name="email" type="email" placeholder="Email" required>
    <input name="clave" type="password" placeholder="Contraseña" required>
    <button class="btn primary">INGRESAR</button>
  </form>
</body></html>