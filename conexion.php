<?php
// Configuración de la base de datos
$servidor = "localhost";
$usuario_db = "root";       
$contrasena_db = "";        
$nombre_db = "login_db";

// Crear la conexión
$conn = new mysqli($servidor, $usuario_db, $contrasena_db, $nombre_db);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Opcional: Establecer el juego de caracteres
$conn->set_charset("utf8");
?>