-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: biblioteka
-- ------------------------------------------------------
-- Server version	8.0.46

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
-- Table structure for table `autor`
--

DROP TABLE IF EXISTS `autor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `autor` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ime` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prezime` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `autor`
--

LOCK TABLES `autor` WRITE;
/*!40000 ALTER TABLE `autor` DISABLE KEYS */;
INSERT INTO `autor` VALUES (1,'Ivo','Andric'),(2,'Mesa','Selimovic'),(3,'Danilo','Kis'),(4,'Jovan','Jovanovic Zmaj'),(5,'Branko','Copic'),(6,'Borislav','Pekic'),(7,'George','Orwell'),(8,'Gabriel Garcia','Marquez'),(9,'Paulo','Coelho'),(10,'Fyodor','Dostoevsky'),(11,'Leo','Tolstoy'),(12,'Harper','Lee'),(13,'J.R.R.','Tolkien'),(14,'Mark','Twain'),(15,'Jane','Austen'),(16,'Emily','Bronte');
/*!40000 ALTER TABLE `autor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `izdavac`
--

DROP TABLE IF EXISTS `izdavac`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `izdavac` (
  `id` int NOT NULL AUTO_INCREMENT,
  `naziv` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `naziv` (`naziv`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `izdavac`
--

LOCK TABLES `izdavac` WRITE;
/*!40000 ALTER TABLE `izdavac` DISABLE KEYS */;
INSERT INTO `izdavac` VALUES (3,'Dereta'),(1,'Laguna'),(2,'Vulkan');
/*!40000 ALTER TABLE `izdavac` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `knjiga`
--

DROP TABLE IF EXISTS `knjiga`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `knjiga` (
  `id` int NOT NULL AUTO_INCREMENT,
  `naziv` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `godina` int DEFAULT NULL,
  `ukupno` int NOT NULL,
  `dostupno` int NOT NULL,
  `izdavacID` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `izdavacID` (`izdavacID`),
  CONSTRAINT `knjiga_ibfk_1` FOREIGN KEY (`izdavacID`) REFERENCES `izdavac` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `knjiga`
--

LOCK TABLES `knjiga` WRITE;
/*!40000 ALTER TABLE `knjiga` DISABLE KEYS */;
INSERT INTO `knjiga` VALUES (1,'Na Drini cuprija',1945,5,3,1),(2,'Tvrdjava',1970,4,2,2),(3,'Basta pepeo',1965,3,1,3),(4,'Plavi cuperak',1956,6,4,1),(5,'Orlovi rano lete',1957,5,5,2),(6,'Besnilo',1983,2,1,3),(7,'1984',1949,5,2,1),(8,'Sto godina samoce',1967,4,2,2),(9,'Alhemicar',1988,6,4,3),(10,'Zlocin i kazna',1866,3,1,1),(11,'Rat i mir',1869,2,1,2),(12,'Ubiti pticu rugalicu',1960,5,5,3),(13,'Gospodar prstenova',1954,4,2,1),(14,'Avanture Haklberi Fina',1884,3,2,2),(15,'Gordost i predrasuda',1813,4,3,3),(16,'Orkanski visovi',1847,2,1,1);
/*!40000 ALTER TABLE `knjiga` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `knjigaautor`
--

DROP TABLE IF EXISTS `knjigaautor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `knjigaautor` (
  `knjigaID` int NOT NULL,
  `autorID` int NOT NULL,
  PRIMARY KEY (`knjigaID`,`autorID`),
  KEY `autorID` (`autorID`),
  CONSTRAINT `knjigaautor_ibfk_1` FOREIGN KEY (`knjigaID`) REFERENCES `knjiga` (`id`),
  CONSTRAINT `knjigaautor_ibfk_2` FOREIGN KEY (`autorID`) REFERENCES `autor` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `knjigaautor`
--

LOCK TABLES `knjigaautor` WRITE;
/*!40000 ALTER TABLE `knjigaautor` DISABLE KEYS */;
INSERT INTO `knjigaautor` VALUES (1,1),(2,2),(3,3),(4,4),(5,5),(6,6),(7,7),(8,8),(9,9),(10,10),(11,11),(12,12),(13,13),(14,14),(15,15),(16,16);
/*!40000 ALTER TABLE `knjigaautor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `knjigazanr`
--

DROP TABLE IF EXISTS `knjigazanr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `knjigazanr` (
  `knjigaID` int NOT NULL,
  `zanrID` int NOT NULL,
  PRIMARY KEY (`knjigaID`,`zanrID`),
  KEY `zanrID` (`zanrID`),
  CONSTRAINT `knjigazanr_ibfk_1` FOREIGN KEY (`knjigaID`) REFERENCES `knjiga` (`id`),
  CONSTRAINT `knjigazanr_ibfk_2` FOREIGN KEY (`zanrID`) REFERENCES `zanr` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `knjigazanr`
--

LOCK TABLES `knjigazanr` WRITE;
/*!40000 ALTER TABLE `knjigazanr` DISABLE KEYS */;
/*!40000 ALTER TABLE `knjigazanr` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `korisnik`
--

DROP TABLE IF EXISTS `korisnik`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `korisnik` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ime` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prezime` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefon` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `korisnik`
--

LOCK TABLES `korisnik` WRITE;
/*!40000 ALTER TABLE `korisnik` DISABLE KEYS */;
INSERT INTO `korisnik` VALUES (1,'Admin','Adminovic','admin@biblioteka.com','381601234567'),(2,'Student','Studentovic','student@biblioteka.com','381607654321'),(3,'Goran','Lucic','golu@hotmail.com','123 1233 12333'),(4,'Marko','Markovic','maremare@gmail.com','67 6767 676'),(5,'test','testovic','test@gmail.com','123 123 123 123');
/*!40000 ALTER TABLE `korisnik` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nalog`
--

DROP TABLE IF EXISTS `nalog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nalog` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','menadzer','user') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `napravljen` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `korisnikID` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `korisnikID` (`korisnikID`),
  CONSTRAINT `nalog_ibfk_1` FOREIGN KEY (`korisnikID`) REFERENCES `korisnik` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nalog`
--

LOCK TABLES `nalog` WRITE;
/*!40000 ALTER TABLE `nalog` DISABLE KEYS */;
INSERT INTO `nalog` VALUES (1,'admin','admin','admin','2026-03-27 01:35:44',1),(2,'student','student','user','2026-03-27 01:35:51',2),(3,'ludi goran','sigma123','user','2026-04-04 19:46:09',3),(4,'Marko','marko','menadzer','2026-07-18 18:23:02',4),(5,'testovic test','test','user','2026-07-18 21:03:53',5);
/*!40000 ALTER TABLE `nalog` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `zajam`
--

DROP TABLE IF EXISTS `zajam`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `zajam` (
  `id` int NOT NULL AUTO_INCREMENT,
  `korisnikID` int NOT NULL,
  `knjigaID` int NOT NULL,
  `datumUzimanja` date NOT NULL,
  `rokVracanja` date NOT NULL,
  `datumVracanja` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `korisnikID` (`korisnikID`),
  KEY `knjigaID` (`knjigaID`),
  CONSTRAINT `zajam_ibfk_1` FOREIGN KEY (`korisnikID`) REFERENCES `korisnik` (`id`),
  CONSTRAINT `zajam_ibfk_2` FOREIGN KEY (`knjigaID`) REFERENCES `knjiga` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `zajam`
--

LOCK TABLES `zajam` WRITE;
/*!40000 ALTER TABLE `zajam` DISABLE KEYS */;
INSERT INTO `zajam` VALUES (1,2,7,'2026-03-27','2026-04-26',NULL);
/*!40000 ALTER TABLE `zajam` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `zanr`
--

DROP TABLE IF EXISTS `zanr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `zanr` (
  `id` int NOT NULL AUTO_INCREMENT,
  `naziv` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `naziv` (`naziv`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `zanr`
--

LOCK TABLES `zanr` WRITE;
/*!40000 ALTER TABLE `zanr` DISABLE KEYS */;
/*!40000 ALTER TABLE `zanr` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-18 23:42:28
