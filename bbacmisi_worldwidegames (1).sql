-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 17-02-2026 a las 09:14:02
-- Versión del servidor: 8.0.45-36
-- Versión de PHP: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `bbacmisi_worldwidegames`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-intzinjose1498472@gmqil.com|187.188.149.224', 'i:2;', 1760139282),
('laravel-cache-intzinjose1498472@gmqil.com|187.188.149.224:timer', 'i:1760139282;', 1760139282),
('worldwidegames-cache-adminstrador@worldwidegames.com.mx|187.188.149.224', 'i:1;', 1764176692),
('worldwidegames-cache-adminstrador@worldwidegames.com.mx|187.188.149.224:timer', 'i:1764176692;', 1764176692),
('worldwidegames-cache-brandonfarmer75@outlook.com|77.81.142.249', 'i:3;', 1761219704),
('worldwidegames-cache-brandonfarmer75@outlook.com|77.81.142.249:timer', 'i:1761219704;', 1761219704),
('worldwidegames-cache-daron.larson6@gmail.com|103.138.188.183', 'i:1;', 1761119568),
('worldwidegames-cache-daron.larson6@gmail.com|103.138.188.183:timer', 'i:1761119568;', 1761119568),
('worldwidegames-cache-evelyn47@tf-info.com|77.81.142.249', 'i:1;', 1761219699),
('worldwidegames-cache-evelyn47@tf-info.com|77.81.142.249:timer', 'i:1761219699;', 1761219699),
('worldwidegames-cache-hugolehmann92@outlook.com|103.138.188.183', 'i:1;', 1761119570),
('worldwidegames-cache-hugolehmann92@outlook.com|103.138.188.183:timer', 'i:1761119570;', 1761119570),
('worldwidegames-cache-intzinjose1498472@gmail.com|187.188.149.224', 'i:1;', 1771282490),
('worldwidegames-cache-intzinjose1498472@gmail.com|187.188.149.224:timer', 'i:1771282490;', 1771282490),
('worldwidegames-cache-intzinjose1498472@gmqil.com|187.188.149.224', 'i:1;', 1761775181),
('worldwidegames-cache-intzinjose1498472@gmqil.com|187.188.149.224:timer', 'i:1761775181;', 1761775181),
('worldwidegames-cache-josai.lopz@gmail.com|187.188.149.224', 'i:2;', 1771282461),
('worldwidegames-cache-josai.lopz@gmail.com|187.188.149.224:timer', 'i:1771282461;', 1771282461),
('worldwidegames-cache-josai.lopz@gmail.com|2806:370:5580:a06b:1b1c:c8b:25d2:f7ff', 'i:3;', 1770938679),
('worldwidegames-cache-josai.lopz@gmail.com|2806:370:5580:a06b:1b1c:c8b:25d2:f7ff:timer', 'i:1770938679;', 1770938679),
('worldwidegames-cache-mariasoledad_mateo@rezult.org|103.138.188.183', 'i:1;', 1761119590),
('worldwidegames-cache-mariasoledad_mateo@rezult.org|103.138.188.183:timer', 'i:1761119590;', 1761119590),
('worldwidegames-cache-paypal_access_token', 's:97:\"A21AAM-5VwSu_gk780hHTZQmq9hv9j-oEkZFIDGDNx3udE02DkgtblBhCupVM4qdMAVY6YOQ8CJip89k6zzi11xZSyAiDpcVw\";', 1761068970),
('worldwidegames-cache-paypal_access_token_AdHzUnQJpNf3N6gSzpU4IUdwDqOu3YPaipPx0do61zqMn8GPPaZAYQA2YbVvxOoALRcMSVqzoE8PevRT', 's:97:\"A21AAP8Vjhkp5m_vchBMwYD4vlZCqjlGgDs5VeicshWwUSCN9fRwPlXOFKDuJGw09VqWC2jhs2eDv0TDeUj-jdcpUef7k0nOg\";', 1762203253),
('worldwidegames-cache-paypal_access_token_AUy34logv-TgSRwVbKKHDxpNh1lAvzTMVqywRDeKIjrga2Af3ARfuxOVavc5KpXvszlwvktLNJY8oRn4', 's:97:\"A21AAP3sqCXuVaa9c4gYnuQfNCJcOKwj41do01F5XI62jtirHGETS6w-642KqUDyMFqfsZsXn1002RVuxElV6PCFmgdkF6yeg\";', 1764181189),
('worldwidegames-cache-predovicalexandria138@gmail.com|77.81.142.249', 'i:1;', 1761219702),
('worldwidegames-cache-predovicalexandria138@gmail.com|77.81.142.249:timer', 'i:1761219702;', 1761219702);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carritos`
--

CREATE TABLE `carritos` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `carritos`
--

INSERT INTO `carritos` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 3, '2025-09-02 05:04:59', '2025-09-02 05:04:59'),
(2, 6, '2025-09-17 20:39:29', '2025-09-17 20:39:29'),
(3, 2, '2025-09-24 02:52:19', '2025-09-24 02:52:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito_producto`
--

