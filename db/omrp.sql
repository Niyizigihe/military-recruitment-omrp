-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 01, 2024 at 05:30 PM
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
-- Database: `omrp`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `AdminID` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `AnnouncementID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` text NOT NULL,
  `UploadDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`AnnouncementID`, `Title`, `Description`, `UploadDate`) VALUES
(2, 'Recruitment Drive for 2024 Now Open!', 'Dear prospective candidates,\r\n\r\nWe are excited to announce that our recruitment drive for the year 2024 is now open! If you have a passion for serving your country and are ready to embark on a rewarding career in the armed forces, this is your opportunity.\r\n\r\nWe are looking for individuals with diverse backgrounds and skill sets to join our ranks and contribute to the defense and security of our nation. Whether you\'re interested in the Navy, Airforce, Infantry, or any other department, we welcome your application.\r\n\r\nTo apply, click on the \"Apply\" button below and submit your documents and information. The deadline for applications is 25th August 2024.\r\n\r\nWe look forward to welcoming the next generation of dedicated servicemen and women into our team.\r\n\r\nBest regards,\r\nMoD', '2024-04-23 09:00:59'),
(3, 'Itangazo ku bashaka kwinjira mu ngabo z\'u Rwanda ku basirikare bato.', 'Information security, often referred to as cybersecurity, is the practice of protecting information by mitigating information risks. It involves the implementation of various measures to ensure the confidentiality, integrity, and availability of information, as well as other properties such as authenticity, accountability, and non-repudiation. This field encompasses a wide range of strategies, technologies, and processes aimed at safeguarding data from unauthorized access, disclosure, alteration, destruction, or theft. Information security is a multifaceted discipline aimed at safeguarding data from unauthorized access, disclosure, alteration, or destruction. It encompasses the principles of confidentiality, integrity, and availability:Q2. What does Confidentiality, Integrity and Availability mean?\r\n• Confidentiality refers to the assurance that information is accessed only by authorized individuals or entities and is not disclosed to unauthorized parties. It ensures that sensitive data remains private and protected from unauthorized access or disclosure. Maintaining confidentiality is essential in preserving the secrecy and integrity of information, especially when dealing with sensitive or classified data. Confidentiality Ensures that information is accessed only by authorized individuals or entities and is protected from unauthorized disclosure. It preserves the privacy and secrecy of sensitive data.\r\n• Integrity in the context of information security refers to the trustworthiness and\r\naccuracy of data throughout its lifecycle. It ensures that data remains unaltered and retains its intended meaning and validity. Maintaining integrity involves protecting data from unauthorized modifications, deletions, or alterations, whether accidental or malicious. It ensures that data remains reliable and consistent, enabling users to trust its accuracy and authenticity. Integrity Guarantees the trustworthiness and accuracy of data throughout its lifecycle, preventing unauthorized modifications or alterations. It ensures that data remains reliable and maintains its intended meaning and validity.', '2024-05-21 10:03:47');

-- --------------------------------------------------------

--
-- Table structure for table `applicants`
--

CREATE TABLE `applicants` (
  `ApplicantID` varchar(10) NOT NULL,
  `AnnouncementID` int(11) NOT NULL,
  `NID` varchar(16) NOT NULL,
  `FirstName` varchar(100) NOT NULL,
  `LastName` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` int(10) NOT NULL,
  `Age` int(11) NOT NULL,
  `height` decimal(2,1) NOT NULL,
  `weight` int(11) NOT NULL,
  `educ_level` varchar(50) NOT NULL,
  `comb` varchar(50) NOT NULL,
  `college` varchar(50) NOT NULL,
  `province` varchar(20) NOT NULL,
  `district` varchar(50) NOT NULL,
  `sector` varchar(50) NOT NULL,
  `cell` varchar(50) NOT NULL,
  `letter` text NOT NULL,
  `Status` enum('Pending','Shortlisted','Not Shortlisted') DEFAULT 'Pending',
  `mailed` tinyint(4) NOT NULL DEFAULT 0,
  `SubmissionDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicants`
--

