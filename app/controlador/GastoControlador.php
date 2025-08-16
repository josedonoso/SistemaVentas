<?php
require_once __DIR__ . '/../modelo/Gasto.php';
require_once __DIR__ . '/../vista/partials/seguridad.php';

class GastoControlador
{
    private $db;

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }

    public function index($db)
    {
        verificarSesion();
        
        $gasto = new Gasto($db);
        $fecha = date('Y-m-d'); // Por defecto, hoy
        $gastos = [];
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fecha = $_POST['fecha'] ?? date('Y-m-d');
        }

        try {
            $gastos = $gasto->obtenerPorFecha($fecha);
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        require __DIR__ . '/../vista/gastos/index.php';
    }

    public function crear($db)
    {
        verificarSesion();
        
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validar datos
                if (empty($_POST['descripcion'])) {
                    throw new Exception("La descripción es requerida.");
                }
                
                if (empty($_POST['monto']) || !is_numeric($_POST['monto']) || $_POST['monto'] <= 0) {
                    throw new Exception("El monto debe ser un número válido mayor a cero.");
                }

                // Preparar datos
                $datos = [
                    'descripcion' => $_POST['descripcion'],
                    'monto' => $_POST['monto'],
                    'fecha' => $_POST['fecha'] ?? date('Y-m-d H:i:s'),
                    'categoria' => $_POST['categoria'] ?? null,
                    'metodo_pago' => $_POST['metodo_pago'] ?? 'efectivo'
                ];

                // Crear gasto
                $gasto = new Gasto($db);
                if ($gasto->crear($datos)) {
                    $success = "Gasto registrado correctamente.";
                } else {
                    throw new Exception("Error al registrar el gasto.");
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        require __DIR__ . '/../vista/gastos/crear.php';
    }

    public function editar($db)
    {
        verificarSesion();
        
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            header('Location: ?controlador=gasto&accion=index');
            exit;
        }

        $id = $_GET['id'];
        $gasto = new Gasto($db);
        $gasto_data = $gasto->obtenerPorId($id);
        
        if (!$gasto_data) {
            header('Location: ?controlador=gasto&accion=index');
            exit;
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validar datos
                if (empty($_POST['descripcion'])) {
                    throw new Exception("La descripción es requerida.");
                }
                
                if (empty($_POST['monto']) || !is_numeric($_POST['monto']) || $_POST['monto'] <= 0) {
                    throw new Exception("El monto debe ser un número válido mayor a cero.");
                }

                // Preparar datos
                $datos = [
                    'descripcion' => $_POST['descripcion'],
                    'monto' => $_POST['monto'],
                    'fecha' => $_POST['fecha'],
                    'categoria' => $_POST['categoria'] ?? null,
                    'metodo_pago' => $_POST['metodo_pago']
                ];

                // Actualizar gasto
                if ($gasto->actualizar($id, $datos)) {
                    $success = "Gasto actualizado correctamente.";
                    // Recargar los datos actualizados
                    $gasto_data = $gasto->obtenerPorId($id);
                } else {
                    throw new Exception("Error al actualizar el gasto.");
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        require __DIR__ . '/../vista/gastos/editar.php';
    }

    public function eliminar($db)
    {
        verificarSesion();
        
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            header('Location: ?controlador=gasto&accion=index');
            exit;
        }

        $id = $_GET['id'];
        $gasto = new Gasto($db);
        
        try {
            if ($gasto->eliminar($id)) {
                header('Location: ?controlador=gasto&accion=index&success=Gasto eliminado correctamente.');
                exit;
            } else {
                header('Location: ?controlador=gasto&accion=index&error=Error al eliminar el gasto.');
                exit;
            }
        } catch (Exception $e) {
            header('Location: ?controlador=gasto&accion=index&error=Error al eliminar el gasto: ' . $e->getMessage());
            exit;
        }
    }
}