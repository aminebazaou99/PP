<?php
header('Content-Type: application/json');
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$id   = intval($data["id"] ?? 0);

if (!$id) {
    http_response_code(400);
    echo json_encode(["error" => "ID invalide"]);
    exit;
}

$sql = "DELETE FROM users WHERE id=$id";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Utilisateur supprimé"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => $conn->error]);
}