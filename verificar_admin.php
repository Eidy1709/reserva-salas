<?php
// verificar_admin.php
session_start();

// Verificar que el usuario esté autenticado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Verificar que tenga rol admin
if ($_SESSION['rol'] !== 'admin') {
    // Mostrar mensaje de acceso denegado y salir (o redirigir)
    die("Acceso denegado. Solo administradores pueden realizar esta acción.");
}
?>