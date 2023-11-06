-- MySQL dump 10.13  Distrib 8.0.19, for Win64 (x86_64)
--
-- Host: localhost    Database: noticias
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.28-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(100) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  PRIMARY KEY (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias`
--

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` VALUES (1,'Salud','Noticias sobre la salud'),(2,'Sociales','Noticias Sociales'),(3,'Deportivas','Noticias sobre el deporte UAS'),(4,'Test','Pruebas');
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `noticias`
--

DROP TABLE IF EXISTS `noticias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `noticias` (
  `id_noticia` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `autor` varchar(100) NOT NULL,
  `fecha_publicacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `enlace_imagen` varchar(200) NOT NULL,
  `enlace_noticia` varchar(200) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `etiquetas` varchar(100) NOT NULL,
  PRIMARY KEY (`id_noticia`),
  KEY `noticias_FK` (`id_categoria`),
  CONSTRAINT `noticias_FK` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `noticias`
--

LOCK TABLES `noticias` WRITE;
/*!40000 ALTER TABLE `noticias` DISABLE KEYS */;
INSERT INTO `noticias` VALUES (1,'Importante atender las señales que indican que se tiene un problema de salud mental y darle la importancia que merece, señala psicólogo de la UAS','La salud mental es uno de los pilares primordiales para el bienestar y el desarrollo pleno de las personas, es por ello que es importante atender las señales que afectan el buen estado emocional, social y psicológico y darle realmente la importancia que se merece.','UAS','2023-11-06 16:49:33','http://www.uas.edu.mx/multimedia/galerias/2023/10/grande_264901001697063011.jpg','https://dcs.uas.edu.mx/noticias/7660/importante-atender-las-senales-que-indican-que-se-tiene-un-problema-de-salud-mental-y-darle-la-importancia-que-merece-senala-psicologo-de-la-uas',1,'Uas,Salud,Noticias'),(2,'Niñas de la Escuela de Tiro con Arco de la UAS viajarán a Cosalá para participar en el Torneo Nacional Indoor Calacas','Los integrantes de la Escuela de Tiro con Arco de la Universidad Autónoma de Sinaloa (UAS) viajarán este fin de semana a Cosalá, para participar en el Torneo Indoor Calacas, donde tendrán oportunidad de demostrar los avances que han tenido en el poco tiempo que llevan practicando en el Estadio Universitario.','UAS','2023-10-12 21:22:50','http://www.uas.edu.mx/multimedia/galerias/2023/10/grande_366240001697086003.jpg','https://dcs.uas.edu.mx/noticias/7661/ninas-de-la-escuela-de-tiro-con-arco-de-la-uas-viajaran-a-cosala-para-participar-en-el-torneo-nacional-indoor-calacas',3,'Uas,Deportes,Noticias'),(3,'Pruebas','Prueba','YO','2023-11-06 05:47:00','https://sirsasin.com/wp-content/uploads/2021/09/Test-Product.jpeg','https://www.speedtest.net/es',1,'Test,Pruebas'),(10,'PRUEBA','TEST','TEST','2023-11-06 16:24:25','TEST','TEST',4,'TEST'),(11,'Noticia 1','Descripción de la noticia 1','Autor 1','2023-11-06 17:01:51','https://www.google.com/url?sa=i&url=https%3A%2','TEST',4,'TEST'),(13,'PRUEBA','TEST','TEST','2023-11-06 17:04:42','TEST','TEST',1,'TEST');
/*!40000 ALTER TABLE `noticias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'noticias'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2023-11-06 10:12:14
