<?php
require_once __DIR__ . '/../modelo/Venta.php';
require_once __DIR__ . '/../modelo/Producto.php';
require_once __DIR__ . '/../modelo/Cliente.php';
require_once __DIR__ . '/../vista/partials/seguridad.php';

class VentaControlador
{

    private $db;

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }
    public function index($db)
    {
        verificarSesion();
        
        $venta = new Venta($db);
        $id_usuario = $_SESSION['usuario_id'];
        
        // Obtener estadísticas
        $stats_hoy = $venta->obtenerEstadisticasHoyPorUsuario($id_usuario);
        $stats_mes = $venta->obtenerEstadisticasPorUsuario($id_usuario);
        
        // Preparar datos para la vista
        $ventas_hoy = $stats_hoy['total_ventas'] ?? 0;
        $total_hoy = $stats_hoy['total_monto'] ?? 0;
        $ventas_mes = $stats_mes['total_ventas'] ?? 0;
        $total_mes = $stats_mes['total_monto'] ?? 0;
        
        // Obtener ventas recientes
        $ventas_recientes = $venta->obtenerVentasRecientesxUsuario($id_usuario, 5);
        
        require __DIR__ . '/../vista/ventas/index.php';
    }

    public function crear($db)
    {
        verificarSesion();
        
        $producto = new Producto($db);
        $productos = $producto->obtenerTodosConMarcas();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validar datos
                if (empty($_POST['rut_cliente'])) {
                    throw new Exception("El RUT del cliente es requerido.");
                }
                
                if (empty($_POST['productos']) || !is_array($_POST['productos'])) {
                    throw new Exception("Debe agregar al menos un producto.");
                }
                
                if (empty($_POST['metodo_pago'])) {
                    throw new Exception("Debe seleccionar un método de pago.");
                }

                // Buscar cliente
                $cliente = new Cliente($db);
                $cli = $cliente->obtenerPorRut($_POST['rut_cliente']);
                if (!$cli) {
                    throw new Exception("El RUT ingresado no existe en la base de datos.");
                }

                // Preparar datos de la venta
                $datosVenta = [
                    'id_cliente' => $cli['id'],
                    'id_usuario' => $_SESSION['usuario_id'],
                    'metodo_pago' => $_POST['metodo_pago'],
                    'observaciones' => $_POST['observaciones'] ?? '',
                    'productos' => $_POST['productos'],
                    'cantidades' => $_POST['cantidades']
                ];

                // Crear la venta
                $venta = new Venta($db);
                $resultado = $venta->crearVentaCompleta($datosVenta);
                
                if ($resultado) {
                    header('Location: index.php?controlador=venta&accion=ver&id=' . $resultado);
                    exit;
                } else {
                    throw new Exception("Error al crear la venta.");
                }
                
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        require __DIR__ . '/../vista/ventas/crear_simple.php';
    }

    public function listar($db)
    {
        verificarSesion();
        
        $venta = new Venta($db);
        
        // Verificar si hay filtros de búsqueda
        $filtros = [];
        if (!empty($_GET['buscar_cliente'])) {
            $filtros['cliente'] = $_GET['buscar_cliente'];
        }
        if (!empty($_GET['fecha_desde'])) {
            $filtros['fecha_desde'] = $_GET['fecha_desde'];
        }
        if (!empty($_GET['fecha_hasta'])) {
            $filtros['fecha_hasta'] = $_GET['fecha_hasta'];
        }
        
        // Si hay filtros, usar búsqueda avanzada
        if (!empty($filtros)) {
            if (isset($_SESSION['id_cargo']) && $_SESSION['id_cargo'] == 2) {
                $ventas = $venta->buscarVentas($filtros);
            } else {
                // Para trabajadores, filtrar por usuario
                $ventas_usuario = $venta->obtenerPorUsuario($_SESSION['usuario_id']);
                // Filtrar manualmente los resultados del usuario
                $ventas = array_filter($ventas_usuario, function($venta) use ($filtros) {
                    if (!empty($filtros['cliente']) && stripos($venta['cliente'], $filtros['cliente']) === false) {
                        return false;
                    }
                    if (!empty($filtros['fecha_desde']) && $venta['fecha'] < $filtros['fecha_desde']) {
                        return false;
                    }
                    if (!empty($filtros['fecha_hasta']) && $venta['fecha'] > $filtros['fecha_hasta']) {
                        return false;
                    }
                    return true;
                });
            }
        } else {
            // Sin filtros, comportamiento normal
            if (isset($_SESSION['id_cargo']) && $_SESSION['id_cargo'] == 2) {
                $ventas = $venta->obtenerTodas();
            } else {
                $ventas = $venta->obtenerPorUsuario($_SESSION['usuario_id']);
            }
        }
        
        require __DIR__ . '/../vista/ventas/listar.php';
    }

    public function ver($db)
    {
        verificarSesion();
        
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            header('Location: ?controlador=venta&accion=listar');
            exit;
        }
        
        $id_venta = $_GET['id'];
        $venta = new Venta($db);
        
        // Obtener información de la venta
        $venta_info = $venta->obtenerPorId($id_venta);
        
        if (!$venta_info) {
            header('Location: ?controlador=venta&accion=listar');
            exit;
        }
        
        // Verificar permisos: solo el empleado que hizo la venta o administradores pueden ver
        if (isset($_SESSION['id_cargo']) && $_SESSION['id_cargo'] != 2) {
            // Si es trabajador, verificar que la venta sea suya
            // Por ahora, permitimos que cualquier trabajador vea cualquier venta
            // En un sistema real, debería haber una relación entre usuarios y empleados
            // if ($venta_info['id_empleado'] != $_SESSION['usuario_id']) {
            //     header('Location: ?controlador=venta&accion=listar');
            //     exit;
            // }
        }
        
        // Obtener detalles de la venta
        $detalles = $venta->obtenerDetallesPorVenta($id_venta);
        
        require __DIR__ . '/../vista/ventas/ver.php';
    }


}
