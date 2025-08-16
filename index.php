<?php
// index.php

require_once __DIR__ .'/config/Conexion.php';

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Obtener controlador y acción (con valores por defecto)
$controlador = $_GET['controlador'] ?? 'usuario';
$accion = $_GET['accion'] ?? 'loginForm';

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario_id']) && 
    !($controlador === 'usuario' && in_array($accion, ['login', 'loginForm']))) {
    header('Location: index.php?controlador=usuario&accion=loginForm');
    exit;
}

// Si está autenticado y va a login, redirigir al dashboard
if (isset($_SESSION['usuario_id']) && 
    $controlador === 'usuario' && 
    in_array($accion, ['login', 'loginForm'])) {
    header('Location: index.php?controlador=principal&accion=index');
    exit;
}

// Nombre clase controlador
$controladorClase = ucfirst($controlador) . 'Controlador';
$rutaControlador = __DIR__ . "/app/controlador/{$controladorClase}.php";

if (file_exists($rutaControlador)) {
    require_once $rutaControlador;

    if (class_exists($controladorClase)) {
        try {
            // Crear conexión PDO
            $pdo = Conexion::getConexion();

            $instancia = new $controladorClase($pdo);

            if (method_exists($instancia, $accion)) {
                // Detectar si el método espera 1 argumento para pasar $pdo
                $refMetodo = new ReflectionMethod($instancia, $accion);
                if ($refMetodo->getNumberOfParameters() === 1) {
                    $instancia->$accion($pdo);
                } else {
                    $instancia->$accion();
                }
            } else {
                http_response_code(404);
                throw new Exception("Acción no encontrada: $accion");
            }
        } catch (Exception $e) {
            if (isset($_SESSION['usuario_id'])) {
                header('Location: index.php?controlador=principal&accion=index');
            } else {
                header('Location: index.php?controlador=usuario&accion=loginForm');
            }
            exit;
        }
    } else {
        http_response_code(404);
        echo "Clase controlador no encontrada: $controladorClase";
    }
} else {
    http_response_code(404);
    echo "Controlador no encontrado: $controlador";
}