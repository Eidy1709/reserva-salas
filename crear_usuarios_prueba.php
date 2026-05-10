<?php
require_once 'config.php';

$usuarios = [
    [
        'id_Usuario'   => 1,
        'nombre'     => 'Admin Test',
        'email'      => 'admin@test.com',
        'contraseña' => 'Admin1234',
        'rol'        => 'admin'
    ],
    [ 
        'id_Usuario'   => 2,
        'nombre'     => 'Usuario Test',
        'email'      => 'usuario@test.com',
        'contraseña' => 'Usuario1234',
        'rol'        => 'usuario'
    ]
];

// Contar cuántos placeholders hay en el SQL
$sql = "INSERT INTO Usuario (id_Usuario, nombre, email, contraseña, rol) 
        VALUES (:id_Usuario, :nombre, :email, :hash, :rol)";

echo "SQL: " . $sql . "<br><br>";

$stmt = $pdo->prepare($sql);

foreach ($usuarios as $index => $user) {
    $hash = password_hash($user['contraseña'], PASSWORD_BCRYPT);
    
    // Crear el array con EXACTAMENTE 5 elementos
    $params = [
        'id_Usuario' => $user['id_Usuario'],
        'nombre' => $user['nombre'],
        'email'  => $user['email'],
        'hash'   => $hash,
        'rol'    => $user['rol']
    ];
    
    // Verificar que el array tiene 4 elementos
    echo "Usuario " . ($index+1) . " - Parámetros: " . count($params) . "<br>";
    print_r($params);
    echo "<br><br>";
    
    $stmt->execute($params);
    
    echo "Usuario '{$user['nombre']}' creado correctamente.<br>";
}
?>