CREATE TABLE `carrito_producto` (
  `id` bigint UNSIGNED NOT NULL,
  `carrito_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `cantidad` int UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `carrito_producto`
--

INSERT INTO `carrito_producto` (`id`, `carrito_id`, `producto_id`, `cantidad`, `created_at`, `updated_at`) VALUES
(42, 2, 28, 1, NULL, NULL),
(43, 2, 21, 1, NULL, NULL),
(52, 3, 28, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#ffffff',
  `tipo` enum('producto','servicio') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'producto',
  `portada` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `color`, `tipo`, `portada`, `created_at`, `updated_at`) VALUES
(7, 'Camisas', NULL, '#ffffff', 'producto', 'categorias/fIFqoEWXVBSvH3OS5taNHYbG4sNPRdMwH8KdPxOJ.jpg', '2025-10-20 23:18:47', '2025-11-04 01:48:40'),
(8, 'Yu-Gi-Oh! TCG', NULL, '#ffffff', 'producto', 'categorias/4hcjcSaaLstAylZbCy923EiNwUhTpimh27SGhPxX.png', '2025-10-22 02:21:59', '2025-10-22 02:21:59'),
(9, 'Pokemon TCG', NULL, '#ffffff', 'producto', 'categorias/ypF1yBDkgDh2odJwYdUGOcKlK3fgN0P62SpSvg8W.png', '2025-10-22 02:26:48', '2025-10-22 02:26:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `codigo_producto`
--

CREATE TABLE `codigo_producto` (
  `id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `codigo_promocional_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `codigo_producto`
--

INSERT INTO `codigo_producto` (`id`, `producto_id`, `codigo_promocional_id`, `created_at`, `updated_at`) VALUES
(6, 28, 11, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `codigo_promocionals`
--

CREATE TABLE `codigo_promocionals` (
  `id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('fijo','porcentaje') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fijo',
  `descuento` bigint NOT NULL,
  `fecha_ini` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `codigo_promocionals`
--

INSERT INTO `codigo_promocionals` (`id`, `codigo`, `tipo`, `descuento`, `fecha_ini`, `fecha_fin`, `created_at`, `updated_at`) VALUES
(11, 'BUENFIN25', 'fijo', 1, '2025-10-20', '2025-10-24', '2025-10-20 23:20:26', '2025-10-20 23:20:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `content_blocks`
--

CREATE TABLE `content_blocks` (
  `id` bigint UNSIGNED NOT NULL,
  `page_id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `styles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `content_blocks`
--

INSERT INTO `content_blocks` (`id`, `page_id`, `type`, `content`, `styles`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(15, 1, 'banner', '{\"images\":[\"banners\\/2lQqR0PW24CQX2939IscUUwOQfEPWAzECAIco1tv.png\",\"banners\\/wOiHCWiTyKRByiY8nNryEeSkZoOdnkwNYgkTVXeu.png\",\"banners\\/UtnKMPa7InnCRe7RDUua7SDapmPMjWK1xtDYMJX4.png\"]}', '{\"height\":\"400px\",\"width\":\"100%\"}', 1, 1, '2025-10-03 02:46:05', '2025-10-22 02:09:55'),
(42, 1, 'categorias', '[]', '[]', 3, 1, '2025-10-04 02:18:49', '2025-10-28 04:46:40'),
(50, 1, 'productos', '{\"show_all\":false}', '[]', 7, 1, '2025-10-04 03:42:07', '2025-11-04 04:46:00'),
(51, 1, 'html', '{\"html\":\"<br>\\r\\n<div style=\\\"text-align: center; margin-top: 30px;\\\">\\r\\n  <button class=\\\"btn-custom\\\">NUESTROS PRODUCTOS<\\/button>\\r\\n<\\/div>\\r\\n<br><br>\"}', '{\"css\":\".btn-custom {\\r\\n    background-color: white;\\r\\n    color: black;\\r\\n    border: 2px solid black;\\r\\n    padding: 10px 20px;\\r\\n    font-size: 16px;\\r\\n    font-weight: bold;\\r\\n    border-radius: 5px;\\r\\n    cursor: pointer;\\r\\n    transition: all 0.3s ease; \\/* animaci\\u00f3n suave *\\/\\r\\n  }\\r\\n\\r\\n  .btn-custom:hover {\\r\\n    background-color: black;\\r\\n    color: white;\\r\\n  }\"}', 6, 1, '2025-10-04 03:47:01', '2025-11-04 04:45:56'),
(71, 12, 'productos', '{\"show_all\":true}', '[]', 2, 1, '2025-10-07 23:37:06', '2025-10-07 23:38:11'),
(72, 12, 'texto', '{\"text\":\"<p style=\\\"text-align: center;\\\"><strong>Servicios y Productos<\\/strong><\\/p>\"}', '{\"color\":\"#000000\",\"font_size\":\"26px\"}', 1, 1, '2025-10-07 23:38:36', '2025-10-20 23:56:13'),
(73, 13, 'texto', '{\"text\":\"<h2 style=\\\"text-align: center;\\\" data-start=\\\"199\\\" data-end=\\\"238\\\">&iquest;Qui&eacute;nes somos en WorldwideGames?<\\/h2>\"}', '{\"color\":\"#000000\",\"font_size\":\"16px\"}', 1, 1, '2025-10-07 23:49:05', '2025-10-29 02:20:28'),
(75, 13, 'texto', '{\"text\":\"<p data-start=\\\"240\\\" data-end=\\\"492\\\">En&nbsp;<strong data-start=\\\"243\\\" data-end=\\\"261\\\">WorldwideGames<\\/strong>, somos m&aacute;s que una tienda; somos un portal al universo geek. Fundada por apasionados del gaming y la cultura pop, nuestra misi&oacute;n es ofrecer a los coleccionistas y gamers una experiencia &uacute;nica con productos exclusivos y de calidad.<\\/p>\\r\\n<p data-start=\\\"240\\\" data-end=\\\"492\\\"><strong>Nuestra historia<\\/strong><\\/p>\\r\\n<p data-start=\\\"520\\\" data-end=\\\"774\\\">Desde nuestros inicios, nos hemos dedicado a reunir las mejores figuras de acci&oacute;n, consolas retro, videojuegos y art&iacute;culos de colecci&oacute;n. Nos enorgullece ser un punto de encuentro para todos los fan&aacute;ticos que buscan piezas &uacute;nicas y dif&iacute;ciles de encontrar.<\\/p>\\r\\n<p data-start=\\\"520\\\" data-end=\\\"774\\\"><strong>&iquest;Que ofrecemos?<\\/strong><\\/p>\\r\\n<ul data-start=\\\"800\\\" data-end=\\\"1127\\\">\\r\\n<li data-start=\\\"800\\\" data-end=\\\"907\\\">\\r\\n<p data-start=\\\"802\\\" data-end=\\\"907\\\"><strong data-start=\\\"802\\\" data-end=\\\"817\\\">Videojuegos<\\/strong>: Desde los cl&aacute;sicos hasta los lanzamientos m&aacute;s recientes, cubrimos todas las plataformas.<\\/p>\\r\\n<\\/li>\\r\\n<li data-start=\\\"908\\\" data-end=\\\"1013\\\">\\r\\n<p data-start=\\\"910\\\" data-end=\\\"1013\\\"><strong data-start=\\\"910\\\" data-end=\\\"934\\\">Figuras de colecci&oacute;n<\\/strong>: Estatuas, Funko Pops, figuras articuladas y m&aacute;s de tus franquicias favoritas.<\\/p>\\r\\n<\\/li>\\r\\n<li data-start=\\\"1014\\\" data-end=\\\"1127\\\">\\r\\n<p data-start=\\\"1016\\\" data-end=\\\"1127\\\"><strong data-start=\\\"1016\\\" data-end=\\\"1033\\\">Merchandising<\\/strong>: Ropa, accesorios y objetos de edici&oacute;n limitada que te conectan con tus universos preferidos.<\\/p>\\r\\n<\\/li>\\r\\n<\\/ul>\\r\\n<p data-start=\\\"1016\\\" data-end=\\\"1127\\\"><strong>Nuestro Compromiso contigo<\\/strong><\\/p>\\r\\n<ul data-start=\\\"800\\\" data-end=\\\"1127\\\">\\r\\n<li data-start=\\\"1014\\\" data-end=\\\"1127\\\">\\r\\n<p data-start=\\\"1016\\\" data-end=\\\"1127\\\">Nos esforzamos por brindar un servicio excepcional, asesoramiento personalizado y un cat&aacute;logo que se actualiza constantemente para satisfacer las necesidades de nuestra comunidad.<\\/p>\\r\\n<\\/li>\\r\\n<\\/ul>\"}', '{\"color\":\"#000000\",\"font_size\":\"16px\"}', 2, 1, '2025-10-08 00:08:41', '2025-10-08 00:29:51'),
(80, 22, 'eventos', '{\"image\":\"eventos\\/jD6DZEOS3AYFE6IUjdupvauLW29FHX7X37fT50c3.png\",\"title\":\"Yu-Gi-Oh!\",\"date\":\"2025-10-25\",\"end_date\":\"2025-10-30\",\"time\":\"02:02\",\"description\":\"Solo prueba\",\"url\":\"https:\\/\\/es.wikipedia.org\\/wiki\\/Yu-Gi-Oh!\"}', '{\"text_color\":\"#000000\",\"card_color\":\"#e20303\"}', 1, 1, '2025-10-26 08:07:11', '2025-11-04 04:29:48'),
(81, 1, 'banner', '{\"images\":[\"banners\\/6zXPeiY43rOKcMGRfFSaXTuPkG6HGmAgkHIkOacd.jpg\",\"banners\\/7n0fiBT30dR3rJeRjU2MijCaVkhx3x8oleavPHSj.jpg\"]}', '{\"height\":\"300px\",\"width\":\"100%\"}', 8, 1, '2025-10-26 08:33:55', '2025-10-29 02:19:55'),
(84, 11, 'html', '{\"html\":\"<div class=\\\"contact-container\\\">\\r\\n    <div class=\\\"contact-form\\\">\\r\\n        <h2>Cont\\u00e1ctanos<\\/h2>\\r\\n\\r\\n        <form id=\\\"contactForm\\\" method=\\\"POST\\\" action=\\\"\\/contact\\/send\\\">\\r\\n            <label for=\\\"name\\\">Nombre completo<\\/label>\\r\\n            <input type=\\\"text\\\" id=\\\"name\\\" name=\\\"name\\\" placeholder=\\\"Tu nombre\\\" required>\\r\\n\\r\\n            <label for=\\\"email\\\">Correo electr\\u00f3nico<\\/label>\\r\\n            <input type=\\\"email\\\" id=\\\"email\\\" name=\\\"email\\\" placeholder=\\\"Tu correo\\\" required>\\r\\n\\r\\n            <label for=\\\"phone\\\">Tel\\u00e9fono<\\/label>\\r\\n            <input type=\\\"tel\\\" id=\\\"phone\\\" name=\\\"phone\\\" placeholder=\\\"Tu n\\u00famero de tel\\u00e9fono\\\">\\r\\n\\r\\n            <label for=\\\"subject\\\">Asunto<\\/label>\\r\\n            <input type=\\\"text\\\" id=\\\"subject\\\" name=\\\"subject\\\" placeholder=\\\"Asunto del mensaje\\\" required>\\r\\n\\r\\n            <label for=\\\"message\\\">Mensaje<\\/label>\\r\\n            <textarea id=\\\"message\\\" name=\\\"message\\\" placeholder=\\\"Escribe tu mensaje...\\\" required><\\/textarea>\\r\\n\\r\\n            <button type=\\\"submit\\\">Enviar mensaje<\\/button>\\r\\n        <\\/form>\\r\\n\\r\\n        <div id=\\\"formResponse\\\" style=\\\"margin-top:15px; font-weight:bold;\\\"><\\/div>\\r\\n    <\\/div>\\r\\n\\r\\n    <div class=\\\"contact-map\\\">\\r\\n        <iframe src=\\\"https:\\/\\/www.google.com\\/maps\\/embed?pb=!1m14!1m8!1m3!1d3733.4788565001354!2d-103.4035862!3d20.6500885!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8428ad0020303273%3A0x329be08052932595!2sWorldwide%20Games!5e0!3m2!1ses-419!2smx!4v1762199111721!5m2!1ses-419!2smx\\\" width=\\\"600\\\" height=\\\"450\\\" style=\\\"border:0;\\\" allowfullscreen=\\\"\\\" loading=\\\"lazy\\\" referrerpolicy=\\\"no-referrer-when-downgrade\\\"><\\/iframe>\\r\\n    <\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<script>\\r\\ndocument.getElementById(\'contactForm\').addEventListener(\'submit\', function(e) {\\r\\n    e.preventDefault();\\r\\n\\r\\n    const form = this;\\r\\n    const responseDiv = document.getElementById(\'formResponse\');\\r\\n\\r\\n    responseDiv.style.color = \'#555\';\\r\\n    responseDiv.textContent = \'Enviando mensaje...\';\\r\\n\\r\\n    const formData = new FormData(form);\\r\\n\\r\\n    fetch(form.action, {\\r\\n        method: \'POST\',\\r\\n        body: formData,\\r\\n    })\\r\\n    .then(res => res.json())\\r\\n    .then(data => {\\r\\n        if (data.success) {\\r\\n            responseDiv.style.color = \'green\';\\r\\n            responseDiv.textContent = \'\\u2705 \\u00a1Tu mensaje fue enviado correctamente!\';\\r\\n            form.reset();\\r\\n        } else {\\r\\n            responseDiv.style.color = \'red\';\\r\\n            responseDiv.textContent = \'\\u26a0\\ufe0f Error: \' + (data.error || \'Ocurri\\u00f3 un error al enviar el mensaje.\');\\r\\n        }\\r\\n    })\\r\\n    .catch(() => {\\r\\n        responseDiv.style.color = \'red\';\\r\\n        responseDiv.textContent = \'\\u274c Error de conexi\\u00f3n. Intenta m\\u00e1s tarde.\';\\r\\n    });\\r\\n});\\r\\n<\\/script>\"}', '{\"css\":\"body { font-family: Arial, sans-serif; background: #f4f7f8; margin:0; padding:0; }\\r\\n.contact-container { max-width:1000px; margin:50px auto; background:#fff; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.1); overflow:hidden; display:flex; flex-wrap:wrap; }\\r\\n.contact-form { flex:1 1 400px; padding:40px; }\\r\\n.contact-form h2 { margin-bottom:20px; color:#333; }\\r\\n.contact-form label { display:block; margin-bottom:6px; font-weight:500; color:#555; }\\r\\n.contact-form input, .contact-form textarea { width:100%; padding:12px; margin-bottom:15px; border:1px solid #ccc; border-radius:8px; resize:vertical; font-size:14px; }\\r\\n.contact-form textarea { min-height:120px; }\\r\\n.contact-form button { background-color:#198754; color:#fff; padding:12px 25px; border:none; border-radius:8px; font-size:16px; cursor:pointer; transition:0.3s; }\\r\\n.contact-form button:hover { background-color:#157347; }\\r\\n.contact-map { flex:1 1 400px; }\\r\\n.contact-map iframe { width:100%; height:100%; border:none; }\\r\\n@media(max-width:768px){ .contact-container { flex-direction:column; } .contact-map { height:300px; } }\"}', 1, 1, '2025-10-28 04:44:32', '2025-11-04 01:46:05'),
(85, 22, 'eventos', '{\"title\":\"Torneo de Super Smash Bros. Ultimate\",\"date\":\"2025-11-03\",\"end_date\":\"2025-11-28\",\"time\":null,\"description\":\"Prueba\",\"url\":\"https:\\/\\/challonge.com\\/es\\/WWGSmash\",\"image\":\"eventos\\/3jHVaSHUsKQ6RvMDiS2HVV378zrU0dL9PF70XMTC.png\"}', '{\"text_color\":\"#000000\",\"card_color\":\"#2c73f5\"}', 0, 1, '2025-11-04 04:33:12', '2025-11-04 04:35:07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuentas_receptoras`
--

CREATE TABLE `cuentas_receptoras` (
  `id` bigint UNSIGNED NOT NULL,
  `plataforma_pago_id` bigint UNSIGNED NOT NULL,
  `tipo_cuenta` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `numero_cuenta` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo_paypal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banco` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titular` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mp_collector_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `paypal_client_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paypal_secret` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cuentas_receptoras`
--

INSERT INTO `cuentas_receptoras` (`id`, `plataforma_pago_id`, `tipo_cuenta`, `numero_cuenta`, `correo_paypal`, `banco`, `titular`, `mp_collector_id`, `created_at`, `updated_at`, `paypal_client_id`, `paypal_secret`) VALUES
(1, 1, 'paypal', NULL, 'intzinjose1498472@gmail.com', NULL, 'Jose Antonio Inztin Lopez Prueba', NULL, '2025-10-25 04:53:24', '2025-10-25 06:10:04', 'AUy34logv-TgSRwVbKKHDxpNh1lAvzTMVqywRDeKIjrga2Af3ARfuxOVavc5KpXvszlwvktLNJY8oRn4', 'EOf3aGz6qtAcOIKGlCgkVjyddDQiw3Hydrf1Qvbu-uDW78fNKC9FINwPQxGzQwlVAg3qxqsM6NvGh1k7'),
(2, 1, 'paypal', NULL, 'chriskakis01@gmail.com', NULL, 'CRISTOPER JAVIER FABIAN MARQUEZ', NULL, '2025-10-28 04:58:46', '2025-10-28 04:58:46', 'AdHzUnQJpNf3N6gSzpU4IUdwDqOu3YPaipPx0do61zqMn8GPPaZAYQA2YbVvxOoALRcMSVqzoE8PevRT', 'ECv2ej1WzoejBXXAIohHrPsjU0lMoNVzUg_5xSUoWm4I1EyoSoDNX1SuvnSOKUmTTG4Y_oa7bbMJHm1w');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `envios`
--

CREATE TABLE `envios` (
  `id` bigint UNSIGNED NOT NULL,
  `transportista` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio` double NOT NULL,
  `servicio` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `envios`
--

INSERT INTO `envios` (`id`, `transportista`, `precio`, `servicio`, `created_at`, `updated_at`) VALUES
(1, 'DHL', 0, 'Express', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(2, 'DHL', 0, 'Express', '2025-09-02 00:45:10', '2025-09-02 00:45:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados`
--

CREATE TABLE `estados` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estados`
--

INSERT INTO `estados` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Aguascalientes', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(2, 'Baja California', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(3, 'Baja California Sur', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(4, 'Campeche', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(5, 'Chiapas', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(6, 'Chihuahua', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(7, 'Coahuila', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(8, 'Colima', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(9, 'Distrito Federal', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(10, 'Durango', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(11, 'Guanajuato', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(12, 'Guerrero', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(13, 'Hidalgo', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(14, 'Jalisco', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(15, 'México', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(16, 'Michoacán', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(17, 'Morelos', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(18, 'Nayarit', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(19, 'Nuevo León', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(20, 'Oaxaca', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(21, 'Puebla', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(22, 'Querétaro', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(23, 'Quintana Roo', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(24, 'San Luis Potosí', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(25, 'Sinaloa', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(26, 'Sonora', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(27, 'Tabasco', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(28, 'Tamaulipas', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(29, 'Tlaxcala', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(30, 'Veracruz', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(31, 'Yucatán', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(32, 'Zacatecas', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(33, 'Aguascalientes', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(34, 'Baja California', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(35, 'Baja California Sur', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(36, 'Campeche', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(37, 'Chiapas', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(38, 'Chihuahua', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(39, 'Coahuila', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(40, 'Colima', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(41, 'Distrito Federal', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(42, 'Durango', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(43, 'Guanajuato', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(44, 'Guerrero', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(45, 'Hidalgo', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(46, 'Jalisco', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(47, 'México', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(48, 'Michoacán', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(49, 'Morelos', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(50, 'Nayarit', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(51, 'Nuevo León', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(52, 'Oaxaca', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(53, 'Puebla', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(54, 'Querétaro', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(55, 'Quintana Roo', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(56, 'San Luis Potosí', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(57, 'Sinaloa', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(58, 'Sonora', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(59, 'Tabasco', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(60, 'Tamaulipas', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(61, 'Tlaxcala', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(62, 'Veracruz', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(63, 'Yucatán', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(64, 'Zacatecas', '2025-09-02 00:45:10', '2025-09-02 00:45:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `footer_blocks`
--

CREATE TABLE `footer_blocks` (
  `id` bigint UNSIGNED NOT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `styles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `footer_blocks`
--

INSERT INTO `footer_blocks` (`id`, `content`, `styles`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(2, '{\"text\":\"Compra \\/ Vende \\/ Intercambia\",\"address\":\"Av. Mariano Otero S\\/N, Plaza del Sol, 45050 Zapopan, Jal.\",\"phone\":null,\"email\":\"atencion.clientes@worldwidegames.com.mx\",\"social\":[{\"name\":\"Tiktok\",\"url\":\"https:\\/\\/www.tiktok.com\\/@worldwide.games.s\",\"icon\":\"footer\\/socials\\/68f01111785ae.png\"},{\"name\":\"Instagram\",\"url\":\"https:\\/\\/www.instagram.com\\/worldwidegamesstore\\/\",\"icon\":\"footer\\/socials\\/68f011315b467.png\"},{\"name\":\"YouTube\",\"url\":\"https:\\/\\/www.youtube.com\\/channel\\/UCoCuj2XmfHNuIwnZ3vlfRWg\",\"icon\":\"footer\\/socials\\/68f67403a6d78.jpeg\"},{\"name\":\"Discord\",\"url\":\"https:\\/\\/discord.gg\\/PssKyy9FSD\",\"icon\":\"footer\\/socials\\/68f673b3b7f0a.png\"},{\"name\":\"FaceBook\",\"url\":\"https:\\/\\/www.facebook.com\\/profile.php?id=61582067516549\",\"icon\":\"footer\\/socials\\/68f0111178172.png\"},{\"name\":\"Catalogo\",\"url\":\"https:\\/\\/worldwidegames.sicarx.shop\\/\",\"icon\":\"footer\\/socials\\/68f7fc3ea5063.png\"},{\"name\":\"Google Maps\",\"url\":\"https:\\/\\/maps.app.goo.gl\\/eZym9Q9sLVcyWtp66\",\"icon\":\"footer\\/socials\\/68f673b3b7ceb.png\"}],\"logo\":\"footer\\/68f7fe18d4fb5.png\",\"links\":[]}', '{\"color\":\"#ffffff\",\"font_size\":\"14px\"}', 0, 1, '2025-10-09 01:30:46', '2025-10-24 01:51:19'),
(3, NULL, NULL, 0, 1, '2025-10-09 01:33:16', '2025-10-09 01:33:16');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_cambios`
--

CREATE TABLE `historial_cambios` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `tabla` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `registro_id` bigint UNSIGNED DEFAULT NULL,
  `accion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `valores_anteriores` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `valores_nuevos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Volcado de datos para la tabla `historial_cambios`
--

INSERT INTO `historial_cambios` (`id`, `user_id`, `tabla`, `registro_id`, `accion`, `valores_anteriores`, `valores_nuevos`, `created_at`, `updated_at`) VALUES
(1, 2, 'cuentas_receptoras', 1, 'created', NULL, '{\"plataforma_pago_id\":\"1\",\"tipo_cuenta\":\"paypal\",\"numero_cuenta\":null,\"banco\":null,\"correo_paypal\":\"intzinjose1498472@gmail.com\",\"paypal_client_id\":\"AeDDu4OOKinXJeLnqdNje0yjdtfPDgUbrpH4-Xw3da6KC9MVJhqRXnWry0QCyunOBuvOcKTfqRwn3xjp\",\"paypal_secret\":\"EFH0rhvgGVfBAs81VZ1-Ir9efbYjTBjoNwW_8vMPEazfkmoZ07hqt9XpuliriVeYvJGu2Wk_fN3xJZ32\",\"titular\":\"Jose Antonio Inztin Lopez Prueba\",\"updated_at\":\"2025-10-24 22:53:24\",\"created_at\":\"2025-10-24 22:53:24\",\"id\":1}', '2025-10-25 04:53:24', '2025-10-25 04:53:24'),
(2, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":10,\"stock\":2,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-10-20T23:01:36.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":null}', '{\"updated_at\":\"2025-10-24 23:42:46\",\"cuenta_receptora_id\":\"1\"}', '2025-10-25 05:42:46', '2025-10-25 05:42:46'),
(3, 2, 'cuentas_receptoras', 1, 'updated', '{\"id\":1,\"plataforma_pago_id\":1,\"tipo_cuenta\":\"paypal\",\"numero_cuenta\":null,\"correo_paypal\":\"intzinjose1498472@gmail.com\",\"banco\":null,\"titular\":\"Jose Antonio Inztin Lopez Prueba\",\"mp_collector_id\":null,\"created_at\":\"2025-10-24T22:53:24.000000Z\",\"updated_at\":\"2025-10-24T22:53:24.000000Z\",\"paypal_client_id\":\"AeDDu4OOKinXJeLnqdNje0yjdtfPDgUbrpH4-Xw3da6KC9MVJhqRXnWry0QCyunOBuvOcKTfqRwn3xjp\",\"paypal_secret\":\"EFH0rhvgGVfBAs81VZ1-Ir9efbYjTBjoNwW_8vMPEazfkmoZ07hqt9XpuliriVeYvJGu2Wk_fN3xJZ32\"}', '{\"updated_at\":\"2025-10-25 00:06:50\",\"paypal_client_id\":\"TgSRwVbKKHDxpNh1lAvzTMVqywRDeKIjrga2Af3ARfuxOVavc5KpXvszlwvktLNJY8oRn4\",\"paypal_secret\":\"EOf3aGz6qtAcOIKGlCgkVjyddDQiw3Hydrf1Qvbu-uDW78fNKC9FINwPQxGzQwlVAg3qxqsM6NvGh1k7\"}', '2025-10-25 06:06:50', '2025-10-25 06:06:50'),
(4, 2, 'cuentas_receptoras', 1, 'updated', '{\"id\":1,\"plataforma_pago_id\":1,\"tipo_cuenta\":\"paypal\",\"numero_cuenta\":null,\"correo_paypal\":\"intzinjose1498472@gmail.com\",\"banco\":null,\"titular\":\"Jose Antonio Inztin Lopez Prueba\",\"mp_collector_id\":null,\"created_at\":\"2025-10-24T22:53:24.000000Z\",\"updated_at\":\"2025-10-25T00:06:50.000000Z\",\"paypal_client_id\":\"TgSRwVbKKHDxpNh1lAvzTMVqywRDeKIjrga2Af3ARfuxOVavc5KpXvszlwvktLNJY8oRn4\",\"paypal_secret\":\"EOf3aGz6qtAcOIKGlCgkVjyddDQiw3Hydrf1Qvbu-uDW78fNKC9FINwPQxGzQwlVAg3qxqsM6NvGh1k7\"}', '{\"updated_at\":\"2025-10-25 00:10:04\",\"paypal_client_id\":\"AUy34logv-TgSRwVbKKHDxpNh1lAvzTMVqywRDeKIjrga2Af3ARfuxOVavc5KpXvszlwvktLNJY8oRn4\"}', '2025-10-25 06:10:04', '2025-10-25 06:10:04'),
(5, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":10,\"stock\":2,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-10-24T23:42:46.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":1}', '{\"precio\":\"1\",\"updated_at\":\"2025-10-27 17:07:00\"}', '2025-10-27 23:07:00', '2025-10-27 23:07:00'),
(6, NULL, 'cuentas_receptoras', 2, 'created', NULL, '{\"plataforma_pago_id\":\"1\",\"tipo_cuenta\":\"paypal\",\"numero_cuenta\":null,\"banco\":null,\"correo_paypal\":\"chriskakis01@gmail.com\",\"paypal_client_id\":\"AdHzUnQJpNf3N6gSzpU4IUdwDqOu3YPaipPx0do61zqMn8GPPaZAYQA2YbVvxOoALRcMSVqzoE8PevRT\",\"paypal_secret\":\"ECv2ej1WzoejBXXAIohHrPsjU0lMoNVzUg_5xSUoWm4I1EyoSoDNX1SuvnSOKUmTTG4Y_oa7bbMJHm1w\",\"titular\":\"CRISTOPER JAVIER FABIAN MARQUEZ\",\"updated_at\":\"2025-10-27 22:58:46\",\"created_at\":\"2025-10-27 22:58:46\",\"id\":2}', '2025-10-28 04:58:46', '2025-10-28 04:58:46'),
(7, NULL, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":1,\"stock\":2,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-10-27T17:07:00.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":1}', '{\"updated_at\":\"2025-10-27 22:59:40\",\"cuenta_receptora_id\":\"2\"}', '2025-10-28 04:59:40', '2025-10-28 04:59:40'),
(8, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":1,\"stock\":2,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-10-27T22:59:40.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":2}', '{\"stock\":1}', '2025-10-28 05:01:57', '2025-10-28 05:01:57'),
(9, 2, 'categorias', 7, 'updated', '{\"id\":7,\"nombre\":\"Camisas\",\"descripcion\":null,\"color\":\"#ffffff\",\"tipo\":\"producto\",\"portada\":\"categorias\\/fIFqoEWXVBSvH3OS5taNHYbG4sNPRdMwH8KdPxOJ.jpg\",\"created_at\":\"2025-10-20T17:18:47.000000Z\",\"updated_at\":\"2025-10-20T17:18:47.000000Z\"}', '{\"color\":\"#8d7c7c\",\"updated_at\":\"2025-11-03 19:48:20\"}', '2025-11-04 01:48:20', '2025-11-04 01:48:20'),
(10, 2, 'categorias', 7, 'updated', '{\"id\":7,\"nombre\":\"Camisas\",\"descripcion\":null,\"color\":\"#8d7c7c\",\"tipo\":\"producto\",\"portada\":\"categorias\\/fIFqoEWXVBSvH3OS5taNHYbG4sNPRdMwH8KdPxOJ.jpg\",\"created_at\":\"2025-10-20T17:18:47.000000Z\",\"updated_at\":\"2025-11-03T19:48:20.000000Z\"}', '{\"color\":\"#ffffff\",\"updated_at\":\"2025-11-03 19:48:40\"}', '2025-11-04 01:48:40', '2025-11-04 01:48:40'),
(11, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":1,\"stock\":1,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-10-27T23:01:57.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":2}', '{\"stock\":0}', '2025-11-04 02:47:20', '2025-11-04 02:47:20'),
(12, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":1,\"stock\":0,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-11-03T20:47:20.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":2}', '{\"stock\":\"1\",\"updated_at\":\"2025-11-03 21:08:16\"}', '2025-11-04 03:08:16', '2025-11-04 03:08:16'),
(13, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":1,\"stock\":1,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-11-03T21:08:16.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":2}', '{\"updated_at\":\"2025-11-03 21:14:58\",\"cuenta_receptora_id\":\"1\"}', '2025-11-04 03:14:58', '2025-11-04 03:14:58'),
(14, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":1,\"stock\":1,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-11-03T21:14:58.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":1}', '{\"stock\":0}', '2025-11-04 03:15:33', '2025-11-04 03:15:33'),
(15, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":1,\"stock\":0,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-11-03T21:15:33.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":1}', '{\"precio\":\"0.5\",\"stock\":\"2\",\"updated_at\":\"2025-11-03 21:50:20\"}', '2025-11-04 03:50:20', '2025-11-04 03:50:20'),
(16, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":0.5,\"stock\":2,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-11-03T21:50:20.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":1}', '{\"stock\":1}', '2025-11-04 03:50:49', '2025-11-04 03:50:49'),
(17, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":0.5,\"stock\":1,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-11-03T21:50:49.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":1}', '{\"stock\":0}', '2025-11-04 03:52:54', '2025-11-04 03:52:54'),
(18, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":0.5,\"stock\":0,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-11-03T21:52:54.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":1}', '{\"stock\":\"2\",\"updated_at\":\"2025-11-03 21:55:03\"}', '2025-11-04 03:55:03', '2025-11-04 03:55:03'),
(19, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":0.5,\"stock\":2,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-11-03T21:55:03.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":1}', '{\"stock\":1}', '2025-11-04 03:55:27', '2025-11-04 03:55:27'),
(20, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":0.5,\"stock\":1,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-11-03T21:55:27.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":1}', '{\"stock\":0}', '2025-11-04 04:07:49', '2025-11-04 04:07:49'),
(21, 2, 'productos', 28, 'updated', '{\"id\":28,\"nombre\":\"Camisa Estampada\",\"descripcion\":\"Camisas estampadas personalizadas.\",\"precio\":0.5,\"stock\":0,\"stock_actual\":0,\"created_at\":\"2025-10-20T17:19:26.000000Z\",\"updated_at\":\"2025-11-03T22:07:49.000000Z\",\"categoria_id\":7,\"cuenta_receptora_id\":1}', '{\"stock\":\"3\",\"updated_at\":\"2025-11-03 22:11:44\"}', '2025-11-04 04:11:44', '2025-11-04 04:11:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imagens`
--

CREATE TABLE `imagens` (
  `id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint NOT NULL,
  `ruta` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `imagens`
--

INSERT INTO `imagens` (`id`, `producto_id`, `ruta`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 1, 'img/1.png', 'imagen 1', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(2, 1, 'img/productos/mI9i0u2YPMPeY5pfstubrhBvpzxlBdlUpOb4lbXN.png', 'imagen 2', '2025-09-02 00:42:05', '2025-09-08 23:28:50'),
(3, 1, 'img/productos/FDQYL7FTQQyBt5cRWfrlqnQTYUs4QOWmxH1wILi0.png', 'imagen 3', '2025-09-02 00:42:05', '2025-09-08 23:28:50'),
(4, 2, 'img/1.png', 'imagen 1', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(5, 2, 'img/2.png', 'imagen 2', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(6, 2, 'img/3.png', 'imagen 3', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(7, 3, 'img/1.png', 'imagen 1', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(8, 3, 'img/2.png', 'imagen 2', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(9, 3, 'img/3.png', 'imagen 3', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(10, 4, 'img/1.png', 'imagen 1', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(11, 4, 'img/2.png', 'imagen 2', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(12, 4, 'img/3.png', 'imagen 3', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
(13, 5, 'img/1.png', 'imagen 1', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(14, 5, 'img/7.png', 'imagen 2', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(15, 5, 'img/9.png', 'imagen 3', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(16, 6, 'img/1.png', 'imagen 1', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(17, 6, 'img/2.png', 'imagen 2', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(18, 6, 'img/3.png', 'imagen 3', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(19, 7, 'img/1.png', 'imagen 1', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(20, 7, 'img/2.png', 'imagen 2', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(21, 7, 'img/3.png', 'imagen 3', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(22, 8, 'img/1.png', 'imagen 1', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(23, 8, 'img/2.png', 'imagen 2', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(24, 8, 'img/3.png', 'imagen 3', '2025-09-02 00:45:10', '2025-09-02 00:45:10'),
(25, 9, 'img/productos/r9AsmrxcIWU7TUkUmOmIphLikx8nRGZSNxuvv0Tp.png', 'hola', '2025-09-04 05:10:04', '2025-09-04 05:10:04'),
(26, 10, 'img/productos/8XJvBlhctyxJHbEwZF2JMaUhTLov7MQpN27YbnTY.png', 'hgisgaks', '2025-09-08 23:22:01', '2025-09-08 23:22:01'),
(27, 11, 'img/productos/hBujxWDdH2FkYh92k3HmMF0AnBdYdUGNLhR98Rg3.png', 'hgisgaks', '2025-09-08 23:23:08', '2025-09-08 23:23:08'),
(28, 12, 'img/productos/KA25eQMWNloxBz4gloq0MbOAgEUG5oUvEHIuyrD8.png', 'hgisgaks', '2025-09-08 23:23:18', '2025-09-08 23:27:55'),
(29, 13, 'img/productos/rvvoR0GlahuiDcLpuRe1rJN4U2w2EaIUVwgR6rTj.png', 'qasw', '2025-09-08 23:39:17', '2025-09-08 23:39:17'),
(30, 13, 'img/productos/V7WPrXPftjtYC8fvuHmpyUchh8DyoP4ltRcvgriO.png', 'sasds', '2025-09-08 23:39:17', '2025-09-08 23:39:17'),
(31, 13, 'img/productos/01vN2BAG9GbhwQS2G1NFRCMtOdv8fWAwpKuPLxJ2.png', 'qdq', '2025-09-08 23:39:17', '2025-09-08 23:39:17'),
(32, 13, 'img/productos/u9tTxoiPnDY25NFmvKJPSyrZuhWjRrds3iDa6osX.png', 'qdwq', '2025-09-08 23:39:17', '2025-09-08 23:39:17'),
(33, 13, 'img/productos/PhqInjl94oYQUpL3ijMGlBmvGzdzTP4us6y9EZRT.png', 'efweqdf', '2025-09-08 23:39:17', '2025-09-08 23:39:17'),
(34, 14, 'img/productos/P8ORBcZP9eEakE4fSdaj5YpmK7pdXI0Zm2QoPii3.png', 'Asd', '2025-09-13 04:58:50', '2025-09-13 04:58:50'),
(35, 15, 'img/productos/51pVkP6lJw0f2v4erhzoZls26xK85jCOxfH7yKJJ.png', 'AsdaSD', '2025-09-13 04:58:59', '2025-09-18 02:28:33'),
(36, 16, 'img/productos/owkEWnIBnKHivClPOvCNvwOq8ghF390jznQSCFsm.png', 'KÑLÑ', '2025-09-13 04:59:49', '2025-09-18 03:37:02'),
(37, 19, 'img/productos/PmZ5OXwcYFBTz7juxrMPxHVbINNxPy3gcxjAXqkZ.png', 'hgisgaks', '2025-09-18 04:52:58', '2025-09-18 04:52:58'),
(38, 19, 'img/productos/CxoWGszIyxInZ3XcGLrS7YZ1NFnAFqzDqU5ZGzmj.png', 'qw', '2025-09-18 04:52:58', '2025-09-18 04:52:58'),
(39, 20, 'img/productos/yN9eLyANYFhDWesjbKLPcu3spSsK1mIkId4vPKYQ.png', 'KÑLÑ', '2025-09-18 04:58:29', '2025-09-18 04:58:29'),
(40, 20, 'img/productos/as0uL5v1076qXSsW6cVUSl9tyBLABOTglwJeAnjK.png', 'sad', '2025-09-18 04:58:29', '2025-09-18 04:58:29'),
(41, 20, 'img/productos/fLFr7MCDjo4HxDriBvvOYUawwTgNQtzAIJTrR0uQ.png', 'AsdaSD', '2025-09-18 04:58:29', '2025-09-18 04:58:29'),
(42, 20, 'img/productos/5ryXJ9bupnPXgZT7Me0NJ26XtQJPuHaGcpWHjoZv.png', 'sass', '2025-09-18 23:09:28', '2025-09-18 23:09:28'),
(43, 20, 'img/productos/agdglVHZbSPySO3orH7zkmO1SUhpGFmnq1W9eqbM.png', 'ad', '2025-09-18 23:09:57', '2025-09-18 23:09:57'),
(44, 20, 'img/productos/pybIYsKSnQ1SuS10aEdHEYe8ub1LOVllSFxLzxy7.png', 'sa', '2025-09-18 23:10:10', '2025-09-18 23:10:10'),
(45, 20, 'img/productos/13ycS4PZiBPazmbEhj2A1zSimHognT7UijMzrXxy.png', 'asda', '2025-09-18 23:26:16', '2025-09-18 23:26:16'),
(46, 21, 'img/productos/vR6tSSif8VjFTVheaFdREYDpwcTOsfAEEbWPXePf.jpg', 'asdas', '2025-09-18 23:54:31', '2025-10-08 00:50:58'),
(47, 21, 'img/productos/3WyYshOf8jtWTEUGrKYS0av5JAqcO4ETc6MQsuhx.webp', 'KÑLÑ', '2025-09-19 03:14:57', '2025-10-12 13:37:27'),
(49, 22, 'img/productos/oT3ckiUG203dczZJNn2qf31gFqYJbTH4AiOzdlYZ.png', 'hgisgaks', '2025-10-04 01:05:18', '2025-10-04 01:05:18'),
(50, 21, 'img/productos/LJB6obtoDSOuC77YIWoyx7wCiNd9IjYmOpsKP5Rk.jpg', 'ohgf', '2025-10-08 00:56:49', '2025-10-08 00:56:49'),
(51, 21, 'img/productos/bFvZ5MOUNbqoNabIx5Hw6Qw7agHNMdLpUB2Yhnl4.jpg', 'jorge falcon', '2025-10-08 00:57:15', '2025-10-08 00:57:15'),
(52, 23, 'img/productos/m904lHJM5fLm3lAn2A1EloskM6hsYf4kdEh5XC6z.jpg', 'ohgf', '2025-10-08 00:58:14', '2025-10-08 00:58:14'),
(53, 24, 'img/productos/Tmz1bFQBaqbGatvijSrwxaBRKtXs1s040k0976AT.png', 'Hola', '2025-10-11 05:54:44', '2025-10-11 05:54:44'),
(56, 25, 'img/productos/karMoag4zaIhOj2KvCulowXqlT2Qr84h4RLiCTlp.webp', 'aaa', '2025-10-13 03:29:37', '2025-10-13 03:29:37'),
(57, 26, 'img/productos/Xz8os6IY59gW0l2CLqiilCpLvqddTuRAwVdnu2Nb.jpg', 'qq', '2025-10-13 03:33:40', '2025-10-13 03:33:40'),
(59, 27, 'img/productos/nGruBItGRnCcSLrYG5DG69lnZ1W63raPHPaN9tlo.jpg', 'Hu_Tao_1', '2025-10-15 22:44:34', '2025-10-15 22:44:34'),
(60, 28, 'img/productos/05logZGDswJxfS8mlBtfQGbMsJ2If5ZxYdTIoyhB.jpg', 'Camisas estampadas personalizadas.', '2025-10-20 23:19:26', '2025-10-20 23:19:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `item_pedidos`
--

CREATE TABLE `item_pedidos` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio` double NOT NULL,
  `cantidad` bigint NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `pedido_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_02_195720_create_productos_table', 1),
(5, '2025_08_03_034522_create_imagens_table', 1),
(6, '2025_08_04_010218_create_carritos_table', 1),
(7, '2025_08_04_010516_create_carrito_producto', 1),
(8, '2025_08_04_205023_create_estados_table', 1),
(9, '2025_08_05_200337_create_perfils_table', 1),
(10, '2025_08_06_211352_create_envios_table', 1),
(11, '2025_08_06_211441_create_codigo_promocionals_table', 1),
(12, '2025_08_06_212029_create_plataforma_pagos_table', 1),
(13, '2025_08_06_212051_create_monedas_table', 1),
(14, '2025_08_10_205033_alter_user_table_add_is_admin', 1),
(15, '2025_08_11_054111_create_pedidos_table', 1),
(16, '2025_08_11_054409_add_user_id_to_pedidos_table', 1),
(17, '2025_08_14_180936_create_item_pedidos_table', 1),
(18, '2025_09_09_161825_add_numero_guia_to_pedidos_table', 2),
(19, '2025_09_17_175422_create_categorias_table', 3),
(20, '2025_09_17_000001_add_category_id_to_productos_table', 4),
(21, '2025_09_17_211157_add_portada_to_categorias_table', 5),
(22, '2025_09_17_100000_add_stock_to_productos_table', 6),
(23, '2025_09_17_100010_create_movimientos_inventario_table', 6),
(24, '2025_09_18_000001_fix_productos_categoria_and_add_stock', 7),
(25, '2025_09_28_053258_create_pages_table', 8),
(26, '2025_09_28_234238_add_content_to_pages_table', 8),
(27, '2025_09_29_004606_create_content_blocks_table', 8),
(29, '2025_10_08_181502_create_footer_blocks_table', 9),
(30, '2025_10_10_211620_add_tipo_to_codigo_promocionals_table', 10),
(31, '2025_10_10_211930_create_codigo_producto_table', 11),
(32, '2025_10_10_221931_create_cuentas_receptoras_table', 12),
(33, '2025_10_22_174852_add_cuenta_receptora_to_productos_table', 12),
(34, '2025_10_23_151154_add_paypal_credentials_to_cuentas_receptoras_table', 12),
(35, '2025_10_24_171918_create_historial_cambios_table', 12),
(36, '2025_10_24_201637_add_tipo_to_categorias_table', 12);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `monedas`
--

CREATE TABLE `monedas` (
  `iso` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `monedas`
--

INSERT INTO `monedas` (`iso`, `created_at`, `updated_at`) VALUES
('AUD', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
('EUR', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
('GBP', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
('JPY', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
('MXN', '2025-09-02 00:42:05', '2025-09-02 00:42:05'),
('USD', '2025-09-02 00:42:05', '2025-09-02 00:42:05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_inventario`
--

CREATE TABLE `movimientos_inventario` (
  `id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `tipo` enum('entrada','salida','ajuste') COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad` int NOT NULL,
  `stock_anterior` int NOT NULL,
  `stock_nuevo` int NOT NULL,
  `motivo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referencia` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `movimientos_inventario`
--

INSERT INTO `movimientos_inventario` (`id`, `producto_id`, `tipo`, `cantidad`, `stock_anterior`, `stock_nuevo`, `motivo`, `referencia`, `user_id`, `created_at`, `updated_at`) VALUES
(7, 1, 'entrada', 1, 0, 1, NULL, NULL, 2, '2025-09-18 22:47:51', '2025-09-18 22:47:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pages`
--

CREATE TABLE `pages` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `custom_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pages`
--

INSERT INTO `pages` (`id`, `title`, `icon`, `slug`, `content`, `custom_url`, `is_active`, `order`, `created_at`, `updated_at`) VALUES
(1, 'Inicio', 'bi-house2', 'inicio', NULL, NULL, 1, 1, '2025-09-29 20:51:22', '2025-10-07 04:22:18'),
(11, 'Contácto', NULL, 'contacto', NULL, NULL, 1, 4, '2025-10-07 04:53:40', '2025-10-20 21:30:19'),
(12, 'Catalogo', NULL, 'catalogo', NULL, NULL, 1, 2, '2025-10-07 23:36:44', '2025-10-07 23:36:44'),
(13, '¿Quienes Somos?', NULL, 'quienes-somos', NULL, NULL, 1, 3, '2025-10-07 23:48:15', '2025-10-20 21:30:05'),
(22, 'Eventos', NULL, 'galeria', NULL, NULL, 1, 5, '2025-10-20 21:29:07', '2025-10-28 04:48:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('intzinjose1498472@gmail.com', '$2y$12$6NZV6nWEUouOCt.5mn3bk.u/cj4FvVDhZT96.0mr.d8ETOP9EFN3O', '2025-10-23 01:31:49');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` bigint UNSIGNED NOT NULL,
  `estado` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pagado',
  `numero_guia` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha` date NOT NULL DEFAULT '2025-09-01',
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfils`
--

CREATE TABLE `perfils` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `estado_id` bigint UNSIGNED NOT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ciudad` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `perfils`
--

INSERT INTO `perfils` (`id`, `user_id`, `estado_id`, `direccion`, `ciudad`, `codigo`, `telefono`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'guadalajara jalisco', 'guadalajara', '44100', '3330107715', '2025-09-02 05:05:45', '2025-09-02 05:05:45'),
(2, 2, 2, 'guadalajara jalisco', 'guadalajara', '44100', '3330107756', '2025-10-11 04:02:27', '2025-10-11 04:58:01'),
(3, 6, 33, 'asdsa', 'asas', '456', '3301231234', '2025-10-21 00:23:58', '2025-10-21 00:23:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plataforma_pagos`
--

CREATE TABLE `plataforma_pagos` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `plataforma_pagos`
--

INSERT INTO `plataforma_pagos` (`id`, `nombre`, `imagen`, `created_at`, `updated_at`) VALUES
(1, 'PayPal', 'paypal.png', '2025-09-02 00:42:05', '2025-09-02 00:42:05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio` double NOT NULL,
  `stock` int UNSIGNED NOT NULL DEFAULT '0',
  `stock_actual` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `categoria_id` bigint UNSIGNED DEFAULT NULL,
  `cuenta_receptora_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `stock`, `stock_actual`, `created_at`, `updated_at`, `categoria_id`, `cuenta_receptora_id`) VALUES
(28, 'Camisa Estampada', 'Camisas estampadas personalizadas.', 0.5, 4, 0, '2025-10-20 23:19:26', '2025-11-05 03:49:58', 7, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0i6HFHWfW4wv3OPMY1rlqMMiH2RuIYNSdxM5ighq', NULL, '93.158.90.66', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36 Agency/93.8.2357.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWnZDbWRrNmxkdzBxbjNLWWFtc0FTa0N2OW5uNDVoVEU5Ymk0TUxFdyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771332650),
('0Ypk1fpaBASpE9yplAQxQgsZfV2Zcz3WjrCYQkX9', NULL, '109.205.211.39', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:120.0) Gecko/20100101 Firefox/120.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUk0wd0NKeUQxUHc4bDJ1a05GZXBYSTV4ZXFlQm1vRjZUWkdEY3hkUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14L3B1YmxpYy93cC1hZG1pbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1771288118),
('5ooJb0Seo5zkMbO2wnQz1bTQigTbPlw16pBmcgQm', NULL, '207.46.13.17', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUjJxVUxFd3Rydk9MS2FqWEJQcTM0TVkwWDVCM3NTM0xWd0ZyUmdWWCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14L2luaWNpbz9xPTIwMjYiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1771281654),
('70rMwNHLYJ8CrV6x9CznkRIeedj7J3P7AXljEkK6', NULL, '2001:4ba0:cafe:c13::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.114 Safari/537.36 Edg/91.0.864.54', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicGtXTG1yY1BpenBkODlraWpGb0ZBcGRnc05Ka0ZXNzY4cTdOV0szRiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771338222),
('8cp1gACZQydabABiJcEieagS0CV1TRGw0eNbq5gN', NULL, '205.210.31.40', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWlU3SnE0ZXoxeDA3TDM3QVY0UnE4REJrekh0UTh6SEd3b0NKNHhNeSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vd3d3Lndvcmxkd2lkZWdhbWVzLmNvbS5teCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1771329725),
('8dHBKEPSxumxXBDGnfabPbk1jgQRYUNsTgfwpkwn', NULL, '3.139.242.79', 'visionheight.com/scan Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWWZ1Q09rNlRnblNtYnhHQzV0RklITlhsREtnYzBsa3gxNG9uOURSQSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly9tYWlsLndvcmxkd2lkZWdhbWVzLmNvbS5teCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1771335852),
('9vC7HCSigcQEoueAHIVB3PN9avFbVcCWxOejGQ9P', NULL, '3.139.242.79', 'visionheight.com/scan Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOVk0SnpSWkIwakhmak5JbWZaeXFqd1MzeU53c3NxWDNZYVAxVm0xUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vbWFpbC53b3JsZHdpZGVnYW1lcy5jb20ubXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1771335905),
('aTioixuomLMgc8DnDE2gkHIqmRLjXdfXwmRocZM8', NULL, '66.249.83.104', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRmhxRk1JTHRGOHFMamZiY2tFSmJ0UFFGNHlZd2NrcjdTbnYyWUpmOSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771282455),
('bO5Lix1eh3AKXr7YbXFjC94U2eZmykMSlCJN4hHV', NULL, '205.210.31.50', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMHZhMnlpRkp0azFtMWdPZ2E2UG5ZbE5sUklGc2RVMTdEZEN2OXFYbiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771308704),
('BopuaQEd1OL7Cdp1so7tDf6SfKlDdT8i3OkZRZLl', NULL, '66.249.83.104', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ2hSTkIxU3hTYkQxVGlDV25XRWFaS3JBbXhpQTJVYmxKY0xvYXZoSSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771282455),
('CIElpLBUi6dJs6QANE8E44eIVSLYYEzoy0DUU7r1', NULL, '198.235.24.141', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUjRqSkxQTkR2OXUyWFRjNno2dDFXOUVEbzJVYlpKbzI0RFM0bU9OaSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771310018),
('CWPTP13x2rsaPZRZvWLTrasVqzcQli4lmyNWUOo0', NULL, '93.158.90.70', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36 Agency/93.8.2357.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidnk4dWRpNGRQa3V3cUt2TVNtTWNTRUl1YUM3V3VGMVhCOGlPd2NFaiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14L3F1aWVuZXMtc29tb3MiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1771332650),
('CZwp3iciCvrImH6ydjDiWSYCNFRJ13wN5R29hz8R', NULL, '198.235.24.243', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoienVFSkN3dFlRR1BIZGRkZ0E0b01PaG1XYmlYWEJDZnRIQ2N2TkxtayI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vd3d3Lndvcmxkd2lkZWdhbWVzLmNvbS5teCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1771282705),
('dhxFicX9xGeKsVuy0fETZJYkhG2mLwOEhgUZYI1M', NULL, '157.55.39.49', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMkRIVTBHaGpYemtYSFlIV1dtZzNhQWduSlllSE5RbHVwT0kzQ0N3SyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14L2luaWNpbz9xPSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1771315952),
('gb2Ax5G8sP4Rz2jP3f1yFyYQB0uC11e5Qsr34Jlq', NULL, '93.158.90.74', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36 Agency/93.8.2357.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS3F3WVhmZUl3akdFOU1oYTd5NHVtS05NejRaaEpkaUtyU3htcjVJQSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14L2NvbnRhY3RvIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771332651),
('h0qOW4ZOJS6rOXuDmrXNHpIWVo4FgskC0bAhh6s8', NULL, '187.188.149.224', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYXJmb3V5YUhrTzU5cmpIaTNvY2VqSmgxVGVRTUlIcGtaelFOZnljeSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDQ6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14L3Bhc3N3b3JkL3Jlc2V0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771282433),
('lMswb59LKKmUEXeBvWWQtc6sGpFwN1nk3J8SM588', 2, '2806:370:561c:8beb:8b0b:1eab:ed4f:14d6', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Mobile Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiN0tNREF5eE1pUHpJWExjWHFjUzdqVVUzakNXZXRJS3o1YW52Ym12OCI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czo1NjoiaHR0cHM6Ly93b3JsZHdpZGVnYW1lcy5jb20ubXgvYWRtaW4vcGVkaWRvcy91bnJlYWQtY291bnQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1771283440),
('qxZN2HrRgZA3uZ5W9wc21Nv8aRLti4NwklqjGUDR', NULL, '93.158.90.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36 Agency/93.8.2357.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRmZXcmtjVTV0alk3VnBIWTU0OFcyM0F6WE50Z0tOcGM4QkN1alZmYSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14L2NhdGFsb2dvIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771332650),
('QZA5VfxjITPsKsdK91VhFROt5QanPr8ibCOfIn9I', NULL, '187.252.83.197', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWHozVEkzemlnc3AxODdVTmtrbnJ1VHhWblZ6cVRnZlVTUGF0REZyMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14L2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771282368),
('reVqgkIn1w8AbCcYO5f9pYGFjdUJk4NJJ38msdYT', NULL, '66.249.83.135', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRkQwdVhvWno4ZjZ5U2pWNDVvUGNIN3R1c3pCUlZ2eHZlY2k5RHJDQiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd29ybGR3aWRlZ2FtZXMuY29tLm14Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771282455),
('TY3hfSik04d1QAZRNgkLtWS3YDfderYJqajUK4wq', NULL, '198.235.24.37', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNEloVVE0RWF1c0N4VTBCQ3dxVnNmYkZTQlBEbVBXcnIxVEZIRzhtWCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vbWFpbC53b3JsZHdpZGVnYW1lcy5jb20ubXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1771297485),
('uQGAJ76tiz7VQ4qqCvQXwx22GXniC3PnnxGIsgYo', NULL, '66.249.83.105', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoidllBemFuekNyZGM1cU5BOHM4U3JCTFNDY3hoN2NQTDVLbXBOcTRuZiI7czo3OiJNZXNzYWdlIjtzOjQ5OiJOZWNlc2l0YXMgc2VyIGFkbWluaXN0cmFkb3IgcGFyYSB2ZXIgZXN0YSBww6FnaW5hIjtzOjY6Il9mbGFzaCI7YToyOntzOjM6Im5ldyI7YTowOnt9czozOiJvbGQiO2E6MTp7aTowO3M6NzoiTWVzc2FnZSI7fX1zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czo0MDoiaHR0cHM6Ly93b3JsZHdpZGVnYW1lcy5jb20ubXgvYWRtaW4vaG9tZSI7fX0=', 1771282455);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `is_admin`) VALUES
(2, 'Dev', 'intzinjose1498472@gmail.com', NULL, '$2y$12$m.UmgnHK1hu5O1bGPG9ubuHz8FHhw6ki06bqNLs9/JMllMkFVm.8m', 'nXy2XN91HNzdJ9iGMBYKXrLkYQUKjYYt17DowxVL8w9ocM433qQETsGGSfhh', '2025-09-02 00:45:49', '2025-11-04 04:50:44', 1),
(3, 'jose antonio', 'josai.lopz@gmail.com', NULL, '$2y$12$5hiiYu3q1Utt2SPEDFLIPOqOPIgQtGP18KSBJKThrsYCP.X93C7Tu', 'WCTnSEgwCPoPwlMHTS1ahamfeHl44Vx3Hl6qblaGCOoXGw3tmjPeTjriGLjD', '2025-09-02 05:04:55', '2026-02-13 05:24:46', 0),
(6, 'NEXO', 'josai@gmail.com', NULL, '$2y$12$BN0prJNiQLLxxpaooAeweu/enQ3..e6MxlUNoZufRJTPxoOEqyVX2', NULL, '2025-09-17 20:39:23', '2025-09-18 23:10:56', 0),
(9, 'Adminstrador General', 'adminstrador@worldwidegames.com.mx', NULL, '$2y$12$Xlq/26hzTUezaGbyBqe5Ou3Tc9F8m9EdniqWi6vMlP0hLt3abIOES', 'WkH8YioFKP3zFd7WNXLiY76VYApHb3l3ZFKk0ZRI2WM7azIdjGlLZD4AKtnM', '2025-11-04 02:57:49', '2025-11-26 23:06:09', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `carritos`
--
ALTER TABLE `carritos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carritos_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `carrito_producto`
--
ALTER TABLE `carrito_producto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carrito_producto_carrito_id_index` (`carrito_id`),
  ADD KEY `carrito_producto_producto_id_index` (`producto_id`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categorias_nombre_unique` (`nombre`);

--
-- Indices de la tabla `codigo_producto`
--
ALTER TABLE `codigo_producto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `codigo_producto_producto_id_foreign` (`producto_id`),
  ADD KEY `codigo_producto_codigo_promocional_id_foreign` (`codigo_promocional_id`);

--
-- Indices de la tabla `codigo_promocionals`
--
ALTER TABLE `codigo_promocionals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo_promocionals_codigo_unique` (`codigo`);

--
-- Indices de la tabla `content_blocks`
--
ALTER TABLE `content_blocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `content_blocks_page_id_foreign` (`page_id`);

--
-- Indices de la tabla `cuentas_receptoras`
--
ALTER TABLE `cuentas_receptoras`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cuentas_receptoras_plataforma_pago_id_mp_collector_id_unique` (`plataforma_pago_id`,`mp_collector_id`);

--
-- Indices de la tabla `envios`
--
ALTER TABLE `envios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `estados`
--
ALTER TABLE `estados`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `footer_blocks`
--
ALTER TABLE `footer_blocks`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `historial_cambios`
--
ALTER TABLE `historial_cambios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `historial_cambios_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `imagens`
--
ALTER TABLE `imagens`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `item_pedidos`
--
ALTER TABLE `item_pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_pedidos_producto_id_foreign` (`producto_id`),
  ADD KEY `item_pedidos_pedido_id_foreign` (`pedido_id`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `monedas`
--
ALTER TABLE `monedas`
  ADD PRIMARY KEY (`iso`);

--
-- Indices de la tabla `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `movimientos_inventario_user_id_foreign` (`user_id`),
  ADD KEY `movimientos_inventario_producto_id_created_at_index` (`producto_id`,`created_at`);

--
-- Indices de la tabla `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedidos_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `perfils`
--
ALTER TABLE `perfils`
  ADD PRIMARY KEY (`id`),
  ADD KEY `perfils_user_id_foreign` (`user_id`),
  ADD KEY `perfils_estado_id_foreign` (`estado_id`);

--
-- Indices de la tabla `plataforma_pagos`
--
ALTER TABLE `plataforma_pagos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `productos_categoria_id_foreign` (`categoria_id`),
  ADD KEY `productos_cuenta_receptora_id_foreign` (`cuenta_receptora_id`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carritos`
--
ALTER TABLE `carritos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `carrito_producto`
--
ALTER TABLE `carrito_producto`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `codigo_producto`
--
ALTER TABLE `codigo_producto`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `codigo_promocionals`
--
ALTER TABLE `codigo_promocionals`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `content_blocks`
--
ALTER TABLE `content_blocks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT de la tabla `cuentas_receptoras`
--
ALTER TABLE `cuentas_receptoras`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `envios`
--
ALTER TABLE `envios`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `estados`
--
ALTER TABLE `estados`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `footer_blocks`
--
ALTER TABLE `footer_blocks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `historial_cambios`
--
ALTER TABLE `historial_cambios`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `imagens`
--
ALTER TABLE `imagens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT de la tabla `item_pedidos`
--
ALTER TABLE `item_pedidos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de la tabla `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `perfils`
--
ALTER TABLE `perfils`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `plataforma_pagos`
--
ALTER TABLE `plataforma_pagos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carritos`
--
ALTER TABLE `carritos`
  ADD CONSTRAINT `carritos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `carrito_producto`
--
ALTER TABLE `carrito_producto`
  ADD CONSTRAINT `carrito_producto_carrito_id_foreign` FOREIGN KEY (`carrito_id`) REFERENCES `carritos` (`id`),
  ADD CONSTRAINT `carrito_producto_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `codigo_producto`
--
ALTER TABLE `codigo_producto`
  ADD CONSTRAINT `codigo_producto_codigo_promocional_id_foreign` FOREIGN KEY (`codigo_promocional_id`) REFERENCES `codigo_promocionals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `codigo_producto_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `content_blocks`
--
ALTER TABLE `content_blocks`
  ADD CONSTRAINT `content_blocks_page_id_foreign` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `cuentas_receptoras`
--
ALTER TABLE `cuentas_receptoras`
  ADD CONSTRAINT `cuentas_receptoras_plataforma_pago_id_foreign` FOREIGN KEY (`plataforma_pago_id`) REFERENCES `plataforma_pagos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `historial_cambios`
--
ALTER TABLE `historial_cambios`
  ADD CONSTRAINT `historial_cambios_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `item_pedidos`
--
ALTER TABLE `item_pedidos`
  ADD CONSTRAINT `item_pedidos_pedido_id_foreign` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`),
  ADD CONSTRAINT `item_pedidos_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  ADD CONSTRAINT `movimientos_inventario_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `movimientos_inventario_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `perfils`
--
ALTER TABLE `perfils`
  ADD CONSTRAINT `perfils_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`),
  ADD CONSTRAINT `perfils_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `productos_cuenta_receptora_id_foreign` FOREIGN KEY (`cuenta_receptora_id`) REFERENCES `cuentas_receptoras` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
