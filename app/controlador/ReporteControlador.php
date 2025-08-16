<?php
require_once __DIR__ . '/../modelo/Venta.php';
require_once __DIR__ . '/../modelo/Producto.php';
require_once __DIR__ . '/../modelo/Cliente.php';
require_once __DIR__ . '/../modelo/Usuario.php';
require_once __DIR__ . '/../vista/partials/seguridad.php';

class ReporteControlador
{
    private $db;

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }

    public function index($db)
    {
        verificarSesion();
        require __DIR__ . '/../vista/reportes/index.php';
    }

    public function ventasPorPeriodo($db)
    {
        verificarSesion();
        
        $datos = [];
        $fecha_desde = '';
        $fecha_hasta = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $fecha_desde = $_POST['fecha_desde'] ?? '';
                $fecha_hasta = $_POST['fecha_hasta'] ?? '';

                if (empty($fecha_desde) || empty($fecha_hasta)) {
                    throw new Exception("Debe seleccionar ambas fechas.");
                }

                if ($fecha_desde > $fecha_hasta) {
                    throw new Exception("La fecha desde no puede ser mayor a la fecha hasta.");
                }

                $stmt = $this->db->prepare("
                    SELECT 
                        DATE(v.fecha) as fecha,
                        COUNT(*) as total_ventas,
                        SUM(v.total) as total_monto,
                        AVG(v.total) as promedio_venta
                    FROM ventas v 
                    WHERE DATE(v.fecha) BETWEEN ? AND ?
                    GROUP BY DATE(v.fecha)
                    ORDER BY fecha DESC
                ");
                $stmt->execute([$fecha_desde, $fecha_hasta]);
                $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        require __DIR__ . '/../vista/reportes/ventas_por_periodo.php';
    }

    public function ventasPorVendedor($db)
    {
        verificarSesion();
        
        $datos = [];
        $fecha_desde = '';
        $fecha_hasta = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $fecha_desde = $_POST['fecha_desde'] ?? '';
                $fecha_hasta = $_POST['fecha_hasta'] ?? '';

                if (empty($fecha_desde) || empty($fecha_hasta)) {
                    throw new Exception("Debe seleccionar ambas fechas.");
                }

                $stmt = $this->db->prepare("
                    SELECT 
                        CONCAT(u.nombre, ' ', u.apellido) as vendedor,
                        COUNT(*) as total_ventas,
                        SUM(v.total) as total_monto,
                        AVG(v.total) as promedio_venta
                    FROM ventas v 
                    JOIN usuarios u ON v.id_usuario = u.id
                    WHERE DATE(v.fecha) BETWEEN ? AND ?
                    GROUP BY v.id_usuario, u.nombre, u.apellido
                    ORDER BY total_monto DESC
                ");
                $stmt->execute([$fecha_desde, $fecha_hasta]);
                $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        require __DIR__ . '/../vista/reportes/ventas_por_vendedor.php';
    }

    public function productosMasVendidos($db)
    {
        verificarSesion();
        
        $datos = [];
        $fecha_desde = '';
        $fecha_hasta = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $fecha_desde = $_POST['fecha_desde'] ?? '';
                $fecha_hasta = $_POST['fecha_hasta'] ?? '';

                if (empty($fecha_desde) || empty($fecha_hasta)) {
                    throw new Exception("Debe seleccionar ambas fechas.");
                }

                $stmt = $this->db->prepare("
                    SELECT 
                        p.nombre as producto,
                        m.nombre as marca,
                        SUM(dv.cantidad) as cantidad_vendida,
                        SUM(dv.cantidad * dv.precio) as total_ingresos,
                        COUNT(DISTINCT v.id) as num_ventas
                    FROM detalles_ventas dv
                    JOIN productos p ON dv.id_producto = p.id
                    LEFT JOIN marcas m ON p.id_marca = m.id
                    JOIN ventas v ON dv.id_venta = v.id
                    WHERE DATE(v.fecha) BETWEEN ? AND ?
                    GROUP BY p.id, p.nombre, m.nombre
                    ORDER BY cantidad_vendida DESC
                    LIMIT 20
                ");
                $stmt->execute([$fecha_desde, $fecha_hasta]);
                $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        require __DIR__ . '/../vista/reportes/productos_mas_vendidos.php';
    }

    public function stockBajo($db)
    {
        verificarSesion();
        
        $limite_stock = 10; // Stock mínimo por defecto
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $limite_stock = (int)($_POST['limite_stock'] ?? 10);
        }

        $stmt = $this->db->prepare("
            SELECT 
                p.nombre as producto,
                m.nombre as marca,
                p.stock,
                p.precio,
                p.codigo_barra
            FROM productos p
            LEFT JOIN marcas m ON p.id_marca = m.id
            WHERE p.stock <= ?
            ORDER BY p.stock ASC
        ");
        $stmt->execute([$limite_stock]);
        $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../vista/reportes/stock_bajo.php';
    }

    public function clientesFrecuentes($db)
    {
        verificarSesion();
        
        $datos = [];
        $fecha_desde = '';
        $fecha_hasta = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $fecha_desde = $_POST['fecha_desde'] ?? '';
                $fecha_hasta = $_POST['fecha_hasta'] ?? '';

                if (empty($fecha_desde) || empty($fecha_hasta)) {
                    throw new Exception("Debe seleccionar ambas fechas.");
                }

                $stmt = $this->db->prepare("
                    SELECT 
                        c.nombre as cliente,
                        c.rut,
                        c.email,
                        c.telefono,
                        COUNT(*) as total_compras,
                        SUM(v.total) as total_gastado,
                        AVG(v.total) as promedio_compra,
                        MAX(v.fecha) as ultima_compra
                    FROM ventas v
                    JOIN clientes c ON v.id_cliente = c.id
                    WHERE DATE(v.fecha) BETWEEN ? AND ?
                    GROUP BY c.id, c.nombre, c.rut, c.email, c.telefono
                    ORDER BY total_compras DESC, total_gastado DESC
                    LIMIT 20
                ");
                $stmt->execute([$fecha_desde, $fecha_hasta]);
                $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        require __DIR__ . '/../vista/reportes/clientes_frecuentes.php';
    }

    public function resumenFinanciero($db)
    {
        verificarSesion();
        
        $datos = [];
        $fecha_desde = '';
        $fecha_hasta = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $fecha_desde = $_POST['fecha_desde'] ?? '';
                $fecha_hasta = $_POST['fecha_hasta'] ?? '';

                if (empty($fecha_desde) || empty($fecha_hasta)) {
                    throw new Exception("Debe seleccionar ambas fechas.");
                }

                // Resumen general
                $stmt = $this->db->prepare("
                    SELECT 
                        COUNT(*) as total_ventas,
                        SUM(total) as total_ingresos,
                        AVG(total) as promedio_venta,
                        MIN(total) as venta_minima,
                        MAX(total) as venta_maxima
                    FROM ventas 
                    WHERE DATE(fecha) BETWEEN ? AND ?
                ");
                $stmt->execute([$fecha_desde, $fecha_hasta]);
                $resumen = $stmt->fetch(PDO::FETCH_ASSOC);

                // Ventas por día
                $stmt = $this->db->prepare("
                    SELECT 
                        DATE(fecha) as fecha,
                        COUNT(*) as ventas_dia,
                        SUM(total) as ingresos_dia
                    FROM ventas 
                    WHERE DATE(fecha) BETWEEN ? AND ?
                    GROUP BY DATE(fecha)
                    ORDER BY fecha DESC
                ");
                $stmt->execute([$fecha_desde, $fecha_hasta]);
                $por_dia = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $datos = [
                    'resumen' => $resumen,
                    'por_dia' => $por_dia
                ];

            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        require __DIR__ . '/../vista/reportes/resumen_financiero.php';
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
                
                // Balance diario por método de pago (ventas)
                $stmt = $this->db->prepare("
                    SELECT
                        DATE(v.fecha) as fecha,
                        v.metodo_pago,
                        COUNT(*) as total_ventas,
                        SUM(v.total) as total_monto,
                        'ingreso' as tipo
                    FROM ventas v
                    WHERE DATE(v.fecha) = ?
                    GROUP BY DATE(v.fecha), v.metodo_pago
                    ORDER BY v.metodo_pago
                ");
                $stmt->execute([$fecha]);
                $ventas_por_pago = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // Balance diario por método de pago (gastos)
                $stmt = $this->db->prepare("
                    SELECT
                        DATE(g.fecha) as fecha,
                        g.metodo_pago,
                        COUNT(*) as total_gastos,
                        SUM(g.monto) as total_monto,
                        'egreso' as tipo
                    FROM gastos g
                    WHERE DATE(g.fecha) = ?
                    GROUP BY DATE(g.fecha), g.metodo_pago
                    ORDER BY g.metodo_pago
                ");
                $stmt->execute([$fecha]);
                $gastos_por_pago = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // Combinar ventas y gastos
                $movimientos_por_pago = array_merge($ventas_por_pago, $gastos_por_pago);

                // Totales generales del día (ventas)
                $stmt = $this->db->prepare("
                    SELECT
                        COUNT(*) as total_ventas,
                        SUM(total) as total_ingresos,
                        SUM(CASE WHEN metodo_pago = 'efectivo' THEN total ELSE 0 END) as total_efectivo_ingresos,
                        SUM(CASE WHEN metodo_pago = 'tarjeta' THEN total ELSE 0 END) as total_tarjeta_ingresos,
                        SUM(CASE WHEN metodo_pago = 'transferencia' THEN total ELSE 0 END) as total_transferencia_ingresos
                    FROM ventas
                    WHERE DATE(fecha) = ?
                ");
                $stmt->execute([$fecha]);
                $totales_ventas = $stmt->fetch(PDO::FETCH_ASSOC);

                // Totales generales del día (gastos)
                $stmt = $this->db->prepare("
                    SELECT
                        COUNT(*) as total_gastos,
                        SUM(monto) as total_egresos,
                        SUM(CASE WHEN metodo_pago = 'efectivo' THEN monto ELSE 0 END) as total_efectivo_egresos,
                        SUM(CASE WHEN metodo_pago = 'tarjeta' THEN monto ELSE 0 END) as total_tarjeta_egresos,
                        SUM(CASE WHEN metodo_pago = 'transferencia' THEN monto ELSE 0 END) as total_transferencia_egresos
                    FROM gastos
                    WHERE DATE(fecha) = ?
                ");
                $stmt->execute([$fecha]);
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
                    'fecha' => $fecha
                ];

            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        require __DIR__ . '/../vista/reportes/balance_diario.php';
    }

    public function balanceMensual($db)
    {
        // Incluir el controlador mensual
        require_once __DIR__ . '/ReporteMensualControlador.php';
        $reporteMensualControlador = new ReporteMensualControlador($db);
        $reporteMensualControlador->balanceMensual($db);
    }
}
