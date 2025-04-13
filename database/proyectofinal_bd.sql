-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 13-04-2025 a las 05:21:11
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
-- Base de datos: `proyectofinal_bd`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `type` varchar(20) NOT NULL,
  `action` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `ip` varchar(50) DEFAULT NULL,
  `context` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `logs`
--

INSERT INTO `logs` (`id`, `date`, `type`, `action`, `message`, `username`, `ip`, `context`) VALUES
(134, '2025-04-06 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'SYSTEM', '::1', ''),
(135, '2025-04-06 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'SYSTEM', '::1', ''),
(136, '2025-04-06 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'SYSTEM', '::1', ''),
(137, '2025-04-06 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'SYSTEM', '::1', ''),
(138, '2025-04-06 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'SYSTEM', '::1', ''),
(139, '2025-04-07 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'SYSTEM', '::1', ''),
(140, '2025-04-07 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'SYSTEM', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(141, '2025-04-07 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'SYSTEM', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(142, '2025-04-07 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'SYSTEM', '::1', ''),
(143, '2025-04-07 06:00:00', 'AUTH', 'LOG IN', 'FAILURE', 'SYSTEM', '::1', '{\"username\":\"dsadsa\",\"ip\":\"::1\"}'),
(144, '2025-04-07 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'SYSTEM', '::1', ''),
(145, '2025-04-07 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'SYSTEM', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(146, '2025-04-07 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'SYSTEM', '::1', '{\"input\":\"sudo head readme.md\",\"output\":\"\\n\"}'),
(147, '2025-04-07 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'SYSTEM', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(148, '2025-04-07 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'SYSTEM', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(149, '2025-04-07 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'SYSTEM', '::1', ''),
(150, '2025-04-07 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'SYSTEM', '::1', ''),
(151, '2025-04-07 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'SYSTEM', '::1', ''),
(152, '2025-04-07 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(153, '2025-04-07 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(154, '2025-04-07 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(155, '2025-04-07 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(156, '2025-04-07 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(157, '2025-04-07 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(158, '2025-04-07 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(159, '2025-04-08 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(160, '2025-04-08 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(161, '2025-04-08 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(162, '2025-04-08 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(163, '2025-04-08 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(164, '2025-04-08 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(165, '2025-04-08 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(166, '2025-04-08 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(167, '2025-04-08 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(168, '2025-04-08 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"Aprender-Comandos\\ncaedco\\ndashboard\\nimg\\nproyectofinal\\nsistemasoperativos\\nterminal\\n\"}'),
(169, '2025-04-08 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(170, '2025-04-08 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(171, '2025-04-08 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(172, '2025-04-08 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'SYSTEM', '::1', '{\"input\":\"ls\",\"output\":\"bd\\nconfig\\nhandlers\\nindex.php\\nlogs\\nreadme.txt\\nutils\\nviews\\n\"}'),
(173, '2025-04-08 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'SYSTEM', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/terminal\\n\"}'),
(174, '2025-04-08 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'SYSTEM', '::1', ''),
(175, '2025-04-08 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(176, '2025-04-08 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(177, '2025-04-08 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(178, '2025-04-08 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(179, '2025-04-08 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(180, '2025-04-08 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(181, '2025-04-08 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(182, '2025-04-08 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(183, '2025-04-09 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(184, '2025-04-09 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(185, '2025-04-09 06:00:00', 'AUTH', 'LOG IN', 'FAILURE', 'SYSTEM', '::1', '{\"username\":\"zapataframe\",\"ip\":\"::1\"}'),
(186, '2025-04-09 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(187, '2025-04-09 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(188, '2025-04-09 06:00:00', 'AUTH', 'LOG IN', 'FAILURE', 'SYSTEM', '::1', '{\"username\":\"zapataframe\",\"ip\":\"::1\"}'),
(189, '2025-04-09 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(190, '2025-04-09 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(191, '2025-04-09 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(192, '2025-04-09 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(193, '2025-04-09 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(194, '2025-04-09 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(195, '2025-04-09 06:00:00', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(196, '2025-04-09 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(197, '2025-04-09 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(198, '2025-04-09 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(199, '2025-04-09 06:00:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(200, '2025-04-09 06:00:00', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(201, '2025-04-09 22:42:33', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(202, '2025-04-09 22:42:35', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(203, '2025-04-09 23:29:46', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(204, '2025-04-09 23:29:53', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(205, '2025-04-09 23:35:03', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(206, '2025-04-09 23:35:04', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nhome\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(207, '2025-04-09 23:57:02', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nhome\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(208, '2025-04-09 23:57:03', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(209, '2025-04-10 00:30:47', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(210, '2025-04-10 00:32:51', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(211, '2025-04-10 00:32:52', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(212, '2025-04-10 00:33:10', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(213, '2025-04-10 00:33:12', 'AUTH', 'LOG IN', 'FAILURE', 'SYSTEM', '::1', '{\"username\":\"zapataframe\",\"ip\":\"::1\"}'),
(214, '2025-04-10 00:33:26', 'AUTH', 'LOG IN', 'SUCCESS', 'mario.dev', '::1', ''),
(215, '2025-04-10 00:34:44', 'SHELL', 'COMMAND', 'SUCCESS', 'mario.dev', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(216, '2025-04-10 00:34:47', 'SHELL', 'COMMAND', 'SUCCESS', 'mario.dev', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(217, '2025-04-10 00:34:56', 'AUTH', 'LOG OUT', 'SUCCESS', 'mario.dev', '::1', ''),
(218, '2025-04-10 00:35:09', 'AUTH', 'LOG IN', 'SUCCESS', 'mario.dev', '::1', ''),
(219, '2025-04-10 12:47:56', 'AUTH', 'LOG IN', 'SUCCESS', 'mario.dev', '::1', ''),
(220, '2025-04-10 13:04:13', 'SHELL', 'COMMAND', 'SUCCESS', 'mario.dev', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(221, '2025-04-10 13:28:57', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"elpepe\"}'),
(222, '2025-04-10 13:31:41', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"1321312312\"}'),
(223, '2025-04-10 23:58:59', 'AUTH', 'LOG IN', 'SUCCESS', 'mario.dev', '::1', ''),
(224, '2025-04-11 00:15:16', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"32131231231\"}'),
(225, '2025-04-11 00:15:36', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"pepe\"}'),
(226, '2025-04-11 00:16:35', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"123\"}'),
(227, '2025-04-11 00:17:00', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"123\"}'),
(228, '2025-04-11 00:17:58', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"123\"}'),
(229, '2025-04-11 00:18:29', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"zapata\"}'),
(230, '2025-04-11 00:18:47', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"prueba\"}'),
(231, '2025-04-11 00:19:33', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"prueba\"}'),
(232, '2025-04-11 00:20:24', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"sss\"}'),
(233, '2025-04-11 00:20:31', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"dddd\"}'),
(234, '2025-04-11 00:29:12', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"\"}'),
(235, '2025-04-11 00:29:47', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"\"}'),
(236, '2025-04-11 00:29:55', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"\"}'),
(237, '2025-04-11 00:44:22', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"51\"}'),
(238, '2025-04-11 00:44:26', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"50\"}'),
(239, '2025-04-11 00:44:30', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"49\"}'),
(240, '2025-04-11 00:44:34', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"48\"}'),
(241, '2025-04-11 00:44:38', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"47\"}'),
(242, '2025-04-11 00:44:42', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"46\"}'),
(243, '2025-04-11 00:44:46', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"45\"}'),
(244, '2025-04-11 00:44:50', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"44\"}'),
(245, '2025-04-11 00:44:55', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"43\"}'),
(246, '2025-04-11 00:44:58', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"42\"}'),
(247, '2025-04-11 00:45:02', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"41\"}'),
(248, '2025-04-11 00:45:05', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"40\"}'),
(249, '2025-04-11 00:45:09', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"39\"}'),
(250, '2025-04-11 00:45:12', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"38\"}'),
(251, '2025-04-11 00:45:17', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"37\"}'),
(252, '2025-04-11 00:45:21', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"36\"}'),
(253, '2025-04-11 00:45:24', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"35\"}'),
(254, '2025-04-11 00:45:29', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"34\"}'),
(255, '2025-04-11 00:46:50', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"zapataframe\"}'),
(256, '2025-04-11 00:46:59', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"52\"}'),
(257, '2025-04-11 00:49:28', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"zapataframe\"}'),
(258, '2025-04-11 00:50:12', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"diegoaguilarz\"}'),
(259, '2025-04-11 00:52:10', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"123\"}'),
(260, '2025-04-11 00:52:15', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"123\"}'),
(261, '2025-04-11 00:52:21', 'AUTH', 'REGISTER', 'SUCCESS', 'mario.dev', '::1', '{\"username\":\"123\"}'),
(262, '2025-04-11 00:53:46', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"57\"}'),
(263, '2025-04-11 00:53:50', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"56\"}'),
(264, '2025-04-11 00:53:52', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"55\"}'),
(265, '2025-04-11 00:53:55', 'AUTH', 'DELETE', 'SUCCESS', 'mario.dev', '::1', '{\"id\":\"54\"}'),
(266, '2025-04-11 02:19:16', 'SHELL', 'COMMAND', 'SUCCESS', 'mario.dev', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(267, '2025-04-11 02:19:48', 'SHELL', 'COMMAND', 'SUCCESS', 'mario.dev', '::1', '{\"input\":\"sudo ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(268, '2025-04-11 02:21:23', 'AUTH', 'LOG OUT', 'SUCCESS', 'mario.dev', '::1', ''),
(269, '2025-04-11 02:21:26', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(270, '2025-04-11 02:31:43', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(271, '2025-04-11 02:31:46', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(272, '2025-04-11 02:32:22', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(273, '2025-04-11 02:32:25', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(274, '2025-04-11 02:47:04', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(275, '2025-04-11 02:47:06', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(276, '2025-04-11 02:47:09', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(277, '2025-04-11 02:47:10', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(278, '2025-04-11 02:47:23', 'AUTH', 'REGISTER', 'SUCCESS', 'zapataframe', '::1', '{\"username\":\"elpepe\"}'),
(279, '2025-04-11 02:47:30', 'AUTH', 'DELETE', 'SUCCESS', 'zapataframe', '::1', '{\"id\":\"58\"}'),
(280, '2025-04-11 03:53:52', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(281, '2025-04-11 03:53:54', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(282, '2025-04-11 04:19:18', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(283, '2025-04-11 04:19:36', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"ejecutar_comando.sh\\npush_logs.sh\\n\"}'),
(284, '2025-04-11 04:20:16', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\".\\/push_logs.sh\",\"output\":\"fatal: no es posible acceder \'\\/root\\/.gitconfig\': Demasiados niveles de enlaces simb\\u00f3licos\\nfatal: no es posible acceder \'\\/root\\/.gitconfig\': Demasiados niveles de enlaces simb\\u00f3licos\\nError: Configura SSH para el usuario actual (root)\\n\"}'),
(285, '2025-04-11 04:26:34', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\".\\/push_logs.sh\",\"output\":\"Directorio . no es un repositorio Git v\\u00e1lido\\n\"}'),
(286, '2025-04-11 04:27:06', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\".\\/push_logs.sh\",\"output\":\"Directorio .\\/ no es un repositorio Git v\\u00e1lido\\n\"}'),
(287, '2025-04-11 04:27:44', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\"cd.\\/scripts\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\/scripts\\/ejecutar_comando.sh: l\\u00ednea 8: cd.\\/scripts: No existe el archivo o el directorio\\n\"}'),
(288, '2025-04-11 04:27:51', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(289, '2025-04-11 04:28:12', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"ejecutar_comando.sh\\npush_logs.sh\\n\"}'),
(290, '2025-04-11 04:28:19', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\".\\/push_logs.sh\",\"output\":\"Fall\\u00f3 la autenticaci\\u00f3n SSH con GitLab para el usuario root\\nCould not open a connection to your authentication agent.\\nClaves disponibles: Ninguna\\n\"}'),
(291, '2025-04-11 13:06:00', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(292, '2025-04-11 13:06:33', 'AUTH', 'DELETE', 'SUCCESS', 'zapataframe', '::1', '{\"id\":\"53\"}'),
(293, '2025-04-11 13:08:05', 'AUTH', 'REGISTER', 'SUCCESS', 'zapataframe', '::1', '{\"username\":\"ZAPATAFRAME\"}'),
(294, '2025-04-11 13:08:17', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(295, '2025-04-11 13:08:28', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(296, '2025-04-11 13:08:33', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(297, '2025-04-11 13:08:41', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"ejecutar_comando.sh\\npush_logs.sh\\n\"}'),
(298, '2025-04-11 13:08:51', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\".\\/push_logs.sh\",\"output\":\"Fall\\u00f3 la autenticaci\\u00f3n SSH con GitLab para el usuario root\\nCould not open a connection to your authentication agent.\\nClaves disponibles: Ninguna\\n\"}'),
(299, '2025-04-11 13:14:35', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(300, '2025-04-11 13:14:42', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"ejecutar_comando.sh\\npush_logs.sh\\n\"}'),
(301, '2025-04-11 13:14:50', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\".\\/push?logs.sh\",\"output\":\"Fall\\u00f3 la autenticaci\\u00f3n SSH con GitLab para el usuario root\\nCould not open a connection to your authentication agent.\\nClaves disponibles: Ninguna\\n\"}'),
(302, '2025-04-11 13:14:58', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\".\\/push_logs.sh\",\"output\":\"Fall\\u00f3 la autenticaci\\u00f3n SSH con GitLab para el usuario root\\nCould not open a connection to your authentication agent.\\nClaves disponibles: Ninguna\\n\"}'),
(303, '2025-04-11 13:15:04', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"whoami\",\"output\":\"root\\n\"}'),
(304, '2025-04-11 13:15:21', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"sudo ls\",\"output\":\"ejecutar_comando.sh\\npush_logs.sh\\n\"}'),
(305, '2025-04-11 13:15:34', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"ejecutar_comando.sh\\npush_logs.sh\\n\"}'),
(306, '2025-04-11 13:16:10', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\".\\/push_logs.sh -u zapata -d \\/home\\/zapata\\/Escritorio\\/logs\",\"output\":\".\\/push_logs.sh: opci\\u00f3n ilegal -- u\\nOpci\\u00f3n inv\\u00e1lida: -\\n\"}'),
(307, '2025-04-11 13:17:09', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\"-u zapata  .\\/push_logs.sh -d \\/home\\/zapata\\/Escritorio\\/logs\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\/scripts\\/ejecutar_comando.sh: l\\u00ednea 8: eval: -u: opci\\u00f3n no v\\u00e1lida\\neval: modo de empleo: eval [arg ...]\\n\"}'),
(308, '2025-04-11 13:17:22', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\".\\/push_logs.sh -u -d \\/home\\/zapata\\/Escritorio\\/logs\",\"output\":\".\\/push_logs.sh: opci\\u00f3n ilegal -- u\\nOpci\\u00f3n inv\\u00e1lida: -\\n\"}'),
(309, '2025-04-11 13:17:28', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\".\\/push_logs.sh --u -d \\/home\\/zapata\\/Escritorio\\/logs\",\"output\":\".\\/push_logs.sh: opci\\u00f3n ilegal -- -\\nOpci\\u00f3n inv\\u00e1lida: -\\n\"}'),
(310, '2025-04-11 13:17:33', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\".\\/push_logs.sh -d \\/home\\/zapata\\/Escritorio\\/logs\",\"output\":\"Fall\\u00f3 la autenticaci\\u00f3n SSH con GitLab para el usuario root\\nCould not open a connection to your authentication agent.\\nClaves disponibles: Ninguna\\n\"}'),
(311, '2025-04-11 14:08:13', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(312, '2025-04-12 01:56:39', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(313, '2025-04-12 13:59:18', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(314, '2025-04-12 19:50:55', 'SERVICE', 'NOSTOP', 'cron', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":1}'),
(315, '2025-04-12 19:51:47', 'SERVICE', 'NOSTOP', 'cron', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":1}'),
(316, '2025-04-12 19:51:51', 'SERVICE', 'NORESTART', 'cron', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":1}'),
(317, '2025-04-12 19:54:36', 'SERVICE', 'NOSTOP', 'cron', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":1}'),
(318, '2025-04-12 19:55:17', 'SERVICE', 'NOSTOP', 'cron', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":1}'),
(319, '2025-04-12 19:59:51', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"sudo ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(320, '2025-04-12 20:00:00', 'SHELL', 'COMMAND', 'FAILURE', 'zapataframe', '::1', '{\"input\":\"sudo stystemctl stop cron\",\"output\":\"sudo: stystemctl: orden no encontrada\\n\"}'),
(321, '2025-04-12 20:00:07', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"sudo systemctl stop cron\",\"output\":\"\\n\"}'),
(322, '2025-04-12 20:00:14', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"sudo systemctl start cron\",\"output\":\"\\n\"}'),
(334, '2025-04-12 20:23:04', 'SERVICE', 'stop cron', 'SUCCESS', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":0,\"command\":\"systemctl stop cron\"}'),
(335, '2025-04-12 20:24:21', 'SERVICE', 'start cron', 'SUCCESS', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":0,\"command\":\"systemctl start cron\"}'),
(336, '2025-04-12 20:24:37', 'SERVICE', 'stop cron', 'SUCCESS', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":0,\"command\":\"systemctl stop cron\"}'),
(337, '2025-04-12 20:26:21', 'SERVICE', 'START CRON', 'SUCCESS', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":0,\"command\":\"systemctl start cron\"}'),
(338, '2025-04-12 20:30:31', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(339, '2025-04-12 20:30:31', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(340, '2025-04-12 22:18:20', 'SERVICE', 'RESTART CRON', 'SUCCESS', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":0,\"command\":\"systemctl restart cron\"}'),
(341, '2025-04-12 22:18:43', 'AUTH', 'LOG OUT', 'SUCCESS', 'zapataframe', '::1', ''),
(342, '2025-04-12 22:38:29', 'AUTH', 'LOG IN', 'SUCCESS', 'zapataframe', '::1', ''),
(343, '2025-04-13 00:13:56', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(344, '2025-04-13 00:13:57', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(345, '2025-04-13 00:15:06', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(346, '2025-04-13 00:23:48', 'SERVICE', 'RESTART CRON', 'SUCCESS', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":0,\"command\":\"systemctl restart cron\"}'),
(347, '2025-04-13 00:30:25', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(348, '2025-04-13 00:30:27', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(349, '2025-04-13 00:33:16', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', NULL, '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(350, '2025-04-13 00:34:01', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', 'error aqui', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(351, '2025-04-13 00:35:18', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', 'Error al guardar en la base de datos ', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(352, '2025-04-13 00:41:09', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(353, '2025-04-13 01:14:20', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(354, '2025-04-13 01:14:22', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(355, '2025-04-13 02:20:26', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(356, '2025-04-13 02:20:31', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(357, '2025-04-13 03:02:27', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(358, '2025-04-13 03:03:08', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(359, '2025-04-13 03:03:18', 'SERVICE', 'STOP CRON', 'SUCCESS', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":0,\"command\":\"systemctl stop cron\"}'),
(360, '2025-04-13 03:04:28', 'SERVICE', 'START CRON', 'SUCCESS', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":0,\"command\":\"systemctl start cron\"}'),
(361, '2025-04-13 03:05:31', 'SERVICE', 'RESTART CRON', 'SUCCESS', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":0,\"command\":\"systemctl restart cron\"}'),
(362, '2025-04-13 03:06:18', 'SERVICE', 'STOP CRON', 'SUCCESS', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":0,\"command\":\"systemctl stop cron\"}'),
(363, '2025-04-13 03:06:23', 'SERVICE', 'START CRON', 'SUCCESS', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":0,\"command\":\"systemctl start cron\"}'),
(364, '2025-04-13 03:09:55', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"ls\",\"output\":\"App\\nautoload.php\\nConfig\\ndatabase\\ndocuments\\nLib\\nlogs\\npublic\\nreadme.md\\nResources\\nRoutes\\nscripts\\n\"}'),
(365, '2025-04-13 03:09:56', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}'),
(366, '2025-04-13 03:10:22', 'SERVICE', 'START VSFTPD', 'FAILURE', 'zapataframe', '::1', '{\"output\":\"Failed to start vsftpd.service: Unit vsftpd.service not found.\",\"return_code\":5,\"command\":\"systemctl start vsftpd\"}'),
(367, '2025-04-13 03:12:02', 'SERVICE', 'RESTART CRON', 'SUCCESS', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":0,\"command\":\"systemctl restart cron\"}'),
(368, '2025-04-13 03:14:14', 'SERVICE', 'RESTART CRON', 'SUCCESS', 'zapataframe', '::1', '{\"output\":\"\",\"return_code\":0,\"command\":\"systemctl restart cron\"}');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` varchar(10) NOT NULL,
  `message` varchar(100) NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `read_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `message`, `is_read`, `created_at`, `read_at`) VALUES
(1, 6, 'SHELL', 'COMMAND SUCCESS by zapataframe in ::1', 1, '2025-04-13 00:41:09', '2025-04-13 03:00:10'),
(2, 6, 'SHELL', 'COMMAND SUCCESS by zapataframe in ::1', 1, '2025-04-13 01:14:20', '2025-04-13 03:00:14'),
(3, 6, 'SHELL', 'COMMAND SUCCESS by zapataframe in ::1', 1, '2025-04-13 01:14:22', '2025-04-13 03:00:18'),
(4, 6, 'SHELL', 'COMMAND SUCCESS by zapataframe in ::1', 1, '2025-04-13 02:20:26', '2025-04-13 03:00:19'),
(5, 6, 'SHELL', 'COMMAND SUCCESS by zapataframe in ::1', 1, '2025-04-13 02:20:31', '2025-04-13 03:00:20'),
(6, 6, 'SHELL', 'COMMAND SUCCESS by zapataframe in ::1', 1, '2025-04-13 03:02:27', '2025-04-13 03:02:41'),
(7, 6, 'SHELL', 'COMMAND SUCCESS by zapataframe in ::1', 1, '2025-04-13 03:03:08', '2025-04-13 03:03:28'),
(8, 6, 'SERVICE', 'STOP CRON SUCCESS by zapataframe in ::1', 1, '2025-04-13 03:03:18', '2025-04-13 03:03:30'),
(9, 6, 'SERVICE', 'START CRON SUCCESS by zapataframe in ::1', 1, '2025-04-13 03:04:28', '2025-04-13 03:04:36'),
(10, 6, 'SERVICE', 'RESTART CRON SUCCESS by zapataframe in ::1', 1, '2025-04-13 03:05:31', '2025-04-13 03:06:12'),
(11, 6, 'SERVICE', 'STOP CRON SUCCESS by zapataframe in ::1', 1, '2025-04-13 03:06:18', '2025-04-13 03:06:53'),
(12, 6, 'SERVICE', 'START CRON SUCCESS by zapataframe in ::1', 1, '2025-04-13 03:06:23', '2025-04-13 03:06:59'),
(13, 6, 'SHELL', 'COMMAND SUCCESS by zapataframe in ::1', 1, '2025-04-13 03:09:55', '2025-04-13 03:09:59'),
(14, 6, 'SHELL', 'COMMAND SUCCESS by zapataframe in ::1', 1, '2025-04-13 03:09:56', '2025-04-13 03:10:03'),
(15, 6, 'SERVICE', 'START VSFTPD FAILURE by zapataframe in ::1', 1, '2025-04-13 03:10:22', '2025-04-13 03:10:58'),
(16, 6, 'SERVICE', 'RESTART CRON SUCCESS by zapataframe', 1, '2025-04-13 03:12:02', '2025-04-13 03:12:17'),
(17, 6, 'SERVICE', 'RESTART CRON SUCCESS by zapataframe', 1, '2025-04-13 03:14:14', '2025-04-13 03:17:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `contraseña` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `contraseña`) VALUES
(6, 'mario.dev', '2753a65ecf48b231c72486f413e2ecf9'),
(59, 'ZAPATAFRAME', '464b967fa9639aaa660667572679bc76');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=369;

--
-- AUTO_INCREMENT de la tabla `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
