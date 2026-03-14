-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 03, 2025 at 10:00 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hcu_report`
--

-- --------------------------------------------------------

--
-- Table structure for table `accident`
--

CREATE TABLE `accident` (
  `acc_ID` int(11) NOT NULL,
  `acc_name` varchar(255) NOT NULL,
  `acc_else` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accident`
--

INSERT INTO `accident` (`acc_ID`, `acc_name`, `acc_else`) VALUES
(1, 'อุบัติเหตุจากการป่วย', NULL),
(2, 'อุบัติเหตุจากการหกล้ม', NULL),
(3, 'อุบัติเหตุจากของมีคมบาด', NULL),
(4, 'อุบัติเหตุจากไฟไหม้และน้ำร้อนลวก', NULL),
(5, 'อุบัติเหตุจากของหนักตกใส่', NULL),
(6, 'อุบัติเหตุจากการกระแทกและชนกัน', NULL),
(7, 'อุบัติเหตุจากการถูกสัตว์กัดต่อย', NULL),
(8, 'อุบัติเหตุจากสารเคมี', NULL),
(9, 'อุบัติเหตุจากอาหารติดคอหรือสำลัก', NULL),
(10, 'อุบัติเหตุจากไฟฟ้าช็อต', NULL),
(11, 'อุบัติเหตุจากการจมน้ำ', NULL),
(12, 'อุบัติเหตุอื่นๆ', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `assistant`
--

CREATE TABLE `assistant` (
  `ass_ID` int(11) NOT NULL,
  `ass_name` varchar(255) NOT NULL,
  `ass_lname` varchar(50) NOT NULL,
  `ass_tel` varchar(11) NOT NULL,
  `ass_picture` blob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assistant`
--

INSERT INTO `assistant` (`ass_ID`, `ass_name`, `ass_lname`, `ass_tel`, `ass_picture`) VALUES
(660673, 'ปุณณภพ', 'รุ่งวัฒนภักดิ์', '0957561234', ''),
(660765, 'ศุภกร', 'อินทร์สุวรรณ์', '0975846324', ''),
(661283, 'กรวิชญ์', 'พุทธบารมี', '0845762487', ''),
(661517, 'ธนวัฒน์', 'ตันเจริญกุล', '0657894587', ''),
(661530, 'สิริวิมล', 'สิตะเสน', '0890304422', '');

-- --------------------------------------------------------

--
-- Table structure for table `injured_person`
--

CREATE TABLE `injured_person` (
  `i_ID` int(11) NOT NULL,
  `i_name` varchar(255) NOT NULL,
  `acc_ID` int(11) NOT NULL,
  `r_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `location`
--

CREATE TABLE `location` (
  `l_ID` int(11) NOT NULL,
  `l_name` varchar(255) NOT NULL,
  `l_picture` blob NOT NULL,
  `l_datetime` date NOT NULL,
  `l_else` varchar(255) DEFAULT NULL,
  `ass_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `location`
--

INSERT INTO `location` (`l_ID`, `l_name`, `l_picture`, `l_datetime`, `l_else`, `ass_ID`) VALUES
(1, 'อาคารอำนวยการ', '', '0000-00-00', NULL, NULL),
(2, 'อาคารเรียน', '', '0000-00-00', NULL, NULL),
(3, 'อาคารบำรุงรักษา', '', '0000-00-00', NULL, NULL),
(4, 'อาคารโภชนาการ 1', '', '0000-00-00', NULL, NULL),
(5, 'อาคารหอพักอาจารย์', '', '0000-00-00', NULL, NULL),
(6, 'อาคารบรรณสาร', '', '0000-00-00', NULL, NULL),
(7, 'อาคารเฉลิมพระเกียรติ', '', '0000-00-00', NULL, NULL),
(8, 'อาคารหอประชุม', '', '0000-00-00', NULL, NULL),
(9, 'อาคารบริการ', '', '0000-00-00', NULL, NULL),
(10, 'อาคารหอพักชาย อาคารหอพักหญิง', '', '0000-00-00', NULL, NULL),
(11, 'อาคารชิน โสภณพนิช', '', '0000-00-00', NULL, NULL),
(12, 'อาคารถังจิว อัคคพงษ์กุล', '', '0000-00-00', NULL, NULL),
(13, 'อาคารอเนกประสงค์', '', '0000-00-00', NULL, NULL),
(14, 'อาคารปฏิบัติการ 5 ชั้น', '', '0000-00-00', NULL, NULL),
(15, 'อาคารกิจกรรม 4 ชั้น', '', '0000-00-00', NULL, NULL),
(16, 'อาคารอัณจันทร์', '', '0000-00-00', NULL, NULL),
(17, 'อาคารโภชนาการ 2', '', '0000-00-00', NULL, NULL),
(18, 'สหกรณ์ออมทรัพย์ มฉก.', '', '0000-00-00', NULL, NULL),
(19, 'ลานจอดรถ', '', '0000-00-00', NULL, NULL),
(20, 'ป้ายรถโดยสาร', '', '0000-00-00', NULL, NULL),
(21, 'ประติมากรรมพระบรมโพริสมภาร', '', '0000-00-00', NULL, NULL),
(22, 'ประตูเสด็จ', '', '0000-00-00', NULL, NULL),
(23, 'ศาลาหลวงปู่ไต้ฮง', '', '0000-00-00', NULL, NULL),
(24, 'ลานโพธ์', '', '0000-00-00', NULL, NULL),
(25, 'รูปเหมือน ดร.อุเทน เทชะไพบูลย์', '', '0000-00-00', NULL, NULL),
(126, 'ประติมากรรมนกหงัง', '', '0000-00-00', NULL, NULL),
(127, 'สวนสุขภาพ', '', '0000-00-00', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reporter`
--

CREATE TABLE `reporter` (
  `r_ID` int(11) NOT NULL,
  `r_name` varchar(255) NOT NULL,
  `r_tel` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accident`
--
ALTER TABLE `accident`
  ADD PRIMARY KEY (`acc_ID`);

--
-- Indexes for table `assistant`
--
ALTER TABLE `assistant`
  ADD PRIMARY KEY (`ass_ID`);

--
-- Indexes for table `injured_person`
--
ALTER TABLE `injured_person`
  ADD PRIMARY KEY (`i_ID`),
  ADD KEY `acc_ID` (`acc_ID`),
  ADD KEY `r_ID` (`r_ID`);

--
-- Indexes for table `location`
--
ALTER TABLE `location`
  ADD PRIMARY KEY (`l_ID`),
  ADD KEY `ass_ID` (`ass_ID`);

--
-- Indexes for table `reporter`
--
ALTER TABLE `reporter`
  ADD PRIMARY KEY (`r_ID`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `injured_person`
--
ALTER TABLE `injured_person`
  ADD CONSTRAINT `injured_person_ibfk_1` FOREIGN KEY (`acc_ID`) REFERENCES `accident` (`acc_ID`),
  ADD CONSTRAINT `injured_person_ibfk_2` FOREIGN KEY (`r_ID`) REFERENCES `reporter` (`r_ID`);

--
-- Constraints for table `location`
--
ALTER TABLE `location`
  ADD CONSTRAINT `location_ibfk_1` FOREIGN KEY (`ass_ID`) REFERENCES `assistant` (`ass_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
