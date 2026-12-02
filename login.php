<?php
require_once 'db.php';

$usuario  = trim($_POST['usuario'] ?? '');
$password = $_POST['password'] ?? '';

try {
    $con  = obtenerConexion();
    $stmt = mysqli_prepare($con, "SELECT id FROM academia WHERE usuario = ? AND password = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'ss', $usuario, $password);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado) === 1) {
        header('Location: pagina.html');
    } else {
        header('Location: login.html?error=1');
    }
    exit;
} catch (Throwable $e) {
    error_log('Error en login: ' . $e->getMessage());
    http_response_code(500);
    echo 'No se pudo iniciar sesión. Revisa la conexión con la base de datos.';
}
