<?php

require __DIR__ . '/db.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methonds: PUT, OPTIONS');
header('Access-Control-Allow-Headers: Constent Type');
header('Constent-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);

$id = $datos['id'] ?? 0;
$hecha = $datos['hecha'] ?? false;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Falta el id de la tarea']);
    exit;
}

$pdo = conectar();

$consulta = $pdo->prepare('UPDATE tareas SET hecha = ? WHERE id = ?');
$consulta->execute([$hecha ? 1 : 0, $id]);

echo json_encode(['ok' => true]);
