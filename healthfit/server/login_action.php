<?php
require __DIR__.'/config.php';

if (empty($_POST['email']) || empty($_POST['password'])) {
  header("Location: ../public/login.php"); exit;
}

$email = strtolower(trim($_POST['email']));
$pass  = $_POST['password'];

try{
  $stmt = $pdo->prepare("SELECT id, first_name, password_hash FROM users WHERE email=? LIMIT 1");
  $stmt->execute([$email]);
  $u = $stmt->fetch();

  if ($u && password_verify($pass, $u['password_hash'])) {
    $_SESSION['user_id'] = $u['id'];
    $_SESSION['first_name'] = $u['first_name'];
    header("Location: ../public/dashboard.php"); exit;
  } else {
    $_SESSION['flash'] = "Invalid credentials.";
    header("Location: ../public/login.php"); exit;
  }
}catch(Exception $e){
  $_SESSION['flash'] = "Login error.";
  header("Location: ../public/login.php"); exit;
}
