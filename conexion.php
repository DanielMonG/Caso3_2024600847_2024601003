<?php
$host = "localhost";
$user = "root";
$pass = "1234";
$db = "tiendita";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>