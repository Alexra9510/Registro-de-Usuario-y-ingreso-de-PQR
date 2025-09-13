<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

$nombre_usuario = $_SESSION['nombre_usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            display: flex;
        }
        .sidebar {
            width: 250px;
            background-color: #333;
            color: white;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.5);
            height: 100vh;
            display: flex;
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
        .sidebar h1 {
            color: white;
        }
        .main-content {
            flex-grow: 1;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        .btn {
            padding: 12px 25px;
            font-size: 1rem;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }
        .btn-pqr { background-color: #f44336; }
        .btn-sugerencias { background-color: #2196f3; }
        .btn-felicitaciones { background-color: #4CAF50; }
        .btn-actualizar { background-color: #ff9800; }
        .btn-consultar { background-color: #9c27b0; }
        
        .form-container {
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 800px;
            display: none;
        }
        .form-container.active {
            display: block;
        }
        label, input, textarea {
            width: 100%;
            margin-bottom: 1rem;
            box-sizing: border-box;
        }
        textarea {
            height: 150px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1>Bienvenido, <?php echo htmlspecialchars($nombre_usuario); ?></h1>
        
        <button class="btn btn-pqr" onclick="showForm('pqr')">Peticiones, Quejas y Reclamos</button>
        <button class="btn btn-sugerencias" onclick="showForm('sugerencias')">Sugerencias</button>
        <button class="btn btn-felicitaciones" onclick="showForm('felicitaciones')">Felicitaciones</button>
        <button class="btn btn-actualizar" onclick="showForm('actualizar')">Actualizar Datos</button>
        <button class="btn btn-consultar" onclick="showForm('consulta')">Consultar Respuestas</button>
        <a href="cerrar_sesion.php" style="margin-top: auto; display: block; text-align: center; color: white;">Cerrar Sesión</a>
    </div>

    <div class="main-content">
        <p>Seleccione una opción del menú de la izquierda.</p>

        <div id="pqr-form" class="form-container">
            <h2>Petición, Queja o Reclamo</h2>
            <form action="procesar_pqr.php" method="POST">
                <input type="hidden" name="tipo_solicitud" value="pqr">
                <label for="pqr-asunto">Asunto:</label>
                <input type="text" id="pqr-asunto" name="asunto" required>
                <label for="pqr-mensaje">Mensaje:</label>
                <textarea id="pqr-mensaje" name="mensaje" required></textarea>
                <button type="submit" class="btn btn-pqr">Enviar PQR</button>
            </form>
        </div>

        <div id="sugerencias-form" class="form-container">
            <h2>Sugerencias</h2>
            <form action="procesar_sugerencia.php" method="POST">
                <input type="hidden" name="tipo_solicitud" value="sugerencia">
                <label for="sugerencia-asunto">Asunto:</label>
                <input type="text" id="sugerencia-asunto" name="asunto" required>
                <label for="sugerencia-mensaje">Mensaje:</label>
                <textarea id="sugerencia-mensaje" name="mensaje" required></textarea>
                <button type="submit" class="btn btn-sugerencias">Enviar Sugerencia</button>
            </form>
        </div>

        <div id="felicitaciones-form" class="form-container">
            <h2>Felicitaciones</h2>
            <form action="procesar_felicitacion.php" method="POST">
                <input type="hidden" name="tipo_solicitud" value="felicitacion">
                <label for="felicitacion-asunto">Asunto:</label>
                <input type="text" id="felicitacion-asunto" name="asunto" required>
                <label for="felicitacion-mensaje">Mensaje:</label>
                <textarea id="felicitacion-mensaje" name="mensaje" required></textarea>
                <button type="submit" class="btn btn-felicitaciones">Enviar Felicitación</button>
            </form>
        </div>

        <div id="actualizar-form" class="form-container">
            <h2>Actualizar Datos Personales</h2>
            <?php include 'actualizar_datos.php'; ?>
        </div>

        <div id="consulta-form" class="form-container">
            <h2>Mis Solicitudes y Respuestas</h2>
            <?php include 'consultar_respuestas.php'; ?>
        </div>
    </div>
    
    <script>
        function showForm(formId) {
            const forms = document.querySelectorAll('.form-container');
            forms.forEach(form => {
                form.classList.remove('active');
            });
            
            const activeForm = document.getElementById(formId + '-form');
            if (activeForm) {
                activeForm.classList.add('active');
            }
        }
    </script>
</body>
</html>