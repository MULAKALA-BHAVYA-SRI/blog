-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 14, 2024 at 12:57 PM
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
-- Database: `blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Technology', '2024-10-02 16:55:21'),
(2, 'Lifestyle', '2024-10-02 16:55:21'),
(3, 'Health', '2024-10-02 16:55:21'),
(4, 'Travel', '2024-10-02 16:55:21'),
(5, 'Food', '2024-10-02 16:55:21'),
(6, 'Education', '2024-10-02 16:55:21'),
(7, 'Fashion', '2024-10-02 16:55:21'),
(8, 'Nature', '2024-10-02 16:55:21'),
(9, 'Entertainment', '2024-10-02 16:55:21'),
(10, 'Sports', '2024-10-02 16:55:21'),
(11, 'Business', '2024-10-11 16:51:58');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Haru', 'haru@gmail.com', 'Where can I update my Profile?', '2024-10-03 16:30:13');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `category_id`, `title`, `content`, `image`, `created_at`) VALUES
(1, 1, 8, 'Whispers of the Night Sky: Clouds and Stars in Harmony', 'The night sky is a canvas of endless beauty, but when clouds drift across the stars, they add a mysterious layer to the celestial scene. Unlike clear nights where stars shine with unwavering clarity, cloudy nights bring a unique softness. The clouds seem to glow as they reflect the moonlight, diffusing the starlight and creating a gentle, dreamlike atmosphere.\r\n\r\nClouds can seem alive, moving with a rhythm of their own, as if whispering secrets to the stars. On these nights, the sky feels more intimate, a place where nature’s contrasts—light and dark, movement and stillness—meet in perfect balance. The way clouds obscure, yet reveal parts of the sky, reminds us of life\'s duality—sometimes, the most beautiful moments are those hidden in mystery.\r\n\r\nNext time you look up at a cloudy night sky, take a moment to appreciate the layers of beauty. The clouds may hide some of the stars, but in doing so, they create a new kind of wonder. In this harmonious dance between stars and clouds, the sky is alive with both presence and absence, offering a quiet yet profound spectacle.\r\n', 'assets/uploads/sky.jpg', '2024-10-02 17:31:53'),
(3, 6, 4, 'Exploring the Enchanting Landscapes of New Zealand', 'New Zealand, known for its breathtaking landscapes and vibrant culture, is a dream destination for many travelers. From the majestic peaks of the Southern Alps to the serene beaches of the North Island, every corner of this stunning country offers unique experiences.\r\n\r\nAdventure Awaits in Queenstown:\r\nQueenstown is the adventure capital of New Zealand, where adrenaline junkies can indulge in bungee jumping, skydiving, and jet boating. The stunning views of Lake Wakatipu and the Remarkables mountain range create a perfect backdrop for these thrilling activities.\r\n\r\nDiscover the Geothermal Wonders of Rotorua:\r\nIn Rotorua, visitors can immerse themselves in the rich Maori culture and witness the impressive geothermal activity. The bubbling mud pools and shooting geysers, such as the famous Pohutu Geyser, showcase the raw power of nature. Don\'t miss out on a traditional hangi feast, where food is cooked in an underground oven.\r\n\r\nThe Stunning Beaches of the Coromandel Peninsula:\r\nFor a more relaxed experience, head to the Coromandel Peninsula. With its golden sandy beaches and crystal-clear waters, this region is ideal for sunbathing, swimming, and hiking. The iconic Cathedral Cove is a must-visit, with its stunning rock formations and tranquil atmosphere.\r\n\r\nConclusion:\r\nWhether you seek adventure or relaxation, New Zealand offers an unforgettable travel experience. The friendly locals, rich culture, and diverse landscapes make it a perfect destination for travelers of all types. So pack your bags and get ready to explore the enchanting wonders of this beautiful country!\r\n', 'assets/uploads/newzland.jpg', '2024-10-03 19:10:07'),
(4, 4, 2, 'The Rich Tapestry of Kerala Lifestyle', 'Kerala\'s culture is a vibrant blend of traditions, art forms, and social practices shaped by its history and geography. Known for its unique festivals like Onam and Vishu, the state celebrates its agricultural heritage with colorful celebrations, traditional dances, and elaborate feasts.\r\n\r\nArt plays a significant role in Kerala\'s identity, with classical dance forms such as Kathakali and Mohiniyattam showcasing elaborate costumes and intricate storytelling. The state is also famous for its folk art, including Theyyam, a ritual dance that involves elaborate costumes and makeup.\r\n\r\nCuisine is another integral aspect of Kerala culture, featuring a variety of flavors with an emphasis on coconut, rice, and spices. The communal aspect of dining is highlighted in the traditional \"sadya,\" a feast served on banana leaves during festivals.\r\n\r\nWith its high literacy rate and progressive social values, Kerala stands out as a model of cultural richness, offering a harmonious blend of the ancient and the contemporary.', 'assets/uploads/keralal.jpg', '2024-10-03 19:22:31'),
(9, 7, 11, 'Remembering Ratan Tata: A Legacy of Leadership and Humanity', 'The world mourned the loss of Ratan Tata, the iconic industrialist and former chairman of Tata Sons, who passed away on [insert date]. Renowned for his visionary leadership and deep commitment to ethical business practices, Tata was not just a business magnate but a national treasure who embodied the spirit of India.\r\n\r\nBorn on December 28, 1937, Tata transformed the Tata Group into a global powerhouse, leading it through significant expansions and acquisitions. His tenure witnessed the introduction of innovative products like the Tata Nano, aimed at making transportation accessible to millions. Beyond business, Tata was deeply committed to philanthropy, with the Tata Trusts playing a crucial role in various social initiatives across health, education, and rural development.\r\n\r\nHis death marks the end of an era characterized by a unique blend of humility, strategic foresight, and a relentless pursuit of excellence. Ratan Tata’s contributions extended beyond the corporate world; his philanthropic efforts touched countless lives, embodying a profound sense of responsibility towards society.\r\n\r\nAs we reflect on his remarkable journey, it becomes clear that Ratan Tata\'s legacy will continue to inspire future generations of leaders. His unwavering commitment to ethical practices and community welfare sets a benchmark for corporate leadership worldwide. He will be remembered not only for his business acumen but also for his humanity and vision for a better India.', 'assets/uploads/tata.webp', '2024-10-11 16:54:11'),
(10, 5, 10, 'England\'s Joe Root Nears Rahul Dravid\'s Century Milestone with Stunning Performance in Pakistan Test', 'In the latest cricket action, England\'s star batter Joe Root achieved his 35th Test century during a gripping match against Pakistan in Multan on October 9, 2024. Root\'s unbeaten 176 runs pushed him up the ranks of the highest century scorers in men\'s Test cricket, leaving him just one century shy of India\'s cricket legend Rahul Dravid, who holds 36 centuries. With this performance, Root has also climbed to the fifth spot in the list of highest Test run-scorers, surpassing England\'s Alastair Cook. England\'s dominant batting, supported by Harry Brook’s 141*, saw them reach a solid position in the ongoing World Test Championship​.\r\n\r\nAnother highly anticipated event in men\'s cricket is the second Test of the ongoing England tour of Pakistan, set to begin on October 15, 2024, at the Multan Cricket Stadium​.', 'assets/uploads/cric', '2024-10-11 16:58:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Meghana', 'ymeghana@gmail.com', '$2y$10$KgdwWu5PdIbs5kwM8US7F.5Noio/bKO.ZoHwaI53VRjRm/tnZmdY2', 'user', '2024-10-02 17:03:18'),
(2, 'bhavya', 'bhavya@gmail.com', '$2y$10$HPa8kT3CAcTIqXHYTNhHJOEruBanJktKxXQlX1BFquXHDfUd7C3cq', 'admin', '2024-10-02 17:03:51'),
(4, 'Sirisha', 'siri12@gmail.com', '$2y$10$qIVUH62E2po95ZgJ3EWfzuKdkWnaUaJDpXEYXKUihAvmbitzuhyvG', 'user', '2024-10-03 17:29:49'),
(5, 'Hema', 'hemalxmi@gmail.com', '$2y$10$J8OXNgSa.4RfaZwlPAMr4u05MxNQzH8iQceiwGZ07tM8ZMtDIqFV.', 'user', '2024-10-03 17:37:29'),
(6, 'Gayathri', 'gayathri@gmail.com', '$2y$10$jIWbtm7bwvdgmfx4us4CPOoVSCLOYzEDoH0r5ze4ZTRPhy/FndmZq', 'user', '2024-10-03 18:57:21'),
(7, 'Kishore', 'kishore@gmail.com', '$2y$10$XQV6IDJMrnauFNrpj.76fO2niK47/s9wfPydunwl115Jq1HjDnSYm', 'user', '2024-10-11 15:11:08'),
(9, 'Haru', 'haru@gmail.com', '$2y$10$ECBvhdDkzs1ij1OydNzeCu9gmBuVP5T0PU/FDWBAhD0ieIGkbrNFK', 'user', '2024-10-14 10:00:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `posts_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
