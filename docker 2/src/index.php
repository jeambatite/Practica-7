<?php
$servername = "mysql";
$username = "root";
$password = "123456";
$dbname = "holamundo_db";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

echo "¡Hola Mundo desde PHP con MySQL y Docker!";
?>
