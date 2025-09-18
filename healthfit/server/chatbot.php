<?php
require __DIR__.'/config.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$q = strtolower(trim($input['message'] ?? ''));

function reply($text){ echo json_encode(['reply'=>$text]); exit; }

// Simple rules (replace with real AI later)
if (str_contains($q, 'bmi')) {
  reply("BMI = weight(kg) / [height(m)]^2. Aim for balanced meals + consistent movement. Want a 20-min home routine?");
}
if (str_contains($q, 'hiit') || str_contains($q, '20-min') || str_contains($q, '20 min')) {
  reply("Try 5 rounds — 40s work / 20s rest: Jumping jacks, Squats, Mountain climbers, Push-ups. 3–5 min cool down.");
}
if (str_contains($q, 'protein')) {
  reply("Target ~0.8–1.6 g/kg daily depending on goals. Good sources: eggs, dal, paneer, chicken, tofu.");
}
if (str_contains($q, 'water') || str_contains($q, 'hydrate')) {
  reply("Guide: ~30–35 ml/kg/day; more in heat or long workouts. Add a pinch of salt for electrolytes if sweating a lot.");
}
reply("Got it! Ask: ‘Beginner 3-day split’, ‘Desk mobility’, or ‘Macro tips’. I’ll suggest quick routines & tips.");
