-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 12, 2023 at 12:07 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `username` varchar(20) NOT NULL,
  `hname` varchar(20) NOT NULL,
  `city` varchar(10) NOT NULL,
  `date` date NOT NULL,
  `members` int(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`username`, `hname`, `city`, `date`, `members`) VALUES
('', 'ST REGIS RESIDENCY', 'Mumbai', '2023-06-15', 2),
('vishwamtgowda@gmail.', 'GRAND MERCURE', 'Mysuru', '2023-06-14', 2);

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `name` varchar(20) NOT NULL,
  `c_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`name`, `c_id`) VALUES
('Delhi', 11),
('Bengaluru', 12),
('Chennai', 13),
('Mumbai', 14),
('kerala', 15),
('Mysuru', 16);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `username` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(10) NOT NULL,
  `city` varchar(20) NOT NULL,
  `zip` int(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`username`, `email`, `password`, `city`, `zip`) VALUES
('Bharath', 'bharathkotyan2005@gmail.com', '1234', 'Dharmasthala', 22331),
('vishu', 'vishwamtgowda@gmail.com', '0000', 'Ujire', 577122);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `username` varchar(20) NOT NULL,
  `name` varchar(20) NOT NULL,
  `mobile` int(10) NOT NULL,
  `message` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `forget`
--

CREATE TABLE `forget` (
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `forget`
--

INSERT INTO `forget` (`email`) VALUES
('good@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `name` varchar(20) NOT NULL,
  `h_id` int(10) NOT NULL,
  `c_id` int(10) NOT NULL,
  `place` varchar(50) NOT NULL,
  `price` int(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotels`
--

INSERT INTO `hotels` (`name`, `h_id`, `c_id`, `place`, `price`) VALUES
('THE SAMARTH HOTEL', 101, 11, 'siri nagar, Delhi.', 10000),
('HOTEL HILTON', 102, 11, 'Tughlakabad Nagar, New Delhi.', 10000),
(' HOTEL KRUPA', 103, 11, 'Shahjehabanad, Delhi.', 10000),
('THE PARK RESTAURANT', 104, 11, 'Taj Nagar, Delhi.', 10000),
('CTC GARDENIA RESIDEN', 106, 12, 'Sudhama Nagar, Bangalore.', 10000),
('THE OCEAN PEARL', 107, 12, 'Gandhi Nagar, Bangalore.', 10000),
('SUPRAMA RESIDENCY', 108, 12, 'Kamalesha Nagar, Bangalore.', 10000),
('J.P. RESTAURANT', 109, 12, 'Taj Pura, Bangalore.', 10000),
('SOUTH PALACE CHOP HO', 111, 13, 'Anna Nagar,Chennai.', 10000),
('STEIGENBERGER PARKHO', 112, 13, 'Alandur, Chennai.', 10000),
('TAJ CONNEMARA', 113, 13, 'Central Chennai, Chennai.', 10000),
('PEBBLES', 114, 13, 'T-Nagar, Chennai.', 10000),
('ST REGIS RESIDENCY', 117, 14, 'Hotel in South Mumbai, Mumbai.', 10000),
('TRIDENT BANDRA KURLA', 118, 14, 'Bandra, Mumbai.', 10000),
('ABODE PEARL', 119, 14, 'Colaba, Mumbai.', 10000),
('HOTEL LE MARIANNE', 120, 14, 'Worli, Mumbai.', 10000),
('NIRAAMAYA RETREATS', 121, 15, 'Kochi, Kerala.', 10000),
('WAYANAD RESORT', 122, 15, 'Kumarakom, Kerala.', 10000),
('RAMADA RESORT', 123, 15, 'Kumbalam, Ernakulam, Kerala.', 10000),
('PALMGROVE LAKE RESOR', 124, 15, 'Punnamada, Alappuzha, Kerala.', 10000),
('THE FERN RESIDENCY', 125, 16, 'Bhopal Plot Nagara, Mysuru.', 10000),
('COUNTRY INN & SUITES', 126, 16, 'Belvata, Mysuru.', 10000),
('FORTUNE RESIDENCY', 127, 16, 'Bogadi, Mysore.', 10000),
('GRAND MERCURE', 128, 16, 'Bylakuppe, Mysuru.', 10000);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`h_id`),
  ADD KEY `c_id` (`c_id`) USING BTREE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
