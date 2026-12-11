<?php
session_start();
header("Content-Type: application/json; charset=utf-8");

function require_login() {
    if (!isset($_SESSION["user_id"])) {
        http_response_code(401);
        echo json_encode(["message" => "Not logged in"]);
        exit;
    }
}
