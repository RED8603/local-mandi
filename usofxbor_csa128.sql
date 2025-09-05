-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 18, 2025 at 11:40 PM
-- Server version: 10.6.22-MariaDB-cll-lve-log
-- PHP Version: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `usofxbor_csa128`
--

-- --------------------------------------------------------

--
-- Table structure for table `banks_details`
--

CREATE TABLE `banks_details` (
  `id` int(11) NOT NULL,
  `bank_id` varchar(255) NOT NULL,
  `bank_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cradits`
--

CREATE TABLE `cradits` (
  `cradit_id` int(11) NOT NULL,
  `year_cr` varchar(255) NOT NULL,
  `date_cr` date NOT NULL,
  `inv_cr` int(11) NOT NULL,
  `cus_cr` varchar(255) NOT NULL,
  `name_cr` varchar(255) NOT NULL,
  `nar_cr` varchar(255) NOT NULL,
  `amo_cr` varchar(255) NOT NULL,
  `pbal_cr` varchar(255) NOT NULL,
  `type_currancy_cr` varchar(255) NOT NULL,
  `namebank_cr` varchar(255) NOT NULL,
  `marfat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cus_tab`
--

CREATE TABLE `cus_tab` (
  `id` int(11) NOT NULL,
  `cus_id` int(11) NOT NULL,
  `cus_name` varchar(255) NOT NULL,
  `cus_uname` varchar(255) NOT NULL,
  `cus_add` varchar(255) NOT NULL,
  `cus_city` varchar(255) NOT NULL,
  `cus_phone` int(50) NOT NULL,
  `op_amount` int(11) NOT NULL,
  `curancy_type` varchar(255) NOT NULL,
  `amo` int(11) NOT NULL,
  `cus_date` date NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `debits`
--

CREATE TABLE `debits` (
  `debit_id` int(11) NOT NULL,
  `year_dr` varchar(255) NOT NULL,
  `date_dr` date NOT NULL,
  `inv_dr` int(11) NOT NULL,
  `cus_dr` varchar(255) NOT NULL,
  `name_dr` varchar(255) NOT NULL,
  `nar_dr` varchar(255) NOT NULL,
  `amo_dr` varchar(255) NOT NULL,
  `pbal_dr` varchar(244) NOT NULL,
  `type_currancy_dr` varchar(255) NOT NULL,
  `namebank_dr` varchar(255) NOT NULL,
  `marfat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `debits`
--

INSERT INTO `debits` (`debit_id`, `year_dr`, `date_dr`, `inv_dr`, `cus_dr`, `name_dr`, `nar_dr`, `amo_dr`, `pbal_dr`, `type_currancy_dr`, `namebank_dr`, `marfat`) VALUES
(15199, '', '2025-08-14', 2, '4013', 'Ø®Ø±Ú†Û Ú©Ú¾Ø§ØªÛ', 'Ø¨Ù„ Ø¨Ø¬Ù„ÛŒ ', '20000', '20000', '4002', '', ''),
(15200, '', '2025-08-14', 1, '4017', 'Ø´ÛØ²Ø§Ø¯ ØµØ§Ø­Ø¨', 'Ø¨Ù†Ø§Ù… Ø¨Ù„ Ø¯Ø³ØªÛŒ', '89900', '89900', '4002', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `exp`
--

CREATE TABLE `exp` (
  `id` int(11) NOT NULL,
  `exp_date` date NOT NULL,
  `cams` varchar(251) NOT NULL,
  `cams1` varchar(251) NOT NULL,
  `mzdori` varchar(251) NOT NULL,
  `mzdori1` varchar(255) NOT NULL,
  `kraya` varchar(251) NOT NULL,
  `karya1` varchar(255) NOT NULL,
  `lcal` varchar(251) NOT NULL,
  `mazda` varchar(251) NOT NULL,
  `market` varchar(251) NOT NULL,
  `market1` varchar(251) NOT NULL,
  `munshi` varchar(251) NOT NULL,
  `munshi1` varchar(251) NOT NULL,
  `purid` int(11) NOT NULL,
  `tnag` int(11) NOT NULL,
  `storename` varchar(251) NOT NULL,
  `storeamount` varchar(251) NOT NULL,
  `bardana` varchar(255) NOT NULL,
  `bardana1` varchar(255) NOT NULL,
  `name_cusnaqadagi` varchar(255) NOT NULL,
  `naqadamo` varchar(255) NOT NULL,
  `kharcha` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `exp`
--

INSERT INTO `exp` (`id`, `exp_date`, `cams`, `cams1`, `mzdori`, `mzdori1`, `kraya`, `karya1`, `lcal`, `mazda`, `market`, `market1`, `munshi`, `munshi1`, `purid`, `tnag`, `storename`, `storeamount`, `bardana`, `bardana1`, `name_cusnaqadagi`, `naqadamo`, `kharcha`) VALUES
(12496, '2025-08-19', '8', '19480', '20', '2000', '', '12000', '', '0', '2', '200', '2', '200', 1, 0, '', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `jv`
--

CREATE TABLE `jv` (
  `id` int(11) NOT NULL,
  `date_jv` date NOT NULL,
  `inv_jv` int(11) NOT NULL,
  `cus_jv` varchar(255) NOT NULL,
  `name_jv` varchar(255) NOT NULL,
  `nar_jv` varchar(255) NOT NULL,
  `amo_jv` varchar(255) NOT NULL,
  `pbal_jv` varchar(255) NOT NULL,
  `type_currancy_jv` varchar(255) NOT NULL,
  `marfat` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `jv`
--

INSERT INTO `jv` (`id`, `date_jv`, `inv_jv`, `cus_jv`, `name_jv`, `nar_jv`, `amo_jv`, `pbal_jv`, `type_currancy_jv`, `marfat`) VALUES
(9, '2025-07-30', 1, '4135', '', 'Ø§Ø±Ø´Ø§Ø¯Ø§ÛŒÙ†ÚˆØ¨Ø±Ø§Ø¯Ø±Ø²', '110000', '443208', '4116', ''),
(43, '2025-07-30', 2, '4116', 'Ù…ÛŒØ²Ø§Ù† Ú©Ú¾Ø±ÙˆÚ‘Ù¾Ú©Ø§', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±', '110000', '395411', '4300', ''),
(13, '2025-07-30', 3, '4116', '', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±', '100000', '218411', '4115', ''),
(102, '2025-07-30', 4, '4379', 'Ø±Ø¦ÛŒØ³ Ø®Ø§Ù†', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±Ø§Ù„ÙÙ„Ø§Ø­1009572657', '1000000', '2500000', '4023', ''),
(16, '2025-07-31', 5, '4115', 'ÛŒÙˆØ¨ÛŒ Ø§ÛŒÙ„ Ø®Ø§Ù† Ù¹Ø±ÛŒÚˆØ±Ø²', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±', '131000', '479489', '4116', ''),
(18, '2025-07-31', 6, '4135', '', 'Ú©ÛŒÙ„ Ø¨Ù„ Ù¹Ø±Ø§Ù†Ø³ÙØ±', '25200', '468408', '4116', ''),
(19, '2025-08-01', 7, '4410', '', 'Ú©Ø³Ù¹Ù… Ú©Ù„ÛŒØ±Ù†Ø³ Ø¨Ù‚Ø§ÛŒØ§', '390000', '390000', '4115', ''),
(22, '2025-08-01', 8, '4115', '', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±', '210000', '210000', '4300', ''),
(23, '2025-08-02', 9, '4115', '', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±ÛŒÙˆØ¨ÛŒ Ø§ÛŒÙ„', '800000', '1099489', '4300', ''),
(24, '2025-08-02', 10, '4116', '', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±', '10000', '72211', '4115', ''),
(25, '2025-08-02', 11, '4375', '', 'Ø¹Ø«Ù…Ø§Ù† Ø³ÙˆÙÙ¹ÙˆØ¦ÛŒØ±Ù„Ø¯Ú¾Ø§Ù†', '10000', '72480', '4116', ''),
(26, '2025-08-03', 12, '4399', '', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±Ø²ÛŒÙ† Ù¹Ø±ÛŒÚˆØ±Ø²', '20000', '20000', '4116', ''),
(27, '2025-08-03', 13, '4116', '', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±', '20000', '62211', '4300', ''),
(44, '2025-08-09', 28, '4300', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '98170', '698026', '4173', ''),
(29, '2025-08-01', 15, '4412', '', '03057119829', '1000', '1000', '4023', ''),
(30, '2025-08-02', 16, '4412', '', 'Ø§Ù…ÛŒØ±/Ø­Ø³ÛŒØ¨ Ú©Ù¾Ú‘Û’', '29000', '30000', '4023', ''),
(31, '2025-08-02', 17, '4135', '', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±Ù…Ø­Ù…ÙˆØ¯Ø§Ù„Ø±Ø­Ù…Ø§Ù†', '100000', '445408', '4115', ''),
(32, '2025-08-03', 18, '4024', '', 'Ø­Ø³ÛŒØ¨ Ù„ÙˆÚˆ', '400', '151090', '4023', ''),
(33, '2025-08-03', 19, '4104', '', 'Ù…ÙˆÙ¹Ø±ÙˆÛ’ Ù¾Ù¹Ø±ÙˆÙ„', '2000', '488205', '4023', ''),
(34, '2025-08-04', 20, '4115', '', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±', '20000', '1258489', '4300', ''),
(104, '2025-08-04', 21, '4379', 'Ø±Ø¦ÛŒØ³ Ø®Ø§Ù†', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±Ø§Ù„ÙÙ„Ø§Ø­10095726571', '1000000', '519949', '4115', ''),
(105, '2025-08-04', 22, '4379', 'Ø±Ø¦ÛŒØ³ Ø®Ø§Ù†', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±Ú©Ù…Ø´Ù† Ø§ÛŒØ¬Ù†Ù¹ Ø¹Ø¨Ø¯Ø§Ù„Ù…Ø§Ù„Ú©', '700000', '1219949', '4300', ''),
(106, '2025-08-04', 23, '4379', 'Ø±Ø¦ÛŒØ³ Ø®Ø§Ù†', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±Ú©Ù…Ø´Ù† Ø§ÛŒØ¬Ù†Ù¹ Ø¹Ø¨Ø¯Ø§Ù„Ù…Ø§Ù„Ú©', '800000', '2019949', '4023', ''),
(38, '2025-08-04', 24, '4116', '', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±', '51000', '226211', '4300', ''),
(39, '2025-08-04', 25, '4024', '', 'Ú©Ø±Ø§ÛŒÛ Ù¹Ø±Ø§Ù†Ø³ÙØ±Ú¯Ø§Ú‘ÛŒ', '1000', '152090', '4023', ''),
(40, '2025-08-04', 26, '4361', 'Ù…Ù„Ú© Ù†ÙˆØ±Ø§Ù„Ø¯ÛŒÙ† Ø¯ÙˆÚ©Ø§Ù† Ù†Ù…Ø¨Ø± 22', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±', '162105', '-200000', '4023', ''),
(103, '2025-07-30', 27, '4379', 'Ø±Ø¦ÛŒØ³ Ø®Ø§Ù†', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±', '1000000', '3500000', '4115', ''),
(45, '2025-08-09', 29, '4300', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '37350', '735376', '4404', ''),
(46, '2025-08-09', 30, '4300', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '55700', '791076', '4402', ''),
(47, '2025-08-09', 31, '4300', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '83550', '874626', '4403', ''),
(48, '2025-08-09', 32, '4300', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '135050', '1009676', '4406', ''),
(49, '2025-08-09', 33, '4300', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '112000', '1121676', '4196', ''),
(51, '2025-08-09', 34, '4300', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '84440', '1206116', '4416', ''),
(52, '2025-08-09', 35, '4300', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '102000', '1308116', '4383', ''),
(53, '2025-08-09', 36, '4300', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '84750', '1392866', '4416', ''),
(54, '2025-08-09', 37, '4300', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '87360', '1558226', '4290', ''),
(56, '2025-08-09', 38, '4300', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '320830', '1801056', '4415', ''),
(57, '2025-08-09', 39, '4300', '', 'Ø¢Ù† Ù„Ø§ÛŒÙ†', '56500', '1857556', '4413', ''),
(58, '2025-08-09', 40, '4300', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '78000', '1935556', '4390', ''),
(59, '2025-08-09', 41, '4023', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '44600', '1331500', '4313', ''),
(60, '2025-08-09', 42, '4023', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '52350', '1383850', '4381', ''),
(61, '2025-08-09', 43, '4023', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '135000', '1518850', '4164', ''),
(62, '2025-08-09', 44, '4023', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '27720', '1546570', '4382', ''),
(63, '2025-08-09', 45, '4023', '', 'Ø¢Ù† Ù„Ø§ÛŒÙ†', '221230', '1767800', '4405', ''),
(64, '2025-08-09', 46, '4023', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '43450', '1849950', '4395', ''),
(65, '2025-08-09', 47, '4023', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '44500', '1855750', '4391', ''),
(66, '2025-08-09', 48, '4023', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '38700', '1894450', '4384', ''),
(67, '2025-08-04', 49, '4023', '', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '34710', '1321610', '4382', ''),
(68, '2025-08-10', 50, '4023', 'Ø§Ù„ÙÙ„Ø§Ø­', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '30390', '1959550', '4389', ''),
(69, '2025-08-10', 51, '4300', 'ÛŒÙˆØ¨ÛŒ Ø§ÛŒÙ„ Ø®Ø§Ù† Ù¹Ø±ÛŒÚˆØ±Ø²', 'Ø¢Ù† Ù„Ø§Ø¦Ù†', '100000', '2035556', '4305', ''),
(70, '2025-08-09', 52, '4023', '', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±', '370000', '2299160', '4300', ''),
(71, '2025-08-09', 53, '4115', '', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±', '360000', '921489', '4300', ''),
(107, '2025-08-09', 54, '4379', 'Ø±Ø¦ÛŒØ³ Ø®Ø§Ù†', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±ÛŒÙˆØ¨ÛŒ Ø§ÛŒÙ„', '350000', '1319351', '4115', ''),
(75, '2025-08-09', 55, '4410', 'ÙˆØ­Ù°ÛŒØ¯Ø®Ø§Ù† Ú©Ø³Ù¹Ù… Ú©Ù„Ø±ÛŒÙ†Ø³', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±ÛŒÙˆØ¨ÛŒ Ø§ÛŒÙ„', '583000', '973000', '4300', ''),
(109, '2025-08-09', 57, '4379', 'Ø±Ø¦ÛŒØ³ Ø®Ø§Ù†', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±ÛŒÙˆØ¨ÛŒ Ø§ÛŒÙ„', '300000', '2269351', '4023', ''),
(108, '2025-08-09', 56, '4379', 'Ø±Ø¦ÛŒØ³ Ø®Ø§Ù†', 'Ù¹Ø±Ø§Ù†Ø³ÙØ±ÛŒÙˆØ¨ÛŒ Ø§ÛŒÙ„', '650000', '1969351', '4023', ''),
(82, '2025-08-11', 58, '4300', '', 'ØºÙØ±Ø§Ù†', '53940', '776496', '4173', ''),
(83, '2025-08-11', 59, '4300', '', 'Ø´Ø±Ø§ÙØª Ú¯ÙˆØ¬Ø±Û', '86130', '862626', '4403', ''),
(85, '2025-08-11', 61, '4300', '', 'Ø±Ø§Ù†Ø§Ø³Ø§Ø¬Ø¯', '44200', '1002826', '4402', ''),
(86, '2025-08-11', 62, '4300', '', 'Ø¨Ú¾Ø§Ø¯Ø±Ø¹Ù„ÛŒ', '87670', '1090496', '4196', ''),
(87, '2025-08-11', 63, '4300', '', 'Ù…Ø§Ø¬Ø¯Ù¾Ú¾Ø§Ù„ÛŒØ§', '75800', '1166296', '4388', ''),
(88, '2025-08-11', 64, '4300', '', 'Ø­Ø§Ø¬ÛŒ Ø³Ù„ÛŒÙ…', '90280', '1256576', '4414', ''),
(90, '2025-08-11', 65, '4300', '', 'ØµØ§Ø¨Ø± Ø´ÙˆØ±Ú©ÙˆÙ¹', '46800', '1303376', '4393', ''),
(91, '2025-08-11', 66, '4023', '', 'Ø­Ù…Ø²Û Ø¬Ú¾Ù…Ø±Û', '197595', '1577145', '4380', ''),
(92, '2025-08-11', 67, '4023', '', 'Ø¹Ù„ÛŒ Ù…Ø§Ù†Ø§ÙˆØ§Ù„Ø§', '61000', '1638145', '4382', ''),
(93, '2025-08-11', 68, '4023', '', 'Ø­Ø§Ø¬ÛŒ Ø´ÙˆÚ©Øª', '42510', '1680655', '4313', ''),
(95, '2025-08-11', 69, '4023', '', 'Ø·Ø§Ø±Ù‚ Ù†Ù†Ú©Ø§Ù†Û', '51600', '1732255', '4384', ''),
(96, '2025-08-11', 70, '4023', '', 'Ø´Ø§Ú©Ø±ØºÙ„Ø§Ù… Ø¢Ø¨Ø§Ø¯', '76040', '1808295', '4315', ''),
(97, '2025-08-11', 71, '4023', '', 'Ù¾Ø§Ú©Ø³ØªØ§Ù† Ù¹Ø±ÛŒÚˆÙ†Ú¯', '54420', '1862715', '4413', ''),
(98, '2025-08-11', 72, '4023', '', 'Ù…Ø­Ø¨ÙˆØ¨ Ø¬Ú¾Ù†Ú¯', '50000', '1912715', '4405', ''),
(99, '2025-08-11', 73, '4023', '', 'Ù…Ø­Ø¨ÙˆØ¨ Ø¬Ú¾Ù†Ú¯', '50000', '1962715', '4405', ''),
(128, '2025-08-11', 74, '4023', 'Ø§Ù„ÙÙ„Ø§Ø­', 'Ù…Ø¯Ø«Ø±', '44800', '44800', '4381', ''),
(110, '2025-07-30', 75, '4023', 'Ø§Ù„ÙÙ„Ø§Ø­', 'Ø¢Ù† Ù„Ø§ÛŒÙ†', '69130', '830864', '4391', ''),
(111, '2025-07-30', 76, '4023', 'Ø§Ù„ÙÙ„Ø§Ø­', 'Ø¢Ù† Ù„Ø§ÛŒÙ†', '40600', '871464', '4394', ''),
(116, '2025-08-12', 78, '4300', '', 'Ø´Ø±Ø§ÙØª Ø¹Ù„ÛŒ', '80900', '-256924', '4403', ''),
(114, '2025-08-11', 77, '4300', 'ÛŒÙˆØ¨ÛŒ Ø§ÛŒÙ„ Ø®Ø§Ù† Ù¹Ø±ÛŒÚˆØ±Ø²', 'Ø¢Ù† Ù„Ø§ÛŒÙ†', '96000', '-232224', '4290', ''),
(117, '2025-08-12', 79, '4300', '', 'Ø¬Ú¾ÙˆÙ„Û’Ù„Ø¹Ù„', '146780', '-110144', '4383', ''),
(118, '2025-08-12', 80, '4300', '', 'Ø±Ø§Ù†Ø§Ø³Ø§Ø¬Ø¯', '49000', '-61144', '4402', ''),
(119, '2025-08-12', 81, '4300', '', 'Ø¬Ø§ÙˆÛŒØ¯Ø®Ø§Ù†', '65730', '4586', '4290', ''),
(120, '2025-08-12', 82, '4300', '', 'ÙˆØµÙˆÙ„ÛŒ', '59400', '63986', '4411', ''),
(121, '2025-08-12', 83, '4023', '', 'Ø´Ø§Ú©Ø±', '61640', '1545385', '4315', ''),
(122, '2025-08-12', 84, '4023', '', 'Ø¨Ú¾Ø§Ø¯Ø±', '34000', '1579385', '4196', ''),
(123, '2025-08-12', 85, '4023', '', 'Ø­Ù…Ø²Û', '126825', '1706210', '4380', ''),
(124, '2025-08-12', 86, '4023', '', 'Ø´ÙˆÚ©Øª', '41670', '1747880', '4313', ''),
(125, '2025-08-12', 87, '4023', '', 'Ø·Ø§Ø±Ù‚ Ù†Ù†Ú©Ø§Ù†Û', '50000', '1797880', '4384', ''),
(126, '2025-08-12', 88, '4023', '', 'Ù…Ø­Ø¨ÙˆØ¨', '85040', '1882920', '4405', ''),
(127, '2025-08-12', 89, '4023', '', 'Ø¹Ù„ÛŒ Ù…Ø§Ù†Ø§ÙˆØ§Ù„Ø§', '61350', '1944270', '4382', '');

-- --------------------------------------------------------

--
-- Table structure for table `ledgers`
--

CREATE TABLE `ledgers` (
  `id` int(11) NOT NULL,
  `inv` int(11) NOT NULL,
  `inv_sale` int(11) NOT NULL,
  `partycode` varchar(255) NOT NULL,
  `typedata` varchar(255) NOT NULL,
  `marfat` varchar(255) NOT NULL,
  `dateledger` date NOT NULL,
  `nar` varchar(255) NOT NULL,
  `marka` varchar(255) NOT NULL,
  `veh_no` varchar(255) NOT NULL,
  `bankname` varchar(255) NOT NULL,
  `jins` varchar(255) NOT NULL,
  `amountnag` int(11) NOT NULL DEFAULT 0,
  `ratesale` int(11) NOT NULL,
  `saleamount` int(11) NOT NULL DEFAULT 0,
  `debitsss` int(11) NOT NULL DEFAULT 0,
  `cradits` int(11) NOT NULL DEFAULT 0,
  `agrai_cus` varchar(255) NOT NULL,
  `oldamo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ledgers`
--

INSERT INTO `ledgers` (`id`, `inv`, `inv_sale`, `partycode`, `typedata`, `marfat`, `dateledger`, `nar`, `marka`, `veh_no`, `bankname`, `jins`, `amountnag`, `ratesale`, `saleamount`, `debitsss`, `cradits`, `agrai_cus`, `oldamo`) VALUES
(393253, 1, 0, '4018 ', 'Agrai', '', '2025-08-14', 'Ø¬Ù…Ø¹ Ø¯Ø³ØªÛŒ', '', '', '', '', 0, 0, 0, 0, -10000, '', '0'),
(393254, 1, 0, '4002', 'Agrai2', '', '2025-08-14', 'Ø¬Ù…Ø¹ Ø¯Ø³ØªÛŒ', '', '', '', '', 0, 0, 0, 10000, 0, '', ''),
(393257, 2, 0, '4013', 'Debits', '', '2025-08-14', 'Ø¨Ù„ Ø¨Ø¬Ù„ÛŒ ', '', '', '', '', 0, 0, 0, 20000, 0, '', ''),
(393258, 2, 0, '4002', 'Debits2', '', '2025-08-14', 'Ø¨Ù„ Ø¨Ø¬Ù„ÛŒ ', '', '', '', '', 0, 0, 0, 0, -20000, '', ''),
(393259, 1, 0, '4017', 'Debits', '', '2025-08-14', 'Ø¨Ù†Ø§Ù… Ø¨Ù„ Ø¯Ø³ØªÛŒ', '', '', '', '', 0, 0, 0, 89900, 0, '', ''),
(393260, 1, 0, '4002', 'Debits2', '', '2025-08-14', 'Ø¨Ù†Ø§Ù… Ø¨Ù„ Ø¯Ø³ØªÛŒ', '', '', '', '', 0, 0, 0, 0, -89900, '', ''),
(393278, 1, 0, '4017', 'salebill', '', '2025-08-19', '', '', 'veh-1200', '', 'Ù¾ÛŒØ§Ø²', 100, 0, 0, 0, -209620, '', ''),
(393279, 1, 0, '4010', 'salebill', '', '2025-08-19', '', '', '', '', '', 100, 0, 0, 0, -19480, '', ''),
(393280, 1, 0, '4003', 'salebill', '', '2025-08-19', '', '', '', '', '', 100, 0, 0, 0, -200, '', ''),
(393281, 1, 0, '4007', 'salebill', '', '2025-08-19', '', '', '', '', '', 100, 0, 0, 0, -2000, '', ''),
(393282, 1, 0, '4001', 'salebill', '', '2025-08-19', '', '', '', '', '', 100, 0, 0, 0, -200, '', ''),
(393283, 1, 0, '4000', 'salebill', '', '2025-08-19', '', '', '', '', '', 100, 0, 0, 0, -12000, '', ''),
(393284, 1, 0, '4005', 'salebill', '', '2025-08-19', '', '', '', '', '', 100, 0, 0, 0, 0, '', ''),
(393285, 1, 0, '4015', 'salebill', '', '2025-08-19', '', '', '', '', '', 100, 0, 0, 0, 0, '', ''),
(393286, 1, 0, '4016', 'salebill', '', '2025-08-19', '', '', '', '', '', 100, 0, 0, 0, 0, '', ''),
(393287, 1, 0, '4012', 'salebill', '', '2025-08-19', '', '', '', '', '', 100, 0, 0, 0, 0, '', ''),
(393288, 1, 0, '', 'salebill', '', '2025-08-19', '', '', '', '', '', 100, 0, 0, 0, 0, '', ''),
(393289, 1, 0, '4009', 'salebill', '', '2025-08-19', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 20, 0, 0, 0, -400, '', ''),
(393290, 1, 0, '4008', 'salebill', '', '2025-08-19', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 20, 0, 0, 0, 0, '', ''),
(393291, 1, 0, '4018', 'sale-cus', '', '2025-08-19', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 20, 2320, 0, 46400, 0, '', ''),
(393292, 1, 0, '4009', 'salebill', '', '2025-08-19', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 10, 0, 0, 0, -200, '', ''),
(393293, 1, 0, '4008', 'salebill', '', '2025-08-19', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 10, 0, 0, 0, 0, '', ''),
(393294, 1, 0, '4002', 'sale-cus', '', '2025-08-19', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 10, 2320, 0, 23200, 0, '', ''),
(393295, 1, 0, '4009', 'salebill', '', '2025-08-19', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 20, 0, 0, 0, -400, '', ''),
(393296, 1, 0, '4008', 'salebill', '', '2025-08-19', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 20, 0, 0, 0, 0, '', ''),
(393297, 1, 0, '4019', 'sale-cus', '', '2025-08-19', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 20, 2370, 0, 47400, 0, '', ''),
(393298, 1, 0, '4009', 'salebill', '', '2025-08-19', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 50, 0, 0, 0, -1000, '', ''),
(393299, 1, 0, '4008', 'salebill', '', '2025-08-19', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 50, 0, 0, 0, 0, '', ''),
(393300, 1, 0, '4018', 'sale-cus', '', '2025-08-19', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 50, 2570, 0, 128500, 0, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `marfat`
--

CREATE TABLE `marfat` (
  `id` int(11) NOT NULL,
  `marfat_id` int(11) NOT NULL,
  `ename` varchar(255) NOT NULL,
  `uname` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `code_product` int(11) NOT NULL,
  `ename` varchar(255) NOT NULL,
  `uname` varchar(255) NOT NULL,
  `labour` int(11) NOT NULL,
  `karyaa` int(11) NOT NULL,
  `com` varchar(255) NOT NULL,
  `mun` varchar(255) NOT NULL,
  `market` varchar(255) NOT NULL,
  `pro_date` datetime(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `code_product`, `ename`, `uname`, `labour`, `karyaa`, `com`, `mun`, `market`, `pro_date`) VALUES
(220, 1, 'piyaz', 'Ù¾ÛŒØ§Ø²', 20, 0, '0', '2', '2', '2025-03-04 06:04:13.792245'),
(222, 3, 'Cherry', 'Ú†ÛŒØ±ÛŒ', 3, 0, '5', '1', '1', '2025-04-15 04:29:55.218384'),
(224, 4, 'Strawberry', 'Ø³Ù¹Ø§Ø¨Ø±ÛŒ', 15, 0, '5', '1', '2', '2025-04-15 04:31:06.905995'),
(225, 2, 'kharboza ', 'Ø®Ø±Ø¨ÙˆØ²Û', 0, 0, '0', '0', '0', '2025-04-18 00:54:25.943170'),
(227, 5, 'Peach', 'Ø¢Ú‘Ùˆ', 6, 0, '8', '1', '2', '2025-04-24 00:47:56.198636'),
(228, 6, 'Ø§Ù†Ú¯ÙˆØ±', 'Ø§Ù†Ú¯ÙˆØ±', 0, 0, '0', '0', '0', '2025-04-30 03:35:01.739639'),
(229, 7, 'Ø§Ù…Ø¨Ù„ÛŒ', 'Ø§Ù…Ø¨Ù„ÛŒ', 2, 0, '5', '1', '0', '2025-05-03 02:30:30.774947'),
(230, 8, 'Ù…Ø±Ú†', 'Ù…Ø±Ú†', 20, 0, '6.25', '1', '2', '2025-05-03 02:31:15.956824'),
(231, 9, 'Ø¢Ù„Ùˆ Ø¨Ø®Ø§Ø±Û', 'Ø¢Ù„Ùˆ Ø¨Ø®Ø§Ø±Û', 0, 0, '0', '0', '0', '2025-05-22 02:28:53.485415'),
(232, 10, 'Ø¨Ù„ÛŒÚ© Ù‚Ù…Ø±', 'Ø¨Ù„ÛŒÚ© Ù‚Ù…Ø±', 0, 0, '0', '0', '0', '2025-07-01 02:12:17.635151'),
(233, 11, 'onion', 'Ù¾ÛŒØ§Ø²', 20, 200, '6', '1', '1', '2025-08-14 05:44:54.481468');

-- --------------------------------------------------------

--
-- Table structure for table `rec_agari`
--

CREATE TABLE `rec_agari` (
  `id` int(11) NOT NULL,
  `year_cr` varchar(251) NOT NULL,
  `date_cr` date NOT NULL,
  `inv_cr` int(11) NOT NULL,
  `cus_cr` varchar(251) NOT NULL,
  `name_cr` varchar(251) NOT NULL,
  `nar_cr` varchar(251) NOT NULL,
  `amo_cr` varchar(251) NOT NULL,
  `pbal_cr` varchar(251) NOT NULL,
  `type_currancy_cr` varchar(251) NOT NULL,
  `namebank_cr` varchar(251) NOT NULL,
  `agrai_cus` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `rec_agari`
--

INSERT INTO `rec_agari` (`id`, `year_cr`, `date_cr`, `inv_cr`, `cus_cr`, `name_cr`, `nar_cr`, `amo_cr`, `pbal_cr`, `type_currancy_cr`, `namebank_cr`, `agrai_cus`) VALUES
(22512, '', '2025-08-14', 1, '4018 ', 'Ù†ÙˆÛŒØ¯ Ù¾Ù„ÛŒØ¯Ø§Ø±', 'Ø¬Ù…Ø¹ Ø¯Ø³ØªÛŒ', '10000', '24250', '4002', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `sale_party`
--

CREATE TABLE `sale_party` (
  `id` int(11) NOT NULL,
  `cus_id` int(11) NOT NULL,
  `cus_name` varchar(255) NOT NULL,
  `cus_uname` varchar(255) NOT NULL,
  `cus_add` varchar(255) NOT NULL,
  `cus_city` varchar(255) NOT NULL,
  `cus_phone` varchar(252) NOT NULL,
  `op_amount` int(11) NOT NULL,
  `curancy_type` varchar(255) NOT NULL,
  `amo` int(11) NOT NULL,
  `cus_date` varchar(255) NOT NULL,
  `selectyearsuser` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `jins` varchar(255) NOT NULL,
  `bank` varchar(255) NOT NULL,
  `nar` varchar(255) NOT NULL,
  `oldamo` varchar(255) NOT NULL,
  `comission` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sale_party`
--

INSERT INTO `sale_party` (`id`, `cus_id`, `cus_name`, `cus_uname`, `cus_add`, `cus_city`, `cus_phone`, `op_amount`, `curancy_type`, `amo`, `cus_date`, `selectyearsuser`, `status`, `jins`, `bank`, `nar`, `oldamo`, `comission`) VALUES
(5, 4000, 'KARAYA KHATA', 'Ú©Ø±Ø§ÛŒÛ Ú©Ú¾Ø§ØªÛ', '---------', '', '-', 0, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(6, 4001, 'MARKET FEES', 'Ù…Ø§Ø±Ú©ÛŒÙ¹ ÙÛŒØ³', '---------', '', '-', 0, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(7, 4002, 'NAQAD', 'Ù†Ù‚Ø¯ÛŒ Ú©Ú¾Ø§ØªÛ', '---------', '', '-', 0, '0', 0, '2025-04-15', 'dead', 'exp', '', '', '', '', ''),
(8, 4003, 'MUNSHNIA KHATA ', 'Ù…Ù†Ø´ÛŒØ§Ù†Û', '---------', '', '-', 0, '0', 0, '2020-10-09', 'dead', 'exp', '', '', '', '', ''),
(9, 4004, 'OTHER KHARCHA', 'Ø¨Ø§Ù‚ÛŒ Ø®Ø±Ú†Û', '----------', '', '-', 0, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(10, 4005, 'Ù…Ø²Ø¯Ø§Ú©Ø±Ø§ÛŒÛ', 'Ù…â€â€â€â€â€â€â€â€â€â€â€Ø²Ø¯Ø§ Ú©Ø±Ø§ÛŒÛ', 'Ù…Ù†ÚˆÛŒ', '', '', 0, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(11, 4006, 'zakat madrasa khata ', 'â€â€â€â€â€â€â€â€â€â€â€Ø²Ú©ÙˆÛƒ Ù…Ø¯Ø±Ø³Û', '-', '', '-', 0, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(12, 4007, 'labour khata ', 'Ù„ÛŒØ¨Ø± Ú©Ú¾Ø§ØªÛ', '-', '', '-', 0, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(13, 4008, 'DIFFRENCE A/C', 'ÚˆÛŒÙØ±Ù†Ø³ Ú©Ú¾Ø§ØªÛ', '-', '', '-', 0, '0', 0, '2020-10-07', 'dead', 'exp', '', '', 'ÙØ±Ù‚ Ø±Ù‚Ù…  Ø¨Ù†Ø§Ù… ', '', ''),
(16, 4011, 'sale purchase ', 'Ø³ÛŒÙ„ Ù¾Ø±Ú†ÛŒâ€â€â€â€â€â€â€â€â€â€â€Ø²', 'Ø¬Ù…Ø¹ Ù…Ø§Ù„ Ø§Ú¯Ø±Ø§Ú¾ÛŒ ÙØ±Ù‚ ', '', '-', 0, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(17, 4012, 'Ú©Ø³Ù¹Ù…', 'Ú©Ø³Ù¹Ù…', '-', '', '-', 0, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(243, 4009, 'lagana khata', 'Ù„Ú¯Ø§Ù†Û Ú©Ú¾Ø§ØªÛ', 'shop', '', '0', 0, '0', 0, '2020-11-15', 'dead', 'exp', '', '', '', '', ''),
(253, 4013, 'exp khata', 'Ø®Ø±Ú†Û Ú©Ú¾Ø§ØªÛ', 'Ú©Ú¾Ø±ÙˆÚ‘ Ù¾Ú©Ø§', '', '0', 0, '0', 0, '2021-01-30', 'new', 'exp', '', '', '', '', ''),
(254, 4014, 'PROFIT & LOSS', 'Ù†ÙØ¹ Ù†Ù‚ØµØ§Ù†', '67 jb sadhar', '', '-', 0, '0', 0, '2021-02-02', 'new', 'exp', '', '', '', '', ''),
(256, 4010, 'comission khata ', 'Ú©Ù…ÛŒØ´Ù† Ú©Ú¾Ø§ØªÛ', 'faisalabad', '', '0', 0, '0', 0, '0', 'new', 'exp', '', '', 'Ø¬Ù…Ø¹ Ø±Ù‚Ù… Ø®Ø±Ø¨ÙˆØ²Û Ú¯Ø±Ù…Ø§ Ú©Ù…ÛŒØ´Ù† ', '', ''),
(2053, 4015, 'maza karya', 'Ù…Ø²Ø¯Ø§ Ú©Ø±Ø§ÛŒÛ', '', '', '', 0, '0', 0, '2025-04-15', 'new', 'exp', '', '', '', '0', ''),
(2054, 4016, 'Ù†Ù‚Ø¯Ø¨Ù„ Ø§Ø¯Ø§Ø¦ÛŒÚ¯ÛŒ ', 'Ù†Ù‚Ø¯Ø¨Ù„ Ø§Ø¯Ø§Ø¦ÛŒÚ¯ÛŒ', 'Ù…Ù†ÚˆÛŒ', '', '', 0, '0', 0, '2025-04-15', 'new', 'exp', '', '', '', '0', ''),
(2457, 4017, 'shahzad sahib ', 'Ø´ÛØ²Ø§Ø¯ ØµØ§Ø­Ø¨', '', '', '', 0, '0', 0, '2025-08-13', 'Ø§Ù†Ú¯ÙˆØ±', 'PURCHASE', '', '', '', '0', ''),
(2458, 4018, 'naeem pd', 'Ù†ÙˆÛŒØ¯ Ù¾Ù„ÛŒØ¯Ø§Ø±', '67 jb sadhar', '', '', 0, '0', 0, '2025-08-13', 'Ø§Ù†Ú¯ÙˆØ±', 'SALE', '', '', '', '0', ''),
(2459, 4019, 'Aslam sahib ', 'Ø§Ø³Ù„Ù… ØµØ§Ø­Ø¨', 'faisalabad', '', '', 0, '0', 0, '2025-08-13', 'Ø§Ù†Ú¯ÙˆØ±', 'SALE', '', '', '', '0', '');

-- --------------------------------------------------------

--
-- Table structure for table `stockin`
--

CREATE TABLE `stockin` (
  `stock_id` int(11) NOT NULL,
  `code_inv` int(11) NOT NULL,
  `stockdate` date NOT NULL,
  `party_code` varchar(255) NOT NULL,
  `pname` varchar(255) NOT NULL,
  `mname` varchar(255) NOT NULL,
  `ujins` varchar(255) NOT NULL,
  `vehical` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `nag_party` int(11) NOT NULL,
  `marka` varchar(255) NOT NULL,
  `vnocontaner` varchar(255) NOT NULL,
  `saleamountexp` varchar(255) NOT NULL,
  `pending` varchar(255) NOT NULL,
  `status_bill` varchar(255) NOT NULL,
  `b_print` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `stockin`
--

INSERT INTO `stockin` (`stock_id`, `code_inv`, `stockdate`, `party_code`, `pname`, `mname`, `ujins`, `vehical`, `nag_party`, `marka`, `vnocontaner`, `saleamountexp`, `pending`, `status_bill`, `b_print`) VALUES
(12330, 1, '2025-08-19', '4017', '', '', 'Ù¾ÛŒØ§Ø²', 'veh-1200', 100, '', '', '-209620', '', '1', 0);

-- --------------------------------------------------------

--
-- Table structure for table `stockin_details`
--

CREATE TABLE `stockin_details` (
  `id` int(11) NOT NULL,
  `stockoutinv` int(11) NOT NULL,
  `marka` varchar(255) NOT NULL,
  `purchi` varchar(255) NOT NULL,
  `chalan` varchar(255) NOT NULL,
  `nag` int(11) NOT NULL,
  `sale_nag` int(11) NOT NULL,
  `room` varchar(255) NOT NULL,
  `rack` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stockout_details`
--

CREATE TABLE `stockout_details` (
  `id` int(11) NOT NULL,
  `inv` int(11) NOT NULL,
  `date_chl` varchar(255) NOT NULL,
  `sale_nug` varchar(255) NOT NULL,
  `rateee` int(255) NOT NULL,
  `ujins` varchar(255) NOT NULL,
  `chalinv` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_out`
--

CREATE TABLE `stock_out` (
  `id` int(11) NOT NULL,
  `inv` int(11) NOT NULL,
  `purch_inv` varchar(251) NOT NULL,
  `s_outdate` date NOT NULL,
  `pname` varchar(255) NOT NULL,
  `ujins` varchar(255) NOT NULL,
  `marka` varchar(255) NOT NULL,
  `party_nag` int(11) NOT NULL,
  `sale_nug` int(11) NOT NULL,
  `rateee` int(11) NOT NULL,
  `cw` varchar(255) NOT NULL DEFAULT '0',
  `laagana` varchar(255) NOT NULL,
  `diff_kata` varchar(251) NOT NULL,
  `bag` varchar(255) NOT NULL,
  `saleamount` int(11) NOT NULL,
  `wasoli_by_challan` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `stock_out`
--

INSERT INTO `stock_out` (`id`, `inv`, `purch_inv`, `s_outdate`, `pname`, `ujins`, `marka`, `party_nag`, `sale_nug`, `rateee`, `cw`, `laagana`, `diff_kata`, `bag`, `saleamount`, `wasoli_by_challan`, `status`) VALUES
(63002, 0, '1', '2025-08-19', '4018', 'Ù¾ÛŒØ§Ø²', '', 0, 20, 2300, '0', '20', '0', '', 46400, '', ''),
(63003, 0, '1', '2025-08-19', '4002', 'Ù¾ÛŒØ§Ø²', '', 0, 10, 2300, '0', '20', '', '', 23200, '', ''),
(63004, 0, '1', '2025-08-19', '4019', 'Ù¾ÛŒØ§Ø²', '', 0, 20, 2350, '0', '20', '', '', 47400, '', ''),
(63005, 0, '1', '2025-08-19', '4018', 'Ù¾ÛŒØ§Ø²', '', 0, 50, 2550, '0', '20', '', '', 128500, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `user_info`
--

CREATE TABLE `user_info` (
  `id` int(11) NOT NULL,
  `username` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `auto_select` int(11) NOT NULL DEFAULT 0,
  `ename` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_info`
--

INSERT INTO `user_info` (`id`, `username`, `auto_select`, `ename`) VALUES
(1, 'Ú¯Ø§ÛÚ©', 0, 'SALE'),
(2, 'Ø®Ø±Ú†Û Ú©Ú¾Ø§ØªÛ ', 0, 'exp'),
(4, 'Ø³Ù¹ÙˆØ± Ú©Ú¾Ø§ØªÛ', 0, 'Store Khata'),
(5, 'Ø¨ÛŒÙ†Ú© Ú©Ú¾Ø§ØªÛ', 0, 'BANK'),
(7, 'Ù…Ù†Ø´ÛŒ Ú©Ú¾Ø§ØªÛ', 0, 'munshi khata '),
(8, 'Ø±Ø§Ø³', 0, 'Ø±Ø§Ø³'),
(9, 'Ø¨ÛŒÙˆÙ¾Ø§Ø±ÛŒ Ú©Ú¾Ø§ØªÛ', 0, 'PURCHASE'),
(14, 'Ø¯Ø³ØªÛŒ Ú©Ú¾Ø§ØªÛ', 0, 'dasti khata ');

-- --------------------------------------------------------

--
-- Table structure for table `user_penal`
--

CREATE TABLE `user_penal` (
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `status` varchar(11) NOT NULL DEFAULT 'user',
  `phoneno` varchar(255) NOT NULL,
  `marka` varchar(255) NOT NULL,
  `otp` int(11) NOT NULL,
  `otpdate` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_penal`
--

INSERT INTO `user_penal` (`user_id`, `name`, `username`, `pass`, `status`, `phoneno`, `marka`, `otp`, `otpdate`) VALUES
(1, 'usoftland', 'csa-128', '2525', 'owner', '+0987654321', 'csa', 0, '2025-08-17 08:03:45'),
(2, 'user', 'usoft', '4617', 'user', '09909099', 'csa', 0, '2025-08-17 08:03:45'),
(3, 'user', 'admin', '001', 'user', '0000000000', 'csa', 0, '2025-08-17 08:03:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banks_details`
--
ALTER TABLE `banks_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cradits`
--
ALTER TABLE `cradits`
  ADD PRIMARY KEY (`cradit_id`);

--
-- Indexes for table `cus_tab`
--
ALTER TABLE `cus_tab`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `debits`
--
ALTER TABLE `debits`
  ADD PRIMARY KEY (`debit_id`);

--
-- Indexes for table `exp`
--
ALTER TABLE `exp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jv`
--
ALTER TABLE `jv`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ledgers`
--
ALTER TABLE `ledgers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `marfat`
--
ALTER TABLE `marfat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rec_agari`
--
ALTER TABLE `rec_agari`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_party`
--
ALTER TABLE `sale_party`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stockin`
--
ALTER TABLE `stockin`
  ADD PRIMARY KEY (`stock_id`);

--
-- Indexes for table `stockin_details`
--
ALTER TABLE `stockin_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stockout_details`
--
ALTER TABLE `stockout_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_out`
--
ALTER TABLE `stock_out`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_info`
--
ALTER TABLE `user_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_penal`
--
ALTER TABLE `user_penal`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banks_details`
--
ALTER TABLE `banks_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cradits`
--
ALTER TABLE `cradits`
  MODIFY `cradit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3617;

--
-- AUTO_INCREMENT for table `cus_tab`
--
ALTER TABLE `cus_tab`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `debits`
--
ALTER TABLE `debits`
  MODIFY `debit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15201;

--
-- AUTO_INCREMENT for table `exp`
--
ALTER TABLE `exp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12497;

--
-- AUTO_INCREMENT for table `jv`
--
ALTER TABLE `jv`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- AUTO_INCREMENT for table `ledgers`
--
ALTER TABLE `ledgers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=393301;

--
-- AUTO_INCREMENT for table `marfat`
--
ALTER TABLE `marfat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=563;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=234;

--
-- AUTO_INCREMENT for table `rec_agari`
--
ALTER TABLE `rec_agari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22513;

--
-- AUTO_INCREMENT for table `sale_party`
--
ALTER TABLE `sale_party`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2460;

--
-- AUTO_INCREMENT for table `stockin`
--
ALTER TABLE `stockin`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12331;

--
-- AUTO_INCREMENT for table `stockin_details`
--
ALTER TABLE `stockin_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `stockout_details`
--
ALTER TABLE `stockout_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6179;

--
-- AUTO_INCREMENT for table `stock_out`
--
ALTER TABLE `stock_out`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63006;

--
-- AUTO_INCREMENT for table `user_info`
--
ALTER TABLE `user_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user_penal`
--
ALTER TABLE `user_penal`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
