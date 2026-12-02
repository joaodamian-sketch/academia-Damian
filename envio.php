<?php
require_once 'db.php';

$nombres     = trim($_POST['nombres'] ?? '');
$direction   = trim($_POST['direction'] ?? '');
$correo      = trim($_POST['correo'] ?? '');
$comentarios = trim($_POST['comentarios'] ?? '');

if ($nombres === '' || $direction === '' || $correo === '') {
    http_response_code(400);
    echo "<script>alert('Completa nombres, dirección y correo');window.location.href='contactos.html';</script>";
    exit;
}

try {
    $con  = obtenerConexion();
    $stmt = mysqli_prepare($con, "INSERT INTO datos (nombres, direction, correo, comentarios) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'ssss', $nombres, $direction, $correo, $comentarios);
    mysqli_stmt_execute($stmt);
    echo "<script>alert('Datos enviados correctamente');window.location.href='index.html';</script>";
} catch (Throwable $e) {
    error_log('Error guardando contacto: ' . $e->getMessage());
    echo "<script>alert('Problemas al enviar');window.location.href='index.html';</script>";
}
