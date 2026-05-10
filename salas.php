<?php
session_start();
require_once 'config.php';

// Obligamos a que esté logueado (cualquier rol puede ver)
if (!isset($_SESSION['Usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Obtener todas las salas
$stmt = $pdo->query("SELECT * FROM Sala ORDER BY id_Sala ASC");
$salas = $stmt->fetchAll();

$esAdmin = ($_SESSION['rol'] === 'admin');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de salas</title>
    <link href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.min.css" rel="stylesheet">
</head>
<body>
    <h1>Salas registradas</h1>
    <p>Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?> (<?= $_SESSION['rol'] ?>). <a href="logout.php">Cerrar sesión</a></p>

    <?php if ($esAdmin): ?>
        <p><a href="crear_sala.php">+ Crear nueva sala</a></p>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Ubicación</th>
                <th>Capacidad</th>
                <?php if ($esAdmin): ?>
                    <th>Acciones</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
        <?php if (count($salas) > 0): ?>
            <?php foreach ($salas as $sala): ?>
                <tr>
                    <td><?= $sala['id'] ?></td>
                    <td><?= htmlspecialchars($sala['nombre']) ?></td>
                    <td><?= htmlspecialchars($sala['ubicacion']) ?></td>
                    <td><?= $sala['capacidad'] ?></td>
                    <?php if ($esAdmin): ?>
                        <td>
                            <a href="editar_sala.php?id=<?= $sala['id'] ?>">Editar</a>
                            <a href="eliminar_sala.php?id=<?= $sala['id'] ?>" onclick="return confirm('¿Eliminar esta sala?');">Eliminar</a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="<?= $esAdmin ? 5 : 4 ?>">No hay salas registradas.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>