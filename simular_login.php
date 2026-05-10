<?php
// simular_login.php
// Solo para pruebas. Borrar cuando termines.
session_start();
require_once 'config.php';

// Elige admin (1) o usuario normal (2) mediante el parámetro ?id=1 o ?id=2
$id = $_GET['id'] ?? 1;
if (!in_array((int)$id, [1,2])) {
    die("ID inválido. Usa ?id=1 (admin) o ?id=2 (usuario).");
}

$stmt = $pdo->prepare("SELECT id_Usuario, nombre, email, rol FROM usuario WHERE id_Usuario = :id");
$stmt->execute(['id' => (int)$id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    die("Usuario no encontrado.");
}

// Creamos la sesión tal como lo hace el login real
$_SESSION['Usuario_id'] = $usuario['id_Usuario'];
$_SESSION['nombre']     = $usuario['nombre'];
$_SESSION['rol']        = $usuario['rol'];

// Redirigimos a la lista de salas
header('Location: salas.php');
exit;
?>