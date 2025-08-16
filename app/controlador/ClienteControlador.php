<?php


require_once __DIR__ . '/../modelo/Cliente.php';

class ClienteControlador
{
    private $db;

    public function __construct($pdo) {
        //session_start();

        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?controlador=usuario&accion=loginForm');
            exit;
        }

        // Obtener la acción actual
        $accion = $_GET['accion'] ?? '';
        
        // Solo admin puede acceder a la gestión de clientes (id_cargo = 2)
        // Excepto para el método 'buscar' que es usado por las ventas
        if ($accion !== 'buscar' && (!isset($_SESSION['id_cargo']) || $_SESSION['id_cargo'] != 2)) {
            // Redirige si no es admin
            header('Location: index.php?controlador=venta&accion=index');
            exit;
        }

        $this->db = $pdo;
    }

    public function index()
    {
        $cliente = new Cliente($this->db);
        $clientes = $cliente->obtenerTodos();
        
        // Calcular estadísticas
        $total_clientes = count($clientes);
        $clientes_activos = count(array_filter($clientes, function($cliente) {
            return $cliente['activo'] ?? true;
        }));
        
        require __DIR__ . '/../vista/clientes/index.php';
    }

    public function indice($db)
    {
        $this->index();
    }

    public function listar($db)
    {
        // Alias para mantener consistencia con el sidebar
        $this->index();
    }

    public function crearForm()
    {
        require __DIR__ . '/../vista/clientes/crear.php';
    }

    public function crear()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rut = $_POST['rut'] ?? '';
            $nombre = $_POST['nombre'] ?? '';
            $apellido = $_POST['apellido'] ?? '';
            $email = $_POST['email'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $direccion = $_POST['direccion'] ?? '';
            
            if (empty($rut) || empty($nombre) || empty($apellido)) {
                echo json_encode(['success' => false, 'message' => 'RUT, nombre y apellido son requeridos']);
                return;
            }
            
            $cliente = new Cliente($this->db);
            $resultado = $cliente->crear($rut, $nombre, $apellido, $email, $telefono, $direccion);
            
            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Cliente creado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al crear el cliente. Verifique que el RUT no esté duplicado.']);
            }
        }
    }

    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            $rut = $_POST['rut'] ?? '';
            $nombre = $_POST['nombre'] ?? '';
            $apellido = $_POST['apellido'] ?? '';
            $email = $_POST['email'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $direccion = $_POST['direccion'] ?? '';
            
            if (empty($id) || empty($rut) || empty($nombre) || empty($apellido)) {
                echo json_encode(['success' => false, 'message' => 'Todos los campos requeridos deben estar completos']);
                return;
            }
            
            $cliente = new Cliente($this->db);
            $resultado = $cliente->actualizar($id, $rut, $nombre, $apellido, $email, $telefono, $direccion);
            
            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Cliente actualizado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar el cliente. Verifique que el RUT no esté duplicado.']);
            }
        }
    }

    public function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            
            if (empty($id)) {
                echo json_encode(['success' => false, 'message' => 'ID de cliente es requerido']);
                return;
            }
            
            $cliente = new Cliente($this->db);
            $resultado = $cliente->eliminar($id);
            
            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Cliente eliminado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se puede eliminar el cliente porque está siendo usado en ventas']);
            }
        }
    }

    public function editar($db)
    {
        $cliente = new Cliente($db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cliente->actualizar(
                $_POST['id'], 
                $_POST['rut'],
                $_POST['nombre'],
                $_POST['apellido'],
                $_POST['email'],
                $_POST['telefono'],
                $_POST['direccion']
            );
            header('Location: ?controlador=cliente&accion=indice');
            exit;
        }
        $cli = $cliente->obtenerPorId($_GET['id']);
        require __DIR__ . '/../vista/clientes/editar.php';
    }

   
    public function buscar($db)
    {
        header('Content-Type: application/json');
        
        if (!isset($_GET['rut'])) {
            echo json_encode(['success' => false, 'message' => 'RUT no proporcionado']);
            return;
        }

        $cliente = new Cliente($db);
        $resultado = $cliente->obtenerPorRut($_GET['rut']);
        
        if ($resultado) {
            // Asegurar que tenemos todos los campos necesarios
            $clienteData = [
                'id' => $resultado['id'],
                'rut' => $resultado['rut'],
                'nombre' => $resultado['nombre'] ?? '',
                'apellido' => $resultado['apellido'] ?? '',
                'email' => $resultado['email'] ?? '',
                'telefono' => $resultado['telefono'] ?? '',
                'direccion' => $resultado['direccion'] ?? '',
                'nombre_completo' => trim(($resultado['nombre'] ?? '') . ' ' . ($resultado['apellido'] ?? ''))
            ];
            
            echo json_encode([
                'success' => true, 
                'cliente' => $clienteData
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'message' => 'Cliente no encontrado'
            ]);
        }
    }
}