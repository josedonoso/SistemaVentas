<?php
$page_title = 'Reportes';
ob_start();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="bi bi-graph-up me-2"></i>Reportes
                </h1>
            </div>

            <div class="row">
                <!-- Reportes de Ventas -->
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-cart-check me-2"></i>Reportes de Ventas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <a href="?controlador=reporte&accion=ventasPorPeriodo" class="list-group-item list-group-item-action">
                                    <i class="bi bi-calendar-range me-2"></i>
                                    <strong>Ventas por Período</strong>
                                    <small class="text-muted d-block">Análisis de ventas por fechas específicas</small>
                                </a>
                                <a href="?controlador=reporte&accion=ventasPorVendedor" class="list-group-item list-group-item-action">
                                    <i class="bi bi-person-badge me-2"></i>
                                    <strong>Ventas por Vendedor</strong>
                                    <small class="text-muted d-block">Rendimiento de cada vendedor</small>
                                </a>
                                <a href="?controlador=reporte&accion=resumenFinanciero" class="list-group-item list-group-item-action">
                                    <i class="bi bi-currency-dollar me-2"></i>
                                    <strong>Resumen Financiero</strong>
                                    <small class="text-muted d-block">Análisis completo de ingresos y estadísticas</small>
                                </a>
                                <a href="?controlador=reporte&accion=balanceDiario" class="list-group-item list-group-item-action">
                                    <i class="bi bi-graph-up me-2"></i>
                                    <strong>Balance Diario</strong>
                                    <small class="text-muted d-block">Separación de pagos por efectivo y tarjeta</small>
                                </a>
                                <a href="?controlador=reporte&accion=balanceMensual" class="list-group-item list-group-item-action">
                                    <i class="bi bi-calendar-month me-2"></i>
                                    <strong>Balance Mensual</strong>
                                    <small class="text-muted d-block">Resumen de ingresos y egresos mensuales</small>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reportes de Productos -->
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-box-seam me-2"></i>Reportes de Productos
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <a href="?controlador=reporte&accion=productosMasVendidos" class="list-group-item list-group-item-action">
                                    <i class="bi bi-trophy me-2"></i>
                                    <strong>Productos Más Vendidos</strong>
                                    <small class="text-muted d-block">Top de productos por cantidad vendida</small>
                                </a>
                                <a href="?controlador=reporte&accion=stockBajo" class="list-group-item list-group-item-action">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Stock Bajo</strong>
                                    <small class="text-muted d-block">Productos que necesitan reposición</small>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reportes de Clientes -->
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header bg-info text-white">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-people me-2"></i>Reportes de Clientes
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <a href="?controlador=reporte&accion=clientesFrecuentes" class="list-group-item list-group-item-action">
                                    <i class="bi bi-star me-2"></i>
                                    <strong>Clientes Frecuentes</strong>
                                    <small class="text-muted d-block">Clientes con más compras y mayor gasto</small>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Accesos Rápidos -->
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-lightning me-2"></i>Accesos Rápidos
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <a href="?controlador=reporte&accion=resumenFinanciero" class="btn btn-outline-primary w-100">
                                        <i class="bi bi-graph-up me-2"></i>Reporte del Mes Actual
                                    </a>
                                </div>
                                <div class="col-12 mb-3">
                                    <a href="?controlador=reporte&accion=stockBajo" class="btn btn-outline-warning w-100">
                                        <i class="bi bi-exclamation-circle me-2"></i>Alertas de Stock
                                    </a>
                                </div>
                                <div class="col-12">
                                    <a href="?controlador=venta&accion=index" class="btn btn-outline-secondary w-100">
                                        <i class="bi bi-arrow-left me-2"></i>Volver a Ventas
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información adicional -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="alert alert-info">
                        <h6><i class="bi bi-info-circle me-2"></i>Información sobre los Reportes</h6>
                        <ul class="mb-0">
                            <li><strong>Reportes de Ventas:</strong> Analiza el rendimiento de ventas por diferentes criterios</li>
                            <li><strong>Reportes de Productos:</strong> Información sobre inventario y productos más populares</li>
                            <li><strong>Reportes de Clientes:</strong> Análisis del comportamiento y preferencias de clientes</li>
                            <li><strong>Filtros por Fecha:</strong> La mayoría de reportes permiten filtrar por rangos de fechas específicos</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../partials/layout.php';
?>

