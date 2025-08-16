<?php
require_once __DIR__ . '/../modelo/Venta.php';
require_once __DIR__ . '/../modelo/Gasto.php';
require_once __DIR__ . '/../vista/partials/seguridad.php';

class ReporteMensualControlador
{
    private $db;

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }

    public function balanceMensual($db)
    {
        verificarSesion();
        
        $datos = [];
        $mes = date('Y-m'); // Por defecto, mes actual
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $mes = $_POST['mes'] ?? date('Y-m');
                
                // Balance mensual por método de pago (ventas)
                $stmt = $this->db->prepare("
                    SELECT 
                        DATE_FORMAT(v.fecha, '%Y-%m') as mes,
                        v.metodo_pago,
                        COUNT(*) as total_ventas,
                        SUM(v.total) as total_monto,
                        'ingreso' as tipo
                    FROM ventas v 
                    WHERE DATE_FORMAT(v.fecha, '%Y-%m') = ?
                    GROUP BY DATE_FORMAT(v.fecha, '%Y-%m'), v.metodo_pago
                    ORDER BY v.metodo_pago
                ");
                $stmt->execute([$mes]);
                $ventas_por_pago = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // Balance mensual por método de pago (gastos)
                $stmt = $this->db->prepare("
                    SELECT 
                        DATE_FORMAT(g.fecha, '%Y-%m') as mes,
                        g.metodo_pago,
                        COUNT(*) as total_gastos,
                        SUM(g.monto) as total_monto,
                        'egreso' as tipo
                    FROM gastos g 
                    WHERE DATE_FORMAT(g.fecha, '%Y-%m') = ?
                    GROUP BY DATE_FORMAT(g.fecha, '%Y-%m'), g.metodo_pago
                    ORDER BY g.metodo_pago
                ");
                $stmt->execute([$mes]);
                $gastos_por_pago = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // Combinar ventas y gastos
                $movimientos_por_pago = array_merge($ventas_por_pago, $gastos_por_pago);

                // Totales generales del mes (ventas)
                $stmt = $this->db->prepare("
                    SELECT 
                        COUNT(*) as total_ventas,
                        SUM(total) as total_ingresos,
                        SUM(CASE WHEN metodo_pago = 'efectivo' THEN total ELSE 0 END) as total_efectivo_ingresos,
                        SUM(CASE WHEN metodo_pago = 'tarjeta' THEN total ELSE 0 END) as total_tarjeta_ingresos,
                        SUM(CASE WHEN metodo_pago = 'transferencia' THEN total ELSE 0 END) as total_transferencia_ingresos
                    FROM ventas 
                    WHERE DATE_FORMAT(fecha, '%Y-%m') = ?
                ");
                $stmt->execute([$mes]);
                $totales_ventas = $stmt->fetch(PDO::FETCH_ASSOC);

                // Totales generales del mes (gastos)
                $stmt = $this->db->prepare("
                    SELECT 
                        COUNT(*) as total_gastos,
                        SUM(monto) as total_egresos,
                        SUM(CASE WHEN metodo_pago = 'efectivo' THEN monto ELSE 0 END) as total_efectivo_egresos,
                        SUM(CASE WHEN metodo_pago = 'tarjeta' THEN monto ELSE 0 END) as total_tarjeta_egresos,
                        SUM(CASE WHEN metodo_pago = 'transferencia' THEN monto ELSE 0 END) as total_transferencia_egresos
                    FROM gastos 
                    WHERE DATE_FORMAT(fecha, '%Y-%m') = ?
                ");
                $stmt->execute([$mes]);
                $totales_gastos = $stmt->fetch(PDO::FETCH_ASSOC);

                // Calcular totales netos
                $totales = [
                    'total_ventas' => $totales_ventas['total_ventas'] ?? 0,
                    'total_gastos' => $totales_gastos['total_gastos'] ?? 0,
                    'total_ingresos' => $totales_ventas['total_ingresos'] ?? 0,
                    'total_egresos' => $totales_gastos['total_egresos'] ?? 0,
                    'total_efectivo_ingresos' => $totales_ventas['total_efectivo_ingresos'] ?? 0,
                    'total_efectivo_egresos' => $totales_gastos['total_efectivo_egresos'] ?? 0,
                    'total_tarjeta_ingresos' => $totales_ventas['total_tarjeta_ingresos'] ?? 0,
                    'total_tarjeta_egresos' => $totales_gastos['total_tarjeta_egresos'] ?? 0,
                    'total_transferencia_ingresos' => $totales_ventas['total_transferencia_ingresos'] ?? 0,
                    'total_transferencia_egresos' => $totales_gastos['total_transferencia_egresos'] ?? 0,
                    'total_efectivo_neto' => ($totales_ventas['total_efectivo_ingresos'] ?? 0) - ($totales_gastos['total_efectivo_egresos'] ?? 0),
                    'total_tarjeta_neto' => ($totales_ventas['total_tarjeta_ingresos'] ?? 0) - ($totales_gastos['total_tarjeta_egresos'] ?? 0),
                    'total_transferencia_neto' => ($totales_ventas['total_transferencia_ingresos'] ?? 0) - ($totales_gastos['total_transferencia_egresos'] ?? 0),
                    'total_neto' => ($totales_ventas['total_ingresos'] ?? 0) - ($totales_gastos['total_egresos'] ?? 0)
                ];

                $datos = [
                    'movimientos_por_pago' => $movimientos_por_pago,
                    'totales' => $totales,
                    'mes' => $mes
                ];

            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        require __DIR__ . '/../vista/reportes/balance_mensual.php';
    }
}