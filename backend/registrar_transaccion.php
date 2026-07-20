<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Método no permitido."]);
    exit;
}

$descripcion = trim($_POST['descripcion'] ?? '');
$monto       = (float) str_replace(',', '.', $_POST['monto'] ?? '0');

if ($descripcion === '' || $monto <= 0) {
    echo json_encode(["success" => false, "message" => "Por favor completar todos los campos correctamente."]);
    exit;
}

if (!isset($_SESSION['transacciones'])) {
    $_SESSION['transacciones'] = [];
}

$nextId = 1;
foreach ($_SESSION['transacciones'] as $t) {
    if ((int)$t['id'] >= $nextId) {
        $nextId = (int)$t['id'] + 1;
    }
}

$nueva = [
    "id"          => $nextId,
    "descripcion" => htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8'),
    "monto"       => $monto,
];
array_push($_SESSION['transacciones'], $nueva);

echo json_encode([
    "success"     => true,
    "message"     => "Transacción registrada.",
    "transaccion" => $nueva,
]);
