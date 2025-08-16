<?php
// api/login.php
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

$stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE username = ?');
$stmt->execute([$username]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    http_response_code(401);
    echo json_encode(['success'=>false,'message'=>'Error en la autenticación']);
    exit;
}

if (password_verify($password, $row['password_hash'])) {
    // autenticación satisfactoria
    echo json_encode(['success'=>true,'message'=>'Autenticación satisfactoria', 'data'=>['user_id'=>$row['id']]]);
} else {
    http_response_code(401);
    echo json_encode(['success'=>false,'message'=>'Error en la autenticación']);
}
?>