<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json');

require "db.php";

$sql = "SELECT * FROM inventory ORDER BY id DESC";
$result = $conn->query($sql);

$inventoryItems = [];

while ($row = $result->fetch_assoc()) {


    $inventoryItems[] = [
        "id" => $row["ID"],
        "name" => $row["name"],
        "location" => $row["location"],
        "status" => $row["status"],
        "date" => date("d M", strtotime($row["created_at"]))
    ];
}

echo json_encode($inventoryItems);