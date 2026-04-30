-- phpMyAdmin SQL Dump
-- version 4.0.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jun 03, 2016 at 11:21 AM
-- Server version: 5.6.12-log
-- PHP Version: 5.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `student`
--
CREATE DATABASE IF NOT EXISTS `student` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `student`;

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE IF NOT EXISTS `classes` (
  `course_id` varchar(11) NOT NULL,
  `sem_id` int(11) NOT NULL,
  `sub_desc` varchar(200) NOT NULL,
  PRIMARY KEY (`sem_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`course_id`, `sem_id`, `sub_desc`) VALUES
('BCA001', 1, 'First Semester'),
('BTECH001', 5, 'Fifth Semester');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE IF NOT EXISTS `course` (
  `course_id` varchar(11) NOT NULL,
  `course_name` varchar(50) NOT NULL,
  `course_desc` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`course_id`, `course_name`, `course_desc`) VALUES
('BCA001', 'BCA', 'Bachelor of computer application. '),
('BTECH001', 'BTECH', 'Bachelor of Technology'),
('MCA001', 'MCA', 'Masters Of Computers Application'),
('MTECH001', 'MTECH', 'Masters of Technology');

-- --------------------------------------------------------

--
-- Table structure for table `fine`
--

CREATE TABLE IF NOT EXISTS `fine` (
  `reg_no` int(11) NOT NULL,
  `roll_no` int(11) NOT NULL,
  `st_name` varchar(30) NOT NULL,
  `sem_id` varchar(30) NOT NULL,
  `fine` int(11) NOT NULL,
  `rel_days` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `fine`
--

INSERT INTO `fine` (`reg_no`, `roll_no`, `st_name`, `sem_id`, `fine`, `rel_days`) VALUES
(1, 103, 'kulwant', '1', 70, 10),
(5, 104, 'Jagan', '5', 35, 5),
(5, 104, 'Jagan', '5', 55, 15);

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE IF NOT EXISTS `login` (
  `ad_id` int(11) NOT NULL AUTO_INCREMENT,
  `uname` varchar(50) NOT NULL,
  `pass` varchar(20) NOT NULL,
  PRIMARY KEY (`ad_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`ad_id`, `uname`, `pass`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `marks`
--

CREATE TABLE IF NOT EXISTS `marks` (
  `reg_no` int(11) NOT NULL,
  `roll_no` int(11) NOT NULL,
  `st_name` varchar(30) NOT NULL,
  `sem_id` varchar(30) NOT NULL,
  `exam_period` varchar(30) NOT NULL,
  `sub_code` varchar(30) NOT NULL,
  `marks1` bigint(20) NOT NULL,
  `internalmarks` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `marks`
--

INSERT INTO `marks` (`reg_no`, `roll_no`, `st_name`, `sem_id`, `exam_period`, `sub_code`, `marks1`, `internalmarks`) VALUES
(1, 103, 'kulwant', '1', 'mst1', 'GG66', 50, 33),
(5, 104, 'Jagan', '5', 'mst3', 'Eng', 55, 37);

-- --------------------------------------------------------

--
-- Table structure for table `student1`
--

CREATE TABLE IF NOT EXISTS `student1` (
  `reg_no` int(11) NOT NULL AUTO_INCREMENT,
  `roll_no` int(11) NOT NULL,
  `st_name` varchar(30) NOT NULL,
  `father_name` varchar(50) NOT NULL,
  `mother_name` varchar(60) NOT NULL,
  `age` int(11) NOT NULL,
  `sex` varchar(10) NOT NULL,
  `addres` varchar(255) NOT NULL,
  `city` varchar(30) NOT NULL,
  `state` varchar(20) NOT NULL,
  `pin` int(11) NOT NULL,
  `mobile` bigint(20) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(40) NOT NULL,
  `course_id` varchar(11) NOT NULL,
  `sem_id` int(11) NOT NULL,
  `status` varchar(10) NOT NULL,
  `uploadedfile` varchar(255) NOT NULL,
  PRIMARY KEY (`reg_no`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=9 ;

--
-- Dumping data for table `student1`
--

INSERT INTO `student1` (`reg_no`, `roll_no`, `st_name`, `father_name`, `mother_name`, `age`, `sex`, `addres`, `city`, `state`, `pin`, `mobile`, `email`, `password`, `course_id`, `sem_id`, `status`, `uploadedfile`) VALUES
(1, 103, 'kulwant', 'jagir', 'mohinder', 28, 'male', 'firozpur', 'firozpur', 'punjab', 123456, 2147483633, 'kulwant_sonu@yahoo.com', 'kulwant', 'MTECH001', 5, 'active', 'upload/IMG0043A.jpg'),
(5, 104, 'Jagan', 'Surinder', 'Manjit', 29, 'male', 'Chadigarh', 'Chadigarh', 'UT', 160036, 2147483622, 'jagan@yahoo.com', 'jagan', 'BTECH001', 5, 'active', 'upload/IMG0058A.jpg'),
(6, 105, 'Preet', 'Avtarsingh', 'Kamaljit', 26, 'female', 'Chandigarh', 'Chandigarh', 'UT', 160036, 5555555534, 'preet@yahoo.in', 'preet', 'MCA001', 5, 'active', 'upload/IMG-20131118-WA0000.jpg'),
(7, 106, 'Neetu', 'Hansraj', 'Santosh', 28, 'female', 'Chandigarh', 'Chandigarh', 'UT', 160036, 3425555555, 'neetu@yahoo.in', 'neetu', 'BCA001', 5, 'active', 'upload/IMG0020A.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `subject`
--

CREATE TABLE IF NOT EXISTS `subject` (
  `sem_id` int(11) NOT NULL,
  `sub_code` varchar(11) NOT NULL,
  `sb_desc` varchar(255) NOT NULL,
  `course` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `subject`
--

INSERT INTO `subject` (`sem_id`, `sub_code`, `sb_desc`, `course`) VALUES
(5, 'Eng', 'English', 'BTECH'),
(1, 'GG66', 'Graphc', 'BCA');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
