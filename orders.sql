-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 02, 2026 at 05:38 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `supershop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `slip_img` varchar(255) NOT NULL,
  `payment_date` date NOT NULL,
  `status` varchar(50) DEFAULT 'ກຳລັງສົ່ງ',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `product_name`, `price`, `customer_name`, `phone`, `address`, `slip_img`, `payment_date`, `status`, `created_at`) VALUES
(1, 'iPhone 15 Pro Max', 25000000.00, 'Phu Thong me', '45747467467', 'gaegaegwrghrswhrh', 'Screenshot 2026-02-08 113435.png', '0000-00-00', 'ສົ່ງສຳເລັດແລ້ວ', '2026-04-02 14:56:18'),
(2, 'Samsung S24 Ultra', 22500000.00, 'Phu Thong me', '5635656', 'ryrhyfhdh', '1775142124_Screenshot 2026-02-08 121213.png', '2026-04-02', 'ສົ່ສຳເລັດແລ້ວ', '2026-04-02 15:02:04'),
(3, 'Samsung S24 Ultra', 22500000.00, 'Phu Thong me', '57575', 'ggasfgh', '1775142200_Screenshot 2026-01-17 113300.png', '2026-04-02', 'ສົ່ງສຳເລັດແລ້ວ', '2026-04-02 15:03:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
