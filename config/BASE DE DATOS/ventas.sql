-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:8889
-- Tiempo de generación: 16-08-2025 a las 00:56:45
-- Versión del servidor: 8.0.40
-- Versión de PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ventas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargos`
--

CREATE TABLE `cargos` (
  `id` int NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `cargos`
--

INSERT INTO `cargos` (`id`, `nombre`) VALUES
(1, 'trabajador'),
(2, 'administrador');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int NOT NULL,
  `rut` varchar(20) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(30) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `direccion` varchar(100) NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `creado_en` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `rut`, `nombre`, `apellido`, `email`, `direccion`, `telefono`, `creado_en`) VALUES
(4, '19590748-k', 'jose', 'Donoso', 'j.donoso.catalan@gmail.com', 'chacay sn', '968503503', '2025-07-24 16:49:28'),
(6, '18987456-2', 'camila', 'Soto', 'camila.soto@gmail.com', '', '912345678', '2025-07-24 19:24:19'),
(7, '16543278-9', 'Jorge', 'Muñoz', 'jorge.munoz@hotmail.com', '', '998765432', '2025-07-24 19:24:19'),
(8, '20345678-3', 'Valentina', 'Reyes', 'valentina.reyes@gmail.com', '', '976543210', '2025-07-24 19:24:19'),
(9, '17876543-5', 'Diego', 'Rojas', 'diego.rojas@outlook.com', '', '934567891', '2025-07-24 19:24:19'),
(10, '15321234-7', 'Fernanda', 'González', 'fernanda.gonzalez@gmail.com', '', '987654321', '2025-07-24 19:24:19'),
(11, '20123456-K', 'Sebastián', 'Pérez', 'sebastian.perez@gmail.com', '', '921234567', '2025-07-24 19:24:19'),
(12, '16456789-2', 'Daniela', 'Ramírez', 'daniela.ramirez@gmail.com', '', '945678912', '2025-07-24 19:24:19'),
(13, '17234567-1', 'Matías', 'Contreras', 'matias.contreras@gmail.com', '', '954321789', '2025-07-24 19:24:19'),
(14, '19567890-3', 'Isidora', 'Castillo', 'isidora.castillo@gmail.com', '', '967812345', '2025-07-24 19:24:19'),
(15, '18234567-8', 'Tomás', 'Herrera', 'tomas.herrera@gmail.com', '', '977654321', '2025-07-24 19:24:19'),
(17, '19387523-8', 'Maritza', 'Zapata', 'mzapata@gmail.com', '', '954578404', '2025-07-24 19:30:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalles_ventas`
--

