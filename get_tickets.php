<?php
header('Content-Type: application/json');

require "db.php";

$sql = "SELECT * FROM tickets ORDER BY id DESC";
$result = $conn->query($sql);

$tickets = [];

while ($row = $result->fetch_assoc()) {

    $statusColor = "slate";

    switch ($row['status']) {
        case "En cours":
            $statusColor = "amber";
            break;
        case "Résolu":
            $statusColor = "emerald";
            break;
        case "Fermé":
            $statusColor = "blue";
            break;
    }

    $tickets[] = [
        "id" => $row["ticket_number"],
        "title" => $row["title"],
        "type" => $row["type"],
        "assignee" => $row["assignee"],
        "date" => date("d M", strtotime($row["created_at"])),
        "status" => $row["status"],
        "statusColor" => $statusColor
    ];
}

echo json_encode($tickets);