INSERT INTO `applicants` (`ApplicantID`, `AnnouncementID`, `NID`, `FirstName`, `LastName`, `Email`, `Phone`, `Age`, `height`, `weight`, `educ_level`, `comb`, `college`, `province`, `district`, `sector`, `cell`, `letter`, `Status`, `mailed`, `SubmissionDate`) VALUES
('4xM2IoR9U4', 2, '1200180163701060', 'Evariste ', 'Niyizigihe', 'kkkkk@gmail.com', 787303380, 30, 1.2, 10, 'Masters Degree', 'IT', 'IPRC Kigali', 'South', 'Burera', 'Kinoni', 'Ntaruka', 'Nasheze', 'Not Shortlisted', 1, '2024-04-23 14:15:00'),
('59qhIkTmis', 2, '1200180163701060', 'Evariste ', 'Niyizigihe', 'kkkkk@gmail.com', 787303380, 30, 1.2, 54, 'Masters Degree', 'IT', 'IPRC Kigali', 'South', 'Burera', 'Kinoni', 'Ntaruka', 'Nasheze', 'Pending', 1, '2024-04-23 14:17:15'),
('chkWBkMjON', 2, '1200180163701060', 'Evariste ', 'Niyizigihe', 'kkkkk@gmail.com', 787303380, 30, 1.2, 10, 'Masters Degree', 'IT', 'IPRC Kigali', 'South', 'Burera', 'Kinoni', 'Ntaruka', 'Nasheze', 'Pending', 1, '2024-04-23 14:08:32'),
('gBFRzkEaEM', 2, '2147483647', 'Evariste ', 'Niyizigihe', 'kkkkk@gmail.com', 787303380, 30, 1.5, 10, 'Advanced Diploma (A1)', 'IT', 'IPRC', 'South', 'Burera', 'Kinoni', 'Ntaruka', 'Nasheze', 'Pending', 1, '2024-04-23 14:01:01'),
('gJxHuYqwYd', 2, '2147483647', 'Evariste ', 'Niyizigihe', 'kkkkk@gmail.com', 787303380, 30, 2.0, 10, 'Advanced Diploma (A1)', 'IT', 'IPRC', 'South', 'Burera', 'Kinoni', 'Ntaruka', 'Nasheze', 'Pending', 1, '2024-04-23 13:48:17'),
('hTMm1MF6w8', 2, '1200180163701060', 'Evariste ', 'Niyizigihe', 'kkkkk@gmail.com', 787303380, 30, 1.2, 64, 'Advanced Level (A2)', 'IT', 'IPRC Kigali', 'North', 'Bugesera', 'Musha', 'Ntaruka', 'Nshaka gufatanya n\'abandi gukorera igihugu cyanjye', 'Pending', 1, '2024-05-06 19:14:52'),
('JfXvA3xRWb', 2, '1200180163701060', 'Evariste ', 'Niyizigihe', 'kkkkk@gmail.com', 787303380, 30, 1.2, 10, 'Masters Degree', 'IT', 'IPRC Kigali', 'South', 'Burera', 'Kinoni', 'Ntaruka', 'Nasheze', 'Not Shortlisted', 1, '2024-04-23 14:04:03'),
('mHQJI3zJWI', 2, '1200180163701060', 'Evariste ', 'Niyizigihe', 'kkkkk@gmail.com', 787303380, 30, 1.2, 10, 'Masters Degree', 'IT', 'IPRC Kigali', 'South', 'Burera', 'Kinoni', 'Ntaruka', 'Nasheze', 'Pending', 1, '2024-04-23 14:13:48'),
('MzEtmMZk9d', 2, '1200180163701060', 'Evariste ', 'Niyizigihe', 'kkkkk@gmail.com', 787303380, 30, 1.5, 10, 'Advanced Diploma (A1)', 'IT', 'IPRC', 'South', 'Burera', 'Kinoni', 'Ntaruka', 'Nasheze', 'Pending', 1, '2024-04-23 14:01:42'),
('R1CHzEoO09', 2, '1200180163701060', 'kkpop', 'Evaristeyes', 'furahadieudonnee1@gmail.com', 99, 30, 1.5, 54, 'Advanced Level (A2)', 'MT', 'IPRC Kigali', 'West', 'Bugesera', 'karago', 'gahini', 'okeeee', 'Pending', 1, '2024-04-24 08:54:02'),
('Wnkj2M5iRh', 2, '1200180163701060', 'Kamana', 'Patrick', 'niyizigihe16@gmail.com', 787303380, 30, 1.4, 65, 'Ordinary Level (S3)', 'ELEC', 'IPRC Kigali', 'Kigali', 'Kirehe', 'Musha', 'Gaseke', 'Nasheze kbsa', 'Shortlisted', 1, '2024-04-23 14:22:29');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `names` varchar(50) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `names`, `phone`, `email`, `subject`, `message`) VALUES
(1, 'Karamaga Jean Paul', '078876666', 'kkkkk@gmail.com', 'Gusaba ibisubizo', 'Nyabunema mudusubize'),
(2, 'Gakuba', '00000099', 'kkkkk@gmail.com', 'Gusaba ibisubizo', 'Muzadusbiza Ryari???'),
(3, '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `DocumentID` int(11) NOT NULL,
  `ApplicantID` varchar(10) NOT NULL,
  `DocumentType` varchar(50) NOT NULL,
  `DocumentFile` varchar(255) NOT NULL,
  `UploadDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`DocumentID`, `ApplicantID`, `DocumentType`, `DocumentFile`, `UploadDate`) VALUES
(1, 'Wnkj2M5iRh', 'degree', 'Wnkj2M5iRh_degree_COMMUNIQUE0001.pdf', '2024-04-23 14:22:29'),
(2, 'Wnkj2M5iRh', 'medical', 'Wnkj2M5iRh_medical_IoT Work tools.txt', '2024-04-23 14:22:29'),
(3, 'Wnkj2M5iRh', 'criminal', 'Wnkj2M5iRh_criminal_IoT Assignment 3.docx', '2024-04-23 14:22:29'),
(4, 'Wnkj2M5iRh', 'idcard', 'Wnkj2M5iRh_idcard_Evariste2.docx', '2024-04-23 14:22:29'),
(5, 'R1CHzEoO09', 'degree', 'R1CHzEoO09_degree_COMMUNIQUE0001.pdf', '2024-04-24 08:54:02'),
(6, 'R1CHzEoO09', 'medical', 'R1CHzEoO09_medical_IoT Work tools.txt', '2024-04-24 08:54:02'),
(7, 'R1CHzEoO09', 'criminal', 'R1CHzEoO09_criminal_Evariste2.docx', '2024-04-24 08:54:02'),
(8, 'R1CHzEoO09', 'idcard', 'R1CHzEoO09_idcard_IoT Assignment 3.docx', '2024-04-24 08:54:02'),
(9, 'hTMm1MF6w8', 'degree', 'hTMm1MF6w8_degree_work1.txt', '2024-05-06 19:14:52'),
(10, 'hTMm1MF6w8', 'medical', 'hTMm1MF6w8_medical_USSD Assignment 1.docx', '2024-05-06 19:14:52'),
(11, 'hTMm1MF6w8', 'criminal', 'hTMm1MF6w8_criminal_ussd workflow.pptx', '2024-05-06 19:14:52'),
(12, 'hTMm1MF6w8', 'idcard', 'hTMm1MF6w8_idcard_COMMUNIQUE0001.pdf', '2024-05-06 19:14:52');

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `FAQID` int(11) NOT NULL,
  `Question` varchar(255) NOT NULL,
  `Answer` text DEFAULT NULL,
  `UploadDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `Answered` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`FAQID`, `Question`, `Answer`, `UploadDate`, `Answered`) VALUES
