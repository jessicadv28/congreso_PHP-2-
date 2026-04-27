<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CONFIGURACIÓN LOCAL XAMPP
$host = "localhost";
$user = "root";
$pass = "";
$db   = "congreso_db"; // Asegúrate que así se llame tu BD en phpMyAdmin

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Error de conexión local: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>