-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 06, 2025 at 05:11 AM
-- Server version: 5.7.24
-- PHP Version: 7.2.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `proyek`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `harga` decimal(10,2) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_produk` int(3) NOT NULL,
  `nama_produk` varchar(50) NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `harga` int(6) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `stok` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_produk`, `nama_produk`, `gambar`, `harga`, `kategori`, `stok`) VALUES
(1, 'Roti Bakar keju\r\n', 'roti keju.jpg', 10000, 'makanan', 10),
(2, 'Mix isi : kentang, sosis, nugget', 'sosis.jpg', 10000, 'makanan', 20),
(3, 'Spaghetti Bolognese', 'pagetti.jpg', 10000, 'makanan', 20),
(4, 'Wonton Kuah', 'wonton kuah.jpg', 10000, 'makanan', 25),
(5, 'Spaghetti Chili Oil', 'pageti cili.jpg', 10000, 'makanan', 20),
(6, 'Wonton Chili Oil', 'wonton kering.jpg', 10000, 'makanan', 15),
(7, 'Kentang Goreng', 'kentangs.jpg', 10000, 'makanan', 20),
(8, 'Burger', 'burgerr.jpg', 14000, 'makanan', 15),
(9, 'Mojitos red velvet', 'merah.jpg', 10000, 'minuman', 50),
(10, 'mojitos sirsak', 'llemon.jpg', 10000, 'minuman', 25),
(11, 'Mojitos Leci', 'llemon.jpg', 10000, 'minuman', 25),
(12, 'Vanilla Milk Shake', 'drink.jpg', 10000, 'minuman', 25),
(13, 'Vanilla Late Milk Shake', 'drink1.jpg', 10000, 'minuman', 25),
(14, 'Taro Milk Shake', 'drink2.jpg', 10000, 'minuman', 25),
(15, 'Red Velvet Milk Shake', 'redvelvet.jpg', 10000, 'minuman', 25),
(16, 'Tiramisu Milk Shake', 'tiramisu.jpg', 10000, 'minuman', 25),
(17, 'Thai Tea Milk Shake', 'thaithi.jpg', 10000, 'minuman', 25),
(18, 'Coklat Milk Shake', 'coklat.jpg', 10000, 'minuman', 25);

-- --------------------------------------------------------

--
-- Table structure for table `menu_dipesan`
--

CREATE TABLE `menu_dipesan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `harga` decimal(10,2) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `menu_dipesan`
--

INSERT INTO `menu_dipesan` (`id`, `nama`, `deskripsi`, `harga`, `gambar`) VALUES
(3, 'burger', 'stok  daging tinggal 10', '140000.00', '68183e6ab67da.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `nama_pelanggan` varchar(50) DEFAULT NULL,
  `alamat_pengiriman` text,
  `jumlah` int(11) DEFAULT NULL,
  `total_harga` decimal(10,2) DEFAULT NULL,
  `metode_pembayaran` varchar(30) DEFAULT NULL,
  `tanggal_order` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `whatsapp` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `id_produk`, `nama_pelanggan`, `alamat_pengiriman`, `jumlah`, `total_harga`, `metode_pembayaran`, `tanggal_order`, `whatsapp`) VALUES
(1, NULL, 'bunga', 'jlbjufvhv ,bbb ', 1, '10000.00', 'COD', '2025-05-03 05:48:56', '082317256047'),
(2, NULL, 'bunga', 'wafsxhfbzcvzd', 1, '10000.00', 'COD', '2025-05-03 05:52:20', '082317256047'),
(3, NULL, 'bunga', 'hgv,vgbvkkugih', 1, '10000.00', 'COD', '2025-05-03 05:56:40', '082317256047'),
(4, NULL, 'bunga', 'jl jendral', 2, '20000.00', 'Transfer', '2025-05-03 05:57:55', '082317256047'),
(5, NULL, 'nadin', 'jl jendral', 3, '30000.00', 'Transfer', '2025-05-03 08:35:47', '082317256047'),
(6, NULL, 'nadin', 'fdhxthdxhjd', 1, '10000.00', 'COD', '2025-05-03 08:39:57', '082317256047'),
(7, NULL, 'bunga', 'kjwBDB;bfj', 2, '28000.00', 'COD', '2025-05-03 08:49:19', '082317256047'),
(8, NULL, 'bunga', 'lempuyang', 2, '20000.00', 'COD', '2025-05-03 08:55:04', '082317256047'),
(9, NULL, 'nara', 'jl.ntut', 7, '74000.00', 'COD', '2025-05-03 13:39:44', '082317256047'),
(10, NULL, 'nara', 'jl ntut', 1, '10000.00', 'COD', '2025-05-03 13:43:23', '082317256047'),
(11, NULL, 'ainay', 'jl perjuangan', 1, '10000.00', 'COD', '2025-05-04 08:18:14', '082317256047'),
(12, NULL, 'alda aunillah', 'jl singaraja', 2, '20000.00', 'COD', '2025-05-05 03:06:32', '081394103763'),
(13, NULL, 'alda aunillah', 'jl braga', 1, '10000.00', 'COD', '2025-05-05 08:20:38', '081394103763'),
(14, NULL, 'alda aunillah', 'jl. kh jawahir blok tleo', 1, '10000.00', 'COD', '2025-05-06 04:30:14', '081394103763');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `harga` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `harga`) VALUES
(2, 1, 2, 1, '10000.00'),
(3, 2, 3, 1, '10000.00'),
(4, 3, 2, 1, '10000.00'),
(5, 4, 3, 1, '10000.00'),
(6, 4, 1, 1, '10000.00'),
(7, 5, 1, 1, '10000.00'),
(8, 5, 2, 1, '10000.00'),
(9, 5, 5, 1, '10000.00'),
(10, 6, 3, 1, '10000.00'),
(11, 7, 8, 2, '14000.00'),
(12, 8, 3, 1, '10000.00'),
(13, 8, 4, 1, '10000.00'),
(14, 9, 3, 1, '10000.00'),
(15, 9, 6, 1, '10000.00'),
(16, 9, 2, 1, '10000.00'),
(17, 9, 8, 1, '14000.00'),
(18, 9, 1, 1, '10000.00'),
(19, 9, 13, 1, '10000.00'),
(20, 9, 17, 1, '10000.00'),
(21, 10, 1, 1, '10000.00'),
(22, 11, 3, 1, '10000.00'),
(23, 12, 1, 2, '10000.00'),
(24, 13, 3, 1, '10000.00'),
(25, 14, 10, 1, '10000.00');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `email`, `password`, `created_at`) VALUES
(4, 'bungaarini72@gmail.com', 'bungacantik', '2025-05-02 08:44:34');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`email`, `password`) VALUES
('contoh@gmail.com', '12345678');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_produk`),
  ADD UNIQUE KEY `id_produk` (`id_produk`);

--
-- Indexes for table `menu_dipesan`
--
ALTER TABLE `menu_dipesan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_produk` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `menu_dipesan`
--
ALTER TABLE `menu_dipesan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `menu` (`id_produk`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
