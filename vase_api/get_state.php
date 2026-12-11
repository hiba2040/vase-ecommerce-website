<?php
require_once "db.php";
session_start();
header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["ok"=>true, "loggedIn"=>false, "state"=>null]);
    exit;
}

$user_id = (int)$_SESSION["user_id"];

$stmt = $pdo->prepare("SELECT state_json FROM user_state WHERE user_id=? LIMIT 1");
$stmt->execute([$user_id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$state = null;
if ($row && !empty($row["state_json"])) {
    $state = json_decode($row["state_json"], true);
}

echo json_encode([
    "ok"=>true,
    "loggedIn"=>true,
    "user_id"=>$user_id,
    "state"=>$state
]);
