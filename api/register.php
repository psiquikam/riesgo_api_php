<?php
// api/register.php
header('Content-Type: application/json; charset=utf-8');
$config = require __DIR__ . '/config.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['username']) || !isset($input['password'])) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Faltan parámetros (username, password)']);
    exit;
}

$username = trim($input['username']);
$password = $input['password'];

if (strlen($username) < 3 || strlen($password) < 4) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'username o password demasiado cortos']);
    exit;
}

$dsn = "mysql:host={$config['host']};dbname={$config['db']};charset={$config['charset']}";
try {
    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Error de conexión a la base de datos']);
    exit;
}

// verificar si usuario existe
$stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
$stmt->execute([$username]);
if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(['success'=>false,'message'=>'El usuario ya existe']);
    exit;
}

// insertar usuario
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
try {
    $stmt->execute([$username, $hash]);
    echo json_encode(['success'=>true,'message'=>'Registro exitoso']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Error al crear usuario']);
}
?>