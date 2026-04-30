-- phpMyAdmin SQL Dump
-- version 4.0.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jun 10, 2018 at 07:33 AM
-- Server version: 5.6.12-log
-- PHP Version: 5.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `stu`
--
CREATE DATABASE IF NOT EXISTS `stu` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `stu`;

-- --------------------------------------------------------

--
-- Table structure for table `stu`
--

CREATE TABLE IF NOT EXISTS `stu` (
  `stu_id` int(11) NOT NULL AUTO_INCREMENT,
  `stu_name` varchar(50) NOT NULL,
  `stu_father` varchar(100) NOT NULL,
  `stu_address` varchar(255) NOT NULL,
  `stu_contect` varchar(15) NOT NULL,
  `stu_roll` varchar(10) NOT NULL,
  `stu_class` varchar(20) NOT NULL,
  `stu_coll` varchar(200) NOT NULL,
  PRIMARY KEY (`stu_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `stu`
--

INSERT INTO `stu` (`stu_id`, `stu_name`, `stu_father`, `stu_address`, `stu_contect`, `stu_roll`, `stu_class`, `stu_coll`) VALUES
(1, 'gagan', 'kheta singh', 'padampur,rajasthan', '9876543210', '16cavxx214', 'mca', 'jain college,sgnr'),
(2, 'manjot', 'gurnam singh', 'padampur,rajsthan', '877623826', '16cavxx228', 'mca', 'jain college,sgnr'),
(3, 'nitika', 'harsh singh', 'chandigarh', '8728487233', '653', 'bca', 'rayat bahra univercity'),
(4, 'ankita', 'rajesh', 'sri ganganagar,rajsthan', '8978266232', '562', 'mca', 'jain girls college,sgnr'),
(5, 'rasan', 'baljinder', 'morjandh sikhan,sangria', '98939325', '234', 'mca', 'jain girls college,sgnr'),
(6, 'ravi', 'kheta singh', 'srinagar,padampur', '872873824', '23', 'bsc', 'gsgd grls college');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
