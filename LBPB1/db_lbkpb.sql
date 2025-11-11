/*
SQLyog Ultimate v13.1.1 (64 bit)
MySQL - 8.0.30 : Database - db_lbkpb
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`db_lbkpb` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `db_lbkpb`;

/*Table structure for table `tb_band` */

DROP TABLE IF EXISTS `tb_band`;

CREATE TABLE `tb_band` (
  `id_band` int NOT NULL AUTO_INCREMENT,
  `nama_band` varchar(200) NOT NULL,
  `kampus` mediumint NOT NULL,
  `gendre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `alamat_kampus` text NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telp` char(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`id_band`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `tb_band` */

insert  into `tb_band`(`id_band`,`nama_band`,`kampus`,`gendre`,`alamat_kampus`,`email`,`telp`) values 
(1,'alfredo',4,'1','jl.tukad benyuning','alalajjs@gmail.com','08222111111');

/*Table structure for table `tb_gendreband` */

DROP TABLE IF EXISTS `tb_gendreband`;

CREATE TABLE `tb_gendreband` (
  `id_gendre` char(10) NOT NULL,
  `nama_gendre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`id_gendre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `tb_gendreband` */

insert  into `tb_gendreband`(`id_gendre`,`nama_gendre`) values 
('1','rook'),
('2','pop rook'),
('3','jazz');

/*Table structure for table `tb_kampus` */

DROP TABLE IF EXISTS `tb_kampus`;

CREATE TABLE `tb_kampus` (
  `id_kampus` smallint NOT NULL AUTO_INCREMENT,
  `nama_kampus` varchar(50) NOT NULL,
  PRIMARY KEY (`id_kampus`,`nama_kampus`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `tb_kampus` */

insert  into `tb_kampus`(`id_kampus`,`nama_kampus`) values 
(1,'udayana'),
(2,'undiksha'),
(3,'instiki'),
(4,'idb bali'),
(5,'warmadewa'),
(6,'');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
