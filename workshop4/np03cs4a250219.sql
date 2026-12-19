-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 03:16 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250219`
--

-- --------------------------------------------------------

--
-- Table structure for table `Announcement`
--

CREATE TABLE `Announcement` (
  `AnnouncementID` int(11) NOT NULL,
  `CourseID` int(11) DEFAULT NULL,
  `Title` varchar(150) NOT NULL,
  `Message` text NOT NULL,
  `PostDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Announcement`
--

INSERT INTO `Announcement` (`AnnouncementID`, `CourseID`, `Title`, `Message`, `PostDate`) VALUES
(1, 1, 'CS & AI Lab Submission', 'Upload your Computer Science & AI practical assignment to the student portal before 11:59 PM.', '2026-11-30'),
(2, 4, 'English Writing & Grammar Clinic', 'Join our live peer-review workshop in Hall B to sharpen your academic essay structure and citation skills.', '2026-12-03'),
(3, NULL, 'Extended Library Study Hours', 'The Main Digital Commons and Reading Hall will remain open until midnight through final exam week.', '2026-12-05'),
(4, NULL, 'Fall Final Examinations Begin', 'Check your department timetable and download your examination admit card from the student portal.', '2026-12-12');

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `SubjectID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` text NOT NULL,
  `ImageURL` varchar(500) DEFAULT NULL,
  `Level` varchar(50) NOT NULL,
  `DurationWeeks` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `SubjectID`, `Title`, `Description`, `ImageURL`, `Level`, `DurationWeeks`) VALUES
(1, 1, 'Computer Science & Artificial Intelligence', 'Explore Java, PHP, HTML, CSS, JavaScript, and artificial intelligence modules.', 'https://img.freepik.com/premium-photo/male-programmer-working-computer-screens-with-programming-code-high-quality-photo-office_1089554-12292.jpg?w=2000', 'Beginner', 8),
(2, 2, 'Calculus & Linear Algebra', 'Core mathematical foundations covering matrices, vectors, derivatives, and integrals.', 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=1200', 'Intermediate', 10),
(3, 3, 'General Biology & Lab Science', 'Explore cell structure, genetics, and experimental laboratory methodology.', 'https://sepwin.ch/en-wAssets/img/slides/weblication/wThumbnails/16c641e9-52edef11@2048w.jpg', 'Beginner', 6),
(4, 4, 'English Literature & Academic Writing', 'Develop critical reading, grammar mastery, academic essay composition, and effective communication.', 'https://tse1.mm.bing.net/th/id/OIP.Y3mPkRQiaECqyMe7Czxa7wHaE8?w=1200', 'Intermediate', 6);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resource_catalog`
-- (See below for the actual view)
--
CREATE TABLE `course_resource_catalog` (
`CourseID` int(11)
,`CourseTitle` varchar(150)
,`SubjectName` varchar(100)
,`Level` varchar(50)
,`DurationWeeks` int(11)
,`ResourceTitle` varchar(150)
,`ResourceType` varchar(50)
);

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhones`
--

CREATE TABLE `CustomerPhones` (
  `CustomerID` varchar(10) NOT NULL,
  `PhoneNumber` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhones`
--

INSERT INTO `CustomerPhones` (`CustomerID`, `PhoneNumber`) VALUES
('C1', '9841000001'),
('C1', '9841000009'),
('C2', '9862000002');

-- --------------------------------------------------------

--
-- Table structure for table `Customers`
--

