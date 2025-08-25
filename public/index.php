<?php

/**
 * Punto de entrada principal de la aplicación (versión de prueba inicial).
 * Verifica la conexión con la base de datos.
 */

// Incluir el archivo de configuración de la base de datos.
// Se usa __DIR__ para construir una ruta absoluta y evitar problemas de inclusión.
require_once __DIR__ . '/../config/database.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalación del ERP</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding-top: 50px; }
        .success { color: #28a745; }
        .error { color: #dc3545; }
    </style>
</head>
<body>

    <h1>Prueba de Conexión del ERP</h1>

    <?php
    // Intentar obtener una conexión a la base de datos.
    $connection = getDbConnection();

    if ($connection) {
        echo "<h2 class='success'>¡Conexión a la base de datos exitosa!</h2>";
        echo "<p>El sistema ERP está listo para usarse.</p>";

        // Cerrar la conexión
        $connection->close();

    } else {
        echo "<h2 class='error'>Error: No se pudo conectar a la base de datos.</h2>";
        echo "<p>Por favor, revise el archivo de log de errores del servidor para más detalles.</p>";
    }
    ?>

</body>
</html>
