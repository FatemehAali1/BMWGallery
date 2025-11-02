-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 01, 2025 at 10:35 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO"; -- تنظیم حالت SQL
START TRANSACTION; -- آغاز تراکنش
SET time_zone = "+00:00"; -- تنظیم منطقه زمانی

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */; -- ذخیره تنظیمات قبلی
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */; -- ذخیره تنظیمات قبلی
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */; -- ذخیره تنظیمات قبلی
/*!40101 SET NAMES utf8mb4 */; -- تنظیم مجموعه کاراکتر برای UTF-8MB4

--
-- Database: `bmw_db` -- نام دیتابیس: bmw_db
--

-- --------------------------------------------------------

--
-- Table structure for table `orders` -- ساختار جدول `orders`
--

CREATE TABLE `orders` ( -- ایجاد جدول `orders`
  `id` int(11) NOT NULL, -- ستون `id` با نوع داده int و بدون امکان NULL
  `customer_name` varchar(255) NOT NULL, -- ستون `customer_name` برای نام مشتری
  `customer_email` varchar(255) NOT NULL, -- ستون `customer_email` برای ایمیل مشتری
  `total_amount` decimal(15,2) NOT NULL, -- ستون `total_amount` برای مبلغ کل سفارش
  `status` varchar(50) DEFAULT 'pending', -- ستون `status` برای وضعیت سفارش با مقدار پیش‌فرض `pending`
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() -- ستون `created_at` برای زمان ثبت سفارش
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; -- تنظیمات موتور و کدگذاری جدول

--
-- Dumping data for table `orders` -- درج داده‌ها در جدول `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `customer_email`, `total_amount`, `status`, `created_at`) VALUES
(1, '', '1fatemehaali@gmail.com', 15000000000.00, 'pending', '2025-03-01 09:32:36'), -- سفارش اول
(2, '', 'zahra@gmail.com', 32000000000.00, 'pending', '2025-03-01 09:33:10'); -- سفارش دوم

-- --------------------------------------------------------

--
-- Table structure for table `products` -- ساختار جدول `products`
--

CREATE TABLE `products` ( -- ایجاد جدول `products`
  `id` int(11) NOT NULL, -- ستون `id` با نوع داده int و بدون امکان NULL
  `name` varchar(255) NOT NULL, -- ستون `name` برای نام محصول
  `description` text DEFAULT NULL, -- ستون `description` برای توضیحات محصول
  `price` decimal(15,2) NOT NULL, -- ستون `price` برای قیمت محصول
  `image` varchar(255) DEFAULT NULL, -- ستون `image` برای تصویر محصول
  `stock` int(11) DEFAULT 0, -- ستون `stock` برای موجودی محصول
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() -- ستون `created_at` برای زمان ثبت محصول
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; -- تنظیمات موتور و کدگذاری جدول

--
-- Dumping data for table `products` -- درج داده‌ها در جدول `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `stock`, `created_at`) VALUES
(1, 'BMW X6 M Competition', 'مدل 2025 - رنگ نقره ای', 20000000000.00, '../images/BMW-MY25-X6M-Overview-Performance-01-Desktop.webp', 5, '2025-02-21 15:17:36'), -- محصول اول
(2, 'BMW  M8 sedan', 'مدل 2025 - رنگ سفید', 15000000000.00, '../images/BMW-MY25-8Series-M8-GranCoupe-Overview-Design-Carousel-1-ALL.webp', 5, '2025-02-21 22:58:09'), -- محصول دوم
(3, ' BMW M2 COUPE', 'مدل 2025 - رنگ سفید', 17000000000.00, '../images/BMW-MY25-M2-Overview-Form-01-Desktop.webp', 3, '2025-02-21 22:58:09'), -- محصول سوم
(4, 'BMW M4 Convrtible', 'مدل 2025 - رنگ آبی', 18000000000.00, '../images/BMW-SOC-DI23_000192840_LSQ_0006_G23_MPA_Front__Arctic_Raceblue-Retouched_3to2.webp', 8, '2025-02-21 22:58:09'); -- محصول چهارم

-- --------------------------------------------------------

--
-- Table structure for table `users` -- ساختار جدول `users`
--

CREATE TABLE `users` ( -- ایجاد جدول `users`
  `id` int(11) NOT NULL, -- ستون `id` با نوع داده int و بدون امکان NULL
  `username` varchar(50) NOT NULL, -- ستون `username` برای نام کاربری
  `password` varchar(255) NOT NULL, -- ستون `password` برای رمز عبور
  `email` varchar(255) NOT NULL, -- ستون `email` برای ایمیل کاربر
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() -- ستون `created_at` برای زمان ثبت کاربر
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; -- تنظیمات موتور و کدگذاری جدول

--
-- Dumping data for table `users` -- درج داده‌ها در جدول `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1, 'fatemehaali', '$2y$10$KmO9xvc461QzGjg.jyIR3eKedbTSw2Qru3tSPoHUDys5J8FTUCs9W', '1fatemeh@gmail.com', '2025-03-01 09:30:34'), -- کاربر اول
(2, 'zahra', '$2y$10$lFxfSQi.sdi1SwkjCwJKVeZHF3RPSIa21jvGOPkOlhhpPunDjf4n2', '1zahra@gmail.com', '2025-03-01 09:31:19'); -- کاربر دوم

--
-- Indexes for dumped tables -- ایندکس‌ها برای جداول در حال بارگذاری
--

--
-- Indexes for table `orders` -- ایندکس‌ها برای جدول `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`); -- ایجاد کلید اصلی برای ستون `id`

--
-- Indexes for table `products` -- ایندکس‌ها برای جدول `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`); -- ایجاد کلید اصلی برای ستون `id`

--
-- Indexes for table `users` -- ایندکس‌ها برای جدول `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`), -- ایجاد کلید اصلی برای ستون `id`
  ADD UNIQUE KEY `username` (`username`), -- ایجاد ایندکس منحصر به فرد برای ستون `username`
  ADD UNIQUE KEY `email` (`email`); -- ایجاد ایندکس منحصر به فرد برای ستون `email`

--
-- AUTO_INCREMENT for dumped tables -- تنظیم `AUTO_INCREMENT` برای جدول‌ها
--

--
-- AUTO_INCREMENT for table `orders` -- تنظیم `AUTO_INCREMENT` برای جدول `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18; -- تنظیم `AUTO_INCREMENT` برای ستون `id`

--
-- AUTO_INCREMENT for table `products` -- تنظیم `AUTO_INCREMENT` برای جدول `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7; -- تنظیم `AUTO_INCREMENT` برای ستون `id`

--
-- AUTO_INCREMENT for table `users` -- تنظیم `AUTO_INCREMENT` برای جدول `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10; -- تنظیم `AUTO_INCREMENT` برای ستون `id`

COMMIT; -- تایید تراکنش

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */; -- بازگردانی تنظیمات قبلی
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */; -- بازگردانی تنظیمات قبلی
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */; -- بازگردانی تنظیمات قبلی
