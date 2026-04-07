-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 07, 2026 at 06:09 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecoaware_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(6) UNSIGNED NOT NULL,
  `event_name` varchar(100) NOT NULL,
  `event_date` date NOT NULL,
  `location` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `proposed_by` int(10) UNSIGNED DEFAULT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_in_person` tinyint(1) DEFAULT 0,
  `min_people` int(11) DEFAULT 0,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `keywords` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_name`, `event_date`, `location`, `description`, `proposed_by`, `reg_date`, `is_in_person`, `min_people`, `status`, `keywords`) VALUES
(1, 'Urban Rooftop Gardens', '2026-05-10', 'Mumbai, India', 'Encouraging city dwellers to grow their own vegetables on terrace spaces.', NULL, '2026-04-06 19:34:14', 1, 10, 'approved', 'garden, urban, vegetable, mumbai, rooftop'),
(2, 'Plastic-Free Beaches', '2026-06-12', 'Goa, India', 'Weekly beach cleanup drive targeting microplastics and ghost nets.', NULL, '2026-04-06 19:34:14', 1, 20, 'approved', 'cleanup, beach, ocean, plastic, goa'),
(3, 'Solar Power for Schools', '2026-07-20', 'Delhi, India', 'Installing affordable solar panels in government-aided schools.', NULL, '2026-04-06 19:34:14', 0, 0, 'pending', 'solar, energy, school, delhi, renewable'),
(4, 'Miyawaki Forest Drive', '2026-04-15', 'Pune, India', 'Creating dense native forests in small urban plots using the Miyawaki method.', NULL, '2026-04-06 19:34:14', 1, 15, 'approved', 'forest, tree, urban, pune, miyawaki'),
(5, 'Bicycle Only Sundays', '2026-08-05', 'Bangalore, India', 'Promoting zero-emission travel by closing key roads for cars on Sundays.', NULL, '2026-04-06 19:34:14', 1, 50, 'approved', 'bicycle, cycling, zero emission, bangalore, travel'),
(6, 'Rainwater Harvesting Workshop', '2026-09-10', 'Chennai, India', 'Live demonstrations on building low-cost rainwater harvesting pits.', NULL, '2026-04-06 19:34:14', 1, 5, 'pending', 'water, rain, harvesting, chennai, workshop'),
(7, 'E-Waste Collection Drive', '2026-10-15', 'Hyderabad, India', 'Safe disposal and recycling of old electronics and batteries.', NULL, '2026-04-06 19:34:14', 1, 0, 'approved', 'electronics, recycling, e-waste, hyderabad, disposal'),
(8, 'Native Seed Bombing', '2026-05-25', 'Jaipur, India', 'Distributing and throwing seed bombs in arid regions before monsoon.', NULL, '2026-04-06 19:34:14', 1, 25, 'approved', 'seed, tree, green, jaipur, reforestation'),
(9, 'Composting 101', '2026-11-01', 'Kolkata, India', 'Online webinar on converting kitchen waste into organic manure.', NULL, '2026-04-06 19:34:14', 0, 0, 'approved', 'compost, manure, kitchen, organic, kolkata, online'),
(10, 'Air Quality Awareness Walk', '2026-12-05', 'Gurgaon, India', 'A slow marathon to raise awareness about PM2.5 levels and health.', NULL, '2026-04-06 19:34:14', 1, 30, 'rejected', 'air, aqi, walk, pm2.5, health, gurgaon'),
(11, 'River Rejuvenation Project', '2026-06-25', 'Varanasi, India', 'Community-led cleaning of ghats and restoring riverbank vegetation.', NULL, '2026-04-06 19:34:14', 1, 40, 'pending', 'river, cleaning, varanasi, ghat, water'),
(12, 'LED Transition Campaign', '2026-07-15', 'Surat, India', 'Subsidized distribution of LED bulbs to reduce energy consumption.', NULL, '2026-04-06 19:34:14', 1, 0, 'approved', 'energy, electricity, led, light, surat'),
(13, 'Vertical Farming Expo', '2026-08-20', 'Ahmedabad, India', 'Showcasing modern vertical hydroponic systems for small apartments.', NULL, '2026-04-06 19:34:14', 1, 10, 'approved', 'farming, vertical, hydroponics, ahmedabad, tech'),
(14, 'Mangrove Restoration', '2026-09-05', 'Sundarbans, India', 'Replanting saplings to protect coastal areas from cyclonic surges.', NULL, '2026-04-06 19:34:14', 1, 15, 'approved', 'mangrove, coastal, sundarbans, tree, nature'),
(15, 'Zero Waste Wedding Guide', '2026-12-20', 'Online', 'Digital toolkit for planning eco-friendly and minimal waste weddings.', NULL, '2026-04-06 19:34:14', 0, 0, 'approved', 'wedding, waste, zero waste, digital, online'),
(16, 'Kahitari', '2026-06-15', 'India,aff', 'ae', 7, '2026-04-06 19:38:52', 1, 10, 'pending', 'tree'),
(18, 'Urban Forest Initiative', '2026-05-15', 'Mumbai, India', 'Help us plant 500 saplings in the heart of Mumbai to combat air pollution and urban heat.', NULL, '2026-04-07 01:44:41', 1, 30, 'approved', 'tree planting, mumbai, urban forest, saplings'),
(19, 'Beach Cleanup Drive', '2026-05-20', 'Goa, India', 'Join us for a massive cleanup of Calangute Beach to remove plastic and restore its natural beauty.', NULL, '2026-04-07 01:44:41', 1, 50, 'approved', 'beach cleanup, goa, plastic free, ocean'),
(20, 'Solar Power Awareness', '2026-06-01', 'Bangalore, India', 'A workshop focusing on how households can transition to solar energy and reduce their carbon footprint.', NULL, '2026-04-07 01:44:41', 1, 20, 'approved', 'solar energy, bangalore, renewable, workshop'),
(21, 'River Restoration Project', '2026-06-10', 'Delhi, India', 'Working to clean up the Yamuna riverbanks and raise awareness about water pollution.', NULL, '2026-04-07 01:44:41', 1, 100, 'approved', 'river cleanup, delhi, water conservation, yamuna'),
(22, 'Circular Fashion Meetup', '2026-06-15', 'Pune, India', 'A swap meet and workshop on upcycling old clothes to promote sustainable fashion.', NULL, '2026-04-07 01:44:41', 1, 15, 'approved', 'sustainable fashion, pune, upcycling, zero waste'),
(23, 'Organic Farming Workshop', '2026-07-01', 'Hyderabad, India', 'Learn the basics of organic farming and how to start your own kitchen garden.', NULL, '2026-04-07 01:44:41', 1, 25, 'approved', 'organic farming, hyderabad, gardening, health'),
(24, 'Plastic Free Campus', '2026-07-05', 'Chennai, India', 'Initiating a campaign to eliminate single-use plastics from university campuses across Chennai.', NULL, '2026-04-07 01:44:41', 1, 40, 'approved', 'plastic free, chennai, university, education'),
(25, 'Wildlife Protection Talk', '2026-07-12', 'Jaipur, India', 'An expert-led discussion on protecting local wildlife and biodiversity in Rajasthan.', NULL, '2026-04-07 01:44:41', 1, 35, 'approved', 'wildlife, jaipur, biodiversity, conservation'),
(26, 'E-Waste Collection Drive', '2026-08-01', 'Lucknow, India', 'Drop off your old electronics for responsible recycling and disposal.', NULL, '2026-04-07 01:44:41', 1, 0, 'approved', 'e-waste, lucknow, recycling, electronics'),
(27, 'Compost Hero Challenge', '2026-08-10', 'Ahmedabad, India', 'A 30-day challenge for households to start composting their kitchen waste.', NULL, '2026-04-07 01:44:41', 0, 0, 'approved', 'composting, ahmedabad, waste management, household'),
(28, 'Mangrove Conservation', '2026-08-15', 'Kolkata, India', 'Efforts to protect and restore the Sundarbans mangroves through awareness and reforestation.', NULL, '2026-04-07 01:44:41', 1, 20, 'approved', 'mangroves, kolkata, sundarbans, climate change'),
(29, 'Green Commute Rally', '2026-09-01', 'Surat, India', 'A bicycle rally to promote eco-friendly transportation and city infrastructure.', NULL, '2026-04-07 01:44:41', 1, 60, 'approved', 'bicycle, surat, green commute, transport'),
(30, 'Rainwater Harvesting Info', '2026-09-05', 'Indore, India', 'Educating residents on simple ways to implement rainwater harvesting in apartments.', NULL, '2026-04-07 01:44:41', 1, 15, 'approved', 'water conservation, indore, harvesting, apartment'),
(31, 'Pollinator Garden Setup', '2026-09-15', 'Chandigarh, India', 'Creating community gardens designed specifically to support bees and butterflies.', NULL, '2026-04-07 01:44:41', 1, 10, 'approved', 'bees, butterflies, chandigarh, garden'),
(32, 'Air Quality Monitoring', '2026-10-01', 'Nagpur, India', 'A project to install and monitor low-cost air quality sensors in various neighborhoods.', NULL, '2026-04-07 01:44:41', 1, 5, 'approved', 'air quality, nagpur, data, community'),
(33, 'Sustainable Living Fair', '2026-10-10', 'Kochi, India', 'A marketplace and exhibition showcasing local sustainable products and services.', NULL, '2026-04-07 01:44:41', 1, 100, 'approved', 'kochi, sustainable products, fair, local'),
(34, 'Great Hornbill Watch', '2026-10-15', 'Assam, India', 'A birdwatching and conservation project in the forests of Assam.', NULL, '2026-04-07 01:44:41', 1, 12, 'approved', 'birds, assam, forest, wildlife'),
(35, 'Himalayan Cleanup', '2026-11-01', 'Shimla, India', 'An initiative to clean up trekking trails in the mountains of Himachal Pradesh.', NULL, '2026-04-07 01:44:41', 1, 40, 'approved', 'mountains, shimla, cleanup, trekking'),
(36, 'Community Solar Project', '2026-11-10', 'Ludhiana, India', 'A collective investment project to install solar panels on common community buildings.', NULL, '2026-04-07 01:44:41', 1, 30, 'approved', 'solar energy, ludhiana, investment, community'),
(37, 'Seed Ball Workshop', '2026-11-20', 'Bhopal, India', 'Learn how to make and distribute seed balls to increase green cover effortlessly.', NULL, '2026-04-07 01:44:41', 1, 25, 'approved', 'seed balls, bhopal, afforestation, green'),
(38, 'Eco-Brick Building', '2026-12-01', 'Thane, India', 'Using non-recyclable plastic to create eco-bricks for community construction projects.', NULL, '2026-04-07 01:44:41', 1, 15, 'approved', 'eco-bricks, thane, recycling, plastic waste'),
(39, 'Terrace Farming Guide', '2026-12-10', 'Vadodara, India', 'Practical tips and startup kits for growing vegetables on city rooftops.', NULL, '2026-04-07 01:44:41', 1, 20, 'approved', 'terrace farming, vadodara, urban agriculture, rooftop'),
(40, 'Water Body Revival', '2026-12-15', 'Madurai, India', 'A community-led effort to restore ancient temple tanks and ponds.', NULL, '2026-04-07 01:44:41', 1, 50, 'approved', 'water bodies, madurai, restoration, culture'),
(41, 'School Green Audit', '2027-01-05', 'Kanpur, India', 'Students lead an audit of their school\'s energy, water, and waste usage.', NULL, '2026-04-07 01:44:41', 1, 100, 'approved', 'school, kanpur, audit, youth'),
(42, 'Sustainable Packaging', '2027-01-15', 'Agra, India', 'An initiative encouraging local vendors to switch from plastic to biodegradable packaging.', NULL, '2026-04-07 01:44:41', 1, 20, 'approved', 'agra, packaging, biodegradable, commerce');

