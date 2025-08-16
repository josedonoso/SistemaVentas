<?php
require_once __DIR__ . '/../modelo/Producto.php';
require_once __DIR__ . '/../modelo/Marca.php'; // Added missing import for Marca

class ProductoControlador{
    private $db;

    public function __construct($pdo) {
        //session_start();
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?controlador=usuario&accion=loginForm');
            exit;
        }
        // Obtener la acción actual
        $accion = $_GET['accion'] ?? '';
        // Solo admin puede acceder a la gestión de productos (id_cargo = 2)
        // Excepto para el método 'listarProductosJson' que es usado por las ventas
        if ($accion !== 'listarProductosJson' && (!isset($_SESSION['id_cargo']) || $_SESSION['id_cargo'] != 2)) {
            // Redirige si no es admin
            header('Location: index.php?controlador=venta&accion=index');
            exit;
        }
        $this->db = $pdo;
    }
    public function index()
    {
        $producto = new Producto($this->db);
        $productos = $producto->obtenerTodosConMarcas();
        
        // Obtener marcas para el formulario
        $marca = new Marca($this->db);
        $marcas = $marca->obtenerTodos();
        
        // Calcular estadísticas
        $stock_total = array_sum(array_column($productos, 'stock'));
        $productos_bajo_stock = count(array_filter($productos, function($producto) {
            return $producto['stock'] <= 10;
        }));
        
        require __DIR__ . '/../vista/productos/index.php';
    }

    public function crearForm()
    {
        // Obtener marcas para el formulario
        $marca = new Marca($this->db);
        $marcas = $marca->obtenerTodos();
        
        require __DIR__ . '/../vista/productos/crear.php';
    }

    public function listarProductosJson()
    {
        header('Content-Type: application/json');
        try {
            $pdo = Conexion::getConexion();
            $stmt = $pdo->query('SELECT id, nombre FROM productos ORDER BY nombre');
            $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(['success' => true, 'productos' => $productos]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'mensaje' => $e->getMessage()]);
        }
    }

    public function crear()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $descripcion = $_POST['descripcion'] ?? '';
            $precio = $_POST['precio'] ?? 0;
            $stock = $_POST['stock'] ?? 0;
            $codigo_barra = $_POST['codigo_barra'] ?? '';
            $id_marca = $_POST['id_marca'] ?? 0;
            
            if (empty($nombre) || empty($precio) || empty($stock) || empty($id_marca)) {
                echo json_encode(['success' => false, 'message' => 'Todos los campos requeridos deben estar completos']);
                return;
            }
            
            $producto = new Producto($this->db);
            $resultado = $producto->crear($nombre, $descripcion, $precio, $stock, $codigo_barra, $id_marca);
            
            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Producto creado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al crear el producto. Verifique que el código de barra no esté duplicado.']);
            }
        }
    }

    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            $nombre = $_POST['nombre'] ?? '';
            $descripcion = $_POST['descripcion'] ?? '';
            $precio = $_POST['precio'] ?? 0;
            $stock = $_POST['stock'] ?? 0;
            $codigo_barra = $_POST['codigo_barra'] ?? '';
            $id_marca = $_POST['id_marca'] ?? 0;
            
            if (empty($id) || empty($nombre) || empty($precio) || empty($stock) || empty($id_marca)) {
                echo json_encode(['success' => false, 'message' => 'Todos los campos requeridos deben estar completos']);
                return;
            }
            
            $producto = new Producto($this->db);
            $resultado = $producto->actualizar($id, $nombre, $descripcion, $precio, $stock, $codigo_barra, $id_marca);
            
            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Producto actualizado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar el producto. Verifique que el código de barra no esté duplicado.']);
            }
        }
    }

    public function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            
            if (empty($id)) {
                echo json_encode(['success' => false, 'message' => 'ID de producto es requerido']);
                return;
            }
            
            $producto = new Producto($this->db);
            $resultado = $producto->eliminar($id);
            
            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Producto eliminado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se puede eliminar el producto porque está siendo usado en ventas']);
            }
        }
    }

    private function esAjax(){
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }


}