<?php
header('Content-Type: application/json');

require "db.php";

$sql = "SELECT * FROM users ORDER BY id DESC";
$result = $conn->query($sql);

$users = [];

while ($row = $result->fetch_assoc()) {


    $users[] = [
        "id" => $row["id"],
        "email" => $row["email"],
        "name" => $row["name"],
        "role" => $row["role"],
        "lastLogin" => $row["last_login"],
        "date" => date("d M", strtotime($row["created_at"]))
    ];
}

echo json_encode($users);