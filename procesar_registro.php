<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre_completo'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];

    // Validar y sanear datos
    if (empty($nombre) || empty($correo) || empty($contrasena)) {
        echo "<script>alert('Todos los campos son obligatorios.'); window.location.href='registro.php';</script>";
        exit;
    }

    // Hashear la contraseña por seguridad
    $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);

    // Preparar la consulta para evitar inyección SQL
    $sql = "INSERT INTO usuarios (nombre_completo, correo, contrasena) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        die("Error al preparar la consulta: " . $conn->error);
    }
    
    $stmt->bind_param("sss", $nombre, $correo, $contrasena_hash);

    if ($stmt->execute()) {
        // Registro exitoso, redireccionar a la página principal
        echo "<script>alert('¡Registro exitoso!'); window.location.href='index.php';</script>";
    } else {
        // Error en el registro
        echo "<script>alert('Error: " . $stmt->error . "'); window.location.href='registro.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>