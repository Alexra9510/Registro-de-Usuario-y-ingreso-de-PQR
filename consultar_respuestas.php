<?php
// Este script se incluye en bienvenido.php, por lo que no necesita iniciar la sesión ni la conexión de nuevo.
// Las variables de sesión y la conexión ya están disponibles.
include 'conexion.php'; 

// Si no hay una sesión activa, redirigir al login (medida de seguridad)
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Consulta SQL para obtener las solicitudes del usuario actual
$sql = "SELECT tipo, asunto, mensaje, respuesta FROM solicitudes WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Generar la tabla HTML para mostrar los resultados
    echo "<table>";
    echo "<thead><tr><th>Tipo</th><th>Asunto</th><th>Mensaje</th><th>Respuesta</th></tr></thead>";
    echo "<tbody>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['tipo']) . "</td>";
        echo "<td>" . htmlspecialchars($row['asunto']) . "</td>";
        echo "<td>" . htmlspecialchars($row['mensaje']) . "</td>";
        echo "<td>" . htmlspecialchars($row['respuesta']) . "</td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
} else {
    // Mensaje si no hay solicitudes
    echo "<p>No tienes solicitudes registradas o respondidas.</p>";
}

$stmt->close();
$conn->close();
?>