<?php
session_start();

// Destruir todas las variables de sesión
session_destroy();

// Establecer un mensaje de éxito en una variable de sesión
$_SESSION['mensaje'] = "Sesión cerrada correctamente.";

// Redirigir al usuario a la página de inicio
header("Location: index.php");
exit();
?>