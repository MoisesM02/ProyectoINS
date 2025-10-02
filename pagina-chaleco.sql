-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 09-08-2021 a las 16:32:54
-- Versión del servidor: 10.1.37-MariaDB
-- Versión de PHP: 7.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `pagina-chaleco`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `color` varchar(7) DEFAULT NULL,
  `start` datetime NOT NULL,
  `end` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `files`
--

CREATE TABLE `files` (
  `ID_file` int(11) NOT NULL,
  `Nombre` varchar(128) NOT NULL,
  `Path` varchar(255) NOT NULL,
  `Activo` tinyint(1) NOT NULL,
  `Fecha_Subido` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Subido_Por` varchar(64) NOT NULL,
  `Titulo` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `files`
--

INSERT INTO `files` (`ID_file`, `Nombre`, `Path`, `Activo`, `Fecha_Subido`, `Subido_Por`, `Titulo`) VALUES
(5, 'Palabras_en_ingles.docx', 'C:/xampp/htdocs/ProyectoGraduacion/files/Palabras_en_ingles.docx', 1, '2021-07-26 17:12:37', 'MoisesM', 'Ingles'),
(6, 'REPORTE_DE_REPARACIÃ“N_DE_VEHICULOS_EN_TALLER_LOURDES.docx', 'C:/xampp/htdocs/ProyectoGraduacion/files/REPORTE_DE_REPARACIÃ“N_DE_VEHICULOS_EN_TALLER_LOURDES.docx', 1, '2021-07-27 14:39:29', 'MoisesM', 'Prueba'),
(7, 'Usando_Git_y_GitHub.pdf', 'C:/xampp/htdocs/ProyectoGraduacion/files/Usando_Git_y_GitHub.pdf', 1, '2021-07-27 14:40:30', 'MoisesM', 'PDF');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `images`
--

CREATE TABLE `images` (
  `ID_Imagen` int(11) NOT NULL,
  `Path` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `Nombre` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `Activo` tinyint(1) NOT NULL,
  `Fecha_Subida` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Subida_Por` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `Ubicacion` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `Alternativo` varchar(64) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `images`
--

INSERT INTO `images` (`ID_Imagen`, `Path`, `Nombre`, `Activo`, `Fecha_Subida`, `Subida_Por`, `Ubicacion`, `Alternativo`) VALUES
(27, '/var/www/html/UploadImages/images/familia21.png', 'familia21.png', 1, '2021-07-17 23:04:44', 'Moisés', 'Slider', 'Somos familia'),
(29, '/var/www/html/UploadImages/images/misap.jpg', 'misap.jpg', 1, '2021-07-17 23:10:38', 'Moisés', 'Slider', 'Misa Padres'),
(30, '/var/www/html/UploadImages/images/sanjose21.png', 'sanjose21.png', 1, '2021-07-17 23:11:19', 'Moisés', 'Slider', 'Fiesta a San José'),
(31, '/var/www/html/UploadImages/images/logo.png', 'logo.png', 1, '2021-07-17 23:38:39', 'Moisés', 'Menu', 'Logo Footer'),
(32, '/var/www/html/UploadImages/images/chaleco-01.png', 'chaleco-01.png', 1, '2021-07-17 23:39:37', 'Moisés', 'Footer', 'Logo Menu');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'MoisesM', '$2y$10$O0iMxnv0JAoNjMUD.41Mke0XGR8Mcdbo8bRe/qznYxZ/xJuUNU.MO', '2021-07-18 11:37:21');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`ID_file`);

--
-- Indices de la tabla `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`ID_Imagen`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `files`
--
ALTER TABLE `files`
  MODIFY `ID_file` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `images`
--
ALTER TABLE `images`
  MODIFY `ID_Imagen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
