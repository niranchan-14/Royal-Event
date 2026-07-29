-- Royal Event Database Schema
-- Database: royal_event

CREATE DATABASE IF NOT EXISTS `royal_event` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `royal_event`;

-- --------------------------------------------------------
-- Table structure for table `events`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `events` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `event_name` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `event_date` DATE NOT NULL,
  `event_time` TIME NOT NULL,
  `venue` VARCHAR(255) NOT NULL,
  `fee` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `available_seats` INT(11) NOT NULL DEFAULT 100,
  `image` VARCHAR(255) DEFAULT 'default_event.jpg',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `participants`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `participants` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `registration_id` VARCHAR(50) NOT NULL UNIQUE,
  `fullname` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `dob` DATE NOT NULL,
  `gender` VARCHAR(20) NOT NULL,
  `college` VARCHAR(255) NOT NULL,
  `department` VARCHAR(100) NOT NULL,
  `year` VARCHAR(50) NOT NULL,
  `event_id` INT(11) NOT NULL,
  `food_preference` VARCHAR(50) NOT NULL,
  `experience_level` VARCHAR(50) NOT NULL,
  `address` TEXT NOT NULL,
  `emergency_contact` VARCHAR(50) NOT NULL,
  `photo` VARCHAR(255) DEFAULT 'default_user.png',
  `registration_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_participant_event` (`event_id`),
  CONSTRAINT `fk_participant_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Sample Data Insertion for `events`
-- --------------------------------------------------------

INSERT INTO `events` (`id`, `event_name`, `category`, `description`, `event_date`, `event_time`, `venue`, `fee`, `available_seats`, `image`) VALUES
(1, 'Global Tech Conference 2026', 'Technology', 'Join industry pioneers as we explore quantum computing, cloud architecture, and high-performance engineering in corporate IT.', '2026-09-15', '09:00:00', 'Royal Grand Ballroom, City Center', 1500.00, 120, 'tech_conference.jpg'),
(2, 'NextGen AI & ML Summit', 'Artificial Intelligence', 'Delve into Large Language Models, autonomous agentic workflows, computer vision, and the future of enterprise generative AI.', '2026-09-22', '10:00:00', 'Innovation Dome, Tech Park', 2000.00, 85, 'ai_summit.jpg'),
(3, 'Full-Stack Web Dev Workshop', 'Web Development', 'Hands-on intensive masterclass on modern frontend architectures, progressive web apps, micro-frontends, and cloud deployment.', '2026-10-05', '09:30:00', 'Royal Tech Hub Auditorium A', 800.00, 50, 'web_dev_workshop.jpg'),
(4, 'National Corporate Hackathon', 'Hackathon', '48-hour continuous coding marathon with high-stakes prizes, mentor sessions, and direct hiring opportunities by Fortune 500 companies.', '2026-10-18', '08:00:00', 'Apex Arena & Expo Center', 500.00, 200, 'hackathon.jpg'),
(5, 'Venture & Startup Meetup', 'Entrepreneurship', 'Network with venture capitalists, angel investors, key founders, and ecosystem leaders. Pitch your startup idea live.', '2026-11-02', '14:00:00', 'Skyline Lounge & Business Club', 1200.00, 90, 'startup_meetup.jpg'),
(6, 'Engineering & Project Expo', 'Exhibition', 'Showcase of groundbreaking final year hardware, software, IoT, and robotics research projects before industry experts.', '2026-11-20', '10:00:00', 'Royal Exhibition Center Hall 3', 300.00, 300, 'project_expo.jpg');

-- --------------------------------------------------------
-- Sample Data Insertion for `participants`
-- --------------------------------------------------------

INSERT INTO `participants` (`id`, `registration_id`, `fullname`, `email`, `phone`, `dob`, `gender`, `college`, `department`, `year`, `event_id`, `food_preference`, `experience_level`, `address`, `emergency_contact`, `photo`) VALUES
(1, 'REG-2026-8812A', 'Alexander Wright', 'alex.wright@example.com', '+1 555-019-2831', '1998-04-12', 'Male', 'Imperial Tech Institute', 'Computer Science', 'Final Year', 1, 'Non-Vegetarian', 'Advanced', '104 Innovation Way, Silicon Valley, CA', '+1 555-019-0000', 'alex.jpg'),
(2, 'REG-2026-9430B', 'Sophia Chen', 'sophia.chen@example.com', '+1 555-018-9922', '2001-09-25', 'Female', 'National Academy of Engineering', 'Data Science', '3rd Year', 2, 'Vegetarian', 'Intermediate', '45 AI Boulevard, Tech Quarter, NY', '+1 555-018-1111', 'sophia.jpg'),
(3, 'REG-2026-3112C', 'David Miller', 'david.m@example.com', '+1 555-017-4488', '2000-01-15', 'Male', 'Royal Metropolitan University', 'Information Technology', 'Passed Out', 3, 'Vegan', 'Beginner', '12 Emerald Street, Metro City', '+1 555-017-2222', 'david.jpg');
