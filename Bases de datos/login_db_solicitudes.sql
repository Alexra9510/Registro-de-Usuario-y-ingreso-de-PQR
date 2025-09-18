-- MySQL dump 10.13  Distrib 8.0.43, for Win64 (x86_64)
--
-- Host: localhost    Database: login_db
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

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
-- Table structure for table `solicitudes`
--

DROP TABLE IF EXISTS `solicitudes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `solicitudes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `asunto` varchar(255) NOT NULL,
  `mensaje` text NOT NULL,
  `respuesta` text DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitudes`
--

LOCK TABLES `solicitudes` WRITE;
/*!40000 ALTER TABLE `solicitudes` DISABLE KEYS */;
INSERT INTO `solicitudes` VALUES (1,1,'PQR','QUEJA','El asesor que me atendió fue demasiado grosero al realizar la consulta solicitada, solicito sea escuchada la llamada y se tomen las medidas pertinentes.',NULL,'2025-09-12 04:00:26'),(2,1,'Sugerencia','Mejor servicio','Mejorar la calidad del servicio y la agilidad en la atención \r\n\r\nmuchas gracias.',NULL,'2025-09-12 04:04:39'),(3,1,'Felicitacion','Felicitaciones','Felicito al asesor que atendió mi llamada ya que fue alguien ágil y eficiente. ',NULL,'2025-09-12 04:05:29'),(4,4,'PQR','Prueba ','se realiza la prueba que registre correctamente en la base de datos de las PQR',NULL,'2025-09-13 21:09:43'),(5,4,'Sugerencia','Prueba2','Se realiza la prueba para validar que registre en la base de datos correctamente.',NULL,'2025-09-13 21:12:11'),(6,4,'Felicitacion','Prueba3','Se realiza la prueba para validar que registre en el sistema correctamente.',NULL,'2025-09-13 21:13:11'),(7,20,'PQR','PQR ALEX','En esta prueba demostraremos que efectivamente guarda nuestra base de datos el id del usuario especifico.',NULL,'2025-09-18 04:16:08'),(8,20,'Sugerencia','Sugerencia Alex','Se sugiere que el proyecto esta funcionando correctamente en todas las pruebas.',NULL,'2025-09-18 04:17:36'),(9,20,'Felicitacion','Felicitaciones Alex','El trabajo esta funcionando tal cual es la propuesta que se tiene planeada para el usuario final.',NULL,'2025-09-18 04:18:39');
/*!40000 ALTER TABLE `solicitudes` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-09-17 23:44:55
