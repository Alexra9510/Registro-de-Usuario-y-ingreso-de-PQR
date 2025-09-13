<?php
include 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = $_SESSION['id_usuario'];
    $nombre = $_POST['nombre_completo'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];

    // Construir la consulta de actualización dinámicamente
    $parametros = [];
    $tipos = '';
    $sql = "UPDATE usuarios SET nombre_completo = ?, correo = ?";
    $parametros[] = $nombre;
    $parametros[] = $correo;
    $tipos .= 'ss';

    // Si el usuario ingresó una nueva contraseña, actualizarla
    if (!empty($contrasena)) {
        $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $sql .= ", contrasena = ?";
        $parametros[] = $contrasena_hash;
        $tipos .= 's';
    }

    $sql .= " WHERE id = ?";
    $parametros[] = $id_usuario;
    $tipos .= 'i';

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Error al preparar la consulta: " . $conn->error);
    }
    
    // Unir los parámetros al statement
    $stmt->bind_param($tipos, ...$parametros);

    if ($stmt->execute()) {
        // Actualizar el nombre de usuario en la sesión para que se muestre en la página de bienvenida
        $_SESSION['nombre_usuario'] = $nombre;
        echo "<script>alert('¡Datos actualizados exitosamente!'); window.location.href='bienvenido.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar: " . $stmt->error . "'); window.location.href='actualizar_datos.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>