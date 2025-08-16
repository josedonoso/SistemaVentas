<?php
// Obtener la página actual para marcar el menú activo
$current_page = $_GET['controlador'] ?? 'principal';
$current_action = $_GET['accion'] ?? 'index';
?>

<!-- Sidebar Toggle Button -->
<button class="sidebar-toggle" id="sidebarToggle" title="Toggle Sidebar">
    <i class="bi bi-list"></i>
</button>

<!-- Sidebar -->
<nav class="sidebar" id="sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <div class="logo-icon">
            <i class="bi bi-shop"></i>
        </div>
        <h3>Sistema Ventas</h3>
    </div>

    <!-- Navigation Menu -->
    <div class="sidebar-nav">
        <!-- Dashboard Section -->
        <div class="nav-section">
            <div class="nav-section-title">Principal</div>
            <div class="nav-item">
                <a href="index.php?controlador=principal&accion=index"
                    class="nav-link <?= ($current_page === 'principal') ? 'active' : '' ?>" data-title="Dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </div>
        </div>

        <!-- Sales Section -->
        <div class="nav-section">
            <div class="nav-section-title">Ventas</div>
            <div class="nav-item">
                <a href="index.php?controlador=venta&accion=index"
                    class="nav-link <?= ($current_page === 'venta' && $current_action === 'index') ? 'active' : '' ?>"
                    data-title="Gestionar Ventas">
                    <i class="bi bi-cart-fill"></i>
                    <span>Gestionar Ventas</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="index.php?controlador=venta&accion=crear"
                    class="nav-link <?= ($current_page === 'venta' && $current_action === 'crear') ? 'active' : '' ?>"
                    data-title="Nueva Venta">
                    <i class="bi bi-plus-circle"></i>
                    <span>Nueva Venta</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="index.php?controlador=venta&accion=listar"
                    class="nav-link <?= ($current_page === 'venta' && $current_action === 'listar') ? 'active' : '' ?>"
                    data-title="Historial">
                    <i class="bi bi-clock-history"></i>
                    <span>Historial</span>
                </a>
            </div>
        </div>

        <!-- Management Section (Admin Only) -->
        <?php if (isset($_SESSION['id_cargo']) && $_SESSION['id_cargo'] == 2): ?>
        <div class="nav-section">
            <div class="nav-section-title">Administración</div>

            <!-- Products Submenu -->
            <div class="nav-item has-submenu" id="productsSubmenu">
                <a href="#" class="nav-link" data-title="Productos">
                    <i class="bi bi-box-seam"></i>
                    <span>Productos</span>
                    <i class="bi bi-chevron-down submenu-toggle"></i>
                </a>
                <div class="submenu">
                    <a href="index.php?controlador=producto&accion=index"
                        class="nav-link <?= ($current_page === 'producto' && $current_action === 'index') ? 'active' : '' ?>"
                        data-title="Listar Productos">
                        <i class="bi bi-list-ul"></i>
                        <span>Listar Productos</span>
                    </a>
                    <a href="index.php?controlador=producto&accion=crearForm"
                        class="nav-link <?= ($current_page === 'producto' && $current_action === 'crearForm') ? 'active' : '' ?>"
                        data-title="Agregar Producto">
                        <i class="bi bi-plus"></i>
                        <span>Agregar Producto</span>
                    </a>
                </div>
            </div>

            <!-- Clients Submenu -->
            <div class="nav-item has-submenu" id="clientsSubmenu">
                <a href="#" class="nav-link" data-title="Clientes">
                    <i class="bi bi-people-fill"></i>
                    <span>Clientes</span>
                    <i class="bi bi-chevron-down submenu-toggle"></i>
                </a>
                <div class="submenu">
                    <a href="index.php?controlador=cliente&accion=listar"
                        class="nav-link <?= ($current_page === 'cliente' && $current_action === 'listar') ? 'active' : '' ?>"
                        data-title="Listar Clientes">
                        <i class="bi bi-list-ul"></i>
                        <span>Listar Clientes</span>
                    </a>
                    <a href="index.php?controlador=cliente&accion=crearForm"
                        class="nav-link <?= ($current_page === 'cliente' && $current_action === 'crearForm') ? 'active' : '' ?>"
                        data-title="Agregar Cliente">
                        <i class="bi bi-person-plus"></i>
                        <span>Agregar Cliente</span>
                    </a>
                </div>
            </div>

            <!-- Brands Submenu -->
            <div class="nav-item has-submenu" id="brandsSubmenu">
                <a href="#" class="nav-link" data-title="Marcas">
                    <i class="bi bi-tags-fill"></i>
                    <span>Marcas</span>
                    <i class="bi bi-chevron-down submenu-toggle"></i>
                </a>
                <div class="submenu">
                    <a href="index.php?controlador=marca&accion=index"
                        class="nav-link <?= ($current_page === 'marca' && $current_action === 'index') ? 'active' : '' ?>"
                        data-title="Gestionar Marcas">
                        <i class="bi bi-gear"></i>
                        <span>Gestionar Marcas</span>
                    </a>
                </div>
            </div>

            <!-- Users Submenu -->
            <div class="nav-item has-submenu" id="usersSubmenu">
                <a href="#" class="nav-link" data-title="Usuarios">
                    <i class="bi bi-person-badge"></i>
                    <span>Vendedores</span>
                    <i class="bi bi-chevron-down submenu-toggle"></i>
                </a>
                <div class="submenu">
                    <a href="index.php?controlador=usuario&accion=listar"
                        class="nav-link <?= ($current_page === 'usuario' && $current_action === 'index') ? 'active' : '' ?>"
                        data-title="Listar Usuarios">
                        <i class="bi bi-list-ul"></i>
                        <span>Listar Vendedores</span>
                    </a>
                    <a href="index.php?controlador=usuario&accion=crear"
                        class="nav-link <?= ($current_page === 'usuario' && $current_action === 'crear') ? 'active' : '' ?>"
                        data-title="Agregar Usuario">
                        <i class="bi bi-person-plus"></i>
                        <span>Agregar Vendedor</span>
                    </a>
                </div>
            </div>
            <!-- Menú de Gastos -->
            <div class="nav-item has-submenu" id="expensesSubmenu">
                <a href="#" class="nav-link" data-title="Gastos">
                    <i class="bi bi-currency-dollar"></i>
                    <span>Gastos</span>
                    <i class="bi bi-chevron-down submenu-toggle"></i>
                </a>
                <div class="submenu">
                    <a href="index.php?controlador=gasto&accion=index"
                        class="nav-link <?= ($current_page === 'gasto' && $current_action === 'index') ? 'active' : '' ?>"
                        data-title="Listar Gastos">
                        <i class="bi bi-list-ul"></i>
                        <span>Listar Gastos</span>
                    </a>
                    <a href="index.php?controlador=gasto&accion=crear"
                        class="nav-link <?= ($current_page === 'gasto' && $current_action === 'crear') ? 'active' : '' ?>"
                        data-title="Agregar Gasto">
                        <i class="bi bi-plus-circle"></i>
                        <span>Agregar Gasto</span>
                    </a>
                </div>
            </div>

           


            <!--
            <div class="nav-item has-submenu" id="usersSubmenu">




                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="gastosDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-currency-dollar me-1"></i>Gastos
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="gastosDropdown">
                        <li><a class="dropdown-item" href="?controlador=gasto&accion=index">Listar Gastos</a></li>
                        <li><a class="dropdown-item" href="?controlador=gasto&accion=crear">Nuevo Gasto</a></li>
                    </ul>
                </li>

        -->

        </div>
        <!-- Reports Section -->
        <div class="nav-item">
            <a href="index.php?controlador=reporte&accion=index"
                class="nav-link <?= ($current_page === 'reporte') ? 'active' : '' ?>" data-title="Reportes">
                <i class="bi bi-graph-up"></i>
                <span>Reportes</span>
            </a>
        </div>
    </div>
    <?php endif; ?>
    </div>

    <!-- User Section -->
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['usuario_nombre_completo'] ?? 'U', 0, 1)) ?>
            </div>
            <div class="user-details">
                <div class="user-name">
                    <?= htmlspecialchars(ucwords(strtolower($_SESSION['usuario_nombre_completo'] ?? 'Usuario'))) ?>
                </div>
                <div class="user-role"><?= ($_SESSION['id_cargo'] == 2) ? 'Administrador' : 'Vendedor' ?></div>
            </div>
        </div>
        <a href="index.php?controlador=usuario&accion=logout" class="nav-link text-danger" data-title="Cerrar Sesión"
            onclick="return confirm('¿Estás seguro de que quieres cerrar sesión?')">
            <i class="bi bi-box-arrow-right"></i>
            <span>Cerrar Sesión</span>
        </a>
    </div>
</nav>