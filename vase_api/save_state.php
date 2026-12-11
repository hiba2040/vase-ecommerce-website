<?php
require_once "db.php";
session_start();
header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["ok"=>false, "message"=>"Not logged in"]);
    exit;
}

$body = json_decode(file_get_contents("php://input"), true);
$state = $body["state"] ?? null;

if (!is_array($state)) {
    http_response_code(400);
    echo json_encode(["ok"=>false, "message"=>"Missing state"]);
    exit;
}

$user_id = (int)$_SESSION["user_id"];
$state_json = json_encode($state, JSON_UNESCAPED_UNICODE);

$stmt = $pdo->prepare("
  INSERT INTO user_state(user_id, state_json, updated_at)
  VALUES(?, ?, NOW())
  ON DUPLICATE KEY UPDATE state_json=VALUES(state_json), updated_at=NOW()
");
$stmt->execute([$user_id, $state_json]);

echo json_encode(["ok"=>true]);
