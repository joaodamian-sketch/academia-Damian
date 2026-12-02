<?php
// Conexión a MySQL usando variables de entorno (Railway) o valores locales (XAMPP/WAMP).
function obtenerConexion() {
    $host = getenv('MYSQLHOST') ?: (getenv('MYSQL_HOST') ?: 'localhost');
    $port = (int)(getenv('MYSQLPORT') ?: (getenv('MYSQL_PORT') ?: 3306));
    $user = getenv('MYSQLUSER') ?: (getenv('MYSQL_USER') ?: 'root');
    $pass = getenv('MYSQLPASSWORD') ?: (getenv('MYSQL_PASSWORD') ?: '');
    $db   = getenv('MYSQLDATABASE') ?: (getenv('MYSQL_DATABASE') ?: 'academia');

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $con = mysqli_connect($host, $user, $pass, $db, $port);
    mysqli_set_charset($con, 'utf8mb4');

    // Crea las tablas si no existen (igual que la versión Node)
    mysqli_query($con, "CREATE TABLE IF NOT EXISTS academia (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    mysqli_query($con, "CREATE TABLE IF NOT EXISTS datos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombres VARCHAR(150) NOT NULL,
        direction VARCHAR(255) NOT NULL,
        correo VARCHAR(150) NOT NULL,
        comentarios TEXT,
        fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    return $con;
}
