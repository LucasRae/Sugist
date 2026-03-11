-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 21-10-2025 a las 16:09:05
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
-- Base de datos: `local`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumno`
--

CREATE TABLE `alumno` (
  `id` int(11) NOT NULL,
  `persona_id` int(11) NOT NULL,
  `titulo_sec` varchar(100) DEFAULT NULL,
  `escuela_sec` varchar(100) DEFAULT NULL,
  `anio_egreso` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `alumno`
--

INSERT INTO `alumno` (`id`, `persona_id`, `titulo_sec`, `escuela_sec`, `anio_egreso`) VALUES
(1, 1, 'Economia', 'Maria Lujan Sierra', 2022),
(2, 2, 'bachiller', 'Escuela Secundaria Nro.2', 2001),
(3, 3, 'tecnico', 'Escuela Técnica Nro.3', 2002),
(4, 4, 'bachiller', 'Colegio Nacional Nro.4', 2003),
(5, 5, 'bachiller', 'Instituto Secundario Nro.5', 2004),
(6, 6, 'tecnico', 'Escuela Técnica Nro.6', 2005),
(7, 7, 'bachiller', 'Escuela Normal Nro.7', 2006),
(8, 8, 'bachiller', 'Colegio Nro.8', 2007),
(9, 9, 'tecnico', 'Escuela Técnica Nro.9', 2008),
(10, 10, 'bachiller', 'Escuela Nro.10', 2009),
(11, 11, 'bachiller', 'Escuela Nro.11', 2010),
(12, 13, 'bachiller en economía', 'José Manuel Estrada', 2009),
(13, 14, 'bachiller en Cs Naturales', 'EMS 84', 1992),
(14, 15, 'bachiller en metalurgia', 'Albert Thomas', 1988);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignatura`
--

