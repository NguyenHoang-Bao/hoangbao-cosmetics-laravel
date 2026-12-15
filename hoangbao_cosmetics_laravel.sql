-- Database cua project hoangbao-cosmetics-laravel
CREATE DATABASE IF NOT EXISTS `hoangbao_cosmetics_laravel` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `hoangbao_cosmetics_laravel`;

-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: hoangbao_cosmetics_laravel
-- ------------------------------------------------------
-- Server version	8.4.3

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
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,'3CE','3ce','logo-img/3ce/3ce.jpg','2026-11-02 16:31:12','2026-11-02 16:31:12'),(2,'CeraVe','cerave','logo-img/cerave/cerave.png','2026-11-02 16:31:12','2026-11-02 16:31:12'),(3,'Cetaphil','cetaphil','logo-img/cetaphil/cetaphil.png','2026-11-02 16:31:12','2026-11-02 16:31:12'),(4,'Chanel','chanel','logo-img/chanel/chanel.png','2026-11-02 16:31:12','2026-11-02 16:31:12'),(5,'Cocoon','cocoon','logo-img/cocoon/cocoon.png','2026-11-02 16:31:12','2026-11-02 16:31:12'),(6,'Dove','dove','logo-img/dove/dove.jpg','2026-11-02 16:31:12','2026-11-02 16:31:12'),(7,'Innisfree','innisfree','logo-img/innisfree/innisfree.jpg','2026-11-02 16:31:12','2026-11-02 16:31:12'),(8,'L\'Oréal Paris','l-oreal-paris','logo-img/l-oreal-paris/l-oreal-paris.png','2026-11-02 16:31:12','2026-11-02 16:31:12'),(9,'La Roche-Posay','la-roche-posay','logo-img/la-roche-posay/la-roche-posay.png','2026-11-02 16:31:12','2026-11-02 16:31:12'),(10,'Laneige','laneige','logo-img/laneige/laneige.webp','2026-11-02 16:31:12','2026-11-02 16:31:12'),(11,'MAC','mac','logo-img/mac/mac.jpg','2026-11-02 16:31:12','2026-11-02 16:31:12'),(12,'Maybelline','maybelline','logo-img/maybelline/maybelline.png','2026-11-02 16:31:12','2026-11-02 16:31:12'),(13,'Nivea','nivea','logo-img/nivea/nivea.webp','2026-11-02 16:31:12','2026-11-02 16:31:12'),(14,'Pantene','pantene','logo-img/pantene/pantene.jpg','2026-11-02 16:31:12','2026-11-02 16:31:12'),(15,'Romand','romand','logo-img/romand/romand.webp','2026-11-02 16:31:12','2026-11-02 16:31:12'),(16,'The Ordinary','the-ordinary','logo-img/the-ordinary/the-ordinary.png','2026-11-02 16:31:12','2026-11-02 16:31:12'),(17,'TRESemmé','tresemme','logo-img/tresemme/tresemme.png','2026-11-02 16:31:12','2026-11-02 16:31:12'),(18,'Vaseline','vaseline','logo-img/vaseline/vaseline.jpg','2026-11-02 16:31:12','2026-11-02 16:31:12'),(19,'Peripera','peripera','logo-img/peripera/peripera.png','2026-11-02 16:31:12','2026-11-02 16:31:12');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Son Môi','son-moi','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(2,'Kem Chống Nắng','kem-chong-nang','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(3,'Sữa Rửa Mặt','sua-rua-mat','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(4,'Tinh Chất & Serum','tinh-chat','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(5,'Kem Dưỡng Ẩm','kem-duong','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(6,'Nước Tẩy Trang','tay-trang','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(7,'Mặt Nạ Dưỡng Da','mat-na','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(8,'Tẩy Tế Bào Chết','tay-da-chet','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(9,'Phấn Nước Cushion','cushion','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(10,'Kem Lót & Kem Nền','kem-lot-nen','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(11,'Phấn Phủ Kiềm Dầu','phan-phu','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(12,'Chăm Sóc Vùng Mắt','kem-duong-mat','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(13,'Chăm Sóc Cơ Thể','cham-soc-co-the','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(14,'Thực Phẩm Chức Năng','tpcn','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(15,'Chăm Sóc Tóc','cham-soc-toc','active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(16,'Nước Hoa','nuoc-hoa','active','2026-11-02 16:31:12','2026-11-02 16:31:12');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('unread','read','replied') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unread',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
INSERT INTO `contacts` VALUES (1,'Trần Bảo Ngọc','baongoc.tran@gmail.com','0938123456','Tư vấn phác đồ chăm sóc da dầu mụn ẩn','Chào Hoàng Bảo Cosmetics, da em thuộc loại da dầu nhiều, vùng chữ T bóng nhờn và đang bị mụn ẩn li ti ở trán và hai bên má. Em muốn nhờ shop tư vấn giúp em một chu trình làm sạch và phục hồi phù hợp với ngân sách sinh viên ạ. Em cảm ơn shop!','read','2026-09-10 02:30:00','2026-11-02 16:31:13'),(2,'Nguyễn Đức Thành','ducthanh.spa@gmail.com','0918765432','Hỏi về chính sách đại lý & lấy sỉ mỹ phẩm chính hãng','Kính gửi Ban Quản Trị, bên mình hiện đang vận hành chuỗi spa tại Đà Nẵng và muốn tìm kiếm nguồn cung ứng ổn định cho các dòng dược mỹ phẩm La Roche-Posay, CeraVe và Bioderma. Rất mong nhận được thông tin chiết khấu và chính sách đại lý qua email.','read','2026-09-12 07:15:00','2026-11-02 16:31:13'),(3,'Lê Thúy Nga','thuynga.le@gmail.com','0909112233','Thắc mắc về thời gian giao hàng tại Cần Thơ','Shop cho mình hỏi nếu mình đặt đơn hàng trị giá hơn 800k giao về quận Ninh Kiều, Cần Thơ thì khoảng bao lâu nhận được hàng ạ? Đơn hàng có được freeship và cho kiểm tra hàng trước khi thanh toán không shop?','unread','2026-09-18 09:40:00','2026-11-02 16:31:13'),(4,'Võ Thị Thanh Thảo','thanhthao.vo@gmail.com','0945678901','Khen ngợi dịch vụ đóng gói và quà tặng kèm','Mình vừa nhận được gói hàng trưa nay. Shop đóng gói cực kỳ chỉn chu, có túi bóng khí dày dặn, lại còn tặng kèm mẫu thử tinh chất B5 nữa. Nhân viên tư vấn nhiệt tình, sản phẩm dùng rất thích. Chắc chắn sẽ ủng hộ shop lâu dài!','read','2026-09-19 04:20:00','2026-11-02 16:31:13'),(5,'Phạm Hoàng Nam','hoangnam.dev@gmail.com','0988776655','Góp ý trải nghiệm thanh toán quét mã MoMo','Giao diện website của shop rất đẹp và mượt mà. Tuy nhiên ở bước thanh toán qua cổng MoMo QR, đôi lúc mã QR hiển thị hơi chậm một chút trên Safari di động. Shop kiểm tra tối ưu thêm nhé. Chúc shop ngày càng phát triển!','read','2026-09-20 13:05:00','2026-11-04 08:17:22');
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `import_receipt_details`
--

DROP TABLE IF EXISTS `import_receipt_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `import_receipt_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `receipt_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `import_price` decimal(15,0) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ird_receipt` (`receipt_id`),
  KEY `idx_ird_product` (`product_id`),
  CONSTRAINT `fk_ird_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `fk_ird_receipt` FOREIGN KEY (`receipt_id`) REFERENCES `import_receipts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `import_receipt_details`
--

LOCK TABLES `import_receipt_details` WRITE;
/*!40000 ALTER TABLE `import_receipt_details` DISABLE KEYS */;
INSERT INTO `import_receipt_details` VALUES (1,1,3,100,210000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(2,1,5,120,280000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(3,1,8,80,230000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(4,2,12,150,170000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(5,2,25,100,180000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(6,2,80,200,75000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(7,3,4,90,240000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(8,3,11,120,260000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(9,3,18,60,580000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(10,4,30,100,310000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(11,4,65,150,280000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(12,4,70,80,190000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(13,5,85,150,110000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(14,5,115,100,140000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(15,5,116,100,145000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(16,6,95,100,230000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(17,6,97,120,220000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(18,6,99,100,210000,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(19,7,15,10,250000,'2026-11-02 09:41:18','2026-11-02 09:41:18'),(20,8,47,10,155000,'2026-11-04 07:20:56','2026-11-04 07:20:56');
/*!40000 ALTER TABLE `import_receipt_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `import_receipts`
--

DROP TABLE IF EXISTS `import_receipts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `import_receipts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `receipt_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `total_cost` decimal(15,0) NOT NULL DEFAULT '0',
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `receipt_code` (`receipt_code`),
  KEY `idx_import_supplier` (`supplier_id`),
  KEY `idx_import_user` (`user_id`),
  CONSTRAINT `fk_import_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`),
  CONSTRAINT `fk_import_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `import_receipts`
--

LOCK TABLES `import_receipts` WRITE;
/*!40000 ALTER TABLE `import_receipts` DISABLE KEYS */;
INSERT INTO `import_receipts` VALUES (1,'PNK-2026-001',1,2,73000000,'Nhập lô hàng chống nắng và kem dưỡng phục hồi La Roche-Posay đầu tháng 8','2026-08-01 02:30:00','2026-11-02 16:31:13'),(2,'PNK-2026-002',2,2,58500000,'Nhập bổ sung nước tẩy trang bí đao và tẩy da chết cà phê Đắk Lắk Cocoon','2026-08-10 07:00:00','2026-11-02 16:31:13'),(3,'PNK-2026-003',3,2,87600000,'Nhập dược mỹ phẩm Bioderma và Paula\'s Choice chính ngạch','2026-08-20 03:15:00','2026-11-02 16:31:13'),(4,'PNK-2026-004',4,2,88200000,'Nhập mặt nạ ngủ môi Laneige và bộ sản phẩm Innisfree Trà Xanh','2026-09-01 04:00:00','2026-11-02 16:31:13'),(5,'PNK-2026-005',6,2,45000000,'Nhập sản phẩm chăm sóc tóc Dove & TRESemmé chuyên sâu','2026-09-10 08:30:00','2026-11-02 16:31:13'),(6,'PNK-2026-006',1,2,70400000,'Nhập son môi 3CE và phấn mắt chuẩn bị đợt khuyến mãi thu đông','2026-09-18 09:45:00','2026-11-02 16:31:13'),(7,'PNK-2026-007',2,2,2500000,'ereg','2026-11-02 09:41:18','2026-11-02 09:41:18'),(8,'PNK-2026-008',2,2,1550000,'ereg','2026-11-04 07:20:56','2026-11-04 07:20:56');
/*!40000 ALTER TABLE `import_receipts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_01_01_000003_create_categories_table',1),(5,'2024_01_01_000004_create_brands_table',1),(6,'2024_01_01_000005_create_suppliers_table',1),(7,'2024_01_01_000006_create_products_table',1),(8,'2024_01_01_000007_create_import_receipts_table',1),(9,'2024_01_01_000008_create_import_receipt_details_table',1),(10,'2024_01_01_000009_create_orders_table',1),(11,'2024_01_01_000010_create_order_details_table',1),(12,'2024_01_01_000011_create_contacts_table',1),(13,'2024_01_01_000012_add_usage_ingredients_to_products_table',1),(14,'2026_01_01_000013_create_promotions_table',2),(15,'2026_01_01_000014_add_replied_status_to_contacts_table',3),(16,'2026_01_01_000015_add_quota_and_vouchers_tables',4),(17,'2026_01_01_000016_add_payment_tracking_and_sepay_tables',5),(18,'2026_12_15_000001_create_chat_tables',6),(19,'2026_12_15_000002_ensure_usage_ingredients_on_products_table',7),(20,'2026_12_15_000003_add_customer_email_to_orders_table',8),(21,'2026_12_15_000004_create_reviews_table',9);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_details`
--

DROP TABLE IF EXISTS `order_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `promotion_id` bigint unsigned DEFAULT NULL,
  `price` decimal(15,0) NOT NULL DEFAULT '0',
  `quantity` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_order_details_order` (`order_id`),
  KEY `idx_order_details_product` (`product_id`),
  KEY `order_details_promotion_id_foreign` (`promotion_id`),
  CONSTRAINT `fk_order_details_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_details_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `order_details_promotion_id_foreign` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_details`
--

LOCK TABLES `order_details` WRITE;
/*!40000 ALTER TABLE `order_details` DISABLE KEYS */;
INSERT INTO `order_details` VALUES (1,1,1,NULL,NULL,385000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(2,1,3,NULL,NULL,320000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(3,2,11,NULL,NULL,380000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(4,2,80,NULL,NULL,125000,2,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(5,3,18,NULL,NULL,850000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(6,3,2,NULL,NULL,350000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(7,4,97,NULL,NULL,340000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(8,4,95,NULL,NULL,360000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(9,5,12,NULL,NULL,275000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(10,5,65,NULL,NULL,420000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(11,6,5,NULL,NULL,420000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(12,6,30,NULL,NULL,480000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(13,7,8,NULL,NULL,350000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(14,7,70,NULL,NULL,290000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(15,8,99,NULL,NULL,320000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(16,8,80,NULL,NULL,125000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(17,9,115,NULL,NULL,210000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(18,9,116,NULL,NULL,215000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(19,10,18,NULL,NULL,850000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(20,10,65,NULL,NULL,420000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(21,11,25,NULL,NULL,295000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(22,12,85,NULL,NULL,165000,2,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(23,13,1,NULL,NULL,385000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(24,13,12,NULL,NULL,275000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(25,14,18,NULL,NULL,850000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(26,15,5,NULL,NULL,420000,1,'2026-11-02 16:31:13','2026-11-02 16:31:13'),(27,16,126,NULL,NULL,250000,4,'2026-11-04 07:18:28','2026-11-04 07:18:28'),(28,17,37,NULL,NULL,145000,1,'2026-11-24 01:08:01','2026-11-24 01:08:01'),(29,17,86,NULL,NULL,350000,1,'2026-11-24 01:08:01','2026-11-24 01:08:01');
/*!40000 ALTER TABLE `order_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `voucher_id` bigint unsigned DEFAULT NULL,
  `voucher_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_address` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_amount` decimal(15,0) NOT NULL DEFAULT '0',
  `discount_amount` decimal(15,0) NOT NULL DEFAULT '0',
  `payment_method` enum('COD','BANK_TRANSFER') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'COD',
  `payment_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `paid_at` timestamp NULL DEFAULT NULL,
  `payment_expired_at` timestamp NULL DEFAULT NULL,
  `status` enum('pending','processing','shipping','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_code` (`order_code`),
  KEY `idx_orders_user` (`user_id`),
  KEY `idx_orders_status` (`status`),
  KEY `orders_voucher_id_foreign` (`voucher_id`),
  KEY `orders_payment_expire_idx` (`payment_method`,`payment_status`,`payment_expired_at`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'HBC-26090101',5,NULL,NULL,'Nguyễn Văn An','0912345671',NULL,'Số 45 Đường Lê Lợi, Phường Bến Nghé, Quận 1, TP. Hồ Chí Minh',705000,0,'BANK_TRANSFER','paid','2026-11-02 16:31:13',NULL,'completed','Giao giờ hành chính, gọi trước khi giao','2026-09-02 03:15:00','2026-12-13 16:01:44'),(2,'HBC-26090202',6,NULL,NULL,'Trần Thị Mai','0912345672',NULL,'Số 12 Ngõ 88 Phố Huế, Phường Hàng Bài, Quận Hoàn Kiếm, Hà Nội',630000,0,'BANK_TRANSFER','paid','2026-11-02 16:31:13',NULL,'completed','Giao tận tay bảo vệ chung cư nếu không gọi được','2026-09-03 07:20:00','2026-12-13 16:01:44'),(3,'HBC-26090303',7,NULL,NULL,'Phạm Thu Hương','0912345673',NULL,'Số 234 Nguyễn Tri Phương, Phường 4, Quận 10, TP. Hồ Chí Minh',1200000,0,'COD','paid','2026-11-02 16:31:13',NULL,'completed','Khách thanh toán tiền mặt khi nhận hàng','2026-09-05 02:00:00','2026-12-13 16:01:44'),(4,'HBC-26090404',8,NULL,NULL,'Đỗ Minh Trí','0912345674',NULL,'Tầng 5 Tòa nhà Landmark 81, 720A Điện Biên Phủ, Phường 22, Bình Thạnh, TP. Hồ Chí Minh',700000,0,'BANK_TRANSFER','paid','2026-11-02 16:31:13',NULL,'completed','Giao cho lễ tân tòa nhà','2026-09-08 09:30:00','2026-12-13 16:01:44'),(5,'HBC-26090505',NULL,NULL,NULL,'Lê Thị Hà (Khách Vãng Lai)','0987654321',NULL,'Mua trực tiếp tại Showroom Hoàng Bảo Cosmetics - 120 Hai Bà Trưng, Quận 1',695000,0,'COD','paid','2026-11-02 16:31:13',NULL,'completed','Khách mua tại quầy - Thu ngân Thùy Linh thanh toán','2026-09-10 04:10:00','2026-12-13 16:01:44'),(6,'HBC-26090606',9,NULL,NULL,'Vũ Bích Ngọc','0912345675',NULL,'Số 78 Trần Phú, Phường Hải Châu 1, Quận Hải Châu, TP. Đà Nẵng',900000,0,'BANK_TRANSFER','paid','2026-11-02 16:31:13',NULL,'completed','Đóng gói bọc xốp cẩn thận giúp em','2026-09-12 06:40:00','2026-12-13 16:01:44'),(7,'HBC-26090707',10,NULL,NULL,'Đặng Phương Thảo','0912345676',NULL,'Số 15 Phố Cầu Đất, Phường Cầu Đất, Quận Ngô Quyền, TP. Hải Phòng',640000,0,'BANK_TRANSFER','paid','2026-11-02 16:31:13',NULL,'completed','Khách dặn giao buổi sáng','2026-09-14 13:05:00','2026-12-13 16:01:44'),(8,'HBC-26090808',NULL,NULL,NULL,'Hoàng Ngọc Ánh (Khách Vãng Lai)','0978123456',NULL,'Mua trực tiếp tại Showroom Hoàng Bảo Cosmetics - 120 Hai Bà Trưng, Quận 1',445000,0,'BANK_TRANSFER','paid','2026-11-02 16:31:13',NULL,'completed','Khách quét QR MoMo tại quầy','2026-09-15 08:20:00','2026-12-13 16:01:44'),(9,'HBC-26090909',11,NULL,NULL,'Lê Minh Tuấn','0912345677',NULL,'Số 56 Đường 30/4, Phường An Phú, Quận Ninh Kiều, Cần Thơ',455000,0,'COD','unpaid',NULL,NULL,'shipping','Đang vận chuyển qua GHTK (Mã vận đơn: GHTK882910)','2026-09-19 03:00:00','2026-11-02 16:31:13'),(10,'HBC-26091010',12,NULL,NULL,'Hoàng Hương Lan','0912345678',NULL,'Biệt thự B2 KĐT Ciputra, Phường Xuân La, Quận Tây Hồ, Hà Nội',1270000,0,'BANK_TRANSFER','unpaid',NULL,NULL,'shipping','Đang giao ViettelPost','2026-09-19 11:30:00','2026-11-02 16:31:13'),(11,'HBC-26091111',5,NULL,NULL,'Nguyễn Văn An','0912345671',NULL,'Số 45 Đường Lê Lợi, Phường Bến Nghé, Quận 1, TP. Hồ Chí Minh',325000,0,'COD','unpaid',NULL,NULL,'processing','Đã xác nhận đơn qua điện thoại, đang soạn hàng đóng gói','2026-09-21 01:45:00','2026-11-02 16:31:13'),(12,'HBC-26091212',6,NULL,NULL,'Trần Thị Mai','0912345672',NULL,'Số 12 Ngõ 88 Phố Huế, Phường Hàng Bài, Quận Hoàn Kiếm, Hà Nội',360000,0,'BANK_TRANSFER','unpaid',NULL,NULL,'processing','Đã thanh toán MoMo thành công, nhân viên đang lấy hàng từ kệ','2026-09-21 07:10:00','2026-11-02 16:31:13'),(13,'HBC-26091313',7,NULL,NULL,'Phạm Thu Hương','0912345673',NULL,'Số 234 Nguyễn Tri Phương, Phường 4, Quận 10, TP. Hồ Chí Minh',660000,0,'COD','unpaid',NULL,NULL,'processing','Đơn hàng mới tạo trên website, chờ gọi xác nhận','2026-09-22 02:15:00','2026-11-02 09:39:06'),(14,'HBC-26091414',8,NULL,NULL,'Đỗ Minh Trí','0912345674',NULL,'Tầng 5 Tòa nhà Landmark 81, 720A Điện Biên Phủ, Phường 22, Bình Thạnh, TP. Hồ Chí Minh',850000,0,'COD','unpaid',NULL,NULL,'cancelled','Khách yêu cầu hủy do đặt nhầm dung tích sản phẩm','2026-09-16 04:25:00','2026-11-02 16:31:13'),(15,'HBC-26091515',9,NULL,NULL,'Vũ Bích Ngọc','0912345675',NULL,'Số 78 Trần Phú, Phường Hải Châu 1, Quận Hải Châu, TP. Đà Nẵng',450000,0,'BANK_TRANSFER','unpaid',NULL,NULL,'cancelled','Hủy tự động do quá thời gian chờ thanh toán VNPAY (15 phút)','2026-09-17 10:50:00','2026-11-02 16:31:13'),(16,'HBC-2611044927',5,NULL,NULL,'Nguyễn Văn An','0912345671',NULL,'229, Tổ 6, Kp 2, An Hòa, Biên Hòa, Đồng Nai',1000000,0,'BANK_TRANSFER','unpaid',NULL,NULL,'cancelled','khong co gi\n[Khách hủy đơn - 04/11/2026 14:18]','2026-11-04 07:18:28','2026-11-04 07:18:40'),(17,'HBC-2611245330',5,NULL,NULL,'Nguyễn Văn An','0912345671',NULL,'229, Tổ 6, Kp 2, An Hòa, Biên Hòa, Đồng Nai',495000,0,'BANK_TRANSFER','unpaid',NULL,NULL,'pending','Giao hàng hành chính','2026-11-24 01:08:01','2026-11-24 01:08:01');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_transactions`
--

DROP TABLE IF EXISTS `payment_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sepay_id` bigint unsigned NOT NULL,
  `order_id` bigint unsigned DEFAULT NULL,
  `order_code_matched` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_date` timestamp NULL DEFAULT NULL,
  `account_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_account` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transfer_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'in',
  `transfer_amount` decimal(15,0) NOT NULL DEFAULT '0',
  `content` text COLLATE utf8mb4_unicode_ci,
  `reference_code` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'processed',
  `note` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `raw_payload` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payment_transactions_sepay_id_unique` (`sepay_id`),
  KEY `payment_transactions_order_id_foreign` (`order_id`),
  KEY `payment_transactions_order_code_matched_index` (`order_code_matched`),
  KEY `payment_transactions_reference_code_index` (`reference_code`),
  KEY `payment_transactions_status_index` (`status`),
  CONSTRAINT `payment_transactions_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_transactions`
--

LOCK TABLES `payment_transactions` WRITE;
/*!40000 ALTER TABLE `payment_transactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `brand_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(15,0) NOT NULL DEFAULT '0',
  `original_price` decimal(15,0) NOT NULL DEFAULT '0',
  `stock` int NOT NULL DEFAULT '0',
  `thumbnail` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `usage` longtext COLLATE utf8mb4_unicode_ci,
  `ingredients` longtext COLLATE utf8mb4_unicode_ci,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_products_slug` (`slug`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_brand` (`brand_id`),
  CONSTRAINT `fk_products_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=131 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,5,3,'Hũ Kem Dưỡng Ẩm Chuyên Sâu Cho Da Khô Cetaphil Moisturizing Cream','hu-kem-duong-am-chuyen-sau-cho-da-kho-cetaphil-moisturizing-cream',435000,500000,99,'cham-soc-toc-ca-nhan/cetaphil/duong-am/hu-kem-duong-am-cetaphil-soothing-moisturizing-cream-2.jpg','Hũ kem dưỡng ẩm Cetaphil Moisturizing Cream với công thức giàu dưỡng chất chứa dầu hạnh nhân và Vitamin E, giúp khóa ẩm tức thì và duy trì độ ẩm suốt 48 giờ cho làn da khô đến rất khô và da nhạy cảm.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 09:39:06'),(2,5,3,'Kem Dưỡng Ẩm Làm Dịu Da Cho Bé Cetaphil Baby Soothing Moisturizing Cream','kem-duong-am-lam-diu-da-cho-be-cetaphil-baby-soothing-moisturizing-cream',195000,224000,100,'cham-soc-toc-ca-nhan/cetaphil/duong-am/kem-duong-am-cetaphil-baby-soothing-moisturizing-cream.jpg','Kem dưỡng ẩm Cetaphil Baby Soothing Moisturizing Cream nhẹ dịu chuyên biệt cho làn da mỏng manh của trẻ sơ sinh và trẻ nhỏ, chứa bơ hạt mỡ và vitamin giúp bảo vệ da bé khỏi chàm sữa và hăm tã.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(3,5,3,'Tuýp Kem Dưỡng Ẩm Cetaphil Moisturizing Cream Tiện Lợi','tuyp-kem-duong-am-cetaphil-moisturizing-cream-tien-loi',175000,201000,100,'cham-soc-toc-ca-nhan/cetaphil/duong-am/tuyp-kem-duong-am-cetaphil-soothing-moisturizing-cream.jpg','Dạng tuýp nhỏ gọn của dòng kem dưỡng ẩm Cetaphil Moisturizing Cream trứ danh, thuận tiện mang theo khi đi làm, du lịch để cấp ẩm tức thì cho da khô và nhạy cảm.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(4,3,3,'Sữa Rửa Mặt Dịu Nhẹ Cho Da Nhạy Cảm Cetaphil Gentle Skin Cleanser','sua-rua-mat-diu-nhe-cho-da-nhay-cam-cetaphil-gentle-skin-cleanser',360000,414000,100,'cham-soc-toc-ca-nhan/cetaphil/sua-rua-mat/sua-rua-mat-diu-nhe-cetaphil-gentle-skin-cleanser-1.jpg','Sữa rửa mặt Cetaphil Gentle Skin Cleanser là công thức làm sạch không xà phòng được bác sĩ da liễu khuyên dùng hàng đầu, nhẹ nhàng loại bỏ bụi bẩn mà vẫn bảo toàn độ ẩm tự nhiên của da.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(5,13,3,'Sữa Tắm Gội Toàn Thân Chiết Xuất Hoa Cúc Cho Bé Cetaphil Baby Wash & Shampoo','sua-tam-goi-toan-than-chiet-xuat-hoa-cuc-cho-be-cetaphil-baby-wash-shampoo',245000,282000,100,'cham-soc-toc-ca-nhan/cetaphil/sua-tam/sua-tam-goi-hoa-cuc-cetaphil-babywash.jpg','Sữa tắm gội 2 trong 1 Cetaphil Baby Wash & Shampoo chứa chiết xuất hoa cúc hữu cơ Calendula giúp nhẹ nhàng làm sạch tóc và da toàn thân cho bé, mang lại cảm giác thơm mát mềm mại.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(6,15,6,'Dầu Gội Dove Óng Mượt Vào Nếp Tự Nhiên Chiết Xuất Hoa Sen & Nước Gạo','dau-goi-dove-ong-muot-vao-nep-tu-nhien-chiet-xuat-hoa-sen-nuoc-gao',175000,201000,100,'cham-soc-toc-ca-nhan/dove/dau-goi/dau-goi-chai-bu-dove-vao-nep-tu-nhien3.jpg','Dầu gội Dove Vào Nếp Tự Nhiên lấy cảm hứng từ bí quyết dưỡng tóc của phụ nữ Nhật Bản với chiết xuất hoa sen thanh nhã và nước gạo lên men, giúp mái tóc suôn mượt và vào nếp bồng bềnh suốt ngày dài.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(7,15,6,'Dầu Gội Dove Phục Hồi Tóc Chiết Xuất Matcha & Hoa Anh Đào','dau-goi-dove-phuc-hoi-toc-chiet-xuat-matcha-hoa-anh-dao',175000,201000,100,'cham-soc-toc-ca-nhan/dove/dau-goi/dau-goi-dove-matcha-hoa-anh-dao.jpg','Dầu gội Dove Matcha & Hoa Anh Đào thanh lọc da đầu và ngăn ngừa hư tổn, kết hợp trà xanh chống oxy hóa và hương thơm hoa anh đào ngọt ngào mang lại cảm giác sảng khoái.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(8,15,6,'Dầu Gội Dove Ngăn Gãy Rụng Tóc Với Bio-Serum Chuyên Sâu','dau-goi-dove-ngan-gay-rung-toc-voi-bio-serum-chuyen-sau',180000,207000,100,'cham-soc-toc-ca-nhan/dove/dau-goi/dau-goi-dove-ngan-gay-rung-toc.jpg','Dầu gội Dove Ngăn Rụng Tóc chứa hoạt chất Bio-Cellular Complex thấm sâu vào từng sợi tóc, củng cố cấu trúc tóc từ gốc đến ngọn giúp giảm gãy rụng tới 98%.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(9,15,6,'Dầu Gội Dove Phục Hồi Hư Tổn Intensive Repair','dau-goi-dove-phuc-hoi-hu-ton-intensive-repair',180000,207000,100,'cham-soc-toc-ca-nhan/dove/dau-goi/dau-goi-dove-phuc-hoi-hu-ton.jpg','Dầu gội Dove Intensive Repair dành riêng cho tóc uốn, nhuộm và hư tổn nặng, bổ sung Keratin Repair Actives giúp phục hồi bề mặt sợi tóc và nuôi dưỡng sâu lõi tóc.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(10,5,13,'Kem Dưỡng Ẩm Toàn Thân Nivea Care Intensive Pflege Chuyên Sâu','kem-duong-am-toan-than-nivea-care-intensive-pflege-chuyen-sau',145000,167000,100,'cham-soc-toc-ca-nhan/nivea/kem-duong/kem-duong-am-care-intensive-pflege.jpg','Kem dưỡng ẩm Nivea Care Intensive Pflege với công nghệ Hydro Wax đột phá, tan đều trên da ngay sau khi thoa, cấp ẩm sâu suốt 24h mà hoàn toàn không để lại cảm giác nhờn dính.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(11,5,13,'Kem Dưỡng Ẩm Huyền Thoại Nivea Creme Hộp Thiếc Cổ Điển','kem-duong-am-huyen-thoai-nivea-creme-hop-thiec-co-dien',89000,102000,100,'cham-soc-toc-ca-nhan/nivea/kem-duong/kem-duong-am-nivea-creme-thiec.jpg','Kem dưỡng ẩm Nivea Creme hộp thiếc xanh kinh điển của Đức chứa hoạt chất dưỡng ẩm Eucerit độc quyền, giải pháp cấp cứu hoàn hảo cho những vùng da nứt nẻ, thô ráp nhất.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(12,13,13,'Serum Dưỡng Thể Sáng Da Mờ Thâm Nivea Extra Bright 10 Super Vitamins & Skin Foods','serum-duong-the-sang-da-mo-tham-nivea-extra-bright-10-super-vitamins-skin-foods',185000,213000,99,'cham-soc-toc-ca-nhan/nivea/serum-duong-the/serum-duong-the-nivea10super.jpg','Serum dưỡng thể Nivea Extra Bright 10 Super Vitamins chứa 100x Vitamin A và phức hợp 10 loại siêu vitamin & dưỡng chất từ thiên nhiên, làm sáng da và mờ vết thâm sạm chỉ sau 7 ngày.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 09:39:06'),(13,13,13,'Sữa Dưỡng Thể Nivea Extra Bright C&E Vitamin Lotion Sáng Mịn Mướt Mát','sua-duong-the-nivea-extra-bright-ce-vitamin-lotion-sang-min-muot-mat',165000,190000,100,'cham-soc-toc-ca-nhan/nivea/sua-duong-the/sua-duong-the-nivea-extra-bright-c-e.jpg','Sữa dưỡng thể Nivea Extra Bright C&E kết hợp sức mạnh nhân đôi của 50x Vitamin C tinh khiết và Vitamin E đậm đặc, vừa dưỡng trắng rạng ngời vừa dưỡng ẩm sâu cho làn da căng mọng.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(14,13,13,'Sữa Dưỡng Thể Ban Đêm Nivea Extra Bright Night Nourish Phục Hồi Chuyên Sâu','sua-duong-the-ban-dem-nivea-extra-bright-night-nourish-phuc-hoi-chuyen-sau',175000,201000,100,'cham-soc-toc-ca-nhan/nivea/sua-duong-the/sua-suong-the-nivea-extra-bright-night.jpg','Sữa dưỡng thể ban đêm Nivea Night Nourish tận dụng thời điểm vàng tái tạo da ban đêm, cung cấp hàm lượng collagen và Vitamin C giúp da phục hồi hư tổn và trắng sáng mịn màng.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(15,15,14,'Dầu Gội Pantene Pro-V Moisture Renewal Dưỡng Ẩm Mềm Mượt','dau-goi-pantene-pro-v-moisture-renewal-duong-am-mem-muot',165000,190000,110,'cham-soc-toc-ca-nhan/pantene/dau-goi/dau-goi-pantene-pro-v-moistrue.jpg','Dầu gội Pantene Pro-V Daily Moisture Renewal bổ sung độ ẩm dồi dào cho mái tóc khô ráp, khóa ẩm từ gốc tới ngọn giúp tóc bóng mượt và chắc khỏe suốt 24h.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 09:41:18'),(16,15,14,'Dầu Gội Pantene Pro-V Hair Fall Control Ngăn Rụng Tóc Hiệu Quả','dau-goi-pantene-pro-v-hair-fall-control-ngan-rung-toc-hieu-qua',170000,195000,100,'cham-soc-toc-ca-nhan/pantene/dau-goi/dau-goi-pantene-pro-v-vitamin-ngan-rung-toc.jpg','Dầu gội Pantene Hair Fall Control tăng cường dưỡng chất Pro-V nuôi dưỡng sợi tóc từ sâu bên trong, giúp giảm rụng tóc do đứt gãy tới 98% cho mái tóc dày dặn bồng bềnh.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(17,15,14,'Dầu Gội Pantene Sạch Gàu & Mượt Tóc Anti-Dandruff','dau-goi-pantene-sach-gau-muot-toc-anti-dandruff',170000,195000,100,'cham-soc-toc-ca-nhan/pantene/dau-goi/dau-goi-pantene-sach-gau-anti-drandruff.jpg','Dầu gội Pantene Anti-Dandruff kết hợp hoạt chất trị gàu ZPT và công thức Pro-V dưỡng tóc, vừa đánh bay gàu ngứa vừa nuôi dưỡng mái tóc suôn mượt không khô xơ.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(18,15,14,'Hũ Kem Ủ Serum Tóc Cao Cấp Pantene Miracles Daily Moisture Treatment','hu-kem-u-serum-toc-cao-cap-pantene-miracles-daily-moisture-treatment',195000,224000,100,'cham-soc-toc-ca-nhan/pantene/u-toc/hu-serum-u-toc-pantene-miracles-daily.jpg','Hũ kem ủ tóc Pantene Miracles dòng cao cấp chứa viên nang serum dưỡng chất vàng tan chảy, thẩm thấu trực tiếp vào lõi tóc giúp hồi sinh mái tóc hư tổn nặng chỉ sau một lần ủ.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(19,15,14,'Tuýp Kem Ủ Xả Dưỡng Tóc Pantene Miracles Daily Moisture Conditioner','tuyp-kem-u-xa-duong-toc-pantene-miracles-daily-moisture-conditioner',165000,190000,100,'cham-soc-toc-ca-nhan/pantene/u-toc/tuyp-serum-u-toc-pantene-miracles-daily.jpg','Tuýp kem ủ xả hàng ngày Pantene Miracles với kết cấu đậm đặc như serum, có thể sử dụng thay dầu xả hàng ngày giúp mái tóc luôn suôn mượt và vào nếp tuyệt đối.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(20,15,17,'Dầu Gội Chuẩn Salon TRESemmé Salon Rebond Ngăn Rụng Tóc','dau-goi-chuan-salon-tresemme-salon-rebond-ngan-rung-toc',215000,247000,100,'cham-soc-toc-ca-nhan/tresemme/dau-goi/dau-goi-tresemme-ngan-gay-rung-toc.jpg','Dầu gội TRESemmé Salon Rebond với công nghệ TRESplex Rebond tiên tiến len lỏi vào từng sợi tóc để hàn gắn các liên kết tóc bị đứt gãy do hóa chất uốn nhuộm, giảm rụng tóc gấp 10 lần.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(21,15,17,'Dầu Gội TRESemmé Keratin Smooth Tinh Dầu Argan Vào Nếp Suôn Mượt','dau-goi-tresemme-keratin-smooth-tinh-dau-argan-vao-nep-suon-muot',215000,247000,100,'cham-soc-toc-ca-nhan/tresemme/dau-goi/dau-goi-tresemme-vao-nep-suon-muot.jpg','Dầu gội TRESemmé Keratin Smooth bổ sung tinh dầu Argan quý giá từ Maroc và hàm lượng Keratin đậm đặc, đem lại 5 hiệu quả sau 1 lần gội: tóc vào nếp - bóng mượt - mềm mại - giảm xơ - gỡ rối.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(22,15,17,'Dầu Xả TRESemmé Keratin Smooth Vào Nếp Mượt Mà Suốt 72 Giờ','dau-xa-tresemme-keratin-smooth-vao-nep-muot-ma-suot-72-gio',215000,247000,100,'cham-soc-toc-ca-nhan/tresemme/dau-xa/dau-xa-tresemme-vao-nep-suon-muot.jpg','Dầu xả TRESemmé Keratin Smooth với công thức chứa tinh dầu Argan và Keratin, thẩm thấu sâu nuôi dưỡng từng sợi tóc, mang lại mái tóc bóng mượt bồng bềnh chuẩn Salon ngay tại nhà.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(23,15,17,'Tinh Dầu Serum Dưỡng Tóc TRESemmé Keratin Smooth Shine Serum 100ml','tinh-dau-serum-duong-toc-tresemme-keratin-smooth-shine-serum-100ml',185000,213000,100,'cham-soc-toc-ca-nhan/tresemme/serum-duong-toc/serum-duong-toc-100ml.jpg','Serum dưỡng tóc TRESemmé Keratin Smooth Shine Serum dạng dầu dưỡng nhẹ tênh không bết dính, ngay lập tức đem lại độ bóng sáng gương và làm mềm mượt các lọn tóc xơ rối.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(24,15,17,'Kem Ủ Tóc Phục Hồi Hư Tổn Nặng TRESemmé Bond Repair Treatment','kem-u-toc-phuc-hoi-hu-ton-nang-tresemme-bond-repair-treatment',220000,253000,100,'cham-soc-toc-ca-nhan/tresemme/u-toc/kem-u-toc-tresemme-bond-repair.jpg','Kem ủ tóc TRESemmé Bond Repair với công nghệ liên kết chuyên sâu cấp độ salon, giải cứu mái tóc khô xơ chẻ ngọn do uốn nhuộm và tẩy tóc nhiều lần.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(25,15,17,'Kem Ủ Tóc TRESemmé Keratin Smooth Deep Smoothing Mask','kem-u-toc-tresemme-keratin-smooth-deep-smoothing-mask',220000,253000,100,'cham-soc-toc-ca-nhan/tresemme/u-toc/kem-u-toc-tresemme-keratin-smooth.jpg','Kem ủ tóc TRESemmé Keratin Smooth Deep Smoothing Mask cung cấp liệu trình dưỡng tóc chuyên nghiệp chuẩn salon tại nhà, biến mái tóc xơ rối thành mái tóc suôn mượt như dải lụa.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(26,13,18,'Sáp Dưỡng Ẩm Đa Năng Vaseline Pure Petroleum Jelly Original','sap-duong-am-da-nang-vaseline-pure-petroleum-jelly-original',75000,86000,100,'cham-soc-toc-ca-nhan/vaseline/sap-duong-da/sap-duong-da-vaseline-original.jpg','Sáp dưỡng ẩm Vaseline 100% Pure Petroleum Jelly trải qua quy trình thanh lọc 3 lần độc quyền, là bảo bối cấp cứu làn da nứt nẻ, dưỡng môi mềm mọng và làm dịu vết bỏng nhẹ.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(27,13,18,'Serum Dưỡng Thể Chống Lão Hóa Sáng Da Vaseline Gluta-Hya Flawless Bright / Dewy Radiance','serum-duong-the-chong-lao-hoa-sang-da-vaseline-gluta-hya-flawless-bright-dewy-radiance',195000,224000,100,'cham-soc-toc-ca-nhan/vaseline/serum-duong-am/serum-duong-the-vaseline-gluta-hya.jpg','Serum dưỡng thể Vaseline Gluta-Hya với công nghệ GlutaGlow có sức mạnh sáng da gấp 10 lần Vitamin C kết hợp Hyaluronic Acid đậm đặc, đem lại làn da toàn thân căng bóng rạng ngời.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(28,13,18,'Sữa Dưỡng Thể Vaseline Intensive Care Cocoa Glow Chiết Xuất Bơ Ca Cao','sua-duong-the-vaseline-intensive-care-cocoa-glow-chiet-xuat-bo-ca-cao',180000,207000,100,'cham-soc-toc-ca-nhan/vaseline/sua-duong-the/sua-duong-the-vaseline-intensive-carecocoa.jpg','Sữa dưỡng thể Vaseline Intensive Care Cocoa Glow chứa 100% bơ hạt ca cao và bơ hạt mỡ tự nhiên kết hợp các giọt sáp Vaseline Jelly siêu nhỏ, phục hồi làn da khô ráp và lưu hương ca cao quyến rũ.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(29,13,18,'Sữa Dưỡng Thể Vaseline Intensive Care Vanilla Comfort Hương Vani','sua-duong-the-vaseline-intensive-care-vanilla-comfort-huong-vani',180000,207000,100,'cham-soc-toc-ca-nhan/vaseline/sua-duong-the/sua-duong-the-vaseline-vanillacomfort.jpg','Sữa dưỡng thể Vaseline Intensive Care Vanilla Comfort cấp ẩm và xoa dịu làn da mệt mỏi với hương thơm vani ngọt ngào thư giãn, thẩm thấu nhanh mang lại làn da mượt mà.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(30,13,18,'Tinh Chất Dưỡng Thể Chống Nắng Vaseline Healthy Bright Daily Sun Refreshing SPF 50+ PA++++','tinh-chat-duong-the-chong-nang-vaseline-healthy-bright-daily-sun-refreshing-spf-50-pa',195000,224000,100,'cham-soc-toc-ca-nhan/vaseline/tinh-chat-duong-the/tinh-chat-duong-the-vaseline-healthy-brightsun.jpg','Serum dưỡng thể chống nắng Vaseline 50X bảo vệ da vượt trội trước tia UVA/UVB và ánh sáng xanh với chỉ số SPF 50+ PA++++, kết hợp Niacinamide dưỡng sáng da toàn thân.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(31,5,2,'Gel Giảm Mụn & Thông Thoáng Lỗ Chân Lông CeraVe Blemish Control Gel 40ml','gel-giam-mun-thong-thoang-lo-chan-long-cerave-blemish-control-gel-40ml',390000,448000,100,'chamsocda-anh/cerave/gel-giam-mun/cerave-gel-giam-mun-1.jpg','Gel giảm mụn CeraVe Blemish Control Gel với công thức dịu nhẹ chứa 2% Salicylic Acid (BHA), AHA (Glycolic & Lactic Acid) kết hợp 3 Ceramides thiết yếu giúp giảm mụn rõ rệt sau 3 ngày, mờ vết thâm mà không làm tổn hại màng ẩm da.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(32,5,2,'Kem Dưỡng Ẩm Chuyên Sâu Cho Da Khô Đến Rất Khô CeraVe Moisturizing Cream','kem-duong-am-chuyen-sau-cho-da-kho-den-rat-kho-cerave-moisturizing-cream',420000,483000,100,'chamsocda-anh/cerave/kem-duong-am/cerave-cong-dung-chuyen-sau-01.jpg','Kem dưỡng ẩm CeraVe Moisturizing Cream ứng dụng công nghệ MVE độc quyền giúp giải phóng liên tục các thành phần dưỡng ẩm suốt 24 giờ. Chứa 3 Ceramides thiết yếu và Hyaluronic Acid giúp phục hồi màng bảo vệ da cho cả mặt và toàn thân.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(33,6,2,'Nước Tẩy Trang Cấp Ẩm & Dịu Nhẹ CeraVe Micellar Cleansing Water 295ml','nuoc-tay-trang-cap-am-diu-nhe-cerave-micellar-cleansing-water-295ml',340000,391000,100,'chamsocda-anh/cerave/nuoc-tay-trang/cerave-nuoc-tay-trang-1.png','Nước tẩy trang CeraVe Micellar Cleansing Water 3 trong 1 nhẹ nhàng loại bỏ lớp trang điểm, bụi bẩn và dầu thừa mà không cần chà xát mạnh hay rửa lại với nước, giúp làm dịu và bảo vệ độ ẩm tự nhiên của da.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(34,2,2,'Sữa Chống Nắng Khoáng Chất Vật Lý CeraVe Hydrating Mineral Sunscreen SPF 50','sua-chong-nang-khoang-chat-vat-ly-cerave-hydrating-mineral-sunscreen-spf-50',395000,454000,100,'chamsocda-anh/cerave/sua-chong-nang/cerave-sua-chong-nang-1.jpg','Sữa chống nắng 100% khoáng chất CeraVe Mineral Sunscreen SPF 50 với Zinc Oxide và Titanium Dioxide tạo lớp màng bảo vệ quang phổ rộng chống tia UVA/UVB, đồng thời khóa ẩm và làm dịu da nhạy cảm.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(35,3,2,'Sữa Rửa Mặt Tạo Bọt Làm Sạch Sâu CeraVe Foaming Facial Cleanser','sua-rua-mat-tao-bot-lam-sach-sau-cerave-foaming-facial-cleanser',370000,425000,100,'chamsocda-anh/cerave/sua-rua-mat/cerave-giay-chung-nhan.jpg','Sữa rửa mặt tạo bọt CeraVe Foaming Cleanser được phát triển bởi các bác sĩ da liễu, nhẹ nhàng cuốn trôi dầu thừa và bụi bẩn tích tụ sâu trong lỗ chân lông mà không làm phá vỡ hàng rào ẩm tự nhiên của da.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(36,5,5,'Thạch Hoa Hồng Dưỡng Ẩm Cấp Nước Cocoon True Rose Hydro Cream 50ml','thach-hoa-hong-duong-am-cap-nuoc-cocoon-true-rose-hydro-cream-50ml',195000,224000,100,'chamsocda-anh/cocoon/kem-duong-am/cocoon-kem-duong-am-chiet-xuat-hoa-hong-1.jpg','Thạch hoa hồng Cocoon với kết cấu mọng nước chứa nước hoa hồng hữu cơ chưng cất và các axit amin tự nhiên, thẩm thấu nhanh như nước giúp cấp ẩm sâu và nuôi dưỡng làn da mịn màng ngậm nước suốt 24h.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(37,7,5,'Mặt Nạ Cánh Hoa Hồng Tươi Dưỡng Ẩm & Làm Mềm Da Cocoon 30ml','mat-na-canh-hoa-hong-tuoi-duong-am-lam-mem-da-cocoon-30ml',145000,167000,100,'chamsocda-anh/cocoon/mat-na/cocoon-mat-na-1.jpg','Mặt nạ hoa hồng Cocoon chứa những cánh hoa hồng tươi nghiền nhuyễn hòa quyện trong lớp gel mọng nước, mang đến cảm giác thư thái và phục hồi làn da xỉn màu, khô ráp tức thì.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(38,6,5,'Nước Tẩy Trang Bí Đao Làm Sạch Dầu Mụn Cocoon Winter Melon Micellar Water','nuoc-tay-trang-bi-dao-lam-sach-dau-mun-cocoon-winter-melon-micellar-water',275000,316000,100,'chamsocda-anh/cocoon/nuoc-tay-trang/nuoc-tay-trang-bi-dao/coccoon-nuoc-tay-trang-bi-dao-140ml-1.jpg','Nước tẩy trang bí đao Cocoon ứng dụng công nghệ Micellar kết hợp chiết xuất bí đao thanh nhiệt, tràm trà và rau má, giúp làm sạch sâu lớp trang điểm cứng đầu và kiểm soát dầu nhờn cho da mụn.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(39,6,5,'Nước Tẩy Trang Hoa Sen Làm Dịu Da Nhạy Cảm Cocoon Lotus Micellar Water','nuoc-tay-trang-hoa-sen-lam-diu-da-nhay-cam-cocoon-lotus-micellar-water',275000,316000,100,'chamsocda-anh/cocoon/nuoc-tay-trang/nuoc-tay-trang-hat-sen/cocoon-nuoc-tay-trang-hat-sen-0.webp','Nước tẩy trang hoa sen Cocoon dành riêng cho làn da nhạy cảm, dễ kích ứng hoặc sau điều trị. Chiết xuất hoa sen thanh nhã kết hợp vitamin B12 giúp phục hồi màng ẩm và làm sáng da dịu êm.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(40,2,5,'Sữa Chống Nắng Bí Đao Quang Phổ Rộng Cocoon Winter Melon Sun Fluid SPF 50+ PA++++ 50ml','sua-chong-nang-bi-dao-quang-pho-rong-cocoon-winter-melon-sun-fluid-spf-50-pa-50ml',395000,454000,100,'chamsocda-anh/cocoon/sua-chong-nang/sua-chong-nang-bi-dao/cocoon-kem-chong-nang-bi-dao-1.webp','Sữa chống nắng bí đao Cocoon với công thức quang phổ rộng kết hợp các màng lọc thế hệ mới tiên tiến (Tinosorb S, Tinosorb M, Uvinul A+, Uvinul T150), đem lại khả năng bảo vệ cực cao và lớp finish ráo mịn không bóng dầu.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(41,2,5,'Sữa Chống Nắng Hoa Sen Nâng Tông Tự Nhiên Cocoon Lotus Sun Fluid SPF 50+ PA++++','sua-chong-nang-hoa-sen-nang-tong-tu-nhien-cocoon-lotus-sun-fluid-spf-50-pa',395000,454000,100,'chamsocda-anh/cocoon/sua-chong-nang/sua-chong-nang-hat-sen/cocoon-kem-chong-nang-sen-1.png','Sữa chống nắng hoa sen Cocoon bảo vệ da tối đa kết hợp hiệu ứng nâng tông trắng hồng tự nhiên, che khuyết điểm nhẹ nhàng giúp bạn tự tin ra ngoài mà không cần trang điểm cầu kỳ.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(42,3,5,'Gel Rửa Mặt Bí Đao Giảm Dầu Mụn Cocoon Winter Melon Gel Cleanser','gel-rua-mat-bi-dao-giam-dau-mun-cocoon-winter-melon-gel-cleanser',195000,224000,100,'chamsocda-anh/cocoon/sua-rua-mat/sua-rua-mat-bi-dao/cocoon-sua-rua-mat-bi-dao-140ml-1.jpg','Gel rửa mặt bí đao Cocoon có độ pH 5.5 lý tưởng cân bằng da, chứa chiết xuất bí đao, rau má, tràm trà và BHA giúp làm sạch bụi bẩn, giảm bã nhờn và cải thiện mụn ẩn mụn viêm hiệu quả.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(43,3,5,'Sữa Rửa Mặt Dịu Nhẹ Chiết Xuất Hoa Sen Cocoon Lotus Cleanser','sua-rua-mat-diu-nhe-chiet-xuat-hoa-sen-cocoon-lotus-cleanser',195000,224000,100,'chamsocda-anh/cocoon/sua-rua-mat/sua-rua-mat-hat-sen/cocoon-sua-rua-mat-hat-sen-140ml-1.jpg','Sữa rửa mặt hoa sen Cocoon với công thức dịu nhẹ không xà phòng dành riêng cho da nhạy cảm và da khô, nhẹ nhàng làm sạch tạp chất mà vẫn nâng niu màng ẩm tự nhiên của da.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(44,3,5,'Gel Rửa Mặt Nghệ Hưng Yên Sáng Da & Mờ Thâm Cocoon Turmeric Cleanser','gel-rua-mat-nghe-hung-yen-sang-da-mo-tham-cocoon-turmeric-cleanser',195000,224000,100,'chamsocda-anh/cocoon/sua-rua-mat/sua-rua-mat-nghe/cocoon-sua-rua-mat-nghe-140ml-1.webp','Gel rửa mặt nghệ Hưng Yên Cocoon kết hợp chiết xuất củ nghệ giàu Curcumin, 4% AHA và Betaine giúp làm sạch tế bào chết bề mặt, làm mờ vết thâm mụn và dưỡng da sáng khỏe rạng ngời.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(45,8,5,'Cà Phê Đắk Lắk Làm Sạch Da Chết Mặt Cocoon Dak Lak Coffee Face Polish 150ml','ca-phe-dak-lak-lam-sach-da-chet-mat-cocoon-dak-lak-coffee-face-polish-150ml',165000,190000,100,'chamsocda-anh/cocoon/tay-da-chet/tay-da-chet-mat/cocoon-tay-da-chet-mat-ca-phe-dak-lak-1.png','Tẩy tế bào chết mặt cà phê Đắk Lắk Cocoon từ những hạt cà phê Robusta xay nhuyễn mịn hòa quyện cùng bơ ca cao Tiền Giang, nhẹ nhàng cuốn trôi lớp sừng già cỗi mang lại làn da mịn màng thơm ngát.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(46,8,5,'Cà Phê Đắk Lắk Làm Sạch Da Chết Môi Cocoon Dak Lak Coffee Lip Scrub 5g','ca-phe-dak-lak-lam-sach-da-chet-moi-cocoon-dak-lak-coffee-lip-scrub-5g',75000,86000,100,'chamsocda-anh/cocoon/tay-da-chet/tay-da-chet-moi/cocoon-tay-da-chet-moi-1.jpg','Tẩy tế bào chết môi cà phê Đắk Lắk Cocoon dạng thỏi son tiện lợi, lấy đi các mảng da môi bong tróc khô nứt, trả lại đôi môi hồng hào căng mịn giúp thoa son chuẩn màu và lâu trôi.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(47,8,5,'Cà Phê Đắk Lắk Làm Sạch Da Chết Cơ Thể Cocoon Dak Lak Coffee Body Polish 200ml','ca-phe-dak-lak-lam-sach-da-chet-co-the-cocoon-dak-lak-coffee-body-polish-200ml',135000,155000,110,'chamsocda-anh/cocoon/tay-da-chet/tay-da-chet-toan-than/cocoon-tay-da-chet-toan-than-1.jpg','Sản phẩm tẩy da chết body bán chạy số 1 tại Việt Nam từ hạt cà phê Đắk Lắk nguyên chất kết hợp bơ ca cao, đánh bay vùng da sần sùi ở khuỷu tay, đầu gối và cải thiện tình trạng viêm nang lông.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-04 07:20:56'),(48,4,5,'Nước Bí Đao Cân Bằng Da Giảm Dầu Mụn Cocoon Winter Melon Toner','nuoc-bi-dao-can-bang-da-giam-dau-mun-cocoon-winter-melon-toner',195000,224000,100,'chamsocda-anh/cocoon/toner/toner-bi-dao/cocoon-toner-bi-dao-140ml-1.jpg','Nước bí đao cân bằng da Cocoon chứa chiết xuất bí đao, rau má và tinh dầu tràm trà kết hợp 7% Niacinamide, giúp cân bằng độ pH, kiểm soát bã nhờn và se khít lỗ chân lông hiệu quả.',NULL,NULL,'active','2026-11-02 16:31:12','2026-11-02 16:31:12'),(49,4,5,'Nước Hoa Sen Cân Bằng & Cấp Ẩm Cho Da Nhạy Cảm Cocoon Lotus Toner','nuoc-hoa-sen-can-bang-cap-am-cho-da-nhay-cam-cocoon-lotus-toner',195000,224000,100,'chamsocda-anh/cocoon/toner/toner-hoa-sen/cocoon-toner-sen-140ml-1.jpg','Nước hoa sen Cocoon với dưỡng chất hoa sen và Beta-Glucan làm dịu tức thì làn da nhạy cảm mệt mỏi, bổ sung lượng nước dồi dào giúp bề mặt da luôn mềm mại và căng tràn sức sống.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(50,2,7,'Kem Chống Nắng Dưỡng Ẩm Hàng Ngày Innisfree Daily UV Defense Sunscreen SPF 50+ PA++++','kem-chong-nang-duong-am-hang-ngay-innisfree-daily-uv-defense-sunscreen-spf-50-pa',360000,414000,100,'chamsocda-anh/innisfree/kem-chong-nang/innisfree-kem-chong-nang-01.jpg','Kem chống nắng Innisfree Daily UV Defense với công thức gốc nước mỏng nhẹ gốc thực vật từ đảo Jeju, đem lại khả năng chống nắng toàn diện mà thẩm thấu nhanh như lotion, không để lại màng trắng hay bết dính.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(51,13,7,'Kem Dưỡng Da Tay Hương Nước Hoa Đảo Jeju Innisfree Jeju Life Perfumed Hand Cream','kem-duong-da-tay-huong-nuoc-hoa-dao-jeju-innisfree-jeju-life-perfumed-hand-cream',95000,109000,100,'chamsocda-anh/innisfree/kem-duong-da-tay/innisfree-kem-duong-da-tay-1.webp','Kem dưỡng da tay Innisfree Jeju Life lưu giữ trọn vẹn hương thơm phong cảnh bốn mùa đảo Jeju, với chất kem xốp mềm giàu dưỡng chất giúp đôi bàn tay luôn mềm mại và thơm mát.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(52,7,7,'Mặt Nạ Đất Sét Tro Núi Lửa Hút Dầu Se Lỗ Chân Lông Innisfree Super Volcanic Pore Clay Mask 2X 100ml','mat-na-dat-set-tro-nui-lua-hut-dau-se-lo-chan-long-innisfree-super-volcanic-pore-clay-mask-2x-100ml',360000,414000,100,'chamsocda-anh/innisfree/mat-na/mat-na-dat-set-tu-da-tro-nui-lua-cham-soc-lo-chan-long/innisfree-mat-na-cham-soc-lo-chan-long-1.jpg','Mặt nạ đất sét tro núi lửa Innisfree 2X huyền thoại chứa cụm tro núi lửa Jeju kết hợp bột vỏ quả óc chó và AHA, đem lại giải pháp chăm sóc lỗ chân lông 10 trong 1: hút sạch bã nhờn, se khít lỗ chân lông và làm mịn da.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(53,7,7,'Mặt Nạ Giấy Cấp Nước Làm Dịu Da Chiết Xuất Nha Đam Innisfree Squeeze Energy Mask Aloe','mat-na-giay-cap-nuoc-lam-diu-da-chiet-xuat-nha-dam-innisfree-squeeze-energy-mask-aloe',28000,32000,100,'chamsocda-anh/innisfree/mat-na/mat-na-giay-cap-nuoc-diu-da-nha-dam/innisfree-mat-na-giay-nha-dam-1.png','Mặt nạ giấy Innisfree nha đam chiết xuất bằng phương pháp ép lạnh giữ trọn vẹn dưỡng chất tinh túy, giúp cấp ẩm dồi dào và xoa dịu làn da cháy nắng hoặc kích ứng mẩn đỏ.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(54,7,7,'Mặt Nạ Giấy Cấp Ẩm Sâu Trà Xanh Dưỡng Sáng Innisfree Squeeze Energy Mask Green Tea','mat-na-giay-cap-am-sau-tra-xanh-duong-sang-innisfree-squeeze-energy-mask-green-tea',28000,32000,100,'chamsocda-anh/innisfree/mat-na/mat-na-giay-cap-nuoc-diu-da-tra-xanh/innisfree-mat-na-giay-tra-xanh-1.png','Mặt nạ giấy trà xanh Innisfree giàu 16 loại axit amin từ mầm trà xanh hữu cơ Beauty Green Tea đảo Jeju, cung cấp độ ẩm sâu và chống oxy hóa mạnh mẽ cho làn da sáng mịn khỏe mạnh.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(55,7,7,'Mặt Nạ Giấy Rau Diếp Cá Giảm Mụn Innisfree Squeeze Energy Mask Heartleaf','mat-na-giay-rau-diep-ca-giam-mun-innisfree-squeeze-energy-mask-heartleaf',28000,32000,100,'chamsocda-anh/innisfree/mat-na/mat-na-giay-diu-da-mun-tu-rau-diep-ca/innisfree-mat-na-giay-rau-nhip-ca-1.png','Mặt nạ giấy rau diếp cá Innisfree chứa tinh chất diếp cá làm dịu các vùng da mụn sưng viêm, thanh lọc bã nhờn và phục hồi làn da dầu mụn nhạy cảm.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(56,7,7,'Mặt Nạ Giấy Rau Má Phục Hồi Làm Dịu Da Innisfree Squeeze Energy Mask Centella','mat-na-giay-rau-ma-phuc-hoi-lam-diu-da-innisfree-squeeze-energy-mask-centella',28000,32000,100,'chamsocda-anh/innisfree/mat-na/mat-na-giay-duong-am-da-diu-da-rau-ma/innisfree-mat-na-giay-rau-ma-1.webp','Mặt nạ giấy rau má Innisfree là giải pháp cấp cứu cho làn da bị tổn thương sau mụn hoặc nhạy cảm với thời tiết, thúc đẩy tái tạo tế bào và tăng sức đề kháng cho da.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(57,7,7,'Mặt Nạ Giấy Yến Mạch Dưỡng Ẩm Chuyên Sâu Innisfree Squeeze Energy Mask Oatmeal','mat-na-giay-yen-mach-duong-am-chuyen-sau-innisfree-squeeze-energy-mask-oatmeal',28000,32000,100,'chamsocda-anh/innisfree/mat-na/mat-na-giay-duong-am-da-yen-mach/innisfree-mat-na-giay-yen-mach-01.jpg','Mặt nạ giấy yến mạch Innisfree dạng tinh chất sữa đậm đặc, bổ sung lượng dưỡng chất dồi dào từ hạt yến mạch giúp nuôi dưỡng làn da khô ráp, bong tróc trở nên mịn màng như em bé.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(58,7,7,'Mặt Nạ Giấy Lựu Đỏ Chống Lão Hóa Căng Bóng Innisfree Squeeze Energy Mask Pomegranate','mat-na-giay-luu-do-chong-lao-hoa-cang-bong-innisfree-squeeze-energy-mask-pomegranate',28000,32000,100,'chamsocda-anh/innisfree/mat-na/mat-na-giay-lam-min-sang-da-huong-luu/ennisfree-mat-na-giay-huong-luu-1.png','Mặt nạ giấy chiết xuất lựu đỏ tươi đảo Jeju dồi dào chất chống oxy hóa Polyphenol và Vitamin C, giúp cải thiện độ đàn hồi, ngăn ngừa lão hóa và mang lại làn da căng bóng hồng hào.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(59,11,7,'Phấn Phủ Bột Khoáng Kiềm Dầu Quốc Dân Innisfree No-Sebum Mineral Powder 5g','phan-phu-bot-khoang-kiem-dau-quoc-dan-innisfree-no-sebum-mineral-powder-5g',135000,155000,100,'chamsocda-anh/innisfree/phan-phu/innisfree-phan-phu-kiem-dau-1.webp','Hộp phấn phủ bột kiềm dầu bán chạy số 1 Châu Á của Innisfree với thành phần khoáng chất tự nhiên đảo Jeju và bạc hà, hút sạch bã nhờn tức thì, giữ lớp trang điểm lâu trôi và da khô thoáng suốt 8 giờ.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(60,4,7,'Tinh Chất Dưỡng Ẩm Trà Xanh Cải Tiến Innisfree Green Tea Seed Hyaluronic Serum 80ml','tinh-chat-duong-am-tra-xanh-cai-tien-innisfree-green-tea-seed-hyaluronic-serum-80ml',650000,748000,100,'chamsocda-anh/innisfree/serum/innisfree-serum-duong-am-da-tra-xanh-1.webp','Serum trà xanh biểu tượng của Innisfree phiên bản nâng cấp kết hợp Beauty Green Tea và 5 loại Hyaluronic Acid viên nang phân tử nano, thẩm thấu sâu tới 15 tầng biểu bì giúp giải cứu làn da thiếu ẩm tức thì.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(61,1,7,'Son Dưỡng Ẩm Môi Chiết Xuất Mật Ong Hoa Cải Innisfree Canola Honey Lip Balm 3.5g','son-duong-am-moi-chiet-xuat-mat-ong-hoa-cai-innisfree-canola-honey-lip-balm-35g',150000,173000,100,'chamsocda-anh/innisfree/son-duong/innisfree-son-duong-1.jpg','Son dưỡng môi Innisfree Canola Honey chứa mật ong nguyên chất từ hoa cải đảo Jeju và dầu hạt cải, cung cấp độ ẩm sâu giúp đôi môi luôn mềm mại, cải thiện sắc tố môi hồng hào tự nhiên.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(62,3,7,'Sữa Rửa Mặt Cấp Ẩm Trà Xanh Innisfree Green Tea Hydrating Amino Acid Foam 150g','sua-rua-mat-cap-am-tra-xanh-innisfree-green-tea-hydrating-amino-acid-foam-150g',240000,276000,100,'chamsocda-anh/innisfree/sua-rua-mat/sua-rua-mat-innisfree-duong-am-chiet-xuat-tra-xanh-150g/innisfree-sua-rua-mat-duong-am-01.webp','Sữa rửa mặt trà xanh Innisfree chứa nước trà xanh tươi Beauty Green Tea dồi dào axit amin và phức hợp Amino Acid Complex tạo lớp bọt xốp dày đặc, làm sạch bụi bẩn mà vẫn để lại lớp màng ẩm mềm mướt.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(63,3,7,'Sữa Rửa Mặt Tro Núi Lửa BHA Làm Sạch Sâu Kiềm Nhờn Innisfree Volcanic BHA Foam 150g','sua-rua-mat-tro-nui-lua-bha-lam-sach-sau-kiem-nhon-innisfree-volcanic-bha-foam-150g',240000,276000,100,'chamsocda-anh/innisfree/sua-rua-mat/sua-rua-mat-innisfree-kiem-soat-nhon-nui-lua-bha/innisfree-sua-rua-mat-kiem-nhon-1.jpg','Sữa rửa mặt tro núi lửa Innisfree thế hệ mới bổ sung thành phần BHA giúp hòa tan sợi bã nhờn, làm thông thoáng lỗ chân lông và kiểm soát dầu thừa hiệu quả cho làn da dầu mụn.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(64,3,7,'Sữa Rửa Mặt Sáng Da Mờ Thâm Se Khít Lỗ Chân Lông Innisfree Brightening Cleanser','sua-rua-mat-sang-da-mo-tham-se-khit-lo-chan-long-innisfree-brightening-cleanser',260000,299000,100,'chamsocda-anh/innisfree/sua-rua-mat/sua-rua-mat-innisfree-sachj-sau-sang-da-diu-nhe/innisfree-sua-rua-mat-sach-sang-diu-1.jpg','Sữa rửa mặt sáng da Innisfree chiết xuất từ vỏ quýt Hallabong đảo Jeju chứa hàm lượng Vitamin C cao, kết hợp bọt kem mềm mại giúp da sạch bóng, rạng rỡ và thu nhỏ lỗ chân lông.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(65,4,7,'Nước Hoa Hồng Cân Bằng Ẩm Trà Xanh Innisfree Green Tea Balancing Skin EX 200ml','nuoc-hoa-hong-can-bang-am-tra-xanh-innisfree-green-tea-balancing-skin-ex-200ml',360000,414000,100,'chamsocda-anh/innisfree/toner/innisfree-toner-cap-am-phuc-hoi-15ml-1.jpg','Nước hoa hồng trà xanh Innisfree Green Tea Balancing Skin EX kết cấu dạng lỏng sánh nhẹ, thẩm thấu nhanh phục hồi lượng ẩm đã mất sau khi rửa mặt, cân bằng tỷ lệ dầu - nước hoàn hảo cho da.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(66,2,10,'Kem Chống Nắng Dưỡng Sáng Mờ Thâm Laneige Radian-C Sun Cream SPF 50+ PA++++ 50ml','kem-chong-nang-duong-sang-mo-tham-laneige-radian-c-sun-cream-spf-50-pa-50ml',620000,713000,100,'chamsocda-anh/laneige/kem-chong-nang/laneige-kem-chong-nang-01.webp','Kem chống nắng dưỡng sáng Laneige Radian-C Sun Cream tích hợp công nghệ độc quyền bảo vệ da 360 độ trước tia UVA, UVB và cả ánh sáng xanh, đồng thời bổ sung dẫn xuất Vitamin C EAE giúp mờ đốm nâu sắc tố.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(67,5,10,'Kem Dưỡng Sáng Da Mờ Vết Thâm Căng Mọng Laneige Radian-C Cream 50ml','kem-duong-sang-da-mo-vet-tham-cang-mong-laneige-radian-c-cream-50ml',850000,977000,100,'chamsocda-anh/laneige/kem-duong-am/kem-duong-am-sang-da-mo-tham/laneige-kem-duong-sang-da-mo-tham-01.webp','Kem dưỡng sáng da Laneige Radian-C Cream chứa 8.5% dẫn xuất Vitamin C EAE đậm đặc và hoạt chất Melasolv được cấp bằng sáng chế, làm mờ đốm thâm vi mô chỉ sau 3 ngày mà hoàn toàn không gây kích ứng.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(68,12,10,'Kem Dưỡng Mắt Giảm Quầng Thâm Bọng Mắt Laneige Water Bank Blue Hyaluronic Eye Cream 25ml','kem-duong-mat-giam-quang-tham-bong-mat-laneige-water-bank-blue-hyaluronic-eye-cream-25ml',780000,897000,100,'chamsocda-anh/laneige/kem-duong-am/kem-duong-am-vung-mat/laneige-kem-duong-am-vung-mat-01.webp','Kem dưỡng mắt Laneige Water Bank Blue Hyaluronic Eye Cream chứa phân tử Blue HA siêu nhỏ thẩm thấu gấp 2000 lần và Caffeine, giúp xóa tan vẻ mệt mỏi, giảm sưng bọng mắt và mờ quầng thâm tức thì.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(69,5,10,'Kem Dưỡng Chống Lão Hóa Cải Thiện Nếp Nhăn Laneige Perfect Renew 3X Cream 50ml','kem-duong-chong-lao-hoa-cai-thien-nep-nhan-laneige-perfect-renew-3x-cream-50ml',1350000,1552000,100,'chamsocda-anh/laneige/kem-duong-am/kem-duong-ngan-ngua-lao-hoa/laneige-kem-duong-ngan-ngua-lao-hoa-02.webp','Kem chống lão hóa cao cấp Laneige Perfect Renew 3X Cream sở hữu công nghệ 3X™ kết hợp Retinol, Peptide và Flavonoid, tác động mạnh mẽ vào 3 vấn đề lão hóa chính: nếp nhăn, độ đàn hồi và mật độ da.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(70,10,10,'Kem Lót Nâng Tông Hiệu Chỉnh Đỏ Da Laneige Skin Veil Base EX No.60 Mint Green 30ml','kem-lot-nang-tong-hieu-chinh-do-da-laneige-skin-veil-base-ex-no60-mint-green-30ml',750000,862000,100,'chamsocda-anh/laneige/kem-duong-am/kem-lot-duong-am-va-nang-tong-laneige-skin-veil-base-ex-no-60-mint-green-30ml/laneige-kem-duong-am-nang-tong-2.webp','Kem lót Laneige Skin Veil Base EX màu xanh bạc hà số 60 là bí quyết che khuyết điểm da ửng đỏ, mụn sưng và đốm đỏ hoàn hảo, đồng thời dưỡng ẩm và bảo vệ da trước ánh sáng xanh và tia UV.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(71,7,10,'Mặt Nạ Ngủ Cấp Nước Phục Hồi Da Đêm Laneige Water Sleeping Mask EX 70ml','mat-na-ngu-cap-nuoc-phuc-hoi-da-dem-laneige-water-sleeping-mask-ex-70ml',750000,862000,100,'chamsocda-anh/laneige/mat-na-ngu/mat-na-ngu-duong-am/laneige-mat-na-ngu-duong-am-01.webp','Mặt nạ ngủ cấp nước bán chạy nhất thế giới của Laneige chứa 23.8 tỷ lợi khuẩn Pro-biotics Complex và Squalane, giúp phục hồi và tái tạo hệ vi sinh vật của da sau một đêm say giấc nồng.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(72,7,10,'Mặt Nạ Ngủ Tăng Sinh Collagen Săn Chắc Da Laneige Bouncy & Firm Sleeping Mask 60ml','mat-na-ngu-tang-sinh-collagen-san-chac-da-laneige-bouncy-firm-sleeping-mask-60ml',850000,977000,100,'chamsocda-anh/laneige/mat-na-ngu/mat-na-tang-colagen-san-chac-da/laneige-mat-na-tang-cuong-colagen-01.jpg','Mặt nạ ngủ đàn hồi thế hệ mới Laneige Bouncy & Firm chứa 50.000 hạt viên nang Collagen và phức hợp hoa mẫu đơn, giúp làn da căng mọng, đàn hồi và săn chắc tràn đầy sức sống chỉ sau một đêm.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(73,3,10,'Sữa Rửa Mặt Cấp Ẩm Dịu Nhẹ Laneige Water Bank Blue Hyaluronic Cleansing Foam 150g','sua-rua-mat-cap-am-diu-nhe-laneige-water-bank-blue-hyaluronic-cleansing-foam-150g',520000,598000,100,'chamsocda-anh/laneige/sua-rua-mat/laneige-sua-rua-mat-01.webp','Sữa rửa mặt Laneige Water Bank Blue Hyaluronic tạo lớp bọt dày xốp mềm mịn chứa các hạt Cellulose tan chảy và enzyme papain, nhẹ nhàng làm sạch cặn trang điểm và bụi bẩn mà vẫn giữ da ẩm mịn.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(74,4,10,'Nước Cân Bằng Dưỡng Ẩm Phục Hồi Laneige Water Bank Blue Hyaluronic Toner 160ml','nuoc-can-bang-duong-am-phuc-hoi-laneige-water-bank-blue-hyaluronic-toner-160ml',680000,782000,100,'chamsocda-anh/laneige/toner/laneige-toner-01.jpg','Nước hoa hồng dưỡng ẩm sâu Laneige Water Bank Blue Hyaluronic thẩm thấu nhanh chóng vào các lớp biểu bì, xoa dịu làn da mệt mỏi thiếu nước và mở đường cho các bước dưỡng thẩm thấu tốt hơn.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(75,5,9,'Kem Dưỡng Phục Hồi Làm Dịu Kích Ứng La Roche-Posay Cicaplast Baume B5+ 40ml/100ml','kem-duong-phuc-hoi-lam-diu-kich-ung-la-roche-posay-cicaplast-baume-b5-40ml100ml',385000,443000,100,'chamsocda-anh/laroche-posay/duong-am/laroche-kem-duong-am-03.jpg','Kem dưỡng phục hồi đa năng La Roche-Posay Cicaplast Baume B5+ công thức cải tiến bổ sung phức hợp men vi sinh Tribioma kết hợp 5% Panthenol và Madecassoside, giúp làm dịu và phục hồi da tổn thương chỉ sau 1 giờ.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(76,2,9,'Kem Chống Nắng Kiểm Soát Dầu La Roche-Posay Anthelios UVmune 400 Oil Control Gel-Cream 50ml','kem-chong-nang-kiem-soat-dau-la-roche-posay-anthelios-uvmune-400-oil-control-gel-cream-50ml',495000,569000,100,'chamsocda-anh/laroche-posay/kem-chong-nang/laroche-kem-chong-nang-1.webp','Kem chống nắng kiểm soát dầu số 1 của La Roche-Posay tích hợp màng lọc độc quyền Mexoryl 400 chống lại tia UVA dài độc hại nhất (380-400nm) và hoạt chất Airlicium kiềm dầu suốt 12 giờ.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(77,5,9,'Kem Giảm Mụn Mờ Thâm Tái Phát Mới La Roche-Posay Effaclar Duo+M 40ml','kem-giam-mun-mo-tham-tai-phat-moi-la-roche-posay-effaclar-duom-40ml',460000,529000,100,'chamsocda-anh/laroche-posay/kem-tri-mun/laroche-posay-kem-tri-mun-1.jpg','Kem giảm mụn thế hệ mới La Roche-Posay Effaclar Duo+M với hoạt chất Phylobioma đột phá nhắm thẳng vào vi khuẩn gây mụn C.acnes type IA1, giảm mụn rõ rệt chỉ sau 8 giờ và ngăn ngừa thâm mụn kéo dài.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(78,6,9,'Nước Tẩy Trang Kiểm Soát Dầu Cho Da Dầu Mụn La Roche-Posay Effaclar Micellar Water Ultra 400ml','nuoc-tay-trang-kiem-soat-dau-cho-da-dau-mun-la-roche-posay-effaclar-micellar-water-ultra-400ml',465000,535000,100,'chamsocda-anh/laroche-posay/nuoc-tay-trang/laroche-posay-nuoc-tay-trang-01.webp','Nước tẩy trang La Roche-Posay Effaclar Micellar Water Ultra chứa các hạt Micelle kết hợp kẽm PCA giúp làm sạch 99% lớp trang điểm và bụi mịn PM 2.5 mà không làm khô da, kiểm soát dầu nhờn hiệu quả.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(79,4,9,'Dưỡng Chất Cấp Ẩm Tái Tạo Săn Chắc Da La Roche-Posay Hyalu B5 Serum 30ml','duong-chat-cap-am-tai-tao-san-chac-da-la-roche-posay-hyalu-b5-serum-30ml',990000,1139000,100,'chamsocda-anh/laroche-posay/serum-phuc-hoi-da/laroche-posay-serum-phuc-hoi-da-1.jpg','Dưỡng chất phục hồi da Hyalu B5 Serum của La Roche-Posay kết hợp 2 loại Hyaluronic Acid nguyên chất cùng Vitamin B5 và Madecassoside, giúp làm đầy rãnh nhăn, tái tạo làn da căng mọng và phục hồi màng ẩm sau 4 giờ.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(80,3,9,'Gel Rửa Mặt Tạo Bọt Cho Da Dầu Nhạy Cảm La Roche-Posay Effaclar Purifying Foaming Gel 400ml','gel-rua-mat-tao-bot-cho-da-dau-nhay-cam-la-roche-posay-effaclar-purifying-foaming-gel-400ml',495000,569000,100,'chamsocda-anh/laroche-posay/sua-rua-mat/sua-rua-mat-da-dau/laroche-posay-sua-rua-mat-da-dau-1.webp','Gel rửa mặt tạo bọt La Roche-Posay Effaclar Gel làm sạch sâu bụi bẩn và bã nhờn dư thừa với độ pH 5.5 hoàn hảo, chứa Kẽm PCA kiềm dầu và nước khoáng xoa dịu da nhạy cảm.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(81,3,9,'Sữa Rửa Mặt Sáng Da Mờ Vết Thâm La Roche-Posay Pure Niacinamide 10 Cleanser 200ml','sua-rua-mat-sang-da-mo-vet-tham-la-roche-posay-pure-niacinamide-10-cleanser-200ml',460000,529000,100,'chamsocda-anh/laroche-posay/sua-rua-mat/sua-rua-mat-da-tham/laroche-posay-sua-rua-mat-tham-1.png','Sữa rửa mặt sáng da mờ thâm La Roche-Posay Pure Niacinamide 10 kết hợp Niacinamide tinh khiết và bọt kem dịu nhẹ, giúp loại bỏ bụi bẩn, cải thiện đốm sắc tố và làm đều màu da ngay từ bước làm sạch.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(82,3,9,'Gel Rửa Mặt Vi Sinh Giảm Mụn Toàn Thân La Roche-Posay Effaclar Micro-Peeling Purifying Gel 400ml','gel-rua-mat-vi-sinh-giam-mun-toan-than-la-roche-posay-effaclar-micro-peeling-purifying-gel-400ml',520000,598000,100,'chamsocda-anh/laroche-posay/sua-rua-mat/sua-rua-mat-giam-mun/laroche-posay-sua-rua-mat-giam-mun-1.jpg','Gel rửa mặt và tắm giảm mụn La Roche-Posay Micro-Peeling chứa 2% Salicylic Acid và LHA giúp tẩy tế bào chết vi mô, điều trị mụn lưng, mụn ngực và mụn ẩn sần sùi trên mặt hiệu quả.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(83,2,16,'Kem Chống Nắng Khoáng Chất Vật Lý The Ordinary Mineral UV Filters SPF 30 With Antioxidants 50ml','kem-chong-nang-khoang-chat-vat-ly-the-ordinary-mineral-uv-filters-spf-30-with-antioxidants-50ml',320000,368000,100,'chamsocda-anh/the-ordinary/kem-chong-nang/the-ordinary-kem-chong-nang-01.jpg','Kem chống nắng vật lý thuần khoáng The Ordinary Mineral UV Filters SPF 30 chứa Zinc Oxide và Titanium Dioxide vi hạt, kết hợp phức hợp chống oxy hóa và Bio-Sugar Complex bảo vệ da toàn diện khỏi tia UV và gốc tự do.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(84,5,16,'Kem Dưỡng Ẩm Tự Nhiên The Ordinary Natural Moisturizing Factors + HA 100ml','kem-duong-am-tu-nhien-the-ordinary-natural-moisturizing-factors-ha-100ml',280000,322000,100,'chamsocda-anh/the-ordinary/kem-duong/kem-duong-am-mem-da/the-ordinary-duong-am-01.jpg','Kem dưỡng ẩm The Ordinary NMF + HA chứa các thành phần mô phỏng màng dưỡng ẩm tự nhiên của da (11 axit amin, phospholipid, triglyceride, ceramide và HA), khóa ẩm bền vững mà không gây nhờn bóng.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(85,5,16,'Kem Dưỡng Sáng Da Mờ Nám The Ordinary Vitamin C Suspension 23% + HA Spheres 2% 30ml','kem-duong-sang-da-mo-nam-the-ordinary-vitamin-c-suspension-23-ha-spheres-2-30ml',240000,276000,100,'chamsocda-anh/the-ordinary/kem-duong/kem-duong-trang-nang-tone/the-ordinary-duong-trang-01.jpg','Kem dưỡng sáng da The Ordinary chứa hàm lượng cực cao 23% L-Ascorbic Acid nguyên chất dạng hạt phân tán không chứa nước, giúp dưỡng trắng bật tông, mờ nám sạm và chống lão hóa đỉnh cao.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(86,7,16,'Mặt Nạ Đất Sét Hút Dầu Giảm Mụn The Ordinary Salicylic Acid 2% Masque 50ml','mat-na-dat-set-hut-dau-giam-mun-the-ordinary-salicylic-acid-2-masque-50ml',350000,402000,100,'chamsocda-anh/the-ordinary/mat-na/the-ordinary-mat-na-01.jpg','Mặt nạ The Ordinary Salicylic Acid 2% Masque kết hợp than hoạt tính, đất sét Amazon và 2% BHA, làm sạch sâu bã nhờn, đánh bay mụn đầu đen và đem lại làn da sáng mịn rạng rỡ.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(87,4,16,'Tinh Chất Giảm Mụn Ẩn The Ordinary Salicylic Acid 2% Anhydrous Solution 30ml','tinh-chat-giam-mun-an-the-ordinary-salicylic-acid-2-anhydrous-solution-30ml',245000,282000,100,'chamsocda-anh/the-ordinary/serum-cham-da/dieu-tri-mun-an/the-ordinary-serum-tri-mun-an-01.jpg','Tinh chất The Ordinary Salicylic Acid 2% dạng không chứa nước (Anhydrous) với nền Squalane làm dịu, giải phóng BHA từ từ giúp đẩy mụn ẩn, gom cồi mụn mà không gây bong tróc hay khô rát da.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(88,4,16,'Tinh Chất Cấp Ẩm Phục Hồi Quốc Dân The Ordinary Hyaluronic Acid 2% + B5 30ml','tinh-chat-cap-am-phuc-hoi-quoc-dan-the-ordinary-hyaluronic-acid-2-b5-30ml',260000,299000,100,'chamsocda-anh/the-ordinary/serum-cham-da/duong-am-phuc-hoi/the-ordinary-serum-duong-am-phuc-hoi-01.webp','Serum cấp ẩm phục hồi bán chạy nhất của The Ordinary kết hợp 3 kích thước phân tử Hyaluronic Acid và Pro-Vitamin B5, giúp cấp nước đa tầng biểu bì và đẩy nhanh quá trình phục hồi tế bào da tổn thương.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(89,4,16,'Tinh Chất Chống Lão Hóa Đa Năng The Ordinary Multi-Peptide + HA Serum (Buffet) 30ml','tinh-chat-chong-lao-hoa-da-nang-the-ordinary-multi-peptide-ha-serum-buffet-30ml',495000,569000,100,'chamsocda-anh/the-ordinary/serum-cham-da/ngan-ngua-lao-hoa/the-ordinary-serum-ngua-lao-hoa-01.jpg','Serum chống lão hóa \"tiệc Buffet\" trứ danh của The Ordinary quy tụ 5 phức hợp peptide công nghệ cao (Matrixyl, Syn-Ake, Relistase, Argirelox) cùng Hyaluronic Acid, tấn công cùng lúc nhiều dấu hiệu lão hóa da.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(90,4,16,'Tinh Chất Giảm Mụn Mờ Thâm Kiềm Dầu The Ordinary Niacinamide 10% + Zinc 1% 30ml','tinh-chat-giam-mun-mo-tham-kiem-dau-the-ordinary-niacinamide-10-zinc-1-30ml',235000,270000,100,'chamsocda-anh/the-ordinary/serum-cham-da/ngua-mun/the-ordinary-serum-ngua-mun-01.jpg','Serum kiềm dầu và mờ thâm mụn bán chạy nhất toàn cầu chứa 10% Niacinamide nguyên chất và 1% muối kẽm PCA, kiểm soát triệt để hoạt động của tuyến bã nhờn, làm dịu mụn viêm và mờ vết thâm sau mụn.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(91,8,16,'Serum Tẩy Tế Bào Chết Hóa Học Đỏ The Ordinary AHA 30% + BHA 2% Peeling Solution 30ml','serum-tay-te-bao-chet-hoa-hoc-do-the-ordinary-aha-30-bha-2-peeling-solution-30ml',285000,328000,100,'chamsocda-anh/the-ordinary/serum-cham-da/tay-te-bao-chet/the-ordinary-serum-tay-te-bao-chet-01.jpg','Serum peel da đỏ huyền thoại The Ordinary kết hợp 30% AHA (Glycolic, Lactic, Tartaric, Citric) và 2% BHA cùng quả tiêu Tasmania, tái tạo bề mặt da láng mịn như gương và làm sáng da thần tốc.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(92,4,16,'Tinh Chất Dưỡng Trắng Mờ Thâm Nám The Ordinary Alpha Arbutin 2% + HA 30ml','tinh-chat-duong-trang-mo-tham-nam-the-ordinary-alpha-arbutin-2-ha-30ml',295000,339000,100,'chamsocda-anh/the-ordinary/serum-cham-da/tri-nam/the-ordinary-serum-tri-nam-01.jpg','Serum dưỡng trắng The Ordinary chứa 2% Alpha Arbutin tinh khiết (mạnh gấp 10 lần Arbutin thường) kết hợp Hyaluronic Acid, ức chế enzyme Tyrosinase sản sinh hắc sắc tố Melanin, làm mờ nám tàn nhang hiệu quả.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(93,12,16,'Tinh Chất Giảm Quầng Thâm Bọng Mắt The Ordinary Caffeine Solution 5% + EGCG 30ml','tinh-chat-giam-quang-tham-bong-mat-the-ordinary-caffeine-solution-5-egcg-30ml',260000,299000,100,'chamsocda-anh/the-ordinary/serum-cham-da/vung-mat/the-ordinary-serum-duong-mat-01.jpg','Serum mắt The Ordinary chứa 5% nồng độ Caffeine đậm đặc hòa quyện cùng hoạt chất EGCG tinh khiết chiết xuất từ lá trà xanh, giúp co mạch máu, giảm bọng mắt sưng to và xóa mờ quầng thâm mắt gấu trúc.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(94,4,16,'Nước Hoa Hồng Tẩy Da Chết Sáng Da The Ordinary Glycolic Acid 7% Toning Solution 240ml','nuoc-hoa-hong-tay-da-chet-sang-da-the-ordinary-glycolic-acid-7-toning-solution-240ml',365000,420000,100,'chamsocda-anh/the-ordinary/toner/the-ordinary-toner-01.jpg','Nước hoa hồng The Ordinary Glycolic Acid 7% tẩy tế bào chết hóa học nhẹ nhàng hàng ngày, cải thiện độ rạng rỡ của làn da, làm sạch bã nhờn, mờ thâm và hỗ trợ điều trị viêm nang lông, thâm nách, thâm mông cực kỳ hiệu quả.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(95,11,1,'Phấn Má Hồng Mịn Lì Tự Nhiên 3CE Face Blush 5.5g','phan-ma-hong-min-li-tu-nhien-3ce-face-blush-55g',360000,414000,100,'trangdiem-nuochoa/3ce/phan-3ce/phan-ma-hong-3ce-face-blush-5-5g/phan-3ce3.avif','Phấn má hồng 3CE Face Blush với các hạt phấn siêu vi nhuyễn mịn tiệp ngay vào da, mang lại đôi gò má ửng hồng trong trẻo, tự nhiên suốt cả ngày dài mà không hề bay màu hay vón cục.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(96,11,1,'Phấn Má Hồng Bộ Sưu Tập Hoa Mùa Xuân 3CE Mood For Blossom Face Blush 5.5g','phan-ma-hong-bo-suu-tap-hoa-mua-xuan-3ce-mood-for-blossom-face-blush-55g',360000,414000,100,'trangdiem-nuochoa/3ce/phan-3ce/phan-ma-hong-3ce-mood-for-blossom-face-blush-5-5g/phan-3ce1.avif','Nằm trong bộ sưu tập Mood For Blossom lấy cảm hứng từ những cánh hoa mùa xuân đua nở, phấn má 3CE mang sắc hồng cam ngọt ngào, tạo hiệu ứng đôi má rạng rỡ và tràn đầy sức sống thanh xuân.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(97,1,1,'Son Kem Lì Mờ Ảo Kháng Nước 3CE Blur Water Tint 4.6g - Tone Nâu Cam Đất','son-kem-li-mo-ao-khang-nuoc-3ce-blur-water-tint-46g-tone-nau-cam-dat',340000,391000,100,'trangdiem-nuochoa/3ce/son-3ce/son-kem-li-3ce-blur-water-tint-4-6g-1/son-3ce3.avif','Son kem 3CE Blur Water Tint với công thức dạng nước ẩm mượt khi mới thoa, sau vài giây sẽ chuyển thành lớp phủ mờ ảo như có màng filter, không lem dính ra khẩu trang hay ly cốc.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(98,1,1,'Son Kem Lì 3CE Blur Water Tint 4.6g - Tone Đỏ Gạch Nâu Trầm Thời Thượng','son-kem-li-3ce-blur-water-tint-46g-tone-do-gach-nau-tram-thoi-thuong',340000,391000,100,'trangdiem-nuochoa/3ce/son-3ce/son-kem-li-3ce-blur-water-tint-4-6g-2/son-3ce5.jpg','Tone màu đỏ gạch pha nâu trầm cực kỳ tôn da và trắng răng của dòng son 3CE Blur Water Tint, kết cấu mỏng nhẹ tựa làn nước đem lại đôi môi căng mịn, kiêu kỳ đầy cuốn hút.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(99,1,1,'Son Kem Lì Mịn Như Nhung Huyền Thoại 3CE Velvet Lip Tint 4g','son-kem-li-min-nhu-nhung-huyen-thoai-3ce-velvet-lip-tint-4g',320000,368000,100,'trangdiem-nuochoa/3ce/son-3ce/son-kem-li-3ce-velvet-lip-tint-4g/son-3ce1.avif','Dòng son kem lì nhung biểu tượng làm nên tên tuổi của 3CE với chất son xốp đặc mềm mượt như bơ, lướt êm ái trên môi và lấp đầy rãnh môi hoàn hảo, mang lại đôi môi quyến rũ khó cưỡng.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(100,16,4,'Nước Hoa Nữ Cao Cấp Chanel Allure Sensuelle Eau De Parfum 100ml','nuoc-hoa-nu-cao-cap-chanel-allure-sensuelle-eau-de-parfum-100ml',4350000,5003000,100,'trangdiem-nuochoa/channel/nuoc-hoa/nuoc-hoa-nu-chanel-allure-sensuelle-edp-100ml/channel-hoa1.webp','Chanel Allure Sensuelle EDP mang hương thơm phương Đông nồng nàn đầy mê hoặc, kết hợp hương cam bergamot, hoa hồng Thổ Nhĩ Kỳ, hoắc hương và hổ phách vani, tạo nên dấu ấn quý phái, gợi cảm bất tận.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(101,16,4,'Nước Hoa Nữ Tươi Mát Chanel Chance Eau Fraiche Eau De Parfum 100ml','nuoc-hoa-nu-tuoi-mat-chanel-chance-eau-fraiche-eau-de-parfum-100ml',4350000,5003000,100,'trangdiem-nuochoa/channel/nuoc-hoa/nuoc-hoa-nu-chanel-chance-eau-fraiche-edp-spray-100ml/channel-hoa5.webp','Chanel Chance Eau Fraiche EDP mở ra làn gió tươi mát ngập tràn năng lượng với hương chanh thanh khiết, hoa nhài nồng nàn và gỗ tếch ấm áp, biểu tượng của sự may mắn và thanh lịch hiện đại.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(102,16,4,'Nước Hoa Nữ Bí Ẩn Quyến Rũ Chanel Coco Noir Eau De Parfum 100ml','nuoc-hoa-nu-bi-an-quyen-ru-chanel-coco-noir-eau-de-parfum-100ml',4450000,5118000,100,'trangdiem-nuochoa/channel/nuoc-hoa/nuoc-hoa-nu-chanel-coco-noir-eau-de-parfum-edp-100ml/channel-hoa3.webp','Chanel Coco Noir với thiết kế thân chai đen tuyền huyền bí tượng trưng cho nét đẹp kiêu kỳ và quyền lực của người phụ nữ, mở đầu bằng bưởi chùm tươi tắn và chìm đắm trong hương gỗ đàn hương và đậu Tonka.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(103,16,4,'Nước Hoa Biểu Tượng Thế Giới Chanel N°5 Eau De Parfum Limited Edition 100ml','nuoc-hoa-bieu-tuong-the-gioi-chanel-n5-eau-de-parfum-limited-edition-100ml',4600000,5290000,100,'trangdiem-nuochoa/channel/nuoc-hoa/nuoc-hoa-nu-chanel-n-5-eau-de-parfum-limited-edition-100ml/channel-hoa10.webp','Phiên bản giới hạn Limited Edition của huyền thoại thế kỷ Chanel N°5, tượng trưng cho đỉnh cao nghệ thuật nước hoa Pháp với aldehyde lấp lánh hòa quyện cùng hoa hồng tháng Năm và hoa ngọc lan tây Grasse.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(104,16,4,'Nước Hoa Nữ Huyền Thoại Chanel N°5 Eau De Parfum Spray 100ml','nuoc-hoa-nu-huyen-thoai-chanel-n5-eau-de-parfum-spray-100ml',4350000,5003000,100,'trangdiem-nuochoa/channel/nuoc-hoa/nuoc-hoa-nu-chanel-no5-edp-spray-100ml/channel-hoa7.webp','Ra đời từ năm 1921 bởi Coco Chanel và Ernest Beaux, Chanel N°5 là định nghĩa của sự thanh lịch và xa xỉ đích thực, mùi hương của sự nữ tính tuyệt đối không thể nhầm lẫn.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(105,13,4,'Sữa Tắm Hương Nước Hoa Thượng Lưu Chanel Foaming Shower Gel 200ml','sua-tam-huong-nuoc-hoa-thuong-luu-chanel-foaming-shower-gel-200ml',1650000,1897000,100,'trangdiem-nuochoa/channel/sua-tam-nuoc-hoa/sua-tam1.webp','Sữa tắm tạo bọt cao cấp Chanel biến phòng tắm thành spa xa xỉ kiểu Pháp, nhẹ nhàng làm sạch cơ thể, dưỡng ẩm mịn màng và ướp làn da trong hương thơm quý phái say đắm suốt nhiều giờ.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(106,10,8,'Kem Che Khuyết Điểm Siêu Che Phủ 24H L\'Oréal Paris Infallible Full Wear 10ml','kem-che-khuyet-diem-sieu-che-phu-24h-loreal-paris-infallible-full-wear-10ml',229000,263000,100,'trangdiem-nuochoa/l-oreal-paris/kem-lore/kem-che-khuyet-diem-l-oreal-paris-infallible-full-wear-10ml/lore-kem10.webp','Kem che khuyết điểm L\'Oréal Infallible Full Wear với đầu cọ siêu lớn Extra-Large Doe-Foot, chỉ 1 quẹt che phủ hoàn toàn quầng thâm mắt, vết thâm mụn, đốm nâu và sẹo rỗ suốt 24 giờ không xuống tông.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(107,10,8,'Kem Nền Che Phủ Bất Bại 32H Thoáng Khí L\'Oréal Paris Infallible 32H Fresh Wear 30ml','kem-nen-che-phu-bat-bai-32h-thoang-khi-loreal-paris-infallible-32h-fresh-wear-30ml',369000,424000,100,'trangdiem-nuochoa/l-oreal-paris/kem-lore/kem-nen-che-phu-bat-bai-32h/lore-kem1.webp','Kem nền Infallible 32H Fresh Wear thế hệ mới của L\'Oréal với công nghệ Oxygen Technology siêu thoáng khí, vừa cho độ che phủ đỉnh cao vừa nhẹ tênh như không trang điểm, bền màu suốt 32 giờ.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(108,10,8,'Kem Nền Dạng Serum Căng Mướt Tự Nhiên L\'Oréal Paris Infallible Tinted Serum 1% HA 30ml','kem-nen-dang-serum-cang-muot-tu-nhien-loreal-paris-infallible-tinted-serum-1-ha-30ml',389000,447000,100,'trangdiem-nuochoa/l-oreal-paris/kem-lore/kem-nen-dang-serum-24h-cang-muot-tu-nhien-l-oreal-paris-infallible-24h-tinted-serum-1-hyaluronic-acid-30ml/lore-kem7.webp','Sự kết hợp hoàn hảo giữa trang điểm và chăm sóc da: kem nền dạng serum L\'Oréal chứa 1% Hyaluronic Acid tinh khiết, vừa làm đều màu da mỏng nhẹ như sương vừa nuôi dưỡng làn da căng mọng ngậm nước.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(109,10,8,'Kem Nền Mịn Nhẹ Tiệp Mọi Tông Da L\'Oréal Paris True Match Blendable Foundation 30ml','kem-nen-min-nhe-tiep-moi-tong-da-loreal-paris-true-match-blendable-foundation-30ml',339000,390000,100,'trangdiem-nuochoa/l-oreal-paris/kem-lore/kem-nen-lau-troi-dang-long-l-oreal-paris-true-match-blendable-foundation-30ml/lore-kem5.webp','Kem nền True Match biểu tượng của L\'Oréal với công nghệ vi hạt màu hòa hợp tiệp màu da 100%, bổ sung Hyaluronic Acid và Pro-Vitamin B5 dưỡng ẩm cho lớp nền rạng rỡ không tì vết.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(110,10,8,'Kem Nền Mịn Nhẹ Lâu Trôi L\'Oréal Paris Infallible 24H Fresh Wear Foundation 30ml','kem-nen-min-nhe-lau-troi-loreal-paris-infallible-24h-fresh-wear-foundation-30ml',359000,413000,100,'trangdiem-nuochoa/l-oreal-paris/kem-lore/kem-nen-min-nhe-lau-troi-l-oreal-paris-infallible-24h-fresh-wear-liquid-foundation-30ml/lore-kem3.webp','Dòng kem nền best-seller toàn cầu của L\'Oréal được các beauty blogger săn đón nhờ khả năng kiềm dầu tốt, chống nước và che phủ hoàn hảo các khuyết điểm mà vẫn giữ lớp nền tươi mới suốt 24h.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(111,10,11,'Kem Lót Dưỡng Ẩm Bắt Sáng Thần Thánh MAC Strobe Cream Pinklite 50ml','kem-lot-duong-am-bat-sang-than-thanh-mac-strobe-cream-pinklite-50ml',1150000,1323000,100,'trangdiem-nuochoa/mac/kem-mac/kem-lot-tao-hieu-ung-bat-sang-mac-strobe-cream-pinklite-50ml/mac-kem3.webp','Bảo bối của các chuyên gia trang điểm hậu trường sàn diễn: kem lót MAC Strobe Cream sắc hồng Pinklite chứa ngọc trai óng ánh và thảo mộc, biến làn da xỉn màu mệt mỏi trở nên bừng sáng rực rỡ dưới mọi ánh đèn.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(112,10,11,'Kem Lót Nâng Tông Khử Vàng Da MAC Lightful C3 Naturally Luminous Primer SPF 50+ Tone Lavender 30ml','kem-lot-nang-tong-khu-vang-da-mac-lightful-c3-naturally-luminous-primer-spf-50-tone-lavender-30ml',1350000,1552000,100,'trangdiem-nuochoa/mac/kem-mac/kem-lot-trang-diem-mac-glow-play-lightful-c3-tone-up-primer-spf-50-pa-tone-lavender-30ml/mac-kem1.webp','Kem lót cao cấp MAC Lightful C3 sắc tím Lavender giúp trung hòa sắc vàng xỉn của làn da châu Á, nâng tông da trắng hồng trong veo chuẩn công chúa và chống nắng tối đa SPF 50+ PA++++.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(113,1,11,'Son Thỏi Mịn Lì Như Nhung MAC Powder Kiss Lipstick #908 Ready To Mingle - Màu Cam Nude','son-thoi-min-li-nhu-nhung-mac-powder-kiss-lipstick-908-ready-to-mingle-mau-cam-nude',690000,793000,100,'trangdiem-nuochoa/mac/son-mac/son-mac-powder-kiss-hazy-matte-lipstick-908-ready-to-mingle-mau-cam-nude/mac-son5.webp','Dòng son thỏi lì thế hệ mới MAC Powder Kiss đột phá với chất son mịn nhẹ tênh như nhung, màu #908 Ready To Mingle tông cam nude chuẩn Tây mang lại vẻ đẹp thời thượng, sang chảnh không đối thủ.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(114,1,11,'Son Thỏi MAC MACximal Silky Matte Lipstick #607 Lady Danger - Màu Đỏ Cam 3.5g','son-thoi-mac-macximal-silky-matte-lipstick-607-lady-danger-mau-do-cam-35g',720000,828000,100,'trangdiem-nuochoa/mac/son-mac/son-mac-ximal-silky-matte-lip-607-lady-danger-mau-do-cam-3-5g/mac-son3.webp','Phiên bản cải tiến MACximal với dung tích nhiều hơn, chứa bơ hạt mỡ và dầu dừa hữu cơ dưỡng ẩm suốt 8 giờ. Màu #607 Lady Danger đỏ cam san hô rực lửa làm bừng sáng mọi góc nhìn.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(115,1,11,'Son Thỏi MAC MACximal Silky Matte Lipstick #688 Go Retro - Màu Nâu Hồng Đào Cổ Điển 3.5g','son-thoi-mac-macximal-silky-matte-lipstick-688-go-retro-mau-nau-hong-dao-co-dien-35g',720000,828000,100,'trangdiem-nuochoa/mac/son-mac/son-mac-ximal-silky-matte-lipstick-688-go-retro-mau-nau-hong-dao-3-5g/mac-son1.webp','Màu son bán chạy hàng đầu MACximal #688 Go Retro pha trộn tinh tế giữa sắc hồng đào dịu dàng và ánh nâu đất cổ điển, mang lại vẻ đẹp thanh lịch, nàng thơ đậm chất quý cô Pháp.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(116,10,12,'Kem Nền Kiềm Dầu Mịn Lì Quốc Dân Maybelline Fit Me Matte + Poreless 30ml','kem-nen-kiem-dau-min-li-quoc-dan-maybelline-fit-me-matte-poreless-30ml',245000,282000,100,'trangdiem-nuochoa/maybelline/kem-nen-maybeline/kem-nen-dang-long-matte-poreless-liquid-foundation/maybelline-kem-nen3.webp','Kem nền quốc dân Maybelline Fit Me Matte + Poreless chứa hạt đất sét khoáng siêu nhỏ hấp thụ bã nhờn, đem lại lớp nền mịn lì tự nhiên, se khít lỗ chân lông và kiềm dầu suốt cả ngày dài.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(117,10,12,'Kem Nền Siêu Lâu Trôi Kháng Nước Maybelline Super Stay Active Wear 30H 30ml','kem-nen-sieu-lau-troi-khang-nuoc-maybelline-super-stay-active-wear-30h-30ml',295000,339000,100,'trangdiem-nuochoa/maybelline/kem-nen-maybeline/kem-nen-lau-troi-super-stay-active-wear/maybelline-kem-nen1.webp','Kem nền siêu lì Maybelline Super Stay Active Wear 30H thách thức mồ hôi, nước và ma sát khẩu trang, cho lớp nền che phủ hoàn hảo suốt 30 giờ năng động mà không hề bí bách hay nặng mặt.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(118,1,12,'Son Kem Lì Mịn Đệm Môi Maybelline Sensational Cushion Mattes 6.4ml','son-kem-li-min-dem-moi-maybelline-sensational-cushion-mattes-64ml',185000,213000,100,'trangdiem-nuochoa/maybelline/son-maybeline/son-kem-min-li-maybelline-sensational-cushion-mattes/maybelline-son5.webp','Son kem đệm môi Maybelline Cushion Mattes với công nghệ hạt phấn nhung mịn Dimensional Matte, mang lại hiệu ứng môi dày dặn quyến rũ, nhẹ tênh và êm ái như gối đệm.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(119,1,12,'Son Kem Bóng Siêu Lâu Trôi 16H Maybelline Super Stay Vinyl Ink 4.2ml','son-kem-bong-sieu-lau-troi-16h-maybelline-super-stay-vinyl-ink-42ml',275000,316000,100,'trangdiem-nuochoa/maybelline/son-maybeline/son-kem-vinyl-ink-longwear-liquid-lipcolor/maybelline-son3.webp','Dòng son kem bóng gây bão mạng xã hội toàn cầu Maybelline Super Stay Vinyl Ink với công nghệ khóa màu Color Lock: bóng bẩy căng mọng như tráng gương nhưng khóa chặt màu suốt 16H không lem dính.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(120,1,12,'Son Thỏi Mịn Lì Maybelline The Slim Matte Lipstick','son-thoi-min-li-maybelline-the-slim-matte-lipstick',195000,224000,100,'trangdiem-nuochoa/maybelline/son-maybeline/son-li-slim-lipstick/maybelline-son1.webp','Son thỏi Maybelline The Slim với thiết kế thân son thanh mảnh và đầu vát vuông tinh tế, giúp kẻ viền môi sắc sảo đến từng milimet, chất son mịn lì nhẹ tênh tôn vinh vẻ đẹp hiện đại.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(121,1,15,'Son Dưỡng Thạch Bóng Tan Chảy Romand Glasting Melting Balm #13 Scotch Nude 3.5g','son-duong-thach-bong-tan-chay-romand-glasting-melting-balm-13-scotch-nude-35g',185000,213000,100,'trangdiem-nuochoa/romand/son-romand/son-duong-romand-glasting-melting-balm-13-scotch-nude/romand-son7.jpg','Son dưỡng thạch tan chảy Romand Glasting Melting Balm màu #13 Scotch Nude cam nâu đất ngọt ngào, tạo lớp màng nước bóng bẩy căng mọng như kẹo hồ lô và cấp ẩm dồi dào từ tinh dầu thực vật.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(122,1,19,'Son Tint Nước Nhẹ Tựa Làn Sương Peripera Water Bare Tint #05 Red Update 3.7g','son-tint-nuoc-nhe-tua-lan-suong-peripera-water-bare-tint-05-red-update-37g',175000,201000,100,'trangdiem-nuochoa/romand/son-romand/son-tint-peripera-water-bare-tint-05-red-update/romand-son3.webp','Son tint nước Peripera Water Bare Tint màu #05 Red Update đỏ táo tươi tắn chứa 40% độ ẩm tự nhiên, lướt trên môi mát rượi và tệp chặt vào môi, tạo độ bóng trong veo và giữ màu ửng hồng cả ngày.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(123,1,15,'Son Tint Bóng Căng Mọng Trái Cây Romand Juicy Lasting Tint #20 Dark Coconut 5.5g','son-tint-bong-cang-mong-trai-cay-romand-juicy-lasting-tint-20-dark-coconut-55g',175000,201000,100,'trangdiem-nuochoa/romand/son-romand/son-tint-romand-juicy-lasting-tint-20/romand-son10.jpg','Thỏi son tint bóng \"huyền thoại\" của Romand màu #20 Dark Coconut đỏ nâu dừa cực kỳ quyến rũ và tôn da, tạo lớp bóng kẹo ngọt dày dặn che phủ mọi vân môi mà không hề dính dớp.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(124,1,15,'Son Tint Bóng Màu Nâu Nude Trái Hạt Romand Juicy Lasting Tint #23 Nucadamia 5.5g','son-tint-bong-mau-nau-nude-trai-hat-romand-juicy-lasting-tint-23-nucadamia-55g',175000,201000,100,'trangdiem-nuochoa/romand/son-romand/son-tint-romand-juicy-lasting-tint-23/romand-son1.jpg','Màu #23 Nucadamia là sự hòa quyện hoàn mỹ giữa hạt mắc-ca và tông đỏ đất nhẹ nhàng, được mệnh danh là màu son MLBB (My Lips But Better) tự nhiên, thanh lịch đẹp nhất của Romand.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(125,1,15,'Son Tint Bóng Trái Lê Chín Mọng Romand Juicy Lasting Tint #37 Mellow Pear 5.5g','son-tint-bong-trai-le-chin-mong-romand-juicy-lasting-tint-37-mellow-pear-55g',175000,201000,100,'trangdiem-nuochoa/romand/son-romand/son-tint-romand-juicy-lasting-tint-37/romand-son5.jpg','Nằm trong bộ sưu tập mới nhất của Romand, màu #37 Mellow Pear mang sắc hồng cam quả lê chín ngọt ngào và tươi mới, đánh thức vẻ trẻ trung tươi tắn trên gương mặt nàng.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(126,7,7,'Combo Bộ 10 Mặt Nạ Giấy Dưỡng Da Toàn Diện Innisfree Squeeze Energy Mask Set','combo-bo-10-mat-na-giay-duong-da-toan-dien-innisfree-squeeze-energy-mask-set',250000,280000,100,'chamsocda-anh/innisfree/mat-na/innisfree-mat-na.png','Bộ sưu tập trọn bộ 10 mặt nạ giấy Innisfree Squeeze Energy Mask chiết xuất từ thiên nhiên đảo Jeju (Trà xanh, Nha đam, Rau má, Lựu đỏ, Diếp cá, Yến mạch,...), chăm sóc và nuôi dưỡng làn da toàn diện mỗi ngày trong tuần.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13'),(127,1,1,'Kem Chống Nắng La Roche-Posay Anthelios','kem-chong-nang-la-roche-posay-anthelios',395000,450000,100,'https://example.com/laroche-thumb.jpg','Kem chống nắng kiểm soát dầu hiệu quả suốt 12h.',NULL,NULL,'active','2026-11-02 16:31:13','2026-11-02 16:31:13');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promotion_product`
--

DROP TABLE IF EXISTS `promotion_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotion_product` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `promotion_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `promotion_product_promotion_id_product_id_unique` (`promotion_id`,`product_id`),
  KEY `promotion_product_product_id_foreign` (`product_id`),
  CONSTRAINT `promotion_product_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `promotion_product_promotion_id_foreign` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promotion_product`
--

LOCK TABLES `promotion_product` WRITE;
/*!40000 ALTER TABLE `promotion_product` DISABLE KEYS */;
/*!40000 ALTER TABLE `promotion_product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promotions`
--

DROP TABLE IF EXISTS `promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `discount_type` enum('percent','fixed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percent',
  `discount_value` int unsigned NOT NULL,
  `scope` enum('all','category','brand','products') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'products',
  `category_id` bigint unsigned DEFAULT NULL,
  `brand_id` bigint unsigned DEFAULT NULL,
  `start_at` timestamp NOT NULL,
  `end_at` timestamp NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `max_uses` int unsigned DEFAULT NULL,
  `used_count` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `promotions_slug_unique` (`slug`),
  KEY `promotions_category_id_foreign` (`category_id`),
  KEY `promotions_brand_id_foreign` (`brand_id`),
  KEY `promotions_is_active_start_at_end_at_index` (`is_active`,`start_at`,`end_at`),
  CONSTRAINT `promotions_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  CONSTRAINT `promotions_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promotions`
--

LOCK TABLES `promotions` WRITE;
/*!40000 ALTER TABLE `promotions` DISABLE KEYS */;
INSERT INTO `promotions` VALUES (1,'Flash Sale Cuối Tuần','flash-sale-cuoi-tuan','Giảm ngay 25% cho các dòng Kem Dưỡng Ẩm chính hãng đang có sẵn.','percent',25,'category',5,NULL,'2026-12-13 01:37:26','2026-12-15 03:37:26',1,50,0,'2026-12-13 03:37:26','2026-12-13 03:37:26'),(2,'Ưu Đãi Thuần Chay Cocoon','uu-dai-thuong-hieu-cocoon','Giảm trực tiếp 30.000đ cho toàn bộ mỹ phẩm thiên nhiên Cocoon.','fixed',30000,'brand',NULL,5,'2026-12-12 03:37:26','2026-12-18 03:37:26',1,NULL,0,'2026-12-13 03:37:26','2026-12-13 03:37:26'),(3,'Siêu Sale Tinh Chất & Serum','sieu-sale-tinh-chat-cuoi-thang','Chương trình sắp mở bán — giảm sâu 30% cho toàn bộ Tinh Chất & Serum.','percent',30,'category',4,NULL,'2026-12-17 03:37:26','2026-12-23 03:37:26',1,NULL,0,'2026-12-13 03:37:26','2026-12-13 03:37:26');
/*!40000 ALTER TABLE `promotions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `order_id` bigint unsigned DEFAULT NULL,
  `rating` tinyint unsigned NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin_reply` text COLLATE utf8mb4_unicode_ci,
  `replied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reviews_product_id_user_id_unique` (`product_id`,`user_id`),
  KEY `reviews_user_id_foreign` (`user_id`),
  KEY `reviews_order_id_foreign` (`order_id`),
  KEY `reviews_rating_index` (`rating`),
  CONSTRAINT `reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,1,5,1,5,'Kem dưỡng ẩm thấm nhanh, da mình hết khô rát sau vài ngày dùng. Hũ 435k dùng được khá lâu, sẽ mua lại.','Cảm ơn anh An đã tin tưởng và ủng hộ shop ạ! Chúc anh luôn có làn da khỏe đẹp.','2026-12-11 09:30:00','2026-12-10 20:15:00','2026-12-11 09:30:00'),(2,1,6,NULL,4,'Chất kem mịn, không bết dính. Mình dùng buổi tối thấy da mềm hơn rõ rệt. Trừ 1 sao vì hộp hơi to so với túi xách.',NULL,NULL,'2026-12-11 10:05:00','2026-12-11 10:05:00'),(3,1,7,NULL,5,'Mua cho mẹ dùng mà mẹ khen lắm, bảo da không còn căng nứt vào mùa lạnh.','Cảm ơn bạn Hương nhiều ạ, shop rất vui khi sản phẩm hợp với mẹ bạn!','2026-12-12 08:20:00','2026-12-11 18:40:00','2026-12-12 08:20:00'),(4,1,8,NULL,4,'Hàng chính hãng, seal kỹ, giao nhanh. Da nhạy cảm của mình dùng không thấy kích ứng.',NULL,NULL,'2026-12-12 14:30:00','2026-12-12 14:30:00'),(5,3,9,NULL,5,'Tuýp nhỏ gọn, tiện mang theo khi đi công tác. Dùng chung được cho cả da mặt và tay.',NULL,NULL,'2026-12-12 16:10:00','2026-12-12 16:10:00'),(6,11,6,2,5,'Hũ thiếc cổ điển, kem đặc nhưng vẫn dễ tán, mùa đông dùng cực thích.','Cảm ơn chị Mai đã ủng hộ shop!','2026-12-13 09:00:00','2026-12-12 21:00:00','2026-12-13 09:00:00'),(7,11,10,NULL,4,'Giá tốt, dùng bôi tay chân mùa khô rất ổn. Mùi hơi nồng nhẹ lúc mới thoa.',NULL,NULL,'2026-12-13 11:15:00','2026-12-13 11:15:00'),(8,2,7,3,5,'Dùng cho bé nhà mình, kem lành tính, không thấy bé bị mẩn đỏ.',NULL,NULL,'2026-12-13 15:45:00','2026-12-13 15:45:00'),(9,8,10,7,2,'Mình thấy tóc rụng không giảm nhiều sau 2 tuần dùng, mùi hơi nồng với mình. Hơi thất vọng.',NULL,NULL,'2026-12-14 08:30:00','2026-12-14 08:30:00'),(10,18,7,NULL,4,'Kem ủ tóc xả rất mượt, tóc bớt xơ sau khi gội. Hơi tốn thời gian chờ ủ.',NULL,NULL,'2026-12-14 10:20:00','2026-12-14 10:20:00'),(11,80,6,2,5,'Gel rửa mặt tạo bọt mịn, làm sạch dầu tốt mà không gây khô căng. Chai 400ml dùng rất lâu.',NULL,NULL,'2026-12-14 13:40:00','2026-12-14 13:40:00'),(12,5,9,6,5,'Sữa tắm gội thơm nhẹ hoa cúc, bé nhà mình thích lắm, dùng không cay mắt.','Cảm ơn chị Ngọc đã ủng hộ shop!','2026-12-14 17:00:00','2026-12-14 15:30:00','2026-12-14 17:00:00'),(13,97,8,4,5,'Màu nâu cam đất rất tôn da, lên màu mịn, không khô môi. Giữ màu tốt khi ăn uống.',NULL,NULL,'2026-12-15 09:10:00','2026-12-15 09:10:00');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `suppliers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (1,'Công ty TNHH L\'Oréal Việt Nam','02839103000','ncc1@hoangbaocosmetics.vn','Tầng 10, Tòa nhà Vincom Center, 72 Lê Thánh Tôn, P. Bến Nghé, Quận 1, TP. Hồ Chí Minh','2026-11-02 16:31:13','2026-11-02 16:31:13'),(2,'Công ty Cổ phần Mỹ phẩm Cocoon Việt Nam','02838328228','ncc2@hoangbaocosmetics.vn','14D1 Đường Thảo Điền, Thảo Điền, TP. Thủ Đức, TP. Hồ Chí Minh','2026-11-02 16:31:13','2026-11-02 16:31:13'),(3,'Công ty TNHH DKSH Việt Nam','02838125848','ncc3@hoangbaocosmetics.vn','Tòa nhà Viettel, 285 Cách Mạng Tháng Tám, Phường 12, Quận 10, TP. Hồ Chí Minh','2026-11-02 16:31:13','2026-11-02 16:31:13'),(4,'Công ty TNHH Amorepacific Việt Nam','02838246232','ncc4@hoangbaocosmetics.vn','Lầu 4A, Vincom Center, 72 Lê Thánh Tôn, P. Bến Nghé, Quận 1, TP. Hồ Chí Minh','2026-11-02 16:31:13','2026-11-02 16:31:13'),(5,'Công ty TNHH Rohto-Mentholatum Việt Nam','02743743631','ncc5@hoangbaocosmetics.vn','Số 16 VSIP, Đường số 5, KCN Việt Nam - Singapore, Thuận An, Bình Dương','2026-11-02 16:31:13','2026-11-02 16:31:13'),(6,'Công ty TNHH Quốc tế Unilever Việt Nam','02854135686','ncc6@hoangbaocosmetics.vn','A2-3 Khu đô thị mới Phú Mỹ Hưng, Tân Phong, Quận 7, TP. Hồ Chí Minh','2026-11-02 16:31:13','2026-11-02 16:31:13');
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','staff','customer') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `status` enum('active','blocked') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Hoàng Bảo (Quản Trị Viên)','admin','admin@hoangbaocosmetics.vn','$2y$10$pPpHdqsnl1Dfb3y1QmvnL.6kU/zT2mqaA2/TAha8Tg4zVdDT3t1jS','0901234567','https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400','admin','active',NULL,'2026-11-02 16:31:12','2026-11-02 16:31:12'),(2,'Trần Quốc Bảo (Quản Lý Kho)','kho_hoangbao','kho@hoangbaocosmetics.vn','$2y$12$cz.aNPRdnlf9gUBXyz74FO5t3DoFd9fdR9VqItEt.wjUs1CnG/LuW','0902345678','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400','staff','active',NULL,'2026-11-02 16:31:12','2026-11-02 09:45:22'),(3,'Lê Thùy Linh (Nhân Viên Thu Ngân)','staff_linh','thuylinh@hoangbaocosmetics.vn','$2y$10$pPpHdqsnl1Dfb3y1QmvnL.6kU/zT2mqaA2/TAha8Tg4zVdDT3t1jS','0903456789','https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400','staff','active',NULL,'2026-11-02 16:31:12','2026-11-02 16:31:12'),(4,'Phạm Quang Hưng (Nhân Viên Tư Vấn)','staff_hung','quanghung@hoangbaocosmetics.vn','$2y$10$pPpHdqsnl1Dfb3y1QmvnL.6kU/zT2mqaA2/TAha8Tg4zVdDT3t1jS','0904567890','https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400','staff','active',NULL,'2026-11-02 16:31:12','2026-11-02 16:31:12'),(5,'Nguyễn Văn An','khach_an','nguyenvanan@gmail.com','$2y$10$pPpHdqsnl1Dfb3y1QmvnL.6kU/zT2mqaA2/TAha8Tg4zVdDT3t1jS','0912345671','https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=400','customer','active',NULL,'2026-11-02 16:31:12','2026-11-02 16:31:12'),(6,'Trần Thị Mai','khach_mai','tranmai88@gmail.com','$2y$10$pPpHdqsnl1Dfb3y1QmvnL.6kU/zT2mqaA2/TAha8Tg4zVdDT3t1jS','0912345672','https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400','customer','active',NULL,'2026-11-02 16:31:12','2026-11-02 16:31:12'),(7,'Phạm Thu Hương','khach_huong','thuhuong.pt@gmail.com','$2y$10$pPpHdqsnl1Dfb3y1QmvnL.6kU/zT2mqaA2/TAha8Tg4zVdDT3t1jS','0912345673','https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400','customer','active',NULL,'2026-11-02 16:31:12','2026-11-02 16:31:12'),(8,'Đỗ Minh Trí','khach_tri','minhtri.do@gmail.com','$2y$10$pPpHdqsnl1Dfb3y1QmvnL.6kU/zT2mqaA2/TAha8Tg4zVdDT3t1jS','0912345674','https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?w=400','customer','active',NULL,'2026-11-02 16:31:12','2026-11-02 16:31:12'),(9,'Vũ Bích Ngọc','khach_ngoc','bichngoc.vu@gmail.com','$2y$10$pPpHdqsnl1Dfb3y1QmvnL.6kU/zT2mqaA2/TAha8Tg4zVdDT3t1jS','0912345675','https://images.unsplash.com/photo-1517841905240-472988babdf9?w=400','customer','active',NULL,'2026-11-02 16:31:12','2026-11-02 16:31:12'),(10,'Đặng Phương Thảo','khach_thao','phuongthao.dang@gmail.com','$2y$10$pPpHdqsnl1Dfb3y1QmvnL.6kU/zT2mqaA2/TAha8Tg4zVdDT3t1jS','0912345676','https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=400','customer','active',NULL,'2026-11-02 16:31:12','2026-11-02 16:31:12'),(11,'Lê Minh Tuấn','khach_tuan','tuan.le@gmail.com','$2y$10$pPpHdqsnl1Dfb3y1QmvnL.6kU/zT2mqaA2/TAha8Tg4zVdDT3t1jS','0912345677','https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?w=400','customer','active',NULL,'2026-11-02 16:31:12','2026-11-02 16:31:12'),(12,'Hoàng Hương Lan','khach_lan','huonglan.hoang@gmail.com','$2y$10$pPpHdqsnl1Dfb3y1QmvnL.6kU/zT2mqaA2/TAha8Tg4zVdDT3t1jS','0912345678','https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400','customer','active',NULL,'2026-11-02 16:31:12','2026-11-02 16:31:12'),(13,'Nguyễn Mai Phương (Vận Hành Web & Content)','staff_online','online@hoangbaocosmetics.vn','$2y$10$pPpHdqsnl1Dfb3y1QmvnL.6kU/zT2mqaA2/TAha8Tg4zVdDT3t1jS','0905678901','https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400','staff','active',NULL,'2026-11-02 16:31:12','2026-11-02 16:31:12'),(14,'Nguyễn Hoàng Bảo','hoangbao_admin','bao.admin@example.com','$2y$10$pPpHdqsnl1Dfb3y1QmvnL.6kU/zT2mqaA2/TAha8Tg4zVdDT3t1jS','0901234568',NULL,'admin','active',NULL,'2026-11-02 16:31:12','2026-11-02 16:31:12'),(15,'Phúc Ngô 1','2001240371','hongp8002@gmail.com','$2y$12$6HSDKV/fVnKN69/mXR9L5usfgP7kLGQTqSH45flIxwEI3ZZY5y7r.','0944685079',NULL,'staff','blocked',NULL,'2026-11-02 09:33:17','2026-11-04 08:06:43'),(16,'Ngô Hồng Phúc 1','2001240312123','hongp80021@gmail.com','$2y$12$SQKvla7pvryPa7cU4rGD.OnASR/u7vlYBQ4atKq7yiwQTU8EdXuja','0944685079',NULL,'staff','active',NULL,'2026-11-04 08:07:32','2026-11-04 08:17:03'),(17,'Nguyễn Hoàng Bảo','hbao4142','hbao4142@gmail.com','$2y$12$7VceiMhSEIqi.72P/TTVqOAJdpHaWoyDO4PFtU1fhTga48KT6JPJW',NULL,NULL,'customer','active',NULL,'2026-12-13 03:15:25','2026-12-13 03:15:25');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vouchers`
--

DROP TABLE IF EXISTS `vouchers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vouchers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_type` enum('percent','fixed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percent',
  `discount_value` int unsigned NOT NULL,
  `max_discount` int unsigned DEFAULT NULL,
  `min_order_amount` int unsigned NOT NULL DEFAULT '0',
  `usage_limit` int unsigned DEFAULT NULL,
  `used_count` int unsigned NOT NULL DEFAULT '0',
  `start_at` timestamp NOT NULL,
  `end_at` timestamp NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vouchers_code_unique` (`code`),
  KEY `vouchers_is_active_start_at_end_at_index` (`is_active`,`start_at`,`end_at`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vouchers`
--

LOCK TABLES `vouchers` WRITE;
/*!40000 ALTER TABLE `vouchers` DISABLE KEYS */;
INSERT INTO `vouchers` VALUES (1,'SHOP10','Giảm 10% tối đa 100K cho đơn từ 200K','percent',10,100000,200000,100,0,'2026-12-12 03:56:32','2027-01-12 03:56:32',1,'2026-12-13 03:56:32','2026-12-13 03:56:32'),(2,'GIAM50K','Giảm thẳng 50.000đ cho đơn từ 400K','fixed',50000,NULL,400000,50,0,'2026-12-12 03:56:32','2027-01-12 03:56:32',1,'2026-12-13 03:56:32','2026-12-13 03:56:32'),(3,'WELCOME20','Ưu đãi thành viên mới - Giảm 20% tối đa 80K','percent',20,80000,150000,30,0,'2026-12-12 03:56:32','2026-12-28 03:56:32',1,'2026-12-13 03:56:32','2026-12-13 03:56:32');
/*!40000 ALTER TABLE `vouchers` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-15 13:23:15

-- Chat tables schema (empty)
-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: hoangbao_cosmetics_laravel
-- ------------------------------------------------------
-- Server version	8.4.3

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
-- Table structure for table `chat_sessions`
--

DROP TABLE IF EXISTS `chat_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_sessions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bot',
  `last_message_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chat_sessions_token_unique` (`token`),
  KEY `chat_sessions_user_id_foreign` (`user_id`),
  CONSTRAINT `chat_sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `chat_messages`
--

DROP TABLE IF EXISTS `chat_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `chat_session_id` bigint unsigned NOT NULL,
  `sender` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `chat_messages_chat_session_id_id_index` (`chat_session_id`,`id`),
  CONSTRAINT `chat_messages_chat_session_id_foreign` FOREIGN KEY (`chat_session_id`) REFERENCES `chat_sessions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-15 13:23:15