-- --------------------------------------------------------

--
-- Table structure for table `event_subscriptions`
--

CREATE TABLE `event_subscriptions` (
  `id` int(11) NOT NULL,
  `event_id` int(10) UNSIGNED NOT NULL,
  `member_id` int(10) UNSIGNED NOT NULL,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_subscriptions`
--

INSERT INTO `event_subscriptions` (`id`, `event_id`, `member_id`, `joined_at`) VALUES
(1, 1, 7, '2026-04-06 19:37:53'),
(2, 15, 7, '2026-04-06 19:37:55'),
(3, 14, 7, '2026-04-06 19:38:00'),
(4, 16, 7, '2026-04-06 19:38:52'),
(5, 17, 8, '2026-04-06 20:29:38'),
(6, 15, 8, '2026-04-07 01:41:17'),
(7, 8, 8, '2026-04-07 01:41:19'),
(8, 2, 8, '2026-04-07 01:41:21');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(6) UNSIGNED NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL DEFAULT '',
  `phone` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `age` int(11) GENERATED ALWAYS AS (timestampdiff(YEAR,`dob`,curdate())) VIRTUAL,
  `country` varchar(100) NOT NULL,
  `state` varchar(100) DEFAULT NULL,
  `issues` text DEFAULT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `fullname`, `email`, `password`, `phone`, `dob`, `country`, `state`, `issues`, `reg_date`) VALUES
(10, 'arar', 'tanvi@gmail.com', '$2y$10$eShFHvqQYVQR1alfCvpiS.fxzCCvTWEp8uheUCUXXDRGMWrwfPcL2', '1234567890', '1515-12-15', 'India', '', '', '2026-04-07 03:52:27');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(6) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `reg_date`) VALUES
(1, 'Arnav Patil', 'arnav24beit@student.mes.ac.in', 'Hello', '2026-04-06 15:38:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_subscriptions`
--
ALTER TABLE `event_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_sub` (`event_id`,`member_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `event_subscriptions`
--
ALTER TABLE `event_subscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
