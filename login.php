<?php
session_start();
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];

    $sql = "SELECT id, nombre_completo, contrasena FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        die("Error al preparar la consulta: " . $conn->error);
    }

    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $usuario = $result->fetch_assoc();
        
        if (password_verify($contrasena, $usuario['contrasena'])) {
            // Save user info in the session
            $_SESSION['id_usuario'] = $usuario['id'];
            $_SESSION['nombre_usuario'] = $usuario['nombre_completo'];

            // Modify this line to include the user's name
            echo "<script>alert('¡Bienvenido, " . htmlspecialchars($usuario['nombre_completo']) . "!'); window.location.href='bienvenido.php';</script>";
        } else {
            echo "<script>alert('Contraseña incorrecta.'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('Usuario no encontrado.'); window.location.href='index.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>