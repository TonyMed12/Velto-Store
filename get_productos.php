<?php
header('Content-Type: application/json');
require 'db.php';

$productos = [];
$result = $conn->query("SELECT * FROM productos");

while ($row = $result->fetch_assoc()) {
    $productoId = $row['id'];

    // Obtener las tallas y stock desde la tabla inventario
    $queryTallas = "
        SELECT t.valor AS talla, i.cantidad AS stock 
        FROM inventario i 
        JOIN tallas t ON i.talla_id = t.id 
        WHERE i.producto_id = $productoId
    ";
    $resTallas = $conn->query($queryTallas);

    $tallas = [];
    while ($tallaRow = $resTallas->fetch_assoc()) {
        $tallas[] = $tallaRow;
    }

    $productos[] = [
        'id' => $row['id'],
        'nombre' => $row['nombre'],
        'descripcion' => $row['descripcion'],
        'precio' => number_format($row['precio'], 2),
        'imagen' => $row['imagen'],
        'tallas' => $tallas
    ];
}

echo json_encode($productos, JSON_UNESCAPED_UNICODE);
