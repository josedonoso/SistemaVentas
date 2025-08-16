<?php
require_once __DIR__ . '/../modelo/Venta.php';
require_once __DIR__ . '/../modelo/Producto.php';
require_once __DIR__ . '/../modelo/Cliente.php';
require_once __DIR__ . '/../vista/partials/seguridad.php';

class PrincipalControlador
{
    private $db;

    public function __construct($pdo)
    {
        $this->db = $pdo;
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        verificarSesion();
        
        error_log("DEBUG: Iniciando carga del dashboard");
        error_log("DEBUG: ID de usuario: " . $_SESSION['usuario_id']);
        error_log("DEBUG: Cargo: " . ($_SESSION['id_cargo'] ?? 'No definido'));
        
        $venta = new Venta($this->db);
        $producto = new Producto($this->db);
        $cliente = new Cliente($this->db);
        
        // Obtener estadísticas según el rol
        $stats = [];
        
        try {
            if (isset($_SESSION['id_cargo']) && $_SESSION['id_cargo'] == 2) {
                // Estadísticas para administradores
                $stats['ventas_mes'] = $venta->obtenerEstadisticasMes();
                $stats['ventas_hoy'] = $venta->obtenerEstadisticasHoy();
                $stats['total_productos'] = $producto->obtenerTotalProductos();
                $stats['total_clientes'] = $cliente->obtenerTotalClientes();
            } else {
                // Estadísticas para vendedores (solo sus ventas)
                $stats['mis_ventas_mes'] = $venta->obtenerEstadisticasPorUsuario($_SESSION['usuario_id']);
                $stats['mis_ventas_hoy'] = $venta->obtenerEstadisticasHoyPorUsuario($_SESSION['usuario_id']);
            }
        } catch (Exception $e) {
            error_log("Error al obtener estadísticas: " . $e->getMessage());
            $stats = [
                'ventas_mes' => ['total_ventas' => 0, 'total_monto' => 0],
                'ventas_hoy' => ['total_ventas' => 0, 'total_monto' => 0],
                'total_productos' => 0,
                'total_clientes' => 0,
                'mis_ventas_mes' => ['total_ventas' => 0, 'total_monto' => 0, 'promedio_venta' => 0],
                'mis_ventas_hoy' => ['total_ventas' => 0, 'total_monto' => 0]
            ];
        }
        
        error_log("DEBUG: Stats array: " . print_r($stats, true));

        require __DIR__ . '/../vista/principal/index.php';
    }
}
