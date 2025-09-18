<?php
require __DIR__.'/config.php';

$required = ['first_name','last_name','email','password'];
foreach($required as $r){ if(empty($_POST[$r])) { header("Location: ../public/login.php"); exit; } }

$first = trim($_POST['first_name']);
$last  = trim($_POST['last_name']);
$email = strtolower(trim($_POST['email']));
$pass  = $_POST['password'];

try {
  // Check existing
  $stmt = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
  $stmt->execute([$email]);
  if ($stmt->fetch()) {
    $_SESSION['flash'] = "Email already registered. Please login.";
    header("Location: ../public/login.php"); exit;
  }

  $hash = password_hash($pass, PASSWORD_DEFAULT);
  $stmt = $pdo->prepare("INSERT INTO users(first_name,last_name,email,password_hash) VALUES(?,?,?,?)");
  $stmt->execute([$first,$last,$email,$hash]);

  // Auto-login
  $uid = $pdo->lastInsertId();
  $_SESSION['user_id'] = $uid;
  $_SESSION['first_name'] = $first;

  header("Location: ../public/dashboard.php"); exit;

} catch(Exception $e){
  $_SESSION['flash'] = "Registration error.";
  header("Location: ../public/login.php"); exit;
}