CREATE TABLE `Customers` (
  `CustomerID` varchar(10) NOT NULL,
  `CustomerName` varchar(100) NOT NULL,
  `CustomerCity` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customers`
--

INSERT INTO `Customers` (`CustomerID`, `CustomerName`, `CustomerCity`) VALUES
('C1', 'Sunita Rai', 'Kathmandu'),
('C2', 'Rajan Thapa', 'Pokhara');

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerName` varchar(100) DEFAULT NULL,
  `CustomerPhone` varchar(50) DEFAULT NULL,
  `CustomerCity` varchar(50) DEFAULT NULL,
  `ProductName` varchar(100) DEFAULT NULL,
  `Price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`OrderID`, `CustomerName`, `CustomerPhone`, `CustomerCity`, `ProductName`, `Price`) VALUES
(101, 'Sunita Rai', '9841000001', 'Kathmandu', 'Wireless Mouse', 850.00),
(102, 'Sunita Rai', '9841000001,9841000009', 'Kathmandu', 'USB-C Cable', 350.00),
(103, 'Rajan Thapa', '9862000002', 'Pokhara', 'Wireless Mouse', 850.00);

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ProductImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`, `ProductImage`) VALUES
(1, 'Wireless Mouse', 850.00, NULL),
(2, 'USB-C Cable', 350.00, NULL),
(3, 'Notebook', 120.00, NULL),
(4, 'Water Bottle', 450.00, NULL),
(5, 'Desk Lamp', 1200.00, NULL),
(6, 'Mechanical Keyboard', 4500.00, NULL),
(7, 'Laptop Stand', 1800.00, NULL),
(8, 'Ballpoint Pens (Pack of 10)', 150.00, NULL),
(9, 'Sticky Notes', 90.00, NULL),
(10, 'A4 Printer Paper', 650.00, NULL),
(11, 'Backpack', 2500.00, NULL),
(12, 'Coffee Mug', 300.00, NULL),
(13, 'Wireless Earbuds', 3200.00, NULL),
(14, 'Highlighter Set', 220.00, NULL),
(15, 'Phone Stand', 400.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `ResourceTitle` varchar(150) NOT NULL,
  `ResourceType` varchar(50) NOT NULL,
  `ResourceURL` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`ResourceID`, `CourseID`, `ResourceTitle`, `ResourceType`, `ResourceURL`) VALUES
(1, 1, 'Java & Object-Oriented Programming Notes', 'Lecture Notes', '#java-notes'),
(2, 1, 'PHP & Backend Fundamentals', 'Tutorial Guide', '#php-guide'),
(3, 1, 'HTML5, CSS3 & JavaScript Reference Guide', 'Reference Sheet', '#web-ref'),
(4, 2, 'Matrices & Vector Calculus Formula Sheet', 'PDF Summary', '#calc-sheet'),
(5, 2, 'Linear Algebra Practice Problem Set', 'Worksheet', '#algebra-practice'),
(6, 3, 'Botanical Growth Time-Lapse Video', 'Video Lecture', 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4');

-- --------------------------------------------------------

--
-- Table structure for table `Subject`
--

CREATE TABLE `Subject` (
  `SubjectID` int(11) NOT NULL,
  `SubjectName` varchar(100) NOT NULL,
  `Department` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Subject`
--

INSERT INTO `Subject` (`SubjectID`, `SubjectName`, `Department`) VALUES
(1, 'Computer Science & AI', 'School of Computing'),
(2, 'Mathematics', 'Department of Quantitative Sciences'),
(3, 'Natural Sciences', 'Department of Biological Sciences'),
(4, 'Humanities & Writing', 'Department of Communication & Arts');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Announcement`
--
ALTER TABLE `Announcement`
  ADD PRIMARY KEY (`AnnouncementID`),
  ADD KEY `fk_announcement_course` (`CourseID`);

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `fk_course_subject` (`SubjectID`);

--
-- Indexes for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD PRIMARY KEY (`CustomerID`,`PhoneNumber`);

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `fk_resource_course` (`CourseID`);

--
-- Indexes for table `Subject`
--
ALTER TABLE `Subject`
  ADD PRIMARY KEY (`SubjectID`),
  ADD UNIQUE KEY `SubjectName` (`SubjectName`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Announcement`
--
ALTER TABLE `Announcement`
  MODIFY `AnnouncementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `Resource`
--
ALTER TABLE `Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Subject`
--
ALTER TABLE `Subject`
  MODIFY `SubjectID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `course_resource_catalog`
--
DROP TABLE IF EXISTS `course_resource_catalog`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250219`@`localhost` SQL SECURITY DEFINER VIEW `course_resource_catalog`  AS SELECT `c`.`CourseID` AS `CourseID`, `c`.`Title` AS `CourseTitle`, `s`.`SubjectName` AS `SubjectName`, `c`.`Level` AS `Level`, `c`.`DurationWeeks` AS `DurationWeeks`, `r`.`ResourceTitle` AS `ResourceTitle`, `r`.`ResourceType` AS `ResourceType` FROM ((`Course` `c` join `Subject` `s` on(`c`.`SubjectID` = `s`.`SubjectID`)) join `Resource` `r` on(`c`.`CourseID` = `r`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Announcement`
--
ALTER TABLE `Announcement`
  ADD CONSTRAINT `fk_announcement_course` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `fk_course_subject` FOREIGN KEY (`SubjectID`) REFERENCES `Subject` (`SubjectID`) ON UPDATE CASCADE;

--
-- Constraints for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD CONSTRAINT `CustomerPhones_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `fk_resource_course` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