(1, 'How do I apply for the army recruitment process?', 'To apply for army recruitment, you can visit our website and fill out the online application form. Ensure you meet the specified requirements and submit all necessary documents.', '2024-04-24 18:42:17', 1),
(2, 'What are the eligibility criteria for joining the army?', 'Eligibility criteria vary depending on the specific branch and role within the army. Generally, candidates must meet age, education, health, and fitness requirements. Specific details can be found on our website or by contacting a recruitment officer.', '2024-04-24 18:42:17', 1),
(3, 'Can I apply if I have a criminal record?', 'Having a criminal record may affect your eligibility for certain roles within the army. However, each case is considered individually, and some offenses may be waived depending on their severity and nature.', '2024-04-24 18:42:17', 1),
(4, 'Is there an age limit for army recruitment?', 'Yes, there is an age limit for army recruitment, which varies depending on the branch and role. Typically, candidates must be between 18 and 35 years old, although exceptions may apply in certain circumstances.', '2024-04-24 18:42:17', 1),
(5, 'What documents do I need to submit with my application?', 'Required documents may include identification, educational certificates, medical records, and any additional documents specified in the application guidelines. Ensure all documents are accurate and up to date.', '2024-04-24 18:42:17', 1),
(6, 'How long does the recruitment process take?', 'The recruitment process duration varies depending on factors such as the volume of applicants, the availability of vacancies, and the specific branch. Generally, it may take several weeks to several months to complete.', '2024-04-24 18:42:17', 1),
(7, 'Can I choose my preferred branch or role within the army?', 'Yes, applicants can indicate their preferred branch or role within the army during the application process. However, final placement is subject to availability and the candidate\'s qualifications.', '2024-04-24 18:42:17', 1),
(8, 'Is there a height or weight requirement for army recruitment?', 'Yes, there are height and weight requirements for army recruitment, which vary depending on factors such as gender, age, and role. These requirements are designed to ensure candidates can meet the physical demands of service.', '2024-04-24 18:42:17', 1),
(9, 'Are there educational requirements for army recruitment?', 'Yes, educational requirements vary depending on the specific role within the army. While some roles may require a high school diploma or equivalent, others may have more advanced educational requirements or specific qualifications.', '2024-04-24 18:42:17', 1),
(10, 'What happens after I submit my application?', 'After submitting your application, it will be reviewed by recruitment officers. If you meet the initial eligibility criteria, you may be invited for further assessments, such as medical examinations, interviews, and fitness tests.', '2024-04-24 18:42:17', 1),
(11, 'mukomereggg', 'mukomere namwe', '2024-05-26 07:57:06', 1),
(12, 'nanjye mumbwire', 'iki se', '2024-05-26 07:58:38', 0),
(13, 'fff', NULL, '2024-05-26 09:38:24', 0);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `sender` enum('user','admin') DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `session_id`, `message`, `sender`, `timestamp`) VALUES
(1, '6654491851c9d', 'hello', 'user', '2024-05-27 09:39:10'),
(2, '6654491851c9d', 'are you there?', 'user', '2024-05-27 09:39:18'),
(3, '6654491851c9d', 'not see me?', 'user', '2024-05-27 10:52:00'),
(4, '6654491851c9d', 'i see you for sure', 'admin', '2024-05-27 10:52:17'),
(5, '665465f9b6587', 'hello admin mii', 'user', '2024-05-27 10:52:55'),
(6, '665465f9b6587', 'hello, how are you?', 'admin', '2024-05-27 10:53:27'),
(7, '665465f9b6587', 'am fine, and you?', 'user', '2024-05-27 10:56:16'),
(8, '665465f9b6587', 'i am fine too', 'admin', '2024-05-27 10:56:28'),
(9, '6654491851c9d', 'okay i see', 'user', '2024-05-27 10:56:42'),
(10, '6654491851c9d', 'okay', 'admin', '2024-05-27 10:57:03'),
(11, '66546762a14cd', 'gggg', 'user', '2024-05-27 10:58:56'),
(12, '66546762a14cd', 'waguan', 'user', '2024-05-27 13:03:40'),
(13, '66546762a14cd', 'komera', 'admin', '2024-05-27 13:04:04'),
(14, '66546762a14cd', 'amakuru?', 'admin', '2024-05-27 13:04:12'),
(15, '6654491851c9d', 'jjjj', 'admin', '2024-05-27 13:40:27'),
(16, '66574a19af07b', 'hello', 'user', '2024-05-29 15:30:45'),
(17, '66574a19af07b', 'hello too', 'admin', '2024-05-29 15:30:59');

