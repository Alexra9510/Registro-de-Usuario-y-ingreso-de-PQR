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
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_completo` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `correo` (`correo`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'Alexander Ramirez','alexra@email.com','$2y$10$2rw3ezjva/Tob5BFX/JYr.o78Oiz6L2dwiXK.96M4T.sfiCaRhAeK'),(2,'Juliana Cardona','julica@email.com','$2y$10$GxNwdf8fArpnFGNGQBwCP.9fCw3G8X9dacMVps40kKZ2aftdqpu1y'),(3,'Anderson Cabrera','anderca123@email.co','$2y$10$t21ZfOz94MO6934eICksiucP7muNP0iAWt2QU0MJG8XdrOPNdcz9S'),(4,'Javier Henao','javi456@email.com','$2y$10$gjrUqDqtZAK2/HuXpvYOXeZ6/.PNY9ZOUE3ihIgDCMCnLcQAUeFIm'),(5,'Luis Piedrahita','luisp@email.co','$2y$10$99x.VbEcH8QS3dcZDctK5uIU1Tm5U9Q6fw.tRRml1mItJ2zKgR9wG'),(6,'Julio Hernandez','Hernandezju@email.es','$2y$10$Ef/pgY0qLDv/Ol/2HitvhOyGyVAnzB80s5HIHtIUORF/KplKOA87u'),(7,'Duvier Fierro','duvifi@email.com','$2y$10$vwBluWSvTr4AHfq43/566.WvWwuFk.AOQQQ3bdCq1l3x5gnECcT0O'),(8,'Fabian Cardona','fabica@email.co','$2y$10$OhvTOEL6St/cKfGgXrnzBOcbYNg9E7Yf4zXY5jIO6psjpWJziO.oy'),(9,'Carlos Herrera','herrecarlos@email.es','$2y$10$21PjEesk/FXVRQ0j1UE1ZuNGa3sha9myBGw0N1j90gmUL24t4qKfO'),(10,'Lorena Monsalve','loremo@emial.es','$2y$10$QCcGWTrIu7WsJJ/Xx0uYsOHLsQN.KQ4V1mCYlAswozEgt2DQzETba'),(11,'Santiago Ramirez','santira@email.es','$2y$10$F34rJnqwNyUe63elERiTeONunv8RCxsALQU3hF4Ql915ajiZYNRei'),(12,'Fernanda Orozco','fercha@email.com','$2y$10$chBexjp/aMY2Q9iQdrrAVe9awP.Mm2rHbU2Otq7pJQyzkW5bSo1FK'),(13,'Jenifer Arango','Jenara@email.es','$2y$10$kiMAcdDOW.2Mr823EASEJOzkhab8n62RoyTmC9f/OR3.20/1gqdLO'),(14,'Daniela Zuluaga','Daniz@email.es','$2y$10$ZFZCyRynwSQFxWhiNHTOzOyd4uhV8jkTkfGc/CdkKUmpz6KgkgzoO'),(15,'Cristian Araujo','cristancho@email.com','$2y$10$qeFh6NgHsihVaHgbkEDMLeCP4tqrHkk6NbzLhrsb.kBsaC.xFgKZO'),(16,'Wilson Arbelaez','wilez@email.es','$2y$10$VA2a/cpTLgxw66XGTu5HeeagpJUVpsrIQlgGGrcdbbqfgZXLpGiM2'),(17,'Nubia Blanco','nublanca@email.es','$2y$10$XHmxPlcJN1ZQh79g9T49/O7fVTo1OwnafO1MEScuqq4JFgASQhgwW'),(18,'Camilo Bolivar','camivar@email.es','$2y$10$auq0Oa5bhsl9HtAVX0bOgu.RgCVM6wmsBwsI78ySOUT6mokFmxCka'),(19,'Juan Soto','Jusot@email.es','$2y$10$2wlArTQD4osDG8A2iXBDNeFAOd/UmLei7Da1Ut6Vbz5iMYorklQLy'),(20,'Alexander Franco','alexfra@email.es','$2y$10$9812245bUtwfFpU8A57wSeiv7terDvfdclRfzOSyelF33z11k5nxi');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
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