CREATE TABLE `asignatura` (
  `id` int(11) NOT NULL,
  `tecnicatura_id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `anio` int(11) NOT NULL,
  `programa` varchar(20) DEFAULT NULL,
  `cant_mod` int(11) DEFAULT NULL,
  `duracion` varchar(25) DEFAULT NULL,
  `regimen` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `asignatura`
--

INSERT INTO `asignatura` (`id`, `tecnicatura_id`, `nombre`, `anio`, `programa`, `cant_mod`, `duracion`, `regimen`) VALUES
(1, 1, 'Algoritmo y Estructura de Datos I', 1, '1', 128, 'Anual', 'promocionable'),
(2, 1, 'Prácticas Profesionalizantes I', 1, '1', 64, 'Anual', NULL),
(3, 1, 'Análisis Matemático I', 1, '1', 64, 'Anual', NULL),
(4, 1, 'Algoritmo y Estructura de Datos II', 2, '1', 128, 'Anual', NULL),
(5, 1, 'Prácticas Profesionalizantes II', 2, '1', 128, 'Anual', NULL),
(6, 1, 'Estadística', 2, '1', 64, 'Anual', NULL),
(7, 1, 'Algoritmo y Estructura de Datos III', 3, '1', 128, 'Anual', NULL),
(8, 1, 'Seminario de Actualización', 3, '1', 64, 'Anual', NULL),
(9, 1, 'Prácticas Profesionalizantes III', 3, '1', 128, 'Anual', NULL),
(10, 1, 'Análisis Matemático II', 2, '1', 64, 'Anual', NULL),
(11, 2, 'Administración y gestión de base de datos', 1, '2', 68, 'Anual', NULL),
(12, 2, 'Análisis Matemático', 1, '2', 64, 'Anual', NULL),
(13, 1, 'Ciencia Tecnología y Sociedad', 1, '1', 64, 'Anual', NULL),
(14, 1, 'Inglés I', 1, '1', 64, 'Anual', NULL),
(15, 1, 'Sistemas y Organizaciones', 1, '1', 64, 'Anual', NULL),
(16, 1, 'Arquitectura de Computadoras.', 1, '1', 64, 'Anual', NULL),
(17, 1, 'Álgebra', 1, '1', 64, 'Anual', NULL),
(18, 1, 'Inglés II', 2, '1', 64, 'Anual', NULL),
(19, 1, 'Ingeniería en Software I', 2, '1', 64, 'Anual', NULL),
(20, 1, 'Base de Datos', 2, '1', 64, 'Anual', NULL),
(21, 1, 'Sistemas Operativos', 2, '1', 64, 'Anual', NULL),
(22, 1, 'Aspectos Legales de la Profesión', 3, '1', 64, 'Anual', NULL),
(23, 1, 'Inglés III', 3, '1', 64, 'Anual', NULL),
(24, 1, 'Ingeniería en Software II', 3, '1', 64, 'Anual', NULL),
(25, 1, 'Redes y comunicaciones', 3, '1', 64, 'Anual', NULL),
(26, 5, 'Lógica Computacional', 1, '5', NULL, '1er Cuatrimestre', NULL),
(27, 5, 'Elementos de Análisis Matemático', 1, '5', NULL, '1er Cuatrimestre', NULL),
(28, 5, 'Inglés I', 1, '5', NULL, '1er Cuatrimestre', NULL),
(29, 5, 'Técnicas de Programación', 1, '5', NULL, '1er Cuatrimestre', NULL),
(30, 5, 'Administración y Gestión de Base de Datos', 1, '5', NULL, '2do Cuatrimestre', NULL),
(31, 5, 'Estadística y Probabilidades para Gestión de Datos', 1, '5', NULL, '2do Cuatrimestre', NULL),
(32, 5, 'Inglés II', 1, '5', NULL, '2do Cuatrimestre', NULL),
(33, 5, 'Prácticas Profesionalizantes I', 1, '5', NULL, '2do Cuatrimestre', NULL),
(34, 5, 'Desarrollo de Sistemas de Inteligencia Artificial', 2, '5', NULL, '1er Cuatrimestre', NULL),
(35, 5, 'Seguridad para IOT', 2, '5', NULL, '1er Cuatrimestre', NULL),
(36, 5, 'Prácticas Profesionalizantes II', 2, '5', NULL, '1er Cuatrimestre', NULL),
(37, 5, 'Redes', 2, '5', NULL, '1er Cuatrimestre', NULL),
(38, 5, 'Protocolos e interfaces I', 2, '5', NULL, '1er Cuatrimestre', NULL),
(39, 5, 'Ciencia de Datos', 2, '5', NULL, '2do Cuatrimestre', NULL),
(40, 5, 'Procesamiento de Aprendizaje Automático', 2, '5', NULL, '2do Cuatrimestre', NULL),
(41, 5, 'Arquitectura del nodo IOT', 2, '5', NULL, '2do Cuatrimestre', NULL),
(42, 5, 'Redes II', 2, '5', NULL, '2do Cuatrimestre', NULL),
(43, 5, 'Protocolos e Interfaces II', 2, '5', NULL, '2do Cuatrimestre', NULL),
(44, 5, 'Inteligencia Artificial Aplicada a IOT', 3, '5', NULL, '1er Cuatrimestre', NULL),
(45, 5, 'Prácticas Profesionalizantes III', 3, '5', NULL, '1er Cuatrimestre', NULL),
(46, 5, 'Diseño de infraestructura inteligente para IOT', 3, '5', NULL, '2do Cuatrimestre', NULL),
(47, 5, 'Prácticas Profesionalizantes IV', 3, '5', NULL, '2do Cuatrimestre', NULL),
(48, 5, 'Trabajo', 3, '5', NULL, 'Anual', NULL),
(49, 5, 'Tecnología y Sociedad', 3, '5', NULL, 'Anual', NULL),
(50, 5, 'Modelizado de Minería de Datos', 3, '5', NULL, 'Anual', NULL),
(51, 8, 'Salud Pública y Ocupacional', 1, '8', NULL, 'Anual', NULL),
(52, 8, 'El Establecimiento de Salud', 1, '8', NULL, 'Anual', NULL),
(53, 8, 'Prevención de Riesgos Ergonómicos', 1, '8', NULL, 'Anual', NULL),
(54, 8, 'Prevención de Riesgos del Ambiente de Trabajo', 1, '8', NULL, 'Anual', NULL),
(55, 8, 'Prevención de Riesgos Psicosociales', 1, '8', NULL, 'Anual', NULL),
(56, 8, 'Gestión en Salud y Seguridad Ocupacional', 1, '8', NULL, 'Anual', NULL),
(57, 8, 'Prácticas Profesionalizantes', 1, '8', NULL, 'Anual', NULL),
(58, 2, 'Introducción a la programación', 1, '2', NULL, 'Anual', NULL),
(59, 2, 'Introducción a las redes de datos', 1, '2', NULL, 'Anual', NULL),
(60, 2, 'Laboratorio de Hardware', 1, '2', NULL, 'Anual', NULL),
(61, 2, 'Prácticas Profesionalizantes I', 1, '2', NULL, 'Anual', NULL),
(62, 2, 'Sistemas Digitales', 1, '2', NULL, 'Anual', NULL),
(63, 2, 'Sistemas operativos', 1, '2', NULL, 'Anual', NULL),
(64, 2, 'Algebra y lógica', 2, '2', NULL, 'Anual', NULL),
(65, 2, 'Desarrollo de aplicativos móviles', 2, '2', NULL, 'Anual', NULL),
(66, 2, 'Desarrollo de sistemas Orientado a Objetos', 2, '2', NULL, 'Anual', NULL),
(67, 2, 'Diseño Web', 2, '2', NULL, 'Anual', NULL),
(68, 2, 'Estadística y Probabilidades', 2, '2', NULL, 'Anual', NULL),
(69, 2, 'Inglés I', 2, '2', NULL, 'Anual', NULL),
(70, 2, 'Programación', 2, '2', NULL, 'Anual', NULL),
(71, 2, 'Prácticas Profesionalizantes II', 2, '2', NULL, 'Anual', NULL),
(72, 2, 'Desarrollo de sistemas Web', 3, '2', NULL, 'Anual', NULL),
(73, 2, 'Gestión de Proyectos', 3, '2', NULL, 'Anual', NULL),
(74, 2, 'Ingeniería de software', 3, '2', NULL, 'Anual', NULL),
(75, 2, 'Inglés II', 3, '2', NULL, 'Anual', NULL),
(76, 2, 'Metodología de pruebas de sistemas', 3, '2', NULL, 'Anual', NULL),
(77, 2, 'Prácticas Profesionalizantes III', 3, '2', NULL, 'Anual', NULL),
(78, 9, 'Derecho', 1, '9', NULL, 'Anual', NULL),
(79, 9, 'Economía', 1, '9', NULL, 'Anual', NULL),
(80, 9, 'Fundamentos de Matemática', 1, '9', NULL, 'Anual', NULL),
(81, 9, 'Gestión Impositiva', 1, '9', NULL, 'Anual', NULL),
(82, 9, 'Inglés I', 1, '9', NULL, 'Anual', NULL),
(83, 9, 'Prácticas Profesionalizantes I', 1, '9', NULL, 'Anual', NULL),
(84, 9, 'Principios de Administración', 1, '9', NULL, 'Anual', NULL),
(85, 9, 'Principios de Contabilidad', 1, '9', NULL, 'Anual', NULL),
(86, 9, 'Contabilidad de Gestión', 2, '9', NULL, 'Anual', NULL),
(87, 9, 'Costos y Planificación', 2, '9', NULL, 'Anual', NULL),
(88, 9, 'Derecho Comercial', 2, '9', NULL, 'Anual', NULL),
(89, 9, 'Derecho Laboral', 2, '9', NULL, 'Anual', NULL),
(90, 9, 'Inglés II', 2, '9', NULL, 'Anual', NULL),
(91, 9, 'Matemática Financiera', 2, '9', NULL, 'Anual', NULL),
(92, 9, 'Matemática para Administración', 2, '9', NULL, 'Anual', NULL),
(93, 9, 'Prácticas Profesionalizantes II', 2, '9', NULL, 'Anual', NULL),
(94, 9, 'Tecnologías y Sistemas para Administración', 2, '9', NULL, 'Anual', NULL),
(95, 9, 'Administración Financiera', 3, '9', NULL, 'Anual', NULL),
(96, 9, 'Análisis de Estados Contables', 3, '9', NULL, 'Anual', NULL),
(97, 9, 'Elementos del Mercado Financiero', 3, '9', NULL, 'Anual', NULL),
(98, 9, 'Negocios Internacionales', 3, '9', NULL, 'Anual', NULL),
(99, 9, 'Prácticas Profesionalizantes III', 3, '9', NULL, 'Anual', NULL),
(100, 9, 'Proyectos de Inversión', 3, '9', NULL, 'Anual', NULL),
(101, 9, 'Técnica y Contabilidad Bancaria', 3, '9', NULL, 'Anual', NULL),
(102, 6, 'Administración y Gestión de Bases de Datos', 1, '6', NULL, '2do Cuatrimestre', NULL),
(103, 6, 'Elementos de Análisis Matemático', 1, '6', NULL, '1er Cuatrimestre', NULL),
(104, 6, 'Estadística y Probabilidades para Gestión de Datos', 1, '6', NULL, '2do Cuatrimestre', NULL),
(105, 6, 'Inglés para Ciencia de Datos e IA I', 1, '6', NULL, '1er Cuatrimestre', NULL),
(106, 6, 'Inglés para Ciencia de Datos e IA II', 1, '6', NULL, '2do Cuatrimestre', NULL),
(107, 6, 'Lógica computacional', 1, '6', NULL, '1er Cuatrimestre', NULL),
(108, 6, 'Prácticas Profesionalizantes I', 1, '6', NULL, '2do Cuatrimestre', NULL),
(109, 6, 'Técnicas de Programación', 1, '6', NULL, '1er Cuatrimestre', NULL),
(110, 6, 'Ciencia de Datos', 2, '6', NULL, '1er Cuatrimestre', NULL),
(111, 6, 'Desarrollo de Sistemas de Inteligencia Artificial', 2, '6', NULL, '1er Cuatrimestre', NULL),
(112, 6, 'Modelizado de Minería de datos', 2, '6', NULL, '2do Cuatrimestre', NULL),
(113, 6, 'Prácticas Profesionalizantes II', 2, '6', NULL, '2do Cuatrimestre', NULL),
(114, 6, 'Procesamiento de Aprendizaje Automático', 2, '6', NULL, '2do Cuatrimestre', NULL),
(115, 6, 'Técnicas de Procesamiento del Habla', 2, '6', NULL, '1er Cuatrimestre', NULL),
(116, 6, 'Gestión de Proyectos', 3, '6', NULL, '1er Cuatrimestre', NULL),
(117, 6, 'Prácticas Profesionalizantes III', 3, '6', NULL, '1er Cuatrimestre', NULL),
(118, 6, 'Prácticas Profesionalizantes : Proyecto Integrador', 3, '6', NULL, '2do Cuatrimestre', NULL),
(119, 6, 'Seminario de Actualización', 3, '6', NULL, '1er Cuatrimestre', NULL),
(120, 6, 'Taller de Comunicación', 3, '6', NULL, '2do Cuatrimestre', NULL),
(121, 6, 'Técnica de Procesamiento Digital de Imágenes', 3, '6', NULL, '2do Cuatrimestre', NULL),
(122, 6, 'Tecnología y ambiente', 3, '6', NULL, '1er Cuatrimestre', NULL),
(123, 6, 'Trabajo, Tecnología y Sociedad', 3, '6', NULL, '2do Cuatrimestre', NULL),
(124, 4, 'Administración de las organizaciones', 1, '4', NULL, 'Anual', NULL),
(125, 4, 'Psicología Laboral', 1, '4', NULL, 'Anual', NULL),
(126, 4, 'Física I', 1, '4', NULL, 'Anual', NULL),
(127, 4, 'Química I', 1, '4', NULL, 'Anual', NULL),
(128, 4, 'Medio de Representación', 1, '4', NULL, 'Anual', NULL),
(129, 4, 'Medicina del Trabajo I', 1, '4', NULL, 'Anual', NULL),
(130, 4, 'Seguridad 1', 1, '4', NULL, 'Anual', NULL),
(131, 4, 'Derecho del Trabajo', 1, '4', NULL, 'Anual', NULL),
(132, 4, 'Práctica Profesionalizante I', 1, '4', NULL, 'Anual', NULL),
(133, 4, 'Estadística', 2, '4', NULL, 'Anual', NULL),
(134, 4, 'Física II', 2, '4', NULL, 'Anual', NULL),
(135, 4, 'Química II', 2, '4', NULL, 'Anual', NULL),
(136, 4, 'Ingles Tecnico', 2, '4', NULL, 'Anual', NULL),
(137, 4, 'Ergonomía', 2, '4', NULL, 'Anual', NULL),
(138, 4, 'Seguridad II', 2, '4', NULL, 'Anual', NULL),
(139, 4, 'Higiene Laboral y Medio Ambiente I', 2, '4', NULL, 'Anual', NULL),
(140, 4, 'Medicina del Trabajo II', 2, '4', NULL, 'Anual', NULL),
(141, 4, 'Práctica Profesionalizante II', 2, '4', NULL, 'Anual', NULL),
(142, 4, 'Comunicacion y Administracion de Medios', 3, '4', NULL, 'Anual', NULL),
(143, 4, 'Capacitación de Personal', 3, '4', NULL, 'Anual', NULL),
(144, 4, 'Seguridad III', 3, '4', NULL, 'Anual', NULL),
(145, 4, 'Higiene Laboral y Medio Ambiente II', 3, '4', NULL, 'Anual', NULL),
(146, 4, 'Control de Contaminación', 3, '4', NULL, 'Anual', NULL),
(147, 4, 'Práctica Profesionalizante III', 3, '4', NULL, 'Anual', NULL),
(148, 7, 'Derecho', 1, '7', NULL, 'Anual', NULL),
(149, 7, 'Inglés I', 1, '7', NULL, 'Anual', NULL),
(150, 7, 'Principios de Administración', 1, '7', NULL, 'Anual', NULL),
(151, 7, 'Economía', 1, '7', NULL, 'Anual', NULL),
(152, 7, 'Fundamentos de Matemática', 1, '7', NULL, 'Anual', NULL),
(153, 7, 'Principios de Contabilidad', 1, '7', NULL, 'Anual', NULL),
(154, 7, 'Gestión Administrativo Contable', 1, '7', NULL, 'Anual', NULL),
(155, 7, 'Prácticas Profesionalizantes I', 1, '7', NULL, 'Anual', NULL),
(156, 7, 'Inglés II', 2, '7', NULL, 'Anual', NULL),
(157, 7, 'Tecnologías y Sistemas para Administración', 2, '7', NULL, 'Anual', NULL),
(158, 7, 'Matemática para Administración', 2, '7', NULL, 'Anual', NULL),
(159, 7, 'Derecho Laboral', 2, '7', NULL, 'Anual', NULL),
(160, 7, 'Derecho Comercial', 2, '7', NULL, 'Anual', NULL),
(161, 7, 'Contabilidad de Gestión', 2, '7', NULL, 'Anual', NULL),
(162, 7, 'Costos y Planificación', 2, '7', NULL, 'Anual', NULL),
(163, 7, 'Matemática Financiera', 2, '7', NULL, 'Anual', NULL),
(164, 7, 'Prácticas Profesionalizantes II', 2, '7', NULL, 'Anual', NULL),
(165, 7, 'Administración Financiera', 3, '7', NULL, 'Anual', NULL),
(166, 7, 'Administración Estratégica y Control de Gestión', 3, '7', NULL, 'Anual', NULL),
(167, 7, 'Técnica Impositiva y Laboral', 3, '7', NULL, 'Anual', NULL),
(168, 7, 'Régimen Tributario', 3, '7', NULL, 'Anual', NULL),
(169, 7, 'Gestión de Estados Contables', 3, '7', NULL, 'Anual', NULL),
(170, 7, 'Finanzas de Empresas', 3, '7', NULL, 'Anual', NULL),
(171, 7, 'Prácticas Profesionalizantes III', 3, '7', NULL, 'Anual', NULL),
(172, 10, 'Inglés I', 1, '10', NULL, 'Anual', NULL),
(173, 10, 'Informática', 1, '10', NULL, 'Anual', NULL),
(174, 10, 'Historia de las Instituciones Argentinas  I', 1, '10', NULL, 'Anual', NULL),
(175, 10, 'Antropología cultural', 1, '10', NULL, 'Anual', NULL),
(176, 10, 'Psicologia de grupos e institución', 1, '10', NULL, 'Anual', NULL),
(177, 10, 'Portugues I', 1, '10', NULL, 'Anual', NULL),
(178, 10, 'Ceremonial y protocolo I', 1, '10', NULL, 'Anual', NULL),
(179, 10, 'Redacción formal', 1, '10', NULL, 'Anual', NULL),
(180, 10, 'Comportamiento Social', 1, '10', NULL, 'Anual', NULL),
(181, 10, 'Práctica profesional I', 1, '10', NULL, 'Anual', NULL),
(182, 10, 'Inglés II', 2, '10', NULL, 'Anual', NULL),
(183, 10, 'Historia de la cultura universal', 2, '10', NULL, 'Anual', NULL),
(184, 10, 'Historia de las Instituciones Argentinas II', 2, '10', NULL, 'Anual', NULL),
(185, 10, 'Informática aplicada', 2, '10', NULL, 'Anual', NULL),
(186, 10, 'Portugues II', 2, '10', NULL, 'Anual', NULL),
(187, 10, 'Ceremonial y protocolo II', 2, '10', NULL, 'Anual', NULL),
(188, 10, 'Medios de comunicación y protocolo', 2, '10', NULL, 'Anual', NULL),
(189, 10, 'Práctica profesional II', 2, '10', NULL, 'Anual', NULL),
(190, 10, 'Inglés III', 3, '10', NULL, 'Anual', NULL),
(191, 10, 'Oratoria y locución', 3, '10', NULL, 'Anual', NULL),
(192, 10, 'Relaciones públicas', 3, '10', NULL, 'Anual', NULL),
(193, 10, 'Ceremonial y protocolo III', 3, '10', NULL, 'Anual', NULL),
(194, 10, 'Práctica profesional III', 3, '10', NULL, 'Anual', NULL),
(195, 5, 'Cominicacion', 1, '5', NULL, 'Anual', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencia`
--

CREATE TABLE `asistencia` (
  `id` int(11) NOT NULL,
  `cursada_id` int(11) NOT NULL,
  `observacion` varchar(100) DEFAULT NULL,
  `presentismo_id` int(11) NOT NULL,
  `clase_horario_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `asistencia`
--

INSERT INTO `asistencia` (`id`, `cursada_id`, `observacion`, `presentismo_id`, `clase_horario_id`) VALUES
(1, 1, NULL, 1, 1),
(2, 2, NULL, 1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carreras`
--

CREATE TABLE `carreras` (
  `id` int(11) NOT NULL,
  `estudiante_id_id` int(11) DEFAULT NULL,
  `tecnicatura_id_id` int(11) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT NULL,
  `inicio` date DEFAULT NULL,
  `fin` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `carreras`
--

INSERT INTO `carreras` (`id`, `estudiante_id_id`, `tecnicatura_id_id`, `estado`, `inicio`, `fin`) VALUES
(1, 2, 1, 1, '2023-01-01', NULL),
(2, 3, 1, 1, '2023-03-01', NULL),
(3, 4, 1, 1, '2024-01-01', NULL),
(4, 5, 1, 1, '2024-01-01', NULL),
(5, 6, 1, 1, '2025-01-01', NULL),
(6, 7, 1, 1, '2025-01-01', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clase_horario`
--

CREATE TABLE `clase_horario` (
  `id` int(11) NOT NULL,
  `curso_id` int(11) DEFAULT NULL,
  `modalidad_id` int(11) DEFAULT NULL,
  `horario_id` int(11) DEFAULT NULL,
  `fecha` datetime NOT NULL,
  `hora_inicio_custom` datetime DEFAULT NULL,
  `hora_fin_custom` datetime DEFAULT NULL,
  `tipo` tinyint(1) DEFAULT NULL,
  `observacion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clase_horario`
--

INSERT INTO `clase_horario` (`id`, `curso_id`, `modalidad_id`, `horario_id`, `fecha`, `hora_inicio_custom`, `hora_fin_custom`, `tipo`, `observacion`) VALUES
(1, 1, 1, 1, '2025-09-22 13:53:31', NULL, NULL, 0, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comision`
--

CREATE TABLE `comision` (
  `id` int(11) NOT NULL,
  `turno_id` int(11) NOT NULL,
  `tecnicatura_id` int(11) NOT NULL,
  `anio` int(11) NOT NULL,
  `comision` varchar(5) NOT NULL,
  `estado` tinyint(1) DEFAULT NULL,
  `ciclo_lectivo` varchar(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `comision`
--

INSERT INTO `comision` (`id`, `turno_id`, `tecnicatura_id`, `anio`, `comision`, `estado`, `ciclo_lectivo`) VALUES
(1, 1, 1, 1, '1ra', 1, '2025'),
(2, 1, 1, 2, '1ra', 1, '2024'),
(3, 1, 1, 3, '1ra', 1, '2025'),
(4, 1, 1, 1, '1ra', 0, '2025'),
(5, 1, 2, 1, '1ra', 1, '2025');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `correlativa`
--

CREATE TABLE `correlativa` (
  `id` int(11) NOT NULL,
  `asignatura_id` int(11) NOT NULL,
  `motivo` varchar(10) NOT NULL,
  `correlativa_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cursada`
--

CREATE TABLE `cursada` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) DEFAULT NULL,
  `modalidad_id` int(11) NOT NULL,
  `condicion` varchar(15) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `estado` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cursada`
--

INSERT INTO `cursada` (`id`, `alumno_id`, `modalidad_id`, `condicion`, `curso_id`, `estado`) VALUES
(1, 2, 1, 'libre', 1, 'aprobado-final'),
(2, 3, 1, 'libre', 1, 'aprobado-final'),
(3, 2, 1, 'regular', 2, 'Promoción'),
(4, 3, 1, 'regular', 2, 'Promoción'),
(5, 2, 1, 'regular', 9, 'Final'),
(6, 3, 1, 'regular', 9, 'Final'),
(7, 2, 1, 'regular', 17, 'Promoción'),
(8, 3, 1, 'regular', 17, 'Promoción'),
(9, 12, 2, 'itinerante', 10, 'Final'),
(10, 13, 2, 'itinerante', 10, 'Final'),
(11, 14, 1, 'itinerante', 10, 'Final'),
(12, 2, 1, 'regular', 1, 'aprobado-promoc'),
(13, 2, 2, 'regular', 1, 'aprobado-final'),
(14, 2, 1, 'libre', 1, 'cursando');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cursada_docente`
--

CREATE TABLE `cursada_docente` (
  `id` int(11) NOT NULL,
  `revista_id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `licencia` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cursada_docente`
--

INSERT INTO `cursada_docente` (`id`, `revista_id`, `curso_id`, `licencia`) VALUES
(1, 2, 1, 0),
(2, 2, 9, 0),
(3, 2, 17, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `curso`
--

CREATE TABLE `curso` (
  `id` int(11) NOT NULL,
  `asignatura_id` int(11) NOT NULL,
  `comision_id` int(11) NOT NULL,
  `cupof` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `curso`
--

INSERT INTO `curso` (`id`, `asignatura_id`, `comision_id`, `cupof`) VALUES
(1, 1, 1, '1000'),
(2, 2, 1, '1001'),
(3, 3, 1, '1002'),
(4, 13, 1, '1003'),
(5, 14, 1, '1004'),
(6, 15, 1, '1005'),
(7, 16, 1, '1006'),
(8, 17, 1, '1007'),
(9, 4, 2, '1008'),
(10, 5, 2, '1009'),
(11, 6, 2, '1010'),
(12, 10, 2, '1011'),
(13, 18, 2, '1012'),
(14, 20, 2, '1013'),
(15, 21, 2, '1014'),
(16, 19, 2, '1015'),
(17, 7, 3, '1016'),
(18, 8, 3, '1017'),
(19, 9, 3, '1018'),
(20, 22, 3, '1019'),
(21, 23, 3, '1020'),
(22, 24, 3, '1021'),
(23, 25, 3, '1022'),
(24, 1, 1, '222');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `docente`
--

CREATE TABLE `docente` (
  `id` int(11) NOT NULL,
  `persona_id` int(11) NOT NULL,
  `foja` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `docente`
--

INSERT INTO `docente` (`id`, `persona_id`, `foja`) VALUES
(1, 12, 'A21'),
(2, 15, '1'),
(3, 14, '2');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `doctrine_migration_versions`
--

CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluacion`
--

CREATE TABLE `evaluacion` (
  `id` int(11) NOT NULL,
  `curso_id` int(11) DEFAULT NULL,
  `descripcion` varchar(100) NOT NULL,
  `fecha` datetime NOT NULL,
  `cuatrimestre` varchar(15) DEFAULT NULL,
  `recuperatorio_id` int(11) DEFAULT NULL,
  `tipo` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `evaluacion`
--

INSERT INTO `evaluacion` (`id`, `curso_id`, `descripcion`, `fecha`, `cuatrimestre`, `recuperatorio_id`, `tipo`) VALUES
(1, 3, 'Unidad 1 Algoritmos', '2023-04-03 18:44:00', '1er', NULL, 'parcial'),
(2, 3, 'Unidad 1 Rec Algoritmos', '2023-10-03 18:46:00', '1er', 1, 'recuperatorio'),
(3, 1, 'Unidad 5 Algoritmos', '2023-07-03 18:46:00', '2do', NULL, 'parcial'),
(4, 1, 'Unidad 5 Rec Algoritmos', '2023-11-03 18:47:00', '2do', 3, 'recuperatorio'),
(5, 1, 'Trabajo Final', '2023-11-30 18:48:00', '2do', NULL, 'trabajo_practico'),
(6, 9, 'Unidad 1 Algoritmos', '2024-04-03 19:06:00', '1er', NULL, 'parcial'),
(7, 9, 'Trabajo P', '2024-06-03 19:06:00', '1er', NULL, 'trabajo_practico'),
(8, 9, 'Unidad 2', '2024-07-03 19:07:00', '2do', NULL, 'parcial'),
(9, 9, 'Unidad 2', '2024-11-03 19:07:00', '2do', 8, 'recuperatorio'),
(10, 17, 'Unidad 2', '2025-03-03 19:12:00', '1er', NULL, 'parcial'),
(11, 17, 'Unidad 2 Rec', '2025-04-03 19:12:00', '1er', 10, 'recuperatorio'),
(12, 17, 'Unidad 7', '2025-07-11 19:13:00', '2do', NULL, 'parcial'),
(13, 17, 'Unidad REC 7', '2025-09-11 19:13:00', '2do', 12, 'recuperatorio');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `examen_alumno`
--

CREATE TABLE `examen_alumno` (
  `id` int(11) NOT NULL,
  `cursada_id` int(11) DEFAULT NULL,
  `examen_final_id_id` int(11) DEFAULT NULL,
  `nota` varchar(10) DEFAULT NULL,
  `fecha_inscripcion` datetime NOT NULL,
  `condicion` varchar(15) DEFAULT NULL,
  `tomo` varchar(10) DEFAULT NULL,
  `folio` varchar(10) DEFAULT NULL,
  `otro_campo` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `examen_alumno`
--

INSERT INTO `examen_alumno` (`id`, `cursada_id`, `examen_final_id_id`, `nota`, `fecha_inscripcion`, `condicion`, `tomo`, `folio`, `otro_campo`) VALUES
(1, 1, 12, '10', '2025-10-21 01:57:31', 'p', NULL, NULL, NULL),
(2, 2, 12, NULL, '2025-10-21 01:57:31', NULL, NULL, NULL, NULL),
(3, 13, 12, NULL, '2025-10-21 01:59:16', NULL, NULL, NULL, NULL),
(4, 14, 12, NULL, '2025-10-21 01:59:16', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `examen_final`
--

CREATE TABLE `examen_final` (
  `id` int(11) NOT NULL,
  `presidente_id` int(11) NOT NULL,
  `fecha` datetime NOT NULL,
  `curso_id` int(11) DEFAULT NULL,
  `modalidad_mesa` varchar(30) NOT NULL,
  `vocal1_id` int(11) DEFAULT NULL,
  `vocal2_id` int(11) DEFAULT NULL,
  `condicion` varchar(15) NOT NULL,
  `folio` varchar(10) NOT NULL,
  `tomo` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `examen_final`
--

INSERT INTO `examen_final` (`id`, `presidente_id`, `fecha`, `curso_id`, `modalidad_mesa`, `vocal1_id`, `vocal2_id`, `condicion`, `folio`, `tomo`) VALUES
(9, 1, '2025-09-08 23:50:00', 1, 'po', 2, 3, 'regular', '782', 'aaah'),
(10, 2, '2025-10-10 20:00:00', 1, 'especial', 1, 3, 'libre', '4545', '55'),
(11, 2, '2025-12-25 11:00:00', 1, 'escrito', 1, 3, 'libre', '6', '6'),
(12, 2, '2025-12-30 12:00:00', 1, 'escrito', 1, 3, 'libre', '8', '8'),
(13, 3, '2025-11-10 10:30:00', 2, 'presecial', 1, 3, 'regular', '15', '41'),
(14, 2, '2025-02-10 10:30:00', 2, 'presecial', 1, 3, 'regular', '105', '56');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `habilitante`
--

CREATE TABLE `habilitante` (
  `id` int(11) NOT NULL,
  `titulo_id` int(11) NOT NULL,
  `docente_id` int(11) NOT NULL,
  `anio_egreso` int(11) NOT NULL,
  `promedio` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horario`
--

CREATE TABLE `horario` (
  `id` int(11) NOT NULL,
  `curso_id` int(11) DEFAULT NULL,
  `dia` varchar(30) NOT NULL,
  `horario_inicio` varchar(40) NOT NULL,
  `horario_fin` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `horario`
--

INSERT INTO `horario` (`id`, `curso_id`, `dia`, `horario_inicio`, `horario_fin`) VALUES
(1, 1, 'Lunes', '08:00:00', '10:00:00'),
(2, 1, 'Miércoles', '08:00:00', '10:00:00'),
(3, 1, 'Viernes', '08:00:00', '10:00:00'),
(4, 1, 'Martes', '10:00:00', '12:00:00'),
(5, 1, 'Jueves', '10:00:00', '12:00:00'),
(6, 15, 'Lunes', '08:00:00', '10:00:00'),
(7, 15, 'Miércoles', '08:00:00', '10:00:00'),
(8, 15, 'Viernes', '08:00:00', '10:00:00'),
(9, 15, 'Martes', '10:00:00', '12:00:00'),
(10, 15, 'Jueves', '10:00:00', '12:00:00'),
(11, 1, 'Jueves', '08:08', '10:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `instituto`
--

CREATE TABLE `instituto` (
  `id` int(11) NOT NULL,
  `localidad_id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `numero` varchar(50) NOT NULL,
  `url_instituto` varchar(100) DEFAULT NULL,
  `tipo` varchar(6) NOT NULL,
  `email` varchar(100) NOT NULL,
  `calle` varchar(100) NOT NULL,
  `altura` varchar(10) NOT NULL,
  `numero_cue` varchar(15) NOT NULL,
  `instituto` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `instituto`
--

INSERT INTO `instituto` (`id`, `localidad_id`, `nombre`, `numero`, `url_instituto`, `tipo`, `email`, `calle`, `altura`, `numero_cue`, `instituto`) VALUES
(1, 1, 'Crucero ARA General Belgrano', '12', 'www.i12.com.ar', 'centra', 'i12@abc.gob.ar', '7', '76', '60899400', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `localidad`
--

CREATE TABLE `localidad` (
  `id` int(11) NOT NULL,
  `provincia_id` int(11) NOT NULL,
  `region_id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `codigo_postal` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `localidad`
--

INSERT INTO `localidad` (`id`, `provincia_id`, `region_id`, `nombre`, `codigo_postal`) VALUES
(1, 1, 1, 'La Plata', '1900');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `messenger_messages`
--

CREATE TABLE `messenger_messages` (
  `id` bigint(20) NOT NULL,
  `body` longtext NOT NULL,
  `headers` longtext NOT NULL,
  `queue_name` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL,
  `available_at` datetime NOT NULL,
  `delivered_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modalidad`
--

CREATE TABLE `modalidad` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `modalidad`
--

INSERT INTO `modalidad` (`id`, `descripcion`) VALUES
(1, 'Presencial'),
(2, 'Remoto');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nota`
--

CREATE TABLE `nota` (
  `id` int(11) NOT NULL,
  `evaluacion_id` int(11) DEFAULT NULL,
  `cursada_id` int(11) DEFAULT NULL,
  `calificacion` varchar(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `nota`
--

INSERT INTO `nota` (`id`, `evaluacion_id`, `cursada_id`, `calificacion`) VALUES
(1, 1, 1, '10'),
(2, 1, 2, '10'),
(3, 2, 2, NULL),
(4, 3, 1, '10'),
(5, 4, 1, '5'),
(6, 3, 2, '10'),
(7, 5, 1, '10'),
(8, 5, 2, '10'),
(9, 6, 5, '10'),
(10, 6, 6, '10'),
(11, 7, 5, '4'),
(12, 7, 6, '4'),
(13, 8, 5, '6'),
(14, 8, 6, '7'),
(15, 9, 5, '9'),
(16, 10, 7, '6'),
(17, 10, 8, '7'),
(18, 11, 7, '7'),
(19, 11, 8, 'A'),
(20, 12, 7, '7'),
(21, 12, 8, '6'),
(22, 13, 8, '7'),
(23, 4, 2, NULL),
(24, 2, 1, '1'),
(25, 4, 12, '6');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pais`
--

CREATE TABLE `pais` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pais`
--

INSERT INTO `pais` (`id`, `descripcion`) VALUES
(1, 'Argentina');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `persona`
--

CREATE TABLE `persona` (
  `id` int(11) NOT NULL,
  `pais_id` int(11) NOT NULL,
  `localidad_id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `dni_pasaporte` varchar(20) NOT NULL,
  `genero` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(25) DEFAULT NULL,
  `partido` varchar(50) NOT NULL,
  `calle` varchar(100) NOT NULL,
  `numero` varchar(10) DEFAULT NULL,
  `piso` int(11) DEFAULT NULL,
  `departamento` varchar(2) DEFAULT NULL,
  `pasillo` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `persona`
--

INSERT INTO `persona` (`id`, `pais_id`, `localidad_id`, `nombre`, `apellido`, `fecha_nacimiento`, `dni_pasaporte`, `genero`, `email`, `telefono`, `partido`, `calle`, `numero`, `piso`, `departamento`, `pasillo`) VALUES
(1, 1, 1, 'Lautaro', 'Fernandez Puga', '2005-01-19', '46201477', 'masculino', 'lautaropuga@gmail.com', '+54 11 154280080', 'La Plata', 'Diag. 680', '90', NULL, NULL, NULL),
(2, 1, 1, 'Pedro A-123', 'Farias', '2005-01-01', '1001', 'masculino', 'pedro.farias@gmail.com', '+54 11 152281080', 'La Plata', 'Calle 1', '101', 1, 'A', '1'),
(3, 1, 1, 'Maria A-123', 'Gomez', '2005-03-15', '1002', 'femenino', 'maria.gomez@gmail.com', '+54 11 154234080', 'Quilmes', 'Calle 2', '202', 2, 'B', '1'),
(4, 1, 1, 'Juan', 'Lopez', '2005-07-21', '1003', 'masculino', 'juan.lopez@gmail.com', '+54 11 154281234', 'Avellaneda', 'Calle 3', '303', NULL, '', ''),
(5, 1, 1, 'Carla', 'Martinez', '2005-11-02', '1004', 'femenino', 'carla.martinez@gmail.com', '+54 11 154123480', 'Berazategui', 'Calle 4', '404', 4, 'D', '3'),
(6, 1, 1, 'Diego ', 'Fernandez', '2005-09-09', '1005', 'masculino', 'diego.fernandez@gmail.com', '+54 11 151273412', 'Lanus', 'Calle 5', '505', NULL, '', ''),
(7, 1, 1, 'Laura ', 'Torres', '2005-12-25', '1006', 'femenino', 'laura.torres@gmail.com', '+54 11 159342425', 'Moron', 'Calle 6', '606', NULL, '', ''),
(8, 1, 1, 'Martin ', 'Diaz', '2005-04-18', '1007', 'masculino', 'martin.diaz@gmail.com', '+54 11 156874943', 'Merlo', 'Calle 7', '707', NULL, '', ''),
(9, 1, 1, 'Sofia', 'Ruiz', '2005-06-30', '1008', 'femenino', 'sofia.ruiz@gmail.com', '+54 11 158548233', 'Tigre', 'Calle 8', '808', NULL, '', ''),
(10, 1, 1, 'Pablo', 'Sanchez', '2005-10-05', '1009', 'masculino', 'pablo.sanchez@gmail.com', '+54 11 152347483', 'San Fernando', 'Calle 9', '909', NULL, '', ''),
(11, 1, 1, 'Lucia', 'Romero', '2005-01-12', '1010', 'femenino', 'lucia.romero@gmail.com', '+54 11 153463783', 'San Isidro', 'Calle 10', '1010', 10, 'J', '3'),
(12, 1, 1, 'Ignacio D-123', 'Puga', '1970-04-18', '1011', 'masculino', 'Ignacio@gmail.com', '+54 11 153547233', 'Merlo', 'Calle 7', '902', NULL, NULL, NULL),
(13, 1, 1, 'Rodrigo', 'Bueno', '1965-01-01', '17412154', 'otro', 'Rodribueno@yahoo.com.ar', '+5235642215', 'Guernica', 'Cambaceres', '412', NULL, NULL, NULL),
(14, 1, 1, 'Hernan', 'Crespo', '1965-01-01', '17165524', 'otro', 'crespo1965@gmail.com', '+542215457788', 'La Plata', '78', '787', NULL, NULL, NULL),
(15, 1, 1, 'Rocio', 'Rosales', '1965-01-01', '17156154', 'femenino', 'rochisales@aol.net', '+542215555555', 'La Plata', '75', '765', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presentismo`
--

CREATE TABLE `presentismo` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `presentismo`
--

INSERT INTO `presentismo` (`id`, `descripcion`) VALUES
(1, 'Presente'),
(2, 'Ausente'),
(3, 'Media falta'),
(4, 'Justificada'),
(5, 'Ausente justificado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `provincia`
--

CREATE TABLE `provincia` (
  `id` int(11) NOT NULL,
  `pais_id` int(11) NOT NULL,
  `descripcion` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `provincia`
--

INSERT INTO `provincia` (`id`, `pais_id`, `descripcion`) VALUES
(1, 1, 'Buenos Aires');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `region`
--

CREATE TABLE `region` (
  `id` int(11) NOT NULL,
  `numero` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `region`
--

INSERT INTO `region` (`id`, `numero`) VALUES
(1, 'La Plata');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `revista`
--

CREATE TABLE `revista` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(15) NOT NULL,
  `toma` date DEFAULT NULL,
  `cese` date DEFAULT NULL,
  `asignatura_id` int(11) DEFAULT NULL,
  `docente_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `revista`
--

INSERT INTO `revista` (`id`, `descripcion`, `toma`, `cese`, `asignatura_id`, `docente_id`) VALUES
(1, 'Suplente', '2025-10-07', NULL, 1, 1),
(2, 'Titular', '2025-10-07', NULL, 1, 2),
(3, 'Titular', '2025-10-07', NULL, 2, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id`, `nombre`) VALUES
(2, 'ROLE_ADMIN'),
(3, 'ROLE_DOCENTE'),
(5, 'ROLE_ESTUDIANTE'),
(4, 'ROLE_PRECEPTOR'),
(1, 'ROLE_SUPER_ADMIN');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tecnicatura`
--

CREATE TABLE `tecnicatura` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `duracion` int(11) NOT NULL,
  `cantidad_asignaturas` int(11) DEFAULT NULL,
  `numero_resolucion` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tecnicatura`
--

INSERT INTO `tecnicatura` (`id`, `nombre`, `duracion`, `cantidad_asignaturas`, `numero_resolucion`) VALUES
(1, 'TECNICATURA SUPERIOR EN ANÁLISIS DE SISTEMAS', 3, 23, '6790/19'),
(2, 'TECNICATURA SUPERIOR EN DESARROLLO DE SOFTWARE', 3, 22, '5847/19'),
(4, 'TECNICATURA SUPERIOR EN HIGIENE Y SEGURIDAD EN EL TRABAJO', 3, 24, '320/13'),
(5, 'TECNICATURA SUPERIOR EN INTERNET DE LAS COSAS Y SISTEMAS EMBEBIDOS', 3, 23, '3780/22'),
(6, 'TECNICATURA SUPERIOR EN CIENCIA DE DATOS E INTELIGENCIA ARTIFICIAL', 3, 22, '2730/22'),
(7, 'TECNICATURA SUPERIOR EN ADMINISTRACIÓN CONTABLE', 3, 24, '455/23'),
(8, 'CERTIFICADO SUPERIOR EN SALUD Y SEGURIDAD OCUPACIONAL EN EL TRABAJO EN LOS ESTABLECIMIENTOS DE SALUD', 3, 7, '302/10'),
(9, 'TECNICATURA SUPERIOR EN ADMINISTRACIÓN FINANCIERA', 3, 24, '456/23'),
(10, 'TECNICATURA SUPERIOR EN CEREMONIAL Y PROTOCOLO', 3, 25, '1623/04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `telefono`
--

CREATE TABLE `telefono` (
  `id` int(11) NOT NULL,
  `instituto_id` int(11) NOT NULL,
  `numero` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `titulo`
--

CREATE TABLE `titulo` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `institucion` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `turno`
--

CREATE TABLE `turno` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(16) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `turno`
--

INSERT INTO `turno` (`id`, `descripcion`) VALUES
(1, 'Mañana'),
(2, 'Tarde'),
(3, 'Noche');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `email` varchar(180) NOT NULL,
  `password` varchar(255) NOT NULL,
  `persona_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `user`
--

INSERT INTO `user` (`id`, `email`, `password`, `persona_id`) VALUES
(1, 'admin@admin.i12', '$2y$13$1fEHMaJL6/AbCGS8RUUqyuoM3TCIWDcucW0llOIz1cOHY8g8prQ26', NULL),
(2, 'lautaropuga@gmail.com', '$2y$13$cuydtc5XeZoCo/7M3U.DxexouQ.OxXwBdQEio5MUqrnMu0ON5UPRe', 1),
(3, 'pedro.farias@gmail.com', 'pedro.farias@gmail.com', 2),
(4, 'maria.gomez@gmail.com', 'maria.gomez@gmail.com', 3),
(5, 'juan.lopez@gmail.com', 'juan.lopez@gmail.com', 4),
(6, 'carla.martinez@gmail.com', 'carla.martinez@gmail.com', 5),
(7, 'diego.fernandez@gmail.com', 'diego.fernandez@gmail.com', 6),
(8, 'laura.torres@gmail.com', 'laura.torres@gmail.com', 7),
(9, 'martin.diaz@gmail.com', 'martin.diaz@gmail.com', 8),
(10, 'sofia.ruiz@gmail.com', 'sofia.ruiz@gmail.com', 9),
(11, 'pablo.sanchez@gmail.com', 'pablo.sanchez@gmail.com', 10),
(12, 'lucia.romero@gmail.com', 'lucia.romero@gmail.com', 11),
(13, 'Ignacio@gmail.com', '$2y$13$tGy0eCP7WNAHpHxngM1Qh.cVbmso87sfDshMXVe77n1YF4VdDHY5m', 12);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_rol`
--

CREATE TABLE `user_rol` (
  `user_id` int(11) NOT NULL,
  `rol_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `user_rol`
--

INSERT INTO `user_rol` (`user_id`, `rol_id`) VALUES
(1, 1),
(1, 2),
(2, 5),
(3, 5),
(4, 5),
(5, 5),
(6, 5),
(7, 5),
(8, 5),
(9, 5),
(10, 5),
(11, 5),
(12, 5),
(13, 3);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumno`
--
ALTER TABLE `alumno`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_1435D52DF5F88DB9` (`persona_id`);

--
-- Indices de la tabla `asignatura`
--
ALTER TABLE `asignatura`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_9243D6CEE2D74A4D` (`tecnicatura_id`);

--
-- Indices de la tabla `asistencia`
--
ALTER TABLE `asistencia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_D8264A8DE51B8CF2` (`cursada_id`),
  ADD KEY `IDX_D8264A8DB547181D` (`presentismo_id`),
  ADD KEY `IDX_D8264A8D1C714B04` (`clase_horario_id`);

--
-- Indices de la tabla `carreras`
--
ALTER TABLE `carreras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_3D18E16AF3F9BD2A` (`estudiante_id_id`),
  ADD KEY `IDX_3D18E16AC223BB9` (`tecnicatura_id_id`);

--
-- Indices de la tabla `clase_horario`
--
ALTER TABLE `clase_horario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_F8F70FA487CB4A1F` (`curso_id`),
  ADD KEY `IDX_F8F70FA41E092B9F` (`modalidad_id`),
  ADD KEY `IDX_F8F70FA44959F1BA` (`horario_id`);

--
-- Indices de la tabla `comision`
--
ALTER TABLE `comision`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_1013896F69C5211E` (`turno_id`),
  ADD KEY `IDX_1013896FE2D74A4D` (`tecnicatura_id`);

--
-- Indices de la tabla `correlativa`
--
ALTER TABLE `correlativa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_501CD9D2C5C70C5B` (`asignatura_id`),
  ADD KEY `IDX_501CD9D2ACB70627` (`correlativa_id`);

--
-- Indices de la tabla `cursada`
--
ALTER TABLE `cursada`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_F474F7D3FC28E5EE` (`alumno_id`),
  ADD KEY `IDX_F474F7D31E092B9F` (`modalidad_id`),
  ADD KEY `IDX_F474F7D387CB4A1F` (`curso_id`);

--
-- Indices de la tabla `cursada_docente`
--
ALTER TABLE `cursada_docente`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_8D9BE23BE8ADDD3D` (`revista_id`),
  ADD KEY `IDX_8D9BE23B87CB4A1F` (`curso_id`);

--
-- Indices de la tabla `curso`
--
ALTER TABLE `curso`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_CA3B40ECC5C70C5B` (`asignatura_id`),
  ADD KEY `IDX_CA3B40EC4B352BE1` (`comision_id`);

--
-- Indices de la tabla `docente`
--
ALTER TABLE `docente`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_FD9FCFA4F5F88DB9` (`persona_id`);

--
-- Indices de la tabla `doctrine_migration_versions`
--
ALTER TABLE `doctrine_migration_versions`
  ADD PRIMARY KEY (`version`);

--
-- Indices de la tabla `evaluacion`
--
ALTER TABLE `evaluacion`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_DEEDCA5353A7D909` (`recuperatorio_id`),
  ADD KEY `IDX_DEEDCA5387CB4A1F` (`curso_id`);

--
-- Indices de la tabla `examen_alumno`
--
ALTER TABLE `examen_alumno`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_2852854F68C84212` (`examen_final_id_id`),
  ADD KEY `IDX_2852854FE51B8CF2` (`cursada_id`);

--
-- Indices de la tabla `examen_final`
--
ALTER TABLE `examen_final`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_8861EFE287CB4A1F` (`curso_id`),
  ADD KEY `IDX_8861EFE298D88FCB` (`vocal1_id`),
  ADD KEY `IDX_8861EFE28A6D2025` (`vocal2_id`),
  ADD KEY `IDX_8861EFE297B7E846` (`presidente_id`);

--
-- Indices de la tabla `habilitante`
--
ALTER TABLE `habilitante`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_DA63DA0861AD3496` (`titulo_id`),
  ADD KEY `IDX_DA63DA0894E27525` (`docente_id`);

--
-- Indices de la tabla `horario`
--
ALTER TABLE `horario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_E25853A387CB4A1F` (`curso_id`);

--
-- Indices de la tabla `instituto`
--
ALTER TABLE `instituto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_2A805CCE67707C89` (`localidad_id`);

--
-- Indices de la tabla `localidad`
--
ALTER TABLE `localidad`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_4F68E0104E7121AF` (`provincia_id`),
  ADD KEY `IDX_4F68E01098260155` (`region_id`);

--
-- Indices de la tabla `messenger_messages`
--
ALTER TABLE `messenger_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_75EA56E0FB7336F0` (`queue_name`),
  ADD KEY `IDX_75EA56E0E3BD61CE` (`available_at`),
  ADD KEY `IDX_75EA56E016BA31DB` (`delivered_at`);

--
-- Indices de la tabla `modalidad`
--
ALTER TABLE `modalidad`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `nota`
--
ALTER TABLE `nota`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_C8D03E0DE715F406` (`evaluacion_id`),
  ADD KEY `IDX_C8D03E0DE51B8CF2` (`cursada_id`);

--
-- Indices de la tabla `pais`
--
ALTER TABLE `pais`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `persona`
--
ALTER TABLE `persona`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_51E5B69BC604D5C6` (`pais_id`),
  ADD KEY `IDX_51E5B69B67707C89` (`localidad_id`);

--
-- Indices de la tabla `presentismo`
--
ALTER TABLE `presentismo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `provincia`
--
ALTER TABLE `provincia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_D39AF213C604D5C6` (`pais_id`);

--
-- Indices de la tabla `region`
--
ALTER TABLE `region`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `revista`
--
ALTER TABLE `revista`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_A94F1646C5C70C5B` (`asignatura_id`),
  ADD KEY `IDX_A94F164694E27525` (`docente_id`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_E553F373A909126` (`nombre`);

--
-- Indices de la tabla `tecnicatura`
--
ALTER TABLE `tecnicatura`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `telefono`
--
ALTER TABLE `telefono`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_C1E70A7F6C6EF28` (`instituto_id`);

--
-- Indices de la tabla `titulo`
--
ALTER TABLE `titulo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `turno`
--
ALTER TABLE `turno`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_8D93D649E7927C74` (`email`),
  ADD UNIQUE KEY `UNIQ_8D93D649F5F88DB9` (`persona_id`);

--
-- Indices de la tabla `user_rol`
--
ALTER TABLE `user_rol`
  ADD PRIMARY KEY (`user_id`,`rol_id`),
  ADD KEY `IDX_E5435EBCA76ED395` (`user_id`),
  ADD KEY `IDX_E5435EBC4BAB96C` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alumno`
--
ALTER TABLE `alumno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `asignatura`
--
ALTER TABLE `asignatura`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=196;

--
-- AUTO_INCREMENT de la tabla `asistencia`
--
ALTER TABLE `asistencia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `carreras`
--
ALTER TABLE `carreras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `clase_horario`
--
ALTER TABLE `clase_horario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `comision`
--
ALTER TABLE `comision`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `correlativa`
--
ALTER TABLE `correlativa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cursada`
--
ALTER TABLE `cursada`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `cursada_docente`
--
ALTER TABLE `cursada_docente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `curso`
--
ALTER TABLE `curso`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `docente`
--
ALTER TABLE `docente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `evaluacion`
--
ALTER TABLE `evaluacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `examen_alumno`
--
ALTER TABLE `examen_alumno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `examen_final`
--
ALTER TABLE `examen_final`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `habilitante`
--
ALTER TABLE `habilitante`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `horario`
--
ALTER TABLE `horario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `instituto`
--
ALTER TABLE `instituto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `localidad`
--
ALTER TABLE `localidad`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `messenger_messages`
--
ALTER TABLE `messenger_messages`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `modalidad`
--
ALTER TABLE `modalidad`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `nota`
--
ALTER TABLE `nota`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `pais`
--
ALTER TABLE `pais`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `persona`
--
ALTER TABLE `persona`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `presentismo`
--
ALTER TABLE `presentismo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `provincia`
--
ALTER TABLE `provincia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `region`
--
ALTER TABLE `region`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `revista`
--
ALTER TABLE `revista`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `tecnicatura`
--
ALTER TABLE `tecnicatura`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `telefono`
--
ALTER TABLE `telefono`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `titulo`
--
ALTER TABLE `titulo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `turno`
--
ALTER TABLE `turno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alumno`
--
ALTER TABLE `alumno`
  ADD CONSTRAINT `FK_1435D52DF5F88DB9` FOREIGN KEY (`persona_id`) REFERENCES `persona` (`id`);

--
-- Filtros para la tabla `asignatura`
--
ALTER TABLE `asignatura`
  ADD CONSTRAINT `FK_9243D6CEE2D74A4D` FOREIGN KEY (`tecnicatura_id`) REFERENCES `tecnicatura` (`id`);

--
-- Filtros para la tabla `asistencia`
--
ALTER TABLE `asistencia`
  ADD CONSTRAINT `FK_D8264A8D1C714B04` FOREIGN KEY (`clase_horario_id`) REFERENCES `clase_horario` (`id`),
  ADD CONSTRAINT `FK_D8264A8DB547181D` FOREIGN KEY (`presentismo_id`) REFERENCES `presentismo` (`id`),
  ADD CONSTRAINT `FK_D8264A8DE51B8CF2` FOREIGN KEY (`cursada_id`) REFERENCES `cursada` (`id`);

--
-- Filtros para la tabla `carreras`
--
ALTER TABLE `carreras`
  ADD CONSTRAINT `FK_3D18E16AC223BB9` FOREIGN KEY (`tecnicatura_id_id`) REFERENCES `tecnicatura` (`id`),
  ADD CONSTRAINT `FK_3D18E16AF3F9BD2A` FOREIGN KEY (`estudiante_id_id`) REFERENCES `alumno` (`id`);

--
-- Filtros para la tabla `clase_horario`
--
ALTER TABLE `clase_horario`
  ADD CONSTRAINT `FK_F8F70FA41E092B9F` FOREIGN KEY (`modalidad_id`) REFERENCES `modalidad` (`id`),
  ADD CONSTRAINT `FK_F8F70FA44959F1BA` FOREIGN KEY (`horario_id`) REFERENCES `horario` (`id`),
  ADD CONSTRAINT `FK_F8F70FA487CB4A1F` FOREIGN KEY (`curso_id`) REFERENCES `curso` (`id`);

--
-- Filtros para la tabla `comision`
--
ALTER TABLE `comision`
  ADD CONSTRAINT `FK_1013896F69C5211E` FOREIGN KEY (`turno_id`) REFERENCES `turno` (`id`),
  ADD CONSTRAINT `FK_1013896FE2D74A4D` FOREIGN KEY (`tecnicatura_id`) REFERENCES `tecnicatura` (`id`);

--
-- Filtros para la tabla `correlativa`
--
ALTER TABLE `correlativa`
  ADD CONSTRAINT `FK_501CD9D2ACB70627` FOREIGN KEY (`correlativa_id`) REFERENCES `asignatura` (`id`),
  ADD CONSTRAINT `FK_501CD9D2C5C70C5B` FOREIGN KEY (`asignatura_id`) REFERENCES `asignatura` (`id`);

--
-- Filtros para la tabla `cursada`
--
ALTER TABLE `cursada`
  ADD CONSTRAINT `FK_F474F7D31E092B9F` FOREIGN KEY (`modalidad_id`) REFERENCES `modalidad` (`id`),
  ADD CONSTRAINT `FK_F474F7D387CB4A1F` FOREIGN KEY (`curso_id`) REFERENCES `curso` (`id`),
  ADD CONSTRAINT `FK_F474F7D3FC28E5EE` FOREIGN KEY (`alumno_id`) REFERENCES `alumno` (`id`);

--
-- Filtros para la tabla `cursada_docente`
--
ALTER TABLE `cursada_docente`
  ADD CONSTRAINT `FK_8D9BE23B87CB4A1F` FOREIGN KEY (`curso_id`) REFERENCES `curso` (`id`),
  ADD CONSTRAINT `FK_8D9BE23BE8ADDD3D` FOREIGN KEY (`revista_id`) REFERENCES `revista` (`id`);

--
-- Filtros para la tabla `curso`
--
ALTER TABLE `curso`
  ADD CONSTRAINT `FK_CA3B40EC4B352BE1` FOREIGN KEY (`comision_id`) REFERENCES `comision` (`id`),
  ADD CONSTRAINT `FK_CA3B40ECC5C70C5B` FOREIGN KEY (`asignatura_id`) REFERENCES `asignatura` (`id`);

--
-- Filtros para la tabla `docente`
--
ALTER TABLE `docente`
  ADD CONSTRAINT `FK_FD9FCFA4F5F88DB9` FOREIGN KEY (`persona_id`) REFERENCES `persona` (`id`);

--
-- Filtros para la tabla `evaluacion`
--
ALTER TABLE `evaluacion`
  ADD CONSTRAINT `FK_DEEDCA5353A7D909` FOREIGN KEY (`recuperatorio_id`) REFERENCES `evaluacion` (`id`),
  ADD CONSTRAINT `FK_DEEDCA5387CB4A1F` FOREIGN KEY (`curso_id`) REFERENCES `curso` (`id`);

--
-- Filtros para la tabla `examen_alumno`
--
ALTER TABLE `examen_alumno`
  ADD CONSTRAINT `FK_2852854F68C84212` FOREIGN KEY (`examen_final_id_id`) REFERENCES `examen_final` (`id`),
  ADD CONSTRAINT `FK_2852854FE51B8CF2` FOREIGN KEY (`cursada_id`) REFERENCES `cursada` (`id`);

--
-- Filtros para la tabla `examen_final`
--
ALTER TABLE `examen_final`
  ADD CONSTRAINT `FK_8861EFE287CB4A1F` FOREIGN KEY (`curso_id`) REFERENCES `curso` (`id`),
  ADD CONSTRAINT `FK_8861EFE28A6D2025` FOREIGN KEY (`vocal2_id`) REFERENCES `docente` (`id`),
  ADD CONSTRAINT `FK_8861EFE297B7E846` FOREIGN KEY (`presidente_id`) REFERENCES `docente` (`id`),
  ADD CONSTRAINT `FK_8861EFE298D88FCB` FOREIGN KEY (`vocal1_id`) REFERENCES `docente` (`id`);

--
-- Filtros para la tabla `habilitante`
--
ALTER TABLE `habilitante`
  ADD CONSTRAINT `FK_DA63DA0861AD3496` FOREIGN KEY (`titulo_id`) REFERENCES `titulo` (`id`),
  ADD CONSTRAINT `FK_DA63DA0894E27525` FOREIGN KEY (`docente_id`) REFERENCES `docente` (`id`);

--
-- Filtros para la tabla `horario`
--
ALTER TABLE `horario`
  ADD CONSTRAINT `FK_E25853A387CB4A1F` FOREIGN KEY (`curso_id`) REFERENCES `curso` (`id`);

--
-- Filtros para la tabla `instituto`
--
ALTER TABLE `instituto`
  ADD CONSTRAINT `FK_2A805CCE67707C89` FOREIGN KEY (`localidad_id`) REFERENCES `localidad` (`id`);

--
-- Filtros para la tabla `localidad`
--
ALTER TABLE `localidad`
  ADD CONSTRAINT `FK_4F68E0104E7121AF` FOREIGN KEY (`provincia_id`) REFERENCES `provincia` (`id`),
  ADD CONSTRAINT `FK_4F68E01098260155` FOREIGN KEY (`region_id`) REFERENCES `region` (`id`);

--
-- Filtros para la tabla `nota`
--
ALTER TABLE `nota`
  ADD CONSTRAINT `FK_C8D03E0DE51B8CF2` FOREIGN KEY (`cursada_id`) REFERENCES `cursada` (`id`),
  ADD CONSTRAINT `FK_C8D03E0DE715F406` FOREIGN KEY (`evaluacion_id`) REFERENCES `evaluacion` (`id`);

--
-- Filtros para la tabla `persona`
--
ALTER TABLE `persona`
  ADD CONSTRAINT `FK_51E5B69B67707C89` FOREIGN KEY (`localidad_id`) REFERENCES `localidad` (`id`),
  ADD CONSTRAINT `FK_51E5B69BC604D5C6` FOREIGN KEY (`pais_id`) REFERENCES `pais` (`id`);

--
-- Filtros para la tabla `provincia`
--
ALTER TABLE `provincia`
  ADD CONSTRAINT `FK_D39AF213C604D5C6` FOREIGN KEY (`pais_id`) REFERENCES `pais` (`id`);

--
-- Filtros para la tabla `revista`
--
ALTER TABLE `revista`
  ADD CONSTRAINT `FK_A94F164694E27525` FOREIGN KEY (`docente_id`) REFERENCES `docente` (`id`),
  ADD CONSTRAINT `FK_A94F1646C5C70C5B` FOREIGN KEY (`asignatura_id`) REFERENCES `asignatura` (`id`);

--
-- Filtros para la tabla `telefono`
--
ALTER TABLE `telefono`
  ADD CONSTRAINT `FK_C1E70A7F6C6EF28` FOREIGN KEY (`instituto_id`) REFERENCES `instituto` (`id`);

--
-- Filtros para la tabla `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `FK_8D93D649F5F88DB9` FOREIGN KEY (`persona_id`) REFERENCES `persona` (`id`);

--
-- Filtros para la tabla `user_rol`
--
ALTER TABLE `user_rol`
  ADD CONSTRAINT `FK_E5435EBC4BAB96C` FOREIGN KEY (`rol_id`) REFERENCES `rol` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_E5435EBCA76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
