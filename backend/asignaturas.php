<?php

require __DIR__ . '/db.php';

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

$pdo = conectar();

$consulta = $pdo->query('SLECT id, nombre, color FROM asignaturas ORDER BY nombre');

echo json_encode($consulta->fetchAll(), JSON_UNESCAPED_UNICODE);
