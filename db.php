<?php
$host = "localhost";
$user = "kganta2";
$pass = "kganta2";
$db   = "kganta2";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Error: " . $conn->connect_error);
}
?>
