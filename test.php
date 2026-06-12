<?php

require "db.php";

$sql = "SELECT * FROM administrateurs";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        echo "ID : " . $row["id"] . "<br>";
        echo "Nom : " . $row["name"] . "<br>";
        echo "Email : " . $row["email"] . "<br><hr>";

    }

} else {
    echo "Aucun administrateur trouvé";
}

$conn->close();
?>