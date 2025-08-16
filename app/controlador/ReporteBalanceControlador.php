<?php
require_once __DIR__ . '/../modelo/Venta.php';
require_once __DIR__ . '/../vista/partials/seguridad.php';

class ReporteBalanceControlador
{
    private $db;

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }

    public function balanceDiario($db)
    {
        verificarSesion();
        
        $datos = [];
        $fecha = date('Y-m-d'); // Por defecto, hoy
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $fecha = $_POST['fecha'] ?? date('Y-m-d');
                
                // Balance diario por método de pago
                $stmt = $this->db->prepare("
                    SELECT 
                        DATE(v.fecha) as fecha,
                        v.metodo_pago,
                        COUNT(*) as total_ventas,
                        SUM(v.total) as total_monto
                    FROM ventas v 
                    WHERE DATE(v.fecha) = ?
                    GROUP BY DATE(v.fecha), v.metodo_pago
                    ORDER BY v.metodo_pago
                ");
                $stmt->execute([$fecha]);
                $ventas_por_pago = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // Totales generales del día
                $stmt = $this->db->prepare("
                    SELECT 
                        COUNT(*) as total_ventas,
                        SUM(total) as total_ingresos,
                        SUM(CASE WHEN metodo_pago = 'efectivo' THEN total ELSE 0 END) as total_efectivo,
                        SUM(CASE WHEN metodo_pago = 'tarjeta' THEN total ELSE 0 END) as total_tarjeta,
                        SUM(CASE WHEN metodo_pago = 'transferencia' THEN total ELSE 0 END) as total_transferencia
                    FROM ventas 
                    WHERE DATE(fecha) = ?
                ");
                $stmt->execute([$fecha]);
                $totales = $stmt->fetch(PDO::FETCH_ASSOC);

                $datos = [
                    'ventas_por_pago' => $ventas_por_pago,
                    'totales' => $totales,
                    'fecha' => $fecha
                ];

            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        require __DIR__ . '/../vista/reportes/balance_diario.php';
    }
}