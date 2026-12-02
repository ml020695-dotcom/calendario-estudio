<?php
require __DIR__ . '/db.php';

header('access-control-Allow-Origin: *');
header('content-type: application/json; charset=utf-8');

$pdo = conectar();

$consulta = $pdo->query(
    'SELECT tareas.id, tareas.titulo, tareas.descripcion, tareas.fecha, tareas.hecha,
    tareas.asignaturas_id, asignaturas.nombre AS asignatura, asignaturas.color
    FROM tareas
    LEFT JOIN asignaturas  ON tareas.asignaturas_id = asignaturas.id
    ORDER BY tareas.fecha'
);

$tareas = $consulta->fetchAll();

echo json_encode($tareas, JSON_UNESCAPED_UNICODE);
