<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/Conexion.php'; // Ajusta la ruta según tu estructura

try {
    $pdo = Conexion::getConexion();
} catch (Exception $e) {
    echo json_encode(['valido' => false, 'mensaje' => 'Error de conexión a la base de datos']);
    exit;
}

$rut = $_POST['rut'] ?? '';

if (!$rut) {
    echo json_encode(['valido' => false, 'mensaje' => 'No se recibió el RUT']);
    exit;
}

// Validar que el RUT tenga formato correcto (opcional)
// Ejemplo simple, puedes mejorar con regex o librerías
$rut = trim($rut);
if (!preg_match('/^\d{7,8}-[\dkK]$/', $rut)) {
    echo json_encode(['valido' => false, 'mensaje' => 'Formato de RUT inválido']);
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT nombre FROM clientes WHERE rut = ?');
    $stmt->execute([$rut]);
    $cliente = $stmt->fetch();

    if ($cliente) {
        echo json_encode(['valido' => true, 'nombre' => $cliente['nombre']]);
    } else {
        echo json_encode(['valido' => false, 'mensaje' => 'RUT no encontrado']);
    }
} catch (Exception $e) {
    echo json_encode(['valido' => false, 'mensaje' => 'Error en la consulta: ' . $e->getMessage()]);
}
