<?php

require __DIR__ . '/db.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Constent-Type: appplication/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);

$id = $datos['id'] ?? 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Falta el id de la tarea']);
    exit;
}

$pdo = conectar();

$consulta = $pdo->prepare('DELETE FROM tareas WHERE id = ?');
$consulta->execute([$id]);

echo json_encode(['ok' => true]);
