-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-03-2026 a las 01:28:53
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `empleados_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `puesto` varchar(100) NOT NULL,
  `salario` decimal(10,2) DEFAULT 0.00,
  `fecha_contratacion` date DEFAULT NULL,
  `foto` varchar(255) DEFAULT 'default-user.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id`, `nombre`, `apellido`, `email`, `telefono`, `direccion`, `puesto`, `salario`, `fecha_contratacion`, `foto`, `created_at`) VALUES
(1, 'Carlos', 'Ramírez', 'carlos.ramirez@email.com', '3001234567', 'Calle 10 #5-23, Bogotá', 'Desarrollador', 3500000.00, '2022-03-15', 'default-user.png', '2026-03-20 00:17:56'),
(2, 'Sofía', 'Torres', 'sofia.torres@email.com', '3109876543', 'Carrera 7 #45-12, Bogotá', 'Diseñadora UX', 3200000.00, '2021-07-01', 'default-user.png', '2026-03-20 00:17:56'),
(3, 'Andrés', 'Morales', 'andres.morales@email.com', '3157654321', 'Av. 68 #23-45, Bogotá', 'Gerente de Proyecto', 5000000.00, '2020-01-10', 'default-user.png', '2026-03-20 00:17:56'),
(4, 'Valeria', 'Gómez', 'valeria.gomez@email.com', '3204567890', 'Calle 100 #15-30, Bogotá', 'Contadora', 2800000.00, '2023-05-20', 'default-user.png', '2026-03-20 00:17:56'),
(5, 'Miguel', 'Herrera', 'miguel.herrera@email.com', '3123456789', 'Carrera 15 #80-60, Bogotá', 'Soporte Técnico', 2500000.00, '2022-11-03', 'default-user.png', '2026-03-20 00:17:56'),
(6, 'Juan Pablo', 'Ramirez Perez', 'jpablorp@gmail.com', '3114205350', 'Cra 103b #141', 'Gerente', 5000000.00, '2015-01-06', '', '2026-03-20 00:31:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `contraseña`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-03-20 00:17:56'),
(2, 'empleado', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-03-20 00:17:56'),
(3, 'venest', '$2y$10$p2SY6hCgLndmwLBTLUsgPeSGAJlXeJPfT/hByoALlPnKI5j4KwYCm', '2026-03-20 00:21:15'),
(4, 'Leonel', '$2y$10$YBK36UDatitgtPxEpIXZHuigthetCodhPHgZhZ3rAYN4l1vvgS/Nq', '2026-03-20 01:05:49'),
(6, 'stiv', '$2y$10$cji7gfXyaE1X0jIoEX1MWOURmxc3mAHApqYzp9dm.OMrSgo8iAMrK', '2026-03-20 01:07:03'),
(9, 'stivadmin', '$2y$10$ul9ahq3NaNwrEbuneh/kLuaV5WvbW4coyh48ujzA9vmnHbT5jGWWW', '2026-03-28 00:26:33');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