CREATE TABLE `detalles_ventas` (
  `id` int NOT NULL,
  `id_venta` int NOT NULL,
  `id_producto` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `detalles_ventas`
--

INSERT INTO `detalles_ventas` (`id`, `id_venta`, `id_producto`, `cantidad`, `precio`) VALUES
(17, 15, 6, 1, 2040.00),
(18, 15, 5, 1, 550.00),
(19, 15, 2, 1, 1900.00),
(20, 15, 3, 1, 980.00),
(21, 16, 2, 1, 1900.00),
(22, 16, 5, 2, 550.00),
(23, 17, 6, 1, 2040.00),
(24, 17, 1, 3, 1500.00),
(25, 18, 2, 4, 1900.00),
(26, 19, 2, 1, 1900.00),
(27, 20, 2, 2, 1900.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalles_venta_rapida`
--

CREATE TABLE `detalles_venta_rapida` (
  `id` int NOT NULL,
  `id_venta_rapida` int NOT NULL,
  `id_producto` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `detalles_venta_rapida`
--

INSERT INTO `detalles_venta_rapida` (`id`, `id_venta_rapida`, `id_producto`, `cantidad`, `precio`) VALUES
(1, 1, 2, 2, 0.90),
(2, 1, 5, 1, 1.60);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gastos`
--

CREATE TABLE `gastos` (
  `id` int NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  `categoria` varchar(100) DEFAULT NULL,
  `metodo_pago` enum('efectivo','tarjeta','transferencia') NOT NULL DEFAULT 'efectivo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `gastos`
--

INSERT INTO `gastos` (`id`, `descripcion`, `monto`, `fecha`, `categoria`, `metodo_pago`) VALUES
(1, 'coca cola', 168090.00, '2025-08-14 01:51:00', 'Bebidas', 'transferencia'),
(2, 'bidfood', 69030.00, '2025-08-14 12:11:00', 'lacteos', 'efectivo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marcas`
--

CREATE TABLE `marcas` (
  `id` int NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `marcas`
--

INSERT INTO `marcas` (`id`, `nombre`) VALUES
(1, 'Coca Cola'),
(3, 'Colgate'),
(4, 'Ideal'),
(2, 'Nestlé');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text,
  `precio` decimal(10,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `codigo_barra` varchar(50) NOT NULL,
  `id_marca` int NOT NULL,
  `creado_en` datetime DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `stock`, `codigo_barra`, `id_marca`, `creado_en`, `actualizado_en`) VALUES
(1, 'Coca-Cola 600ml', 'Bebida gaseosa', 1500.00, 97, '7790895000016', 1, '2025-07-24 16:34:54', '2025-07-24 16:34:54'),
(2, 'Agua Nestlé Pureza Vital 1L', 'Agua mineral', 1900.00, 70, '7501055301456', 2, '2025-07-24 16:34:54', '2025-07-24 16:34:54'),
(3, 'Colgate Triple Acción 90g', 'Pasta dental', 980.00, 58, '7509546070012', 3, '2025-07-24 16:34:54', '2025-07-24 16:34:54'),
(4, 'Pan Blanco Bimbo 680g', 'Pan de caja', 4300.00, 100, '7501000110103', 4, '2025-07-24 16:34:54', '2025-07-24 16:34:54'),
(5, 'Coca Cola Light 250ml', 'Bebida gaseosa light', 550.00, 61, '7790895000023', 1, '2025-07-24 16:34:54', '2025-07-24 16:34:54'),
(6, 'Pan de Molde Blanco, 580 g', 'pan de molde', 2040.00, 98, '5072403', 4, '2025-08-04 15:00:02', '2025-08-04 15:00:02'),
(7, 'coca cola 591ml', 'Bebida Indivudal', 1300.00, 20, '11111', 1, '2025-08-12 20:52:10', '2025-08-12 20:52:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `apellido` varchar(30) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `clave` varchar(255) DEFAULT NULL,
  `nombre_usuario` varchar(30) NOT NULL,
  `id_cargo` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `email`, `clave`, `nombre_usuario`, `id_cargo`) VALUES
(1, 'jose', 'pérez', 'juan@correo.com', '5ac0852e770506dcd80f1a36d20ba7878bf82244b836d9324593bd14bc56dcb5', 'jperez1', 1),
(2, 'fernando', 'gutierrez', 'admin@correo.com', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', 'admin', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int NOT NULL,
  `id_cliente` int DEFAULT NULL,
  `id_usuario` int NOT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  `total` int NOT NULL,
  `metodo_pago` enum('efectivo','tarjeta','transferencia') DEFAULT 'efectivo',
  `observaciones` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `id_cliente`, `id_usuario`, `fecha`, `total`, `metodo_pago`, `observaciones`) VALUES
(15, 4, 2, '2025-08-14 20:54:16', 5470, 'efectivo', ''),
(16, 12, 2, '2025-08-14 20:54:52', 3000, 'transferencia', ''),
(17, 15, 2, '2025-08-14 20:55:16', 6540, 'tarjeta', ''),
(18, 4, 2, '2025-08-14 21:58:32', 7600, 'transferencia', ''),
(19, 4, 1, '2025-08-14 22:19:36', 1900, 'tarjeta', ''),
(20, 4, 1, '2025-08-15 20:46:00', 3800, 'efectivo', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta_rapida`
--

CREATE TABLE `venta_rapida` (
  `id` int NOT NULL,
  `id_usuario` int NOT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  `total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `venta_rapida`
--

INSERT INTO `venta_rapida` (`id`, `id_usuario`, `fecha`, `total`) VALUES
(1, 2, '2025-07-24 12:00:00', 3.20);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cargos`
--
ALTER TABLE `cargos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalles_ventas`
--
ALTER TABLE `detalles_ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_venta` (`id_venta`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `detalles_venta_rapida`
--
ALTER TABLE `detalles_venta_rapida`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_venta_rapida` (`id_venta_rapida`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `gastos`
--
ALTER TABLE `gastos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `marcas`
--
ALTER TABLE `marcas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo_barra` (`codigo_barra`),
  ADD KEY `idx_productos_codigo_barra` (`codigo_barra`),
  ADD KEY `idx_productos_marca` (`id_marca`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_cargo` (`id_cargo`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ventas_cliente` (`id_cliente`),
  ADD KEY `idx_ventas_usuario` (`id_usuario`);

--
-- Indices de la tabla `venta_rapida`
--
ALTER TABLE `venta_rapida`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_venta_rapida_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cargos`
--
ALTER TABLE `cargos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `detalles_ventas`
--
ALTER TABLE `detalles_ventas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `detalles_venta_rapida`
--
ALTER TABLE `detalles_venta_rapida`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `gastos`
--
ALTER TABLE `gastos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `marcas`
--
ALTER TABLE `marcas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `venta_rapida`
--
ALTER TABLE `venta_rapida`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalles_ventas`
--
ALTER TABLE `detalles_ventas`
  ADD CONSTRAINT `detalles_ventas_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id`),
  ADD CONSTRAINT `detalles_ventas_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `detalles_venta_rapida`
--
ALTER TABLE `detalles_venta_rapida`
  ADD CONSTRAINT `detalles_venta_rapida_ibfk_1` FOREIGN KEY (`id_venta_rapida`) REFERENCES `venta_rapida` (`id`),
  ADD CONSTRAINT `detalles_venta_rapida_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_marca`) REFERENCES `marcas` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_cargo`) REFERENCES `cargos` (`id`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `ventas_ibfk_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `venta_rapida`
--
ALTER TABLE `venta_rapida`
  ADD CONSTRAINT `venta_rapida_ibfk_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
