-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- مضيف: 127.0.0.1:3307
-- وقت الجيل: 16 ديسمبر 2026 الساعة 19:56
-- إصدار الخادم: 10.11.16-MariaDB
-- نسخة PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- قاعدة بيانات: `saudi_by_season`
--

-- --------------------------------------------------------

--
-- بنية الجدول `activities`
--

CREATE TABLE `activities` (
  `id` int(11) NOT NULL,
  `destination_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `interest` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `activities`
--

INSERT INTO `activities` (`id`, `destination_id`, `name`, `description`, `interest`) VALUES
(1, 1, 'Visit Hegra', 'Explore historical sites in AlUla', 'Heritage & Culture'),
(2, 1, 'Elephant Rock', 'Visit the famous rock formation', 'Nature'),
(3, 1, 'Old Town Tour', 'Explore AlUla Old Town', 'Heritage & Culture'),
(4, 2, 'Mountain Hiking', 'Enjoy hiking in Abha', 'Adventure'),
(5, 2, 'Green Mountain', 'Visit the beautiful mountain', 'Nature'),
(6, 3, 'Rose Garden Visit', 'Explore Taif rose gardens', 'Nature'),
(7, 3, 'Shubra Palace', 'Visit the historical palace', 'Heritage & Culture'),
(8, 4, 'Jeddah Corniche', 'Walk along the waterfront', 'Sea & Beaches'),
(9, 4, 'Al-Balad Tour', 'Explore historic Jeddah', 'Heritage & Culture'),
(10, 4, 'Red Sea Diving', 'Enjoy diving in the Red Sea', 'Sea & Beaches'),
(11, 5, 'Riyadh Season', 'Enjoy entertainment events in Riyadh', 'City Experiences'),
(12, 6, 'Jazan Waterfront', 'Enjoy walking along the coast', 'Sea & Beaches'),
(13, 7, 'Yanbu Diving', 'Explore the Red Sea underwater', 'Sea & Beaches'),
(14, 8, 'Khober Corniche', 'Enjoy the waterfront views', 'Sea & Beaches'),
(15, 9, 'Najran Heritage Tour', 'Explore traditional buildings', 'Heritage & Culture'),
(16, 10, 'Tabuk Mountain Hiking', 'Explore the natural mountais', 'Adventure');

-- --------------------------------------------------------

--
-- بنية الجدول `destination`
--

CREATE TABLE `destination` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `best_season` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `destination`
--

INSERT INTO `destination` (`id`, `name`, `description`, `best_season`) VALUES
(2, 'Abha', 'Experience cool temperatures, mountain scenery, and green landscapes.', 'Summer'),
(3, 'Taif', 'Enjoy blooming roses, mountain views, and pleasant weather.', 'Spring'),
(4, 'Jeddah', 'Explore the Red Sea coast, Al-Balad, and cultural attractions.', 'Winter/Autumn'),
(6, 'Jazan', 'Coastal city and nature', 'Winter'),
(7, 'Yanbu', 'Beaches and Diving', 'Spring'),
(8, 'Al Khobar', 'Enjoy the waterfront,city attractions', 'Winter/Autumn'),
(9, 'Najran', 'Historical sites and Heritage', 'Autumn'),
(10, 'Tabuk', 'Mountains and natural landscapes', 'Winter'),
(12, 'AlUla', 'Explore ancient heritage sites and breathtaking desert landscapes.', 'Winter'),
(18, 'AlHasa', 'Discover the oasis, traditional markets, and historic landmarks.', 'Winter'),
(19, 'Al-Baha', 'Discover Green mountains, forest, and peaceful outdoor spaces', 'Spring/Summer'),
(20, 'Riyadh', 'Experience city life, cultural attractions, and winter activities.', 'Winter');

--
-- Indexes for dumped tables
--

--
-- فهارس للجدول `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`);

--
-- فهارس للجدول `destination`
--
ALTER TABLE `destination`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `destination`
--
ALTER TABLE `destination`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
