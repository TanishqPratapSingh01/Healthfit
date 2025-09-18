<?php
require __DIR__.'/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  echo json_encode([]); exit;
}

try{
  $stmt = $pdo->prepare("SELECT created_at, type, duration_min, calories FROM workouts WHERE user_id=? ORDER BY created_at DESC LIMIT 14");
  $stmt->execute([$_SESSION['user_id']]);
  echo json_encode($stmt->fetchAll());
}catch(Exception $e){
  http_response_code(500);
  echo json_encode([]);
}
