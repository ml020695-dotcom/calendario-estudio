<?php

require __DIR__ . '/db.php';

header('Access-control-Allow-Origin: *');
header('Access-control-Allow-Methods: POST, OPTIONS');
header('Access-control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);

$titulo = trim($datos['titulo'] ?? '');
$fecha = $datos['fecha'] ?? '';
$descripcion = trim($datos['descripcion'] ?? '');

$asignaturaId = $datos['asignatura_id'] ?? null;
if ($asignaturaId == '' || $asignaturaId == 0) {
    $asignaturaId == null;
}

if ($titulo === '' || $fecha === '') {
    http_response_code(400);
    echo json_encode(['error' => 'El titulo y la fecha son obligatorios']);
    exit;
}

$pdo = conectar();

$consulta = $pdo->prepare(
    'INSERT INTO tareas (titulo, descripcion,fecha, asignaturas_id) VALUES (?, ?, ?, ?)'
);

$consulta->execute([$titulo, $descripcion, $fecha, $asignaturaId]);

echo json_encode(['id' => $pdo->lastInsertId()]);
