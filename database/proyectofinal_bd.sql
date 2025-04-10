-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 10-04-2025 a las 02:08:20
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
(208, '2025-04-09 23:57:03', 'SHELL', 'COMMAND', 'SUCCESS', 'zapataframe', '::1', '{\"input\":\"pwd\",\"output\":\"\\/opt\\/lampp\\/htdocs\\/proyectofinal\\n\"}');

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
(6, 'mario.dev', '2753a65ecf48b231c72486f413e2ecf9');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `logs`
--
ALTER TABLE `logs`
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
