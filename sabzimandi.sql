-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 15, 2025 at 10:15 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sabzimandi`
--

-- --------------------------------------------------------

--
-- Table structure for table `banks_details`
--

CREATE TABLE `banks_details` (
  `id` int(11) NOT NULL,
  `bank_id` varchar(255) NOT NULL,
  `bank_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `exp`
--

INSERT INTO `exp` (`id`, `exp_date`, `cams`, `cams1`, `mzdori`, `mzdori1`, `kraya`, `karya1`, `lcal`, `mazda`, `market`, `market1`, `munshi`, `munshi1`, `purid`, `tnag`, `storename`, `storeamount`, `bardana`, `bardana1`, `name_cusnaqadagi`, `naqadamo`, `kharcha`) VALUES
(13076, '2025-07-15', '8', '20000', '20', '2000', '', '0', '', '0', '2', '200', '2', '200', 1, 0, '', '', '', '', '', '', '');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ledgers`
--

INSERT INTO `ledgers` (`id`, `inv`, `inv_sale`, `partycode`, `typedata`, `marfat`, `dateledger`, `nar`, `marka`, `veh_no`, `bankname`, `jins`, `amountnag`, `ratesale`, `saleamount`, `debitsss`, `cradits`, `agrai_cus`, `oldamo`) VALUES
(385945, 1, 0, '4020', 'salebill', '', '2025-07-15', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 100, 0, 0, 0, -227600, '', ''),
(385946, 1, 0, '4010', 'salebill', '', '2025-07-15', '', '', '', '', '', 100, 0, 0, 0, -15000, '', ''),
(385947, 1, 0, '4003', 'salebill', '', '2025-07-15', '', '', '', '', '', 100, 0, 0, 0, -200, '', ''),
(385948, 1, 0, '4007', 'salebill', '', '2025-07-15', '', '', '', '', '', 100, 0, 0, 0, -2000, '', ''),
(385949, 1, 0, '4001', 'salebill', '', '2025-07-15', '', '', '', '', '', 100, 0, 0, 0, -200, '', ''),
(385950, 1, 0, '4000', 'salebill', '', '2025-07-15', '', '', '', '', '', 100, 0, 0, 0, 0, '', ''),
(385951, 1, 0, '4005', 'salebill', '', '2025-07-15', '', '', '', '', '', 100, 0, 0, 0, 0, '', ''),
(385952, 1, 0, '4015', 'salebill', '', '2025-07-15', '', '', '', '', '', 100, 0, 0, 0, 0, '', ''),
(385953, 1, 0, '4016', 'salebill', '', '2025-07-15', '', '', '', '', '', 100, 0, 0, 0, 0, '', ''),
(385954, 1, 0, '4012', 'salebill', '', '2025-07-15', '', '', '', '', '', 100, 0, 0, 0, 0, '', ''),
(385955, 1, 0, '', 'salebill', '', '2025-07-15', '', '', '', '', '', 100, 0, 0, 0, 0, '', ''),
(385956, 1, 0, '4020', 'salebill', '', '2025-07-15', '', '', '', '', '', 100, 0, 0, 0, -5000, '', ''),
(385957, 1, 0, '4009', 'salebill', '', '2025-07-15', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 100, 0, 0, 0, -2000, '', ''),
(385958, 1, 0, '4008', 'salebill', '', '2025-07-15', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 100, 0, 0, 0, 0, '', ''),
(385959, 1, 0, '4017', 'sale-cus', '', '2025-07-15', '', '', '', '', 'Ù¾ÛŒØ§Ø²', 100, 2520, 0, 252000, 0, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `marfat`
--

CREATE TABLE `marfat` (
  `id` int(11) NOT NULL,
  `marfat_id` int(11) NOT NULL,
  `ename` varchar(255) NOT NULL,
  `uname` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `code_product`, `ename`, `uname`, `labour`, `karyaa`, `com`, `mun`, `market`, `pro_date`) VALUES
(220, 1, 'piyaz', 'Ù¾ÛŒØ§Ø²', 20, 0, '0', '2', '2', '2025-03-04 06:04:13.792245'),
(221, 2, 'tamater', 'Ù¹Ù…Ø§Ù¹Ø±', 0, 0, '0', '0', '0', '2025-04-29 08:29:51.365870');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `sale_party`
--

CREATE TABLE `sale_party` (
  `id` int(11) NOT NULL,
  `img_name` varchar(255) NOT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sale_party`
