<?php
include 'conexion.php';

// Si no hay una sesión activa, redirigir al login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Obtener los datos actuales del usuario de la base de datos
$sql = "SELECT nombre_completo, correo FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $usuario = $result->fetch_assoc();
} else {
    // Si el usuario no se encuentra, redirigir o mostrar un error
    echo "<script>alert('Error: Usuario no encontrado.'); window.location.href='bienvenido.php';</script>";
    exit();
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar Datos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-form">
        <h1>Actualizar Datos Personales</h1>
        <form action="procesar_actualizacion.php" method="POST">
            <label for="nombre_completo">Nombre Completo:</label>
            <input type="text" name="nombre_completo" value="<?php echo htmlspecialchars($usuario['nombre_completo']); ?>" required>
            
            <label for="correo">Correo:</label>
            <input type="email" name="correo" value="<?php echo htmlspecialchars($usuario['correo']); ?>" required>
            
            <label for="contrasena">Nueva Contraseña (dejar en blanco para no cambiar):</label>
            <input type="password" name="contrasena">

            <button type="submit">Guardar Cambios</button>
        </form>
        <p><a href="bienvenido.php">Volver a la página principal</a></p>
    </div>
</body>
</html>