-- --------------------------------------------------------

--
-- Table structure for table `specialization`
--

CREATE TABLE `specialization` (
  `id` int(11) NOT NULL,
  `applicantID` varchar(10) NOT NULL,
  `fav_service` varchar(50) NOT NULL,
  `skills` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `specialization`
--

INSERT INTO `specialization` (`id`, `applicantID`, `fav_service`, `skills`) VALUES
(1, 'R1CHzEoO09', 'Air Force', 'Nzi karate nyinshi cyane'),
(2, 'hTMm1MF6w8', 'Special Operations Force (SOF)', 'Nzi karate');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_type` varchar(30) NOT NULL DEFAULT 'standard',
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_type`, `fname`, `lname`, `username`, `password`) VALUES
(1, 'admin', 'Evariste', 'Niyizigihe', 'niyo', '123'),
(2, 'admin', 'Fred', 'Kamugisha', 'fred', '123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`AdminID`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`AnnouncementID`);

--
-- Indexes for table `applicants`
--
ALTER TABLE `applicants`
  ADD PRIMARY KEY (`ApplicantID`),
  ADD KEY `app_ann` (`AnnouncementID`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`DocumentID`),
  ADD KEY `ApplicantID` (`ApplicantID`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`FAQID`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `specialization`
--
ALTER TABLE `specialization`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `AdminID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `AnnouncementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `DocumentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `FAQID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `specialization`
--
ALTER TABLE `specialization`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applicants`
--
ALTER TABLE `applicants`
  ADD CONSTRAINT `app_ann` FOREIGN KEY (`AnnouncementID`) REFERENCES `announcements` (`AnnouncementID`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`ApplicantID`) REFERENCES `applicants` (`ApplicantID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
