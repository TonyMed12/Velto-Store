file_put_contents("debug_llega.txt", "Sí llega\n", FILE_APPEND);
$entrada = file_get_contents("php://input");
file_put_contents("debug_entrada.json", $entrada); // Guarda la entrada bruta

<?php
header("Access-Control-Allow-Origin: http://localhost:8080");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Debug: Guardar la entrada recibida
file_put_contents('debug_pedidos.log', date('Y-m-d H:i:s') . "\n" . file_get_contents('php://input') . "\n\n", FILE_APPEND);

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
    exit;
}

// Simular éxito (para pruebas iniciales)
echo json_encode([
    'success' => true,
    'message' => 'Pedido recibido',
    'order_id' => $data['pago_id'] ?? null
]);
file_put_contents("debug_llega.txt", "Sí llega\n", FILE_APPEND);
$entrada = file_get_contents("php://input");
file_put_contents("debug_entrada.json", $entrada); // Guarda la entrada bruta


header('Content-Type: application/json');
require_once 'db.php';

// Recibir datos del body
$entrada = file_get_contents("php://input");
file_put_contents("debug_pedido.json", $entrada); // Para depurar

$data = json_decode($entrada, true);

if (!$data || !isset($data['usuario']) || !isset($data['carrito']) || !isset($data['total'])) {
    echo json_encode(['success' => false, 'error' => 'JSON incompleto']);
    exit();
}

// Datos del usuario
$usuario = $data['usuario'];
$carrito = $data['carrito'];
$total = floatval($data['total']);
$pago_id = isset($data['pago_id']) ? $data['pago_id'] : '';

// Sanitización
$nombre = $conexion->real_escape_string($usuario['nombre']);
$correo = $conexion->real_escape_string($usuario['correo']);
$correo_paypal = $conexion->real_escape_string($usuario['correo_paypal']);
$direccion = $conexion->real_escape_string($usuario['direccion']);
$referencias = $conexion->real_escape_string($usuario['referencias']);
$metodo_pago = $conexion->real_escape_string($usuario['metodo_pago']);
$pago_id = $conexion->real_escape_string($pago_id);

// Insertar pedido
$query = "INSERT INTO pedidos (nombre, correo, correo_paypal, direccion, referencias, metodo_pago, pago_id, total)
          VALUES ('$nombre', '$correo', '$correo_paypal', '$direccion', '$referencias', '$metodo_pago', '$pago_id', $total)";
$insertado = $conexion->query($query);

if (!$insertado) {
    echo json_encode(['success' => false, 'error' => 'No se pudo guardar el pedido']);
    exit();
}

$pedido_id = $conexion->insert_id;

// Insertar productos
foreach ($carrito as $item) {
    $producto_id = intval($item['id']);
    $producto = $conexion->real_escape_string($item['nombre']);
    $talla = $conexion->real_escape_string($item['talla']);
    $cantidad = intval($item['cantidad']);
    $precio = floatval($item['precio']);

    $conexion->query("INSERT INTO pedido_detalles (pedido_id, producto_id, producto, talla, cantidad, precio)
                      VALUES ($pedido_id, $producto_id, '$producto', '$talla', $cantidad, $precio)");
}

echo json_encode(['success' => true]);
