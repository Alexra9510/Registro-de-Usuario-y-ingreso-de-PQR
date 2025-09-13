<?php
// Iniciar la sesión para acceder a las variables de sesión
session_start();

// Incluir el archivo de conexión a la base de datos
include 'conexion.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

// Verificar que los datos del formulario han sido enviados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener el ID del usuario de la sesión
    $id_usuario = $_SESSION['id_usuario'];
    
    // Asignar el tipo de solicitud
    $tipo = "PQR";
    
    // Sanitizar los datos del formulario para prevenir inyecciones SQL
    $asunto = $conn->real_escape_string($_POST['asunto']);
    $mensaje = $conn->real_escape_string($_POST['mensaje']);
    
    // Preparar la consulta SQL para insertar los datos
    $sql = "INSERT INTO solicitudes (id_usuario, tipo, asunto, mensaje) VALUES ('$id_usuario', '$tipo', '$asunto', '$mensaje')";

    // Ejecutar la consulta
    if ($conn->query($sql) === TRUE) {
        // Redirigir al usuario de vuelta a la página de bienvenida con un mensaje de éxito
        echo "<script>alert('¡Tu PQR ha sido enviada con éxito!'); window.location.href='bienvenido.php';</script>";
    } else {
        // Mostrar un mensaje de error si la inserción falla
        echo "<script>alert('Error al enviar la PQR: " . $conn->error . "'); window.location.href='bienvenido.php';</script>";
    }

    // Cerrar la conexión
    $conn->close();
} else {
    // Si no se accede por POST, redirigir a la página de bienvenida
    header("Location: bienvenido.php");
    exit();
}
?>