-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 01, 2025 at 10:34 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00"; -- تنظیم منطقه زمانی

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */; -- ذخیره تنظیمات قبلی
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */; -- ذخیره تنظیمات قبلی
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */; -- ذخیره تنظیمات قبلی
/*!40101 SET NAMES utf8mb4 */; -- تنظیم مجموعه کاراکتر برای UTF-8MB4

--
-- Database: `bmw_blog` -- نام دیتابیس: bmw_blog
--

-- --------------------------------------------------------

--
-- Table structure for table `comments` -- ساختار جدول `comments`
--

CREATE TABLE `comments` ( -- ایجاد جدول `comments`
  `id` int(11) NOT NULL, -- ستون `id` با نوع داده int و بدون امکان NULL
  `name` varchar(100) NOT NULL, -- ستون `name` برای نام کامنت‌گذار
  `comment` text NOT NULL, -- ستون `comment` برای متن کامنت
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() -- ستون `created_at` برای زمان ثبت کامنت
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci; -- تنظیمات موتور و کدگذاری جدول

--
-- Dumping data for table `comments` -- درج داده‌ها در جدول `comments`
--

INSERT INTO `comments` (`id`, `name`, `comment`, `created_at`) VALUES
(1, 'فاطمه', 'good', '2025-02-19 19:56:31'), -- کامنت اول
(2, 'fatemeh', 'عالی و بی نظیر', '2025-03-01 09:19:14'); -- کامنت دوم

--
-- Indexes for dumped tables -- ایندکس‌ها برای جداول در حال بارگذاری
--

--
-- Indexes for table `comments` -- ایندکس‌ها برای جدول `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`); -- ایجاد کلید اصلی برای ستون `id`

--
-- AUTO_INCREMENT for dumped tables -- تنظیم `AUTO_INCREMENT` برای جدول‌ها
--

--
-- AUTO_INCREMENT for table `comments` -- تنظیم `AUTO_INCREMENT` برای جدول `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45; -- تنظیم `AUTO_INCREMENT` برای ستون `id`
COMMIT; -- تایید تراکنش

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */; -- بازگردانی تنظیمات قبلی
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */; -- بازگردانی تنظیمات قبلی
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */; -- بازگردانی تنظیمات قبلی
