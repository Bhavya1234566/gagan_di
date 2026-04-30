-- phpMyAdmin SQL Dump
-- version 4.0.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jun 03, 2018 at 12:49 PM
-- Server version: 5.6.12-log
-- PHP Version: 5.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `crime_report`
--
CREATE DATABASE IF NOT EXISTS `crime_report` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `crime_report`;

-- --------------------------------------------------------

--
-- Table structure for table `add_area`
--

CREATE TABLE IF NOT EXISTS `add_area` (
  `area_id` int(11) NOT NULL AUTO_INCREMENT,
  `area_name` varchar(100) NOT NULL,
  `area_pin` int(11) NOT NULL,
  `city_id` int(11) NOT NULL,
  PRIMARY KEY (`area_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `add_area`
--

INSERT INTO `add_area` (`area_id`, `area_name`, `area_pin`, `city_id`) VALUES
(1, 'Vasna x', 383232, 4),
(3, 'mohali', 160033, 5);

-- --------------------------------------------------------

--
-- Table structure for table `add_city`
--

CREATE TABLE IF NOT EXISTS `add_city` (
  `city_id` int(11) NOT NULL AUTO_INCREMENT,
  `city_name` varchar(100) NOT NULL,
  PRIMARY KEY (`city_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `add_city`
--

INSERT INTO `add_city` (`city_id`, `city_name`) VALUES
(1, 'rohtak'),
(2, 'Baroda'),
(4, 'Ahmedabad'),
(5, 'chandigarh');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `admin_id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_name` varchar(100) NOT NULL,
  `admin_password` varchar(200) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE IF NOT EXISTS `contact` (
  `con_id` int(11) NOT NULL AUTO_INCREMENT,
  `con_name` varchar(100) NOT NULL,
  `con_email` varchar(200) NOT NULL,
  `con_contact` int(11) NOT NULL,
  `con_comment` varchar(255) NOT NULL,
  PRIMARY KEY (`con_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`con_id`, `con_name`, `con_email`, `con_contact`, `con_comment`) VALUES
(1, 'neetu rani', 'neeturani11@gmail.com', 2147483647, 'this is help for stop the crime.');

-- --------------------------------------------------------

--
-- Table structure for table `fir`
--

CREATE TABLE IF NOT EXISTS `fir` (
  `fir_id` int(11) NOT NULL AUTO_INCREMENT,
  `fir_first` varchar(100) NOT NULL,
  `fir_mid` varchar(100) NOT NULL,
  `fir_last` varchar(100) NOT NULL,
  `fir_gender` varchar(50) NOT NULL,
  `fir_date` varchar(100) NOT NULL,
  `fir_time` varchar(40) NOT NULL,
  `fir_add` varchar(255) NOT NULL,
  `fir_city` varchar(100) NOT NULL,
  `fir_area` varchar(120) NOT NULL,
  `fir_pin` int(11) NOT NULL,
  `fir_cont` int(11) NOT NULL,
  `fir_email` varchar(120) NOT NULL,
  `fir_ctype` varchar(30) NOT NULL,
  `fir_cmlocation` varchar(255) NOT NULL,
  `fir_idp` varchar(50) NOT NULL,
  `fir_prfno` int(11) NOT NULL,
  `fir_brief` varchar(255) NOT NULL,
  `fir_photo` varchar(255) NOT NULL,
  PRIMARY KEY (`fir_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `fir`
--

INSERT INTO `fir` (`fir_id`, `fir_first`, `fir_mid`, `fir_last`, `fir_gender`, `fir_date`, `fir_time`, `fir_add`, `fir_city`, `fir_area`, `fir_pin`, `fir_cont`, `fir_email`, `fir_ctype`, `fir_cmlocation`, `fir_idp`, `fir_prfno`, `fir_brief`, `fir_photo`) VALUES
(1, 'a', 'b', 'c', 'Male', '', '', '', '', '', 0, 0, '', '', '', '', 0, '', ''),
(2, 'a', 'b', 'c', 'Male', '12/5/2017', '5:40pm', '', '', '', 0, 0, '', '', '', '', 0, '', ''),
(3, 'a', 'b', 'c', 'Male', '12/4/2018', '3:30Am', 'chd', 'Baroda', 'mohali', 123456, 2147483647, 'neeturani@gmail.com', '', '', '', 0, '', ''),
(4, 'sonu', 's', 'singh', 'Female', '21/4/2109', '3:30pm', 'chd', 'Baroda', 'mohali', 123456, 2147483647, 'neeturani@gmail.com', 'Theft', 'area sfsf', 'Election Card', 123456, 'dnbsad as f', '3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `missing`
--

CREATE TABLE IF NOT EXISTS `missing` (
  `miss_id` int(11) NOT NULL AUTO_INCREMENT,
  `miss_first` varchar(100) NOT NULL,
  `miss_mid` varchar(50) NOT NULL,
  `miss_last` varchar(100) NOT NULL,
  `miss_age` int(11) NOT NULL,
  `gander` varchar(30) NOT NULL,
  `address` varchar(200) NOT NULL,
  `special_clue` varchar(200) NOT NULL,
  `miss_photo` varchar(255) NOT NULL,
  `city_name` varchar(100) NOT NULL,
  `miss_date` varchar(20) NOT NULL,
  PRIMARY KEY (`miss_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `missing`
--

INSERT INTO `missing` (`miss_id`, `miss_first`, `miss_mid`, `miss_last`, `miss_age`, `gander`, `address`, `special_clue`, `miss_photo`, `city_name`, `miss_date`) VALUES
(6, 'Suman', 'r', 'Rani', 25, 'Female', '#sfsd, near rohatk', 'height 6feet, hair black', '03 cadillac cien concept.jpg', 'rohtak', '12/052016');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE IF NOT EXISTS `tbl_user` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_name` varchar(255) NOT NULL,
  `user_mid` varchar(100) NOT NULL,
  `user_last` varchar(200) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_address` varchar(255) NOT NULL,
  `user_city` varchar(255) NOT NULL,
  `user_gend` varchar(50) NOT NULL,
  `user_pin` int(11) NOT NULL,
  `user_contact` int(11) NOT NULL,
  `user_photo` varchar(255) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_mid`, `user_last`, `user_email`, `user_password`, `user_address`, `user_city`, `user_gend`, `user_pin`, `user_contact`, `user_photo`) VALUES
(1, 'Ramesh123', '', '', 'rameshintouch@gmail.com', 'kamboj', 'chandigarh', 'chandigarh', '', 0, 0, ''),
(2, 'neeturr', 'r', 'rani', 'neeturani11@gmail.com', '12345', 'chd12', '160022', 'Female', 160034, 2147483647, 'baby2.jpg');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
