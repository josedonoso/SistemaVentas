<?php
require_once __DIR__ . '/../modelo/Usuario.php';
class UsuarioControlador
{
    private $db;
    private $usuarioModel;

    public function __construct($pdo)
    {
        $this->db = $pdo;
        $this->usuarioModel = new Usuario($pdo);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function loginForm()
    {
        header("Cache-Control: no-cache, must-revalidate");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
        
        if (isset($_SESSION['usuario_id'])) {
            // Ya está autenticado, redirigir a página principal
            header('Location: index.php?controlador=principal&accion=index');

            exit;
        }
        // Mostrar formulario login
        // Mostrar formulario login
        require __DIR__ . '/../vista/usuario/login.php';
    }

   public function login()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $usuario = $_POST['usuario'] ?? '';
        $clave = $_POST['clave'] ?? '';

        // Validar campos no vacíos
        if (empty($usuario) || empty($clave)) {
            $error = "Ingrese usuario y clave.";
            require __DIR__ . '/../vista/usuario/login.php';
            return;
        }

        $usuarioEncontrado = $this->usuarioModel->verificarCredenciales($usuario, $clave);

        if ($usuarioEncontrado) {
            // Guardar datos en sesión
            $_SESSION['usuario_id'] = $usuarioEncontrado['id'];
            $_SESSION['usuario_nombre'] = $usuario; // este es el nombre de usuario (login)
            $_SESSION['id_cargo'] = $usuarioEncontrado['id_cargo'];

            // 👇 Agregar nombre completo si existen los campos
            if (isset($usuarioEncontrado['nombre'], $usuarioEncontrado['apellido'])) {
                $_SESSION['usuario_nombre_completo'] = $usuarioEncontrado['nombre'] . ' ' . $usuarioEncontrado['apellido'];
            }

            // Redireccionar a panel principal
            header('Location: index.php?controlador=principal&accion=index');

            exit;
        } else {
            $error = "Usuario o clave incorrectos.";
            require __DIR__ . '/../vista/usuario/login.php';
        }
    }
}


    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
        header('Location: index.php?controlador=usuario&accion=loginForm');
        exit;
    }


public function listar()
{
    // Verificar que sea administrador
    if (!isset($_SESSION['id_cargo']) || $_SESSION['id_cargo'] != 2) {
        header('Location: index.php?controlador=principal&accion=index');
        exit;
    }

    // Obtener lista de usuarios
    $usuarios = $this->usuarioModel->obtenerTodos();
    
    // Cargar vista
    require __DIR__ . '/../vista/usuario/listar.php';
}

public function crear()
{
    // Verificar que sea administrador
    if (!isset($_SESSION['id_cargo']) || $_SESSION['id_cargo'] != 2) {
        echo json_encode(['success' => false, 'message' => 'No autorizado']);
        return;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $resultado = $this->usuarioModel->crear($_POST);
        echo json_encode($resultado);
        return;
    }
}

public function actualizar()
{
    // Verificar que sea administrador
    if (!isset($_SESSION['id_cargo']) || $_SESSION['id_cargo'] != 2) {
        echo json_encode(['success' => false, 'message' => 'No autorizado']);
        return;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $resultado = $this->usuarioModel->actualizar($_POST);
        echo json_encode($resultado);
        return;
    }
}

public function eliminar()
{
    // Verificar que sea administrador
    if (!isset($_SESSION['id_cargo']) || $_SESSION['id_cargo'] != 2) {
        echo json_encode(['success' => false, 'message' => 'No autorizado']);
        return;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'] ?? '';
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'ID requerido']);
            return;
        }

        // No permitir eliminar al usuario actual
        if ($id == $_SESSION['usuario_id']) {
            echo json_encode(['success' => false, 'message' => 'No puedes eliminar tu propio usuario']);
            return;
        }

        $resultado = $this->usuarioModel->eliminar($id);
        echo json_encode($resultado);
    }
}

}
