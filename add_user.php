<?php
header('Content-Type: application/json');
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$name  = $conn->real_escape_string(trim($data["name"]  ?? ""));
$role  = $conn->real_escape_string(trim($data["role"]  ?? "Employé"));
$email = $conn->real_escape_string(trim($data["email"] ?? ""));

if (!$name || !$email) {
    http_response_code(400);
    echo json_encode(["error" => "Nom et email requis"]);
    exit;
}

$sql = "INSERT INTO users (name, role, email) VALUES ('$name', '$role', '$email')";

if ($conn->query($sql)) {
    echo json_encode([
        "success" => true,
        "id"      => $conn->insert_id,
        "message" => "Utilisateur créé avec succès"
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => $conn->error]);
}   