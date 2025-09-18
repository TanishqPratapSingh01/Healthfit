<?php
require __DIR__.'/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  echo json_encode(['message'=>'Not authenticated']); exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$type = $input['type'] ?? null;
$duration = isset($input['duration']) ? (int)$input['duration'] : null;
$calories = isset($input['calories']) ? (int)$input['calories'] : null;

if (!$type || !$duration || $duration<1) {
  http_response_code(400);
  echo json_encode(['message'=>'Invalid payload']); exit;
}

try{
  $stmt = $pdo->prepare("INSERT INTO workouts(user_id,type,duration_min,calories) VALUES(?,?,?,?)");
  $stmt->execute([$_SESSION['user_id'],$type,$duration,$calories]);
  echo json_encode(['message'=>'Workout saved!']);
}catch(Exception $e){
  http_response_code(500);
  echo json_encode(['message'=>'Server error']);
}
