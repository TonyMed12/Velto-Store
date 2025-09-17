<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "velto_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
