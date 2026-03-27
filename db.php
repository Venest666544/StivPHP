<?php
// Asignación de variables de entorno para autenticación de usuarios
$host = "localhost";
$user = "root";
$pass = "";
$db   = "empleados_db";

// Validar conexión
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Configuración para subir imágenes
$upload_dir    = "assets/img/";
$allowed_types = array("jpg", "png", "jpeg", "gif");
$max_size      = 5 * 1024 * 1024;
?>