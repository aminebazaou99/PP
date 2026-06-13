<?php
header('Content-Type: application/json');
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id    = intval($data["id"]    ?? 0);
$name  = $conn->real_escape_string(trim($data["name"]  ?? ""));
$role  = $conn->real_escape_string(trim($data["role"]  ?? ""));
$email = $conn->real_escape_string(trim($data["email"] ?? ""));

if (!$id || !$name || !$email) {
    http_response_code(400);
    echo json_encode(["error" => "Données invalides"]);
    exit;
}

$sql = "UPDATE users SET name='$name', role='$role', email='$email' WHERE id=$id";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Utilisateur modifié"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => $conn->error]);
}