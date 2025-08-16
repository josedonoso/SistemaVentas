<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar sesión
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php?controlador=usuario&accion=loginForm');
    exit;
}

// Mensajes de depuración
echo "<!-- Debug: Inicio del dashboard -->";
echo "<!-- Debug: ID Usuario: " . ($_SESSION['usuario_id'] ?? 'No definido') . " -->";
echo "<!-- Debug: Rol: " . ($_SESSION['id_cargo'] ?? 'No definido') . " -->";
echo "<!-- Debug: Nombre: " . ($_SESSION['usuario_nombre_completo'] ?? 'No definido') . " -->";

// Configurar variables para el layout
$current_page = 'principal';
$current_action = 'index';
$page_title = 'Dashboard';

// Headers para evitar caché
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Inicializar el contenido
$content = '';

// Verificar si existe la variable stats
if (!isset($stats)) {
    error_log("Error: La variable \$stats no está definida en el dashboard");
    $stats = [
        'ventas_mes' => ['total_ventas' => 0, 'total_monto' => 0],
        'ventas_hoy' => ['total_ventas' => 0, 'total_monto' => 0],
        'total_productos' => 0,
        'total_clientes' => 0,
        'mis_ventas_mes' => ['total_ventas' => 0, 'total_monto' => 0, 'promedio_venta' => 0],
        'mis_ventas_hoy' => ['total_ventas' => 0, 'total_monto' => 0]
    ];
}

// Header del dashboard
$content .= '
<div class="dashboard-header">
    <h1 class="dashboard-title">Dashboard</h1>
    <p class="dashboard-subtitle">
        Bienvenido, ' . htmlspecialchars(ucwords($_SESSION['usuario_nombre_completo'] ?? 'Usuario')) . '
    </p>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">';

// Estadísticas para administradores
if (isset($_SESSION['id_cargo']) && $_SESSION['id_cargo'] == 2) {
    $content .= '
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon primary">
                <i class="bi bi-cart-fill"></i>
            </div>
        </div>
        <div class="stat-value">' . number_format($stats['ventas_mes']['total_ventas']) . '</div>
        <div class="stat-label">Ventas Totales del Mes</div>
        <div class="stat-subvalue">$' . number_format($stats['ventas_mes']['total_monto'], 0, ',', '.') . '</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon success">
                <i class="bi bi-graph-up"></i>
            </div>
        </div>
        <div class="stat-value">' . number_format($stats['ventas_hoy']['total_ventas']) . '</div>
        <div class="stat-label">Ventas de Hoy</div>
        <div class="stat-subvalue">$' . number_format($stats['ventas_hoy']['total_monto'], 0, ',', '.') . '</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon info">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
        <div class="stat-value">' . number_format($stats['total_productos']) . '</div>
        <div class="stat-label">Total Productos</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon warning">
                <i class="bi bi-people-fill"></i>
            </div>
        </div>
        <div class="stat-value">' . number_format($stats['total_clientes']) . '</div>
        <div class="stat-label">Total Clientes</div>
    </div>';
} else {
    // Estadísticas para vendedores
    $content .= '
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon primary">
                <i class="bi bi-cart-fill"></i>
            </div>
        </div>
        <div class="stat-value">' . number_format($stats['mis_ventas_mes']['total_ventas'] ?? 0) . '</div>
        <div class="stat-label">Mis Ventas del Mes</div>
        <div class="stat-subvalue">$' . number_format($stats['mis_ventas_mes']['total_monto'] ?? 0, 0, ',', '.') . '</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon success">
                <i class="bi bi-graph-up"></i>
            </div>
        </div>
        <div class="stat-value">' . number_format($stats['mis_ventas_hoy']['total_ventas'] ?? 0) . '</div>
        <div class="stat-label">Mis Ventas de Hoy</div>
        <div class="stat-subvalue">$' . number_format($stats['mis_ventas_hoy']['total_monto'] ?? 0, 0, ',', '.') . '</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon info">
                <i class="bi bi-currency-dollar"></i>
            </div>
        </div>
        <div class="stat-value">$' . number_format($stats['mis_ventas_mes']['promedio_venta'] ?? 0, 0, ',', '.') . '</div>
        <div class="stat-label">Promedio por Venta</div>
    </div>';
    }



$content .= '</div>';
// Acciones rápidas
$content .= '

<!-- Quick Actions -->
<div class="quick-actions">
    <h3>Acciones Rápidas</h3>
    <div class="actions-grid">
        <!-- Acciones para todos los usuarios -->
        <a href="index.php?controlador=venta&accion=crear" class="action-btn">
            <i class="bi bi-plus-circle"></i>
            <span>Nueva Venta</span>
        </a>
        <a href="index.php?controlador=venta&accion=listar" class="action-btn">
            <i class="bi bi-clock-history"></i>
            <span>Ver Historial</span>
        </a>';

// Acciones solo para administradores
if (isset($_SESSION['id_cargo']) && $_SESSION['id_cargo'] == 2) {
    $content .= '
        <a href="index.php?controlador=producto&accion=crearForm" class="action-btn">
            <i class="bi bi-box-seam"></i>
            <span>Agregar Producto</span>
        </a>
        <a href="index.php?controlador=cliente&accion=crearForm" class="action-btn">
            <i class="bi bi-person-plus"></i>
            <span>Agregar Cliente</span>
        </a>
        <a href="index.php?controlador=usuario&accion=crear" class="action-btn">
            <i class="bi bi-person-badge"></i>
            <span>Agregar Usuario</span>
        </a>
        <a href="index.php?controlador=marca&accion=index" class="action-btn">
            <i class="bi bi-tags"></i>
            <span>Gestionar Marcas</span>
        </a>';
}

$content .= '
    </div>
</div>';

// Más mensajes de depuración
echo "<!-- Debug: Contenido generado correctamente -->";
echo "<!-- Debug: Longitud del contenido: " . strlen($content) . " caracteres -->";

require __DIR__ . '/../partials/layout.php';

// Mensaje final de depuración
echo "<!-- Debug: Fin del dashboard -->";
