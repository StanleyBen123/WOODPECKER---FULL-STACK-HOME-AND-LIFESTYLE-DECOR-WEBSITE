-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 07, 2026 at 08:45 AM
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
-- Database: `woodpecker`
--

-- --------------------------------------------------------

--
-- Table structure for table `callbacks`
--

CREATE TABLE `callbacks` (
  `id` int(11) NOT NULL,
  `name` varchar(80) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `topic` varchar(40) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `done` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(60) NOT NULL,
  `slug` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Furniture', 'furniture'),
(2, 'Lighting', 'lighting'),
(3, 'Decor', 'decor'),
(4, 'Kitchen & Dining', 'kitchen-dining'),
(5, 'Bedding & Bath', 'bedding-bath'),
(6, 'Storage & Organization', 'storage'),
(7, 'Garden & Outdoor', 'garden-outdoor');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `code` varchar(30) NOT NULL,
  `percent` tinyint(4) NOT NULL,
  `min_amount` decimal(10,2) DEFAULT 0.00,
  `active` tinyint(4) DEFAULT 1,
  `expires` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `percent`, `min_amount`, `active`, `expires`) VALUES
(1, 'WELCOME10', 10, 0.00, 1, NULL),
(2, 'FESTIVE15', 15, 2000.00, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL,
  `email` varchar(120) DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
  `name` varchar(80) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `payment` varchar(30) DEFAULT 'COD',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `coupon` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `name`, `phone`, `address`, `payment`, `created_at`, `discount`, `coupon`) VALUES
(1, 2, 1169.10, 'Pending', 'Stanley James', '8408077248', 'D-8/12, POPULAR NAGAR, WARJE, PUNE-411058', 'COD', '2026-10-04 12:05:00', 129.90, 'WELCOME10');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `name` varchar(140) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `name`, `price`, `qty`) VALUES
(1, 1, 52, 'Solar Garden Lights (Pack of 6)', 1299.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(140) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(160) DEFAULT '',
  `emoji` varchar(8) DEFAULT '?',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `old_price` decimal(10,2) DEFAULT NULL,
  `image_url` varchar(500) DEFAULT '',
  `keyword` varchar(40) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `stock`, `image`, `emoji`, `created_at`, `old_price`, `image_url`, `keyword`) VALUES