--

INSERT INTO `sale_party` (`id`, `img_name`, `cus_id`, `cus_name`, `cus_uname`, `cus_add`, `cus_city`, `cus_phone`, `op_amount`, `curancy_type`, `amo`, `cus_date`, `selectyearsuser`, `status`, `jins`, `bank`, `nar`, `oldamo`, `comission`) VALUES
(5, '', 4000, 'KARAYA KHATA', 'Ú©Ø±Ø§ÛŒÛ Ú©Ú¾Ø§ØªÛ', '---------', 'FSD', '-', 57311, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(6, '', 4001, 'MARKET FEES', 'Ù…Ø§Ø±Ú©ÛŒÙ¹ ÙÛŒØ³', '---------', '', '-', 3315, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(7, '', 4002, 'NAQAD', 'Ù†Ù‚Ø¯ÛŒ Ú©Ú¾Ø§ØªÛ', '---------', '', '-', 9253235, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(8, '', 4003, 'MUNSHNIA KHATA ', 'Ù…Ù†Ø´ÛŒØ§Ù†Û Ú©Ú¾Ø§Øª', '0', '', '0', 0, '45902', 0, '2020-10-09', 'dead', 'exp', '', '', '', '', ''),
(9, '', 4004, 'OTHER KHARCHA', 'Ø¨Ø§Ù‚ÛŒ Ø®Ø±Ú†Û', '----------', '', '-', 0, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(10, '', 4005, 'MAZDA KARAYA', 'Ø¨Ù„ Ø®Ø±Ú†Û ', '', '', '-', 0, '0', 0, '2020-10-07', 'new', 'exp', '', '', '', '', ''),
(11, '', 4006, 'zakat madrasa khata ', 'â€â€â€â€â€â€â€â€â€â€â€Ø²Ú©ÙˆÛƒ Ù…Ø¯Ø±Ø³Û', '-', '', '-', 893234, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(12, '', 4007, 'labour khata ', 'Ù…Ø²Ø¯ÙˆØ±ÛŒ Ú©Ú¾Ø§ØªÛ', '-', '', '-', 25782, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(13, '', 4008, 'nafa naqsan', 'Ù†ÙØ¹ Ù†Ù‚ØµØ§Ù†', '-', '', '-', 0, '261203', 0, '2020-10-07', 'dead', 'exp', '', '', 'ÙØ±Ù‚ Ø±Ù‚Ù…  Ø¨Ù†Ø§Ù… ', '', ''),
(16, '', 4011, 'sale purchase ', 'Ø³ÛŒÙ„ Ù¾Ø±Ú†ÛŒâ€â€â€â€â€â€â€â€â€â€â€Ø²', '', '', '-', 0, '0', 0, '2020-10-07', 'dead', 'exp', '', '', '', '', ''),
(243, '', 4009, 'lagana khata', 'Ù„Ú¯Ø§Ù†Û Ú©Ú¾Ø§ØªÛ', 'shop', '', '0', 220360, '', 0, '2020-11-15', 'dead', 'exp', '', '', '', '', ''),
(253, '', 4013, 'dukhan karicha', 'Ø¯ÙˆÚ©Ø§Ù† Ø®Ø±Ú†Û', '67 jb sadhar', '', '0', 0, '214975', 0, '2021-01-30', 'new', 'exp', '', '', '', '', ''),
(254, '', 4014, 'PROFIT & LOSS', 'Ù†ÙØ¹ Ù†Ù‚ØµØ§Ù†', '67 jb sadhar', '', '-', 0, '0', 0, '2021-02-02', 'new', 'exp', '', '', '', '', ''),
(256, '', 4010, 'comission khata ', 'Ú©Ù…ÛŒØ´Ù† Ú©Ú¾Ø§ØªÛ', 'faisalabad', '', '0305-0000000', 41298540, '0', 0, '0', 'new', 'exp', '', '', '', '', ''),
(2304, '', 4015, 'mazda karya ', 'Ù…Ø²Ø¯Ø§ Ú©Ø±Ø§ÛŒÛ', 'A-mandi', '', '', 0, '0', 0, '2024-12-07', 'new', 'exp', '', '', '', '0', ''),
(2305, '', 4016, 'naqd bil adayagi', 'Ù†Ù‚Ø¯ Ø¨Ù„ Ø§Ø¯Ø§ÛÛŒÚ¯ÛŒ', '', '', '', 0, '0', 0, '2024-12-07', 'new', 'exp', '', '', '', '0', ''),
(3997, '', 4017, 'muhammad usman', '???? ?????', 'faisalabad sadhar', '', '', 0, '0', 0, '2025-07-15', 'new', 'SALE', '', '', '', '0', ''),
(3998, '488797004_4189042384751889_3686047395428674315_n.jpg', 4018, 'check', '???? ?????', '', '', '', 0, '0', 0, '2025-07-15', 'new', 'SALE', '', '', '', '0', ''),
(3999, '', 4019, 'cas', '???? ?????', '', '', '', 0, '0', 0, '2025-07-15', 'new', 'SALE', '', '', '', '0', ''),
(4000, '', 4020, 'c', '??', '', '', '', 0, '0', 0, '2025-07-15', 'new', 'PURCHASE', '', '', '', '0', '');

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
  `vehical` varchar(255) CHARACTER SET utf8 NOT NULL,
  `nag_party` int(11) NOT NULL,
  `marka` varchar(255) NOT NULL,
  `vnocontaner` varchar(255) NOT NULL,
  `saleamountexp` varchar(255) NOT NULL,
  `pending` varchar(255) NOT NULL,
  `status_bill` varchar(255) NOT NULL,
  `b_print` int(11) NOT NULL DEFAULT 0,
  `patner` varchar(255) NOT NULL,
  `bcam` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stockin`
--

INSERT INTO `stockin` (`stock_id`, `code_inv`, `stockdate`, `party_code`, `pname`, `mname`, `ujins`, `vehical`, `nag_party`, `marka`, `vnocontaner`, `saleamountexp`, `pending`, `status_bill`, `b_print`, `patner`, `bcam`) VALUES
(12910, 1, '2025-07-15', '4020', '', '', 'Ù¾ÛŒØ§Ø²', '', 100, '', '', '-227600', '', '1', 0, '4020', '2');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
  `laagana` varchar(255) NOT NULL,
  `diff_kata` varchar(251) NOT NULL,
  `bag` varchar(255) NOT NULL,
  `saleamount` int(11) NOT NULL,
  `wasoli_by_challan` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stock_out`
--

INSERT INTO `stock_out` (`id`, `inv`, `purch_inv`, `s_outdate`, `pname`, `ujins`, `marka`, `party_nag`, `sale_nug`, `rateee`, `laagana`, `diff_kata`, `bag`, `saleamount`, `wasoli_by_challan`, `status`) VALUES
(58905, 0, '1', '2025-07-15', '4017', 'Ù¾ÛŒØ§Ø²', '', 0, 100, 2500, '20', '0', '', 252000, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `user_info`
--

CREATE TABLE `user_info` (
  `id` int(11) NOT NULL,
  `username` varchar(255) CHARACTER SET latin1 NOT NULL,
  `auto_select` int(11) NOT NULL DEFAULT 0,
  `ename` varchar(255) CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
  `marka` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_penal`
--

INSERT INTO `user_penal` (`user_id`, `name`, `username`, `pass`, `status`, `phoneno`, `marka`) VALUES
(1, 'usoftland', 'usoft', '2525', 'owner', '+0987654321', 'alrehmant'),
(2, 'user', 'usoft', '4617', 'user', '09909099', 'alrehmant'),
(3, 'user', 'admin', '001', 'user', '0000000000', 'alrehmant');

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
  MODIFY `cradit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3307;

--
-- AUTO_INCREMENT for table `cus_tab`
--
ALTER TABLE `cus_tab`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `debits`
--
ALTER TABLE `debits`
  MODIFY `debit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14947;

--
-- AUTO_INCREMENT for table `exp`
--
ALTER TABLE `exp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13077;

--
-- AUTO_INCREMENT for table `ledgers`
--
ALTER TABLE `ledgers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=385960;

--
-- AUTO_INCREMENT for table `marfat`
--
ALTER TABLE `marfat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=566;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=222;

--
-- AUTO_INCREMENT for table `rec_agari`
--
ALTER TABLE `rec_agari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22494;

--
-- AUTO_INCREMENT for table `sale_party`
--
ALTER TABLE `sale_party`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4001;

--
-- AUTO_INCREMENT for table `stockin`
--
ALTER TABLE `stockin`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12911;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58906;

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
