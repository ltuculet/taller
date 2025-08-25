<?php

// --- Configuración de la Conexión Inicial (Usuario Administrador) ---
$servername = "localhost";
$admin_user = "Taller";
$admin_pass = "Taller2025!!";
$dbname = "taller_erp";

// --- Configuración del Nuevo Usuario de la Aplicación ---
$app_user = "Taller-usuario";
$app_pass = "Usuario2025!!";

// --- Mensajes de Salida ---
function message($text, $type = "info") {
    $color = "";
    switch ($type) {
        case "success":
            $color = "\033[32m"; // Verde
            break;
        case "error":
            $color = "\033[31m"; // Rojo
            break;
        case "info":
        default:
            $color = "\033[34m"; // Azul
            break;
    }
    // Para ver los colores en la consola, se usa PHP_EOL. Para web, sería <br>.
    // Asumimos ejecución por CLI (php install.php)
    echo $color . $text . "\033[0m" . PHP_EOL;
}

message("--- INICIANDO INSTALACIÓN DEL ERP PARA TALLER MECÁNICO ---");

try {
    // 1. Conectar a MySQL con el usuario administrador
    $conn = new mysqli($servername, $admin_user, $admin_pass);
    if ($conn->connect_error) {
        throw new Exception("Error de conexión con el usuario administrador: " . $conn->connect_error);
    }
    message("Conexión con el usuario administrador ('{$admin_user}') exitosa.");

    // 2. Seleccionar la base de datos
    if (!$conn->select_db($dbname)) {
        throw new Exception("Error al seleccionar la base de datos '{$dbname}'. Asegúrate de que ya ha sido creada.");
    }
    message("Base de datos '{$dbname}' seleccionada correctamente.");

    // 3. Crear las tablas
    message("Iniciando creación de tablas...");

    $sql_clientes = "
    CREATE TABLE IF NOT EXISTS clientes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre_completo VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE,
        telefono VARCHAR(50)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    $sql_usuarios = "
    CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre_usuario VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        perfil ENUM('administrador', 'taller', 'cliente') NOT NULL,
        id_cliente_asociado INT,
        FOREIGN KEY (id_cliente_asociado) REFERENCES clientes(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    $sql_vehiculos = "
    CREATE TABLE IF NOT EXISTS vehiculos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_cliente INT NOT NULL,
        tipo VARCHAR(100),
        marca VARCHAR(100),
        modelo VARCHAR(100),
        dominio VARCHAR(20) NOT NULL UNIQUE,
        FOREIGN KEY (id_cliente) REFERENCES clientes(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    $sql_ordenes_trabajo = "
    CREATE TABLE IF NOT EXISTS ordenes_trabajo (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_vehiculo INT NOT NULL,
        fecha_inicio DATETIME NOT NULL,
        fecha_entrega_estimada DATETIME,
        diagnostico_inicial TEXT,
        estado VARCHAR(100) DEFAULT 'Ingresado',
        facturacion_total DECIMAL(10, 2),
        FOREIGN KEY (id_vehiculo) REFERENCES vehiculos(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    $sql_presupuesto_items = "
    CREATE TABLE IF NOT EXISTS presupuesto_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_orden_trabajo INT NOT NULL,
        descripcion VARCHAR(255) NOT NULL,
        valor_unitario DECIMAL(10, 2) NOT NULL,
        cantidad INT NOT NULL DEFAULT 1,
        aporta_cliente BOOLEAN NOT NULL DEFAULT FALSE,
        FOREIGN KEY (id_orden_trabajo) REFERENCES ordenes_trabajo(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    $queries = [
        "clientes" => $sql_clientes,
        "usuarios" => $sql_usuarios,
        "vehiculos" => $sql_vehiculos,
        "ordenes_trabajo" => $sql_ordenes_trabajo,
        "presupuesto_items" => $sql_presupuesto_items
    ];

    foreach ($queries as $table => $sql) {
        if ($conn->query($sql) === TRUE) {
            message("  - Tabla '{$table}' creada o ya existente.", "success");
        } else {
            throw new Exception("Error al crear la tabla '{$table}': " . $conn->error);
        }
    }
    message("Todas las tablas han sido procesadas.");

    // 4. Crear el nuevo usuario para la aplicación
    message("Creando usuario para la aplicación...");
    // Se usa % para permitir conexiones desde cualquier host, localhost es más seguro si la app corre en el mismo server.
    $conn->query("CREATE USER IF NOT EXISTS '{$app_user}'@'localhost' IDENTIFIED BY '{$app_pass}';");
    message("Usuario '{$app_user}'@'localhost' creado o ya existente.", "success");

    // 5. Otorgar privilegios al nuevo usuario
    message("Otorgando privilegios a '{$app_user}' sobre la base de datos '{$dbname}'...");
    $grant_sql = "GRANT SELECT, INSERT, UPDATE, DELETE ON `{$dbname}`.* TO '{$app_user}'@'localhost';";
    if ($conn->query($grant_sql) === TRUE) {
        message("Privilegios otorgados correctamente.", "success");
    } else {
        throw new Exception("Error al otorgar privilegios: " . $conn->error);
    }

    // 6. Refrescar privilegios
    $conn->query("FLUSH PRIVILEGES;");
    message("Privilegios actualizados en el servidor.");

    message("--- ¡INSTALACIÓN COMPLETADA EXITOSAMENTE! ---", "success");

} catch (Exception $e) {
    message("--- OCURRIÓ UN ERROR DURANTE LA INSTALACIÓN ---", "error");
    message($e->getMessage(), "error");
    exit(1); // Termina el script con un código de error
} finally {
    if (isset($conn)) {
        $conn->close();
        message("Conexión cerrada.");
    }
}

?>