(1, 1, 'Oak Lounge Chair', 'Solid oak frame with a soft linen cushion. Comfortable for reading corners and living rooms.', 8999.00, 12, 'oak-lounge-chair.jpg', '🪑', '2026-10-03 06:16:46', NULL, '', 'armchair'),
(2, 1, 'Walnut Coffee Table', 'Minimal walnut-finish coffee table with hidden storage shelf.', 6499.00, 8, 'walnut-coffee-table.jpg', '🛋️', '2026-10-03 06:16:46', NULL, '', 'coffeetable'),
(3, 1, 'Teak Bookshelf', 'Five-tier teak bookshelf, sturdy and easy to assemble.', 12499.00, 5, 'teak-bookshelf.jpg', '📚', '2026-10-03 06:16:46', 15620.00, '', 'bookshelf'),
(4, 1, 'Queen Size Wooden Bed', 'Rubberwood queen bed with a tall headboard.', 24999.00, 3, 'queen-size-wooden-bed.jpg', '🛏️', '2026-10-03 06:16:46', NULL, '', 'bed'),
(5, 2, 'Brass Table Lamp', 'Warm brass base with a fabric shade.', 2199.00, 25, 'brass-table-lamp.jpg', '💡', '2026-10-03 06:16:46', 3080.00, '', 'lamp'),
(6, 2, 'Rattan Pendant Light', 'Handwoven rattan pendant for dining areas.', 3299.00, 15, 'rattan-pendant-light.jpg', '🏮', '2026-10-03 06:16:46', 4120.00, '', 'pendantlight'),
(7, 2, 'Floor Arc Lamp', 'Modern arc lamp with adjustable height.', 4599.00, 9, 'floor-arc-lamp.jpg', '🕯️', '2026-10-03 06:16:46', NULL, '', 'floorlamp'),
(8, 3, 'Ceramic Vase Set', 'Set of 3 matte ceramic vases.', 1299.00, 40, 'ceramic-vase-set.jpg', '🏺', '2026-10-03 06:16:46', NULL, '', 'vase'),
(9, 3, 'Jute Area Rug', 'Natural jute rug, 5x7 ft.', 3799.00, 14, 'jute-area-rug.jpg', '🧶', '2026-10-03 06:16:46', 4750.00, '', 'rug'),
(10, 3, 'Wall Mirror Round', 'Round mirror with wooden frame, 60 cm.', 2799.00, 18, 'wall-mirror-round.jpg', '🪞', '2026-10-03 06:16:46', 3920.00, '', 'mirror'),
(11, 4, 'Acacia Serving Board', 'Hand-finished acacia wood serving board.', 899.00, 60, 'acacia-serving-board.jpg', '🍽️', '2026-10-03 06:16:46', NULL, '', 'cuttingboard'),
(12, 4, 'Stoneware Dinner Set', '16-piece stoneware dinner set, microwave safe.', 3499.00, 20, 'stoneware-dinner-set.jpg', '🍲', '2026-10-03 06:16:46', 4370.00, '', 'dinnerware'),
(13, 1, 'Rattan Accent Chair', 'Handwoven rattan chair with a cushioned seat, perfect for balconies and bedrooms.', 5999.00, 10, 'rattan-accent-chair.jpg', '🪑', '2026-10-03 06:38:20', NULL, '', 'rattanchair'),
(14, 1, 'Three-Seater Fabric Sofa', 'Plush three-seater sofa with solid wood legs and removable covers.', 32999.00, 4, 'three-seater-fabric-sofa.jpg', '🛋️', '2026-10-03 06:38:20', NULL, '', 'sofa'),
(15, 1, 'Wooden Dining Table 6-Seater', 'Sheesham wood dining table with a natural finish.', 28999.00, 3, 'wooden-dining-table-6-seater.jpg', '🍽️', '2026-10-03 06:38:20', 36250.00, '', 'diningtable'),
(16, 1, 'Study Desk with Drawer', 'Compact work desk with a pull-out drawer and cable hole.', 7499.00, 11, 'study-desk-with-drawer.jpg', '🖥️', '2026-10-03 06:38:20', NULL, '', 'desk'),
(17, 1, 'Bedside Table', 'Two-drawer bedside table in warm oak finish.', 3299.00, 16, 'bedside-table.jpg', '🛏️', '2026-10-03 06:38:20', NULL, '', 'nightstand'),
(18, 1, 'Shoe Rack Bench', 'Entryway bench with built-in shoe storage.', 4199.00, 13, 'shoe-rack-bench.jpg', '👟', '2026-10-03 06:38:20', 5250.00, '', 'bench'),
(19, 1, 'TV Unit with Storage', 'Modern TV console with cabinets and open shelves.', 11999.00, 6, 'tv-unit-with-storage.jpg', '📺', '2026-10-03 06:38:20', NULL, '', 'livingroom'),
(20, 1, 'Folding Bamboo Stool', 'Lightweight foldable stool, easy to carry and store.', 899.00, 35, 'folding-bamboo-stool.jpg', '🪑', '2026-10-03 06:38:20', 1260.00, '', 'stool'),
(21, 2, 'Glass Pendant Lamp', 'Smoked glass pendant with a warm filament bulb.', 2899.00, 14, 'glass-pendant-lamp.jpg', '💡', '2026-10-03 06:38:20', 3620.00, '', 'pendantlamp'),
(22, 2, 'Bedside Touch Lamp', 'Dimmable touch lamp with three brightness levels.', 1499.00, 30, 'bedside-touch-lamp.jpg', '🛋️', '2026-10-03 06:38:20', NULL, '', 'bedsidelamp'),
(23, 2, 'Fairy String Lights', '10 m warm white string lights for rooms and festivals.', 499.00, 80, 'fairy-string-lights.jpg', '✨', '2026-10-03 06:38:20', NULL, '', 'fairylights'),
(24, 2, 'Wooden Wall Sconce', 'Handcrafted wooden wall light for hallways and bedrooms.', 1999.00, 20, 'wooden-wall-sconce.jpg', '🕯️', '2026-10-03 06:38:20', 2500.00, '', 'walllamp'),
(25, 2, 'Paper Lantern Shade', 'Large round paper lantern shade, soft diffused light.', 699.00, 45, 'paper-lantern-shade.jpg', '🏮', '2026-10-03 06:38:20', 980.00, '', 'lantern'),
(26, 3, 'Macrame Wall Hanging', 'Handmade cotton macrame wall art, 60 cm.', 1199.00, 28, 'macrame-wall-hanging.jpg', '🧵', '2026-10-03 06:38:20', NULL, '', 'macrame'),
(27, 3, 'Framed Botanical Prints Set', 'Set of 3 framed botanical art prints.', 1899.00, 22, 'framed-botanical-prints-set.jpg', '🖼️', '2026-10-03 06:38:20', 2370.00, '', 'framedart'),
(28, 3, 'Indoor Plant Pot Set', 'Set of 3 ceramic planters with bamboo stands.', 1599.00, 33, 'indoor-plant-pot-set.jpg', '🪴', '2026-10-03 06:38:20', NULL, '', 'houseplant'),
(29, 3, 'Scented Soy Candle Trio', 'Three hand-poured soy candles in glass jars.', 999.00, 50, 'scented-soy-candle-trio.jpg', '🕯️', '2026-10-03 06:38:20', NULL, '', 'candles'),
(30, 3, 'Decorative Table Clock', 'Retro wooden table clock with silent movement.', 1299.00, 25, 'decorative-table-clock.jpg', '🕰️', '2026-10-03 06:38:20', 1620.00, '', 'clock'),
(31, 3, 'Cotton Cushion Covers (Set of 4)', 'Textured cotton covers, 16x16 inch.', 1099.00, 60, 'cotton-cushion-covers-set-of-4.jpg', '🛋️', '2026-10-03 06:38:20', NULL, '', 'cushions'),
(32, 3, 'Wooden Photo Frame Collage', 'Wall collage with 7 frames in mixed sizes.', 1499.00, 24, 'wooden-photo-frame-collage.jpg', '🖼️', '2026-10-03 06:38:20', NULL, '', 'photoframes'),
(33, 4, 'Cast Iron Skillet', 'Pre-seasoned 10-inch cast iron skillet.', 1899.00, 26, 'cast-iron-skillet.jpg', '🍳', '2026-10-03 06:38:20', 2370.00, '', 'skillet'),
(34, 4, 'Bamboo Cutlery Organizer', 'Expandable drawer organizer in natural bamboo.', 799.00, 40, 'bamboo-cutlery-organizer.jpg', '🥄', '2026-10-03 06:38:20', NULL, '', 'cutlery'),
(35, 4, 'Glass Storage Jars Set', 'Set of 6 airtight glass jars with bamboo lids.', 1299.00, 38, 'glass-storage-jars-set.jpg', '🫙', '2026-10-03 06:38:20', 1820.00, '', 'jars'),
(36, 4, 'Copper Water Bottle', '1 litre pure copper bottle, leak proof.', 699.00, 70, 'copper-water-bottle.jpg', '🍶', '2026-10-03 06:38:20', 870.00, '', 'bottle'),
(37, 4, 'Ceramic Mug Set (6)', 'Handmade stoneware mugs in earthy tones.', 1199.00, 42, 'ceramic-mug-set-6.jpg', '☕', '2026-10-03 06:38:20', NULL, '', 'mugs'),
(38, 4, 'Wooden Spice Rack', 'Tiered spice rack with 12 glass bottles.', 1599.00, 18, 'wooden-spice-rack.jpg', '🧂', '2026-10-03 06:38:20', NULL, '', 'spices'),
(39, 5, 'Cotton Bedsheet Set', 'King size cotton bedsheet with 2 pillow covers.', 1799.00, 30, 'cotton-bedsheet-set.jpg', '🛏️', '2026-10-03 06:38:20', 2250.00, '', 'bedsheets'),
(40, 5, 'Memory Foam Pillow', 'Ergonomic pillow with a washable cover.', 1299.00, 45, 'memory-foam-pillow.jpg', '🛏️', '2026-10-03 06:38:20', 1820.00, '', 'pillow'),
(41, 5, 'Quilted Comforter', 'All-season double bed comforter.', 3299.00, 17, 'quilted-comforter.jpg', '🛌', '2026-10-03 06:38:20', NULL, '', 'bedding'),
(42, 5, 'Turkish Towel Set', 'Set of 4 soft, quick-dry cotton towels.', 1499.00, 36, 'turkish-towel-set.jpg', '🛁', '2026-10-03 06:38:20', 1870.00, '', 'towels'),
(43, 5, 'Bamboo Bath Caddy', 'Adjustable bath tray with book and phone holder.', 1899.00, 12, 'bamboo-bath-caddy.jpg', '🛁', '2026-10-03 06:38:20', NULL, '', 'bathroom'),
(44, 6, 'Wicker Storage Basket Set', 'Set of 3 woven baskets with handles.', 1399.00, 27, 'wicker-storage-basket-set.jpg', '🧺', '2026-10-03 06:38:20', NULL, '', 'basket'),
(45, 6, 'Floating Wall Shelves', 'Set of 3 floating shelves in walnut finish.', 1699.00, 32, 'floating-wall-shelves.jpg', '📚', '2026-10-03 06:38:20', 2120.00, '', 'shelves'),
(46, 6, 'Multi-Tier Shoe Cabinet', 'Slim cabinet for 12 pairs of shoes.', 4999.00, 9, 'multi-tier-shoe-cabinet.jpg', '👞', '2026-10-03 06:38:20', NULL, '', 'shoes'),
(47, 6, 'Foldable Laundry Hamper', 'Collapsible laundry basket with lid.', 899.00, 48, 'foldable-laundry-hamper.jpg', '🧺', '2026-10-03 06:38:20', NULL, '', 'laundry'),
(48, 6, 'Jewellery Organizer Box', 'Wooden box with velvet-lined compartments.', 1299.00, 21, 'jewellery-organizer-box.jpg', '💍', '2026-10-03 06:38:20', 1620.00, '', 'jewelry'),
(49, 7, 'Teak Garden Bench', 'Weather-resistant two-seater teak bench.', 9999.00, 5, 'teak-garden-bench.jpg', '🪑', '2026-10-03 06:38:20', NULL, '', 'gardenbench'),
(50, 7, 'Hanging Swing Chair', 'Cotton rope swing chair with a hanging kit.', 6999.00, 7, 'hanging-swing-chair.jpg', '🪑', '2026-10-03 06:38:20', 9800.00, '', 'hammock'),
(51, 7, 'Terracotta Planter Set', 'Set of 4 terracotta pots with saucers.', 999.00, 44, 'terracotta-planter-set.jpg', '🪴', '2026-10-03 06:38:20', 1250.00, '', 'terracotta'),
(52, 7, 'Solar Garden Lights (Pack of 6)', 'Weatherproof solar stake lights.', 1299.00, 37, 'solar-garden-lights-pack-of-6.jpg', '🌞', '2026-10-03 06:38:20', NULL, '', 'gardenlights'),
(53, 7, 'Outdoor Folding Table Set', 'Table and 4 chairs, foldable and rust-proof.', 7999.00, 6, 'outdoor-folding-table-set.jpg', '⛱️', '2026-10-03 06:38:20', NULL, '', 'patio');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(120) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT '',
  `address` text DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` char(64) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `role`, `created_at`, `reset_token`, `reset_expires`) VALUES
(1, 'Admin', 'admin@woodpecker.com', '$2y$10$ENrFzZUpxKKytKCmDPD9se5URwoDUhkuzCwt9R0DOAWvR9.iIoqsW', '', NULL, 'admin', '2026-10-03 06:16:46', NULL, NULL),
(2, 'Stanley James', 'stanleyjamestjk@gmail.com', '$2y$10$hYHm0l9kn1xZswRLQzbWken3kXoj6ZljI00d3fyRTHx6LTRiZ5Cye', '', NULL, 'user', '2026-10-03 06:20:23', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `callbacks`
--
ALTER TABLE `callbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`,`created_at`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `price` (`price`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_id` (`product_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `callbacks`
--
ALTER TABLE `callbacks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
