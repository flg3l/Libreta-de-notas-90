-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-12-2025 a las 22:56:48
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
-- Base de datos: `escuela`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `apellidos` varchar(160) NOT NULL,
  `sexo` enum('Masculino','Femenino','Otro') NOT NULL,
  `dni` char(8) NOT NULL,
  `telefono` char(9) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `direccion` varchar(250) NOT NULL,
  `grado` varchar(50) NOT NULL,
  `nivel_anios` varchar(20) NOT NULL,
  `nivel_socioeconomico` varchar(40) NOT NULL,
  `procedencia` varchar(80) NOT NULL,
  `distrito` varchar(80) NOT NULL,
  `email` varchar(150) NOT NULL,
  `seccion` varchar(10) NOT NULL,
  `codigo_alumno` varchar(60) NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registro_cursos`
--

CREATE TABLE `registro_cursos` (
  `id` int(11) NOT NULL,
  `codigo_alumno` varchar(60) NOT NULL,
  `nombre_alumno` varchar(280) NOT NULL,
  `curso` varchar(120) NOT NULL,
  `docente` varchar(120) NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registro_notas`
--

CREATE TABLE `registro_notas` (
  `id` int(11) NOT NULL,
  `codigo_alumno` varchar(60) NOT NULL,
  `curso` varchar(120) NOT NULL,
  `nota1` decimal(5,2) DEFAULT NULL,
  `nota2` decimal(5,2) DEFAULT NULL,
  `nota3` decimal(5,2) DEFAULT NULL,
  `promedio` decimal(5,2) DEFAULT NULL,
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `nota4` decimal(5,2) DEFAULT NULL,
  `nota5` decimal(5,2) DEFAULT NULL,
  `nota6` decimal(5,2) DEFAULT NULL,
  `nota7` decimal(5,2) DEFAULT NULL,
  `nota8` decimal(5,2) DEFAULT NULL,
  `nota9` decimal(5,2) DEFAULT NULL,
  `prom1` decimal(5,2) DEFAULT NULL,
  `prom2` decimal(5,2) DEFAULT NULL,
  `prom3` decimal(5,2) DEFAULT NULL,
  `prom_final` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_dni` (`dni`),
  ADD UNIQUE KEY `uq_codigo` (`codigo_alumno`);

--
-- Indices de la tabla `registro_cursos`
--
ALTER TABLE `registro_cursos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `registro_notas`
--
ALTER TABLE `registro_notas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_codigo_curso` (`codigo_alumno`,`curso`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `registro_cursos`
--
ALTER TABLE `registro_cursos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `registro_notas`
--
ALTER TABLE `registro_notas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
