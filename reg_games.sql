-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-09-2020 a las 02:04:44
-- Versión del servidor: 10.1.30-MariaDB
-- Versión de PHP: 5.6.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `reg_games`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultas`
--

CREATE TABLE `consultas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(40) NOT NULL,
  `apellido` varchar(40) NOT NULL,
  `email` varchar(40) NOT NULL,
  `mensaje` text NOT NULL,
  `leido` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `consultas`
--

INSERT INTO `consultas` (`id`, `nombre`, `apellido`, `email`, `mensaje`, `leido`) VALUES
(1, 'Cliente', 'Cliente', 'cliente@gmail.com', 'Probando 03/09/2020', 'SI'),
(2, 'Roberto', 'Gerometta', 'robertogerometta@gmail.com', 'Buenas noches! queria saber si anda el Contacto', 'SI'),
(3, 'Hola', 'Mundo', 'holamundo@gmail.com', 'probando 09/09/2020', 'NO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(50) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `imagen` varchar(50) NOT NULL,
  `precio_costo` double(7,2) NOT NULL,
  `precio_venta` double(7,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `stock_minimo` int(11) NOT NULL,
  `eliminado` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `descripcion`, `categoria_id`, `imagen`, `precio_costo`, `precio_venta`, `stock`, `stock_minimo`, `eliminado`) VALUES
(1, 'Counter Strike Global Offensive', 1, 'assets/img/CS.jpg', 2.00, 4.00, 50, 10, 'NO'),
(2, 'Call of Duty: WARZONE', 1, 'assets/img/warzone.jpg', 2.00, 4.00, 50, 10, 'NO'),
(3, 'Call of Duty', 1, 'assets/img/CallOfDuty.png', 2.00, 4.00, 18, 10, 'NO'),
(4, 'DOTA 2', 3, 'assets/img/DOTA2.jpg', 2.00, 4.00, 16, 10, 'NO'),
(5, 'FIFA 18', 2, 'assets/img/fifa18.jpg', 2.00, 4.00, 25, 10, 'NO'),
(6, 'Fortnite', 1, 'assets/img/FORTNITE.jpg', 2.00, 4.00, 42, 10, 'NO'),
(7, 'LEAGUE OF LEGENDS', 3, 'assets/img/LOL.jpg', 2.00, 4.00, 41, 10, 'NO'),
(8, 'NBA 2K18', 2, 'assets/img/NBA2K18.jpg', 2.00, 4.00, 41, 10, 'NO'),
(9, 'PES 18', 2, 'assets/img/pes18.jpg', 2.00, 4.00, 40, 10, 'NO'),
(10, 'PUBG', 1, 'assets/img/PUBG.jpg', 2.00, 4.00, 39, 10, 'NO'),
(11, 'WORLD OF WARCRAFT', 3, 'assets/img/WOW.jpg', 2.00, 4.00, 45, 10, 'NO'),
(12, 'NFL 19', 2, 'assets/img/madden19.jpg', 2.00, 4.00, 49, 10, 'NO'),
(13, 'ROCKET LEAGUE', 2, 'assets/img/ROCKETLEAGUE.jpg', 2.00, 4.00, 40, 10, 'NO'),
(14, 'AGE OF EMPIRES', 3, 'assets/img/AOE.png', 2.00, 4.00, 40, 10, 'NO'),
(15, 'Total War: Three Kingdoms', 3, 'assets/img/TOTALWAR.jpg', 2.00, 4.00, 50, 10, 'NO'),
(16, 'UFC', 2, 'assets/img/ufc.jpg', 2.00, 4.00, 50, 10, 'SI');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(32) NOT NULL,
  `perfil_id` int(11) NOT NULL,
  `baja` varchar(2) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `email`, `password`, `perfil_id`, `baja`) VALUES
(1, 'Admin', 'Admin', 'admin@hotmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 1, 'NO'),
(3, 'Cliente', 'Cliente', 'cliente@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 2, 'NO'),
(4, 'Rodrigo', 'Gerometta', 'rodrigogerometta@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 2, 'SI'),
(5, 'Hola', 'Mundo', 'holamundo@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 2, 'NO'),
(6, 'Pedro', 'Alfonzo', 'pedroalfonzo@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 2, 'NO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas_cabecera`
--

CREATE TABLE `ventas_cabecera` (
  `id` int(10) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `total_venta` double(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `ventas_cabecera`
--

INSERT INTO `ventas_cabecera` (`id`, `fecha`, `usuario_id`, `total_venta`) VALUES
(1, '2020-09-09', 3, 4.00),
(2, '2020-09-09', 3, 4.00),
(3, '2020-09-09', 3, 4.00),
(4, '2020-09-09', 3, 208.00),
(5, '2020-09-09', 3, 4.00),
(6, '2020-09-09', 3, 20.00),
(7, '2020-09-09', 5, 4.00),
(8, '2020-09-09', 3, 40.00),
(9, '2020-09-09', 3, 68.00),
(10, '2020-09-09', 3, 8.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas_detalle`
--

CREATE TABLE `ventas_detalle` (
  `id` int(10) UNSIGNED NOT NULL,
  `venta_id` int(10) UNSIGNED NOT NULL,
  `producto_id` int(10) UNSIGNED NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL,
  `precio` double(10,2) UNSIGNED NOT NULL,
  `total` double(10,2) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `descripcion` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `ventas_detalle`
--

INSERT INTO `ventas_detalle` (`id`, `venta_id`, `producto_id`, `cantidad`, `precio`, `total`, `fecha`, `usuario_id`, `descripcion`) VALUES
(1, 3, 2, 1, 4.00, 4.00, '2020-09-09', 3, ''),
(2, 4, 3, 3, 4.00, 12.00, '2020-09-09', 3, ''),
(3, 4, 4, 4, 4.00, 16.00, '2020-09-09', 3, ''),
(4, 4, 5, 5, 4.00, 20.00, '2020-09-09', 3, ''),
(5, 4, 6, 6, 4.00, 24.00, '2020-09-09', 3, ''),
(6, 4, 7, 7, 4.00, 28.00, '2020-09-09', 3, ''),
(7, 4, 8, 8, 4.00, 32.00, '2020-09-09', 3, ''),
(8, 4, 9, 9, 4.00, 36.00, '2020-09-09', 3, ''),
(9, 4, 10, 10, 4.00, 40.00, '2020-09-09', 3, ''),
(10, 5, 13, 1, 4.00, 4.00, '2020-09-09', 3, ''),
(11, 6, 13, 5, 4.00, 20.00, '2020-09-09', 3, ''),
(12, 7, 3, 1, 4.00, 4.00, '2020-09-09', 5, ''),
(13, 8, 1, 10, 4.00, 40.00, '2020-09-09', 3, ''),
(14, 9, 2, 17, 4.00, 68.00, '2020-09-09', 3, ''),
(15, 10, 1, 1, 4.00, 4.00, '2020-09-09', 3, ''),
(16, 10, 3, 1, 4.00, 4.00, '2020-09-09', 3, '');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ventas_cabecera`
--
ALTER TABLE `ventas_cabecera`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ventas_detalle`
--
ALTER TABLE `ventas_detalle`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `consultas`
--
ALTER TABLE `consultas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `ventas_cabecera`
--
ALTER TABLE `ventas_cabecera`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `ventas_detalle`
--
ALTER TABLE `ventas_detalle`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD CONSTRAINT `categorias_ibfk_1` FOREIGN KEY (`id`) REFERENCES `productos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
