<?php

/**
 * Fichero de configuración de la base de datos.
 * Contiene los parámetros de conexión para la aplicación.
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'Taller-usuario');
define('DB_PASS', 'Usuario2025!!');
define('DB_NAME', 'taller_erp');
define('DB_CHARSET', 'utf8mb4');

/**
 * Establece y retorna una conexión a la base de datos.
 *
 * @return mysqli|null Retorna un objeto mysqli en caso de éxito o null si falla.
 */
function getDbConnection() {
    // Desactivar la notificación de errores de mysqli para manejarlo manualmente
    mysqli_report(MYSQLI_REPORT_OFF);

    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($conn->connect_error) {
            // En un entorno de producción, esto debería registrarse en un log y no mostrarse al usuario.
            error_log("Error de conexión a la base de datos: " . $conn->connect_error);
            return null;
        }

        $conn->set_charset(DB_CHARSET);
        return $conn;

    } catch (Exception $e) {
        error_log("Excepción en la conexión a la base de datos: " . $e->getMessage());
        return null;
    }
}

?>
