<?php
require_once __DIR__ . '/../modelo/Marca.php';

class MarcaControlador
{
    private $db;

    public function __construct($db)
    {
        //session_start();

        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?controlador=usuario&accion=loginForm');
            exit;
        }

        // Solo admin puede acceder a marcas (id_cargo = 2)
        if (!isset($_SESSION['id_cargo']) || $_SESSION['id_cargo'] != 2) {
            // Redirige si no es admin
            header('Location: index.php?controlador=venta&accion=index');
            exit;
        }

        $this->db = $db;
    }

    public function index()
    {
        $marca = new Marca($this->db);
        $marcas = $marca->obtenerTodasConProductos();
        
        // Calcular estadísticas
        $total_marcas = count($marcas);
        $productos_por_marca = $total_marcas > 0 ? intval(array_sum(array_column($marcas, 'productos_count')) / $total_marcas) : 0;
        $marcas_activas = count(array_filter($marcas, function($marca) {
            return ($marca['productos_count'] ?? 0) > 0;
        }));
        
        require __DIR__ . '/../vista/marcas/index.php';
    }

    public function listar()
    {
        $marca = new Marca($this->db);
        $marcas = $marca->obtenerTodos();
        require __DIR__ . '/../vista/marcas/listar.php';
    }

    public function crear()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            
            if (empty(trim($nombre))) {
                echo json_encode(['success' => false, 'message' => 'El nombre de la marca es requerido']);
                return;
            }
            
            $marca = new Marca($this->db);
            $resultado = $marca->crear($nombre);
            
            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Marca creada exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al crear la marca']);
            }
        }
    }

    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            $nombre = $_POST['nombre'] ?? '';
            
            if (empty($id) || empty(trim($nombre))) {
                echo json_encode(['success' => false, 'message' => 'ID y nombre son requeridos']);
                return;
            }
            
            $marca = new Marca($this->db);
            $resultado = $marca->actualizar($id, $nombre);
            
            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Marca actualizada exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar la marca']);
            }
        }
    }

    public function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            
            if (empty($id)) {
                echo json_encode(['success' => false, 'message' => 'ID de marca es requerido']);
                return;
            }
            
            $marca = new Marca($this->db);
            
            // Verificar si la marca tiene productos asociados
            $productos_count = $marca->contarProductos($id);
            if ($productos_count > 0) {
                echo json_encode(['success' => false, 'message' => 'No se puede eliminar la marca porque tiene ' . $productos_count . ' productos asociados']);
                return;
            }
            
            $resultado = $marca->eliminar($id);
            
            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Marca eliminada exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al eliminar la marca']);
            }
        }
    }

    public function listarAjax($db)
    {
        $marcaModel = new Marca($db);
        $marcas = $marcaModel->obtenerTodos();
        require __DIR__ . '/../vista/marcas/modal_listar_parcial.php';
    }

    public function crearAjax($db)
    {
        $nombre = $_POST['nombre'] ?? '';
        if (empty(trim($nombre))) {
            echo json_encode(['success' => false, 'message' => 'Nombre requerido']);
            return;
        }
        $marcaModel = new Marca($db);
        $resultado = $marcaModel->crear($nombre);
        if ($resultado) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al guardar marca']);
        }
    }

    public function modalGestionar()
    {
        include __DIR__ . '/../vista/marcas/modal_gestionar_marca.php';
    }

    public function modalListar($db)
    {
        $marcaModel = new Marca($db);
        $marcas = $marcaModel->obtenerTodos();
        require __DIR__ . '/../vista/marcas/modal_listar_parcial.php';
    }
}



