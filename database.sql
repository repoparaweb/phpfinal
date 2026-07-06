-- MySQL dump 10.13  Distrib 8.0.45, for Win64 (x86_64)
--
-- Host: localhost    Database: php
-- ------------------------------------------------------
-- Server version	8.0.45

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `citas`
--

DROP TABLE IF EXISTS `citas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `citas` (
  `idCita` int NOT NULL AUTO_INCREMENT,
  `idUser` int NOT NULL,
  `fecha_cita` date NOT NULL,
  `motivo_cita` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`idCita`),
  KEY `fk_citas_users_data` (`idUser`),
  CONSTRAINT `fk_citas_users_data` FOREIGN KEY (`idUser`) REFERENCES `users_data` (`idUser`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `noticias`
--

DROP TABLE IF EXISTS `noticias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `noticias` (
  `idNoticia` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `texto` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha` date NOT NULL,
  `idUser` int NOT NULL,
  PRIMARY KEY (`idNoticia`),
  UNIQUE KEY `titulo` (`titulo`),
  KEY `fk_noticias_users_data` (`idUser`),
  CONSTRAINT `fk_noticias_users_data` FOREIGN KEY (`idUser`) REFERENCES `users_data` (`idUser`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users_data`
--

DROP TABLE IF EXISTS `users_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users_data` (
  `idUser` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sexo` enum('hombre','mujer','otro') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`idUser`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users_login`
--

DROP TABLE IF EXISTS `users_login`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users_login` (
  `idLogin` int NOT NULL AUTO_INCREMENT,
  `idUser` int NOT NULL,
  `usuario` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`idLogin`),
  UNIQUE KEY `idUser` (`idUser`),
  UNIQUE KEY `usuario` (`usuario`),
  CONSTRAINT `fk_users_login_users_data` FOREIGN KEY (`idUser`) REFERENCES `users_data` (`idUser`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Initial test users
--

INSERT INTO `users_data`
(`idUser`, `nombre`, `apellidos`, `email`, `telefono`, `fecha_nacimiento`, `direccion`, `sexo`)
VALUES
(1, 'Admin', 'Principal', 'admin@example.com', '000000000', '2000-01-01', 'Administracion', 'otro'),
(2, 'Usuario', 'Demo', 'user@example.com', '111111111', '2001-02-02', 'Zona usuario', 'otro');

INSERT INTO `users_login`
(`idLogin`, `idUser`, `usuario`, `password`, `rol`)
VALUES
(1, 1, 'admin', '$2y$10$O47/MRCQd7eYz8jwtr2j7.3KvBnR1uZRde42NMXxFF5THAz4soBSi', 'admin'),
(2, 2, 'user', '$2y$10$KIFezElLiAeA/2lh1Lt6jOKfvEhWxnnr6exotg7.1q.PFMhSJa6n.', 'user');

--
-- Initial news
--

INSERT INTO `noticias`
(`idNoticia`, `titulo`, `imagen`, `texto`, `fecha`, `idUser`)
VALUES
(1, 'Baseline ayuda a decidir qué tecnologías web usar en 2026', 'assets/img/noticias/web-baseline-2026.png', 'El desarrollo web actual avanza muy rápido, pero no todas las funciones modernas llegan al mismo tiempo a todos los navegadores.\n\nPor eso Baseline, la referencia impulsada por web.dev y el grupo WebDX, se ha convertido en una herramienta útil para decidir qué características se pueden usar con seguridad. Baseline distingue entre funciones recién disponibles, cuando ya funcionan en los navegadores principales, y funciones ampliamente disponibles, cuando han pasado 30 meses desde esa interoperabilidad.', '2026-06-25', 1),
(2, 'La IA cambia el trabajo del programador, pero no sustituye el criterio humano', 'assets/img/noticias/ia-desarrollo-software.png', 'La inteligencia artificial ya forma parte del día a día de muchos equipos de desarrollo. El informe DORA 2025 sobre desarrollo asistido por IA destaca que estas herramientas funcionan como amplificadores: pueden potenciar equipos bien organizados, pero también hacer más visibles sus debilidades.\n\nEsto significa que el valor del programador no desaparece. Al contrario, gana importancia la capacidad de revisar, decidir, probar y entender si el código generado realmente resuelve el problema.', '2026-06-25', 1),
(3, 'OWASP Top 10 2025 recuerda que la seguridad debe empezar en el código', 'assets/img/noticias/seguridad-web-owasp.png', 'La seguridad web sigue siendo una prioridad para cualquier proyecto que maneje usuarios, sesiones, formularios o bases de datos. OWASP mantiene el Top 10 como un documento de referencia para que desarrolladores y organizaciones conozcan los riesgos más críticos de las aplicaciones web.\n\nLa versión más reciente, OWASP Top Ten 2025, insiste en que la seguridad no debe dejarse para el final. Validar datos, proteger accesos, usar consultas preparadas, controlar permisos y revisar dependencias son prácticas que deben formar parte del desarrollo diario.', '2026-06-25', 1);
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-27  0:36:45
