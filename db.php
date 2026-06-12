<?php

$host = "localhost";
$username = "myuser";
$password = "secret123//";
$database = "mydatabase";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// echo "Connected successfully";