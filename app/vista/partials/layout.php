<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Sistema de Ventas' ?> - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="app/vista/assets/css/dashboard.css" rel="stylesheet">
    <link href="app/vista/assets/css/sidebar.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="app/vista/assets/js/sidebar.js"></script>
</head>
<body>
    <?php require __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">
        <?php if (isset($content)) echo $content; ?>
    </main>
</body>
</html>
