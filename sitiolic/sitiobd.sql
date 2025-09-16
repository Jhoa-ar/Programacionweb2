-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-09-2025 a las 21:25:45
-- Versión del servidor: 10.4.24-MariaDB
-- Versión de PHP: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sitiobd`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autentifica`
--

CREATE TABLE `autentifica` (
  `id` int(11) DEFAULT NULL,
  `usuario` varchar(25) DEFAULT NULL,
  `clave` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `autentifica`
--

INSERT INTO `autentifica` (`id`, `usuario`, `clave`) VALUES
(1, 'msilva', '123456'),
(2, 'mperez', '123456');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contenido`
--

CREATE TABLE `contenido` (
  `id` int(11) NOT NULL,
  `imagen` varchar(50) DEFAULT NULL,
  `contenido` varchar(4000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `contenido`
--

INSERT INTO `contenido` (`id`, `imagen`, `contenido`) VALUES
(1, 'oficina.jpg', 'Dicen por ahí —y cuando el río suena, código lleva— que en el cubículo 204, donde siempre huele a café quemado y ansiedad, se está cocinando algo más que proyectos de software.\r\n\r\nTodo empezó cuando Sandra, la dev más rápida del departamento (y no solo para escribir código), empezó a quedarse más horas de lo normal \"depurando errores\". Curiosamente, siempre a la misma hora que Iván, el de redes, ese que todos creían que solo hablaba con los routers y los switches.\r\n\r\nAl principio, nadie sospechaba nada. Hasta que un día, durante una reunión del equipo, Sandra soltó sin querer que \"el firewall de Iván estaba más abierto de lo que parecía\". Silencio total. Risas nerviosas. Y desde ese día, los dos evitan mirarse en público, pero siempre salen al mismo tiempo a \"tomar aire\". Ajá.\r\n\r\nPero eso no es todo. Resulta que el profe Márquez, ese que siempre olvida cerrar sesión en el proyector, dejó abierto su correo y alguien —no diremos quién, pero rima con \"Luis\"— leyó sin querer un mensaje donde el profe pedía urgentemente ayuda para borrar una foto comprometedora que alguien subió a un repositorio público. ¿La foto? Según cuentan, estaba vestido de Pikachu en una convención de anime. ¿El problema? Al parecer, usó el correo institucional para registrarse. 🤦‍♂️\r\n\r\nY como si eso fuera poco, el equipo de soporte técnico anda con cara de sospechosos. Cuentan que desapareció un disco duro externo del laboratorio y al día siguiente, Alex —el becario nuevo— apareció con una laptop gamer que claramente no corresponde con su sueldo de estudiante de séptimo semestre. Dice que se la ganó en una rifa… pero nadie vio esa rifa.'),
(2, 'comunicado.jpg', 'Se informa a la comunidad de la vecindad de Informática que se han detectado irregularidades en el uso de los equipos del laboratorio. Solicitamos a todos los usuarios mantener el respeto por los recursos compartidos y seguir las normas establecidas. Cualquier incidente debe ser reportado a la coordinación. Agradecemos su colaboración.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `persona`
--

CREATE TABLE `persona` (
  `ci` varchar(15) DEFAULT NULL,
  `nombre` varchar(30) DEFAULT NULL,
  `apellido` varchar(30) DEFAULT NULL,
  `idAutentifica` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `contenido`
--
ALTER TABLE `contenido`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `contenido`
--
ALTER TABLE `contenido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
