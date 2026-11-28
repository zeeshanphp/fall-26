-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2026 at 10:15 AM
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
-- Database: `tutor`
--

-- --------------------------------------------------------

--
-- Table structure for table `hiering`
--

CREATE TABLE `hiering` (
  `hId` int(11) NOT NULL,
  `book_date` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `tutorId` varchar(20) NOT NULL,
  `studentId` varchar(20) NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hiering`
--

INSERT INTO `hiering` (`hId`, `book_date`, `description`, `status`, `tutorId`, `studentId`, `time`) VALUES
(1, '2024-01-26', 'Sunt in nihil vero e', 'Rejected', '4', '1', '13:00:00'),
(2, '2024-04-18', 'lorem ipsum', 'Approved', '1', '1', '08:00:00'),
(3, '2024-04-22', 'lorem opsujs ijoasfj ', 'Pending', '1', '1', '17:00:00'),
(4, '2024-04-22', 'lorem opsujs ijoasfj ', 'Pending', '1', '1', '15:00:00'),
(5, '2026-11-29', 'Need 2-hour session on Multivariable Calculus partial derivatives and past paper questions.', 'approved', '4', '5', '10:00:00'),
(6, '2026-11-30', 'Help required with PHP & MySQL CRUD operations and session login for semester project.', 'pending', '8', '9', '02:00:00'),
(7, '2026-12-01', 'Applied Physics circuit analysis and Kirchhoff laws numericals before midterm.', 'approved', '6', '7', '04:00:00'),
(8, '2026-12-02', 'Organic Chemistry reaction mechanisms and NMR spectroscopy revision class.', 'completed', '10', '11', '11:30:00'),
(9, '2026-12-03', 'Financial Statement Analysis ratio calculations and NPV assignment guidance.', 'pending', '12', '13', '03:00:00'),
(10, '2026-12-04', 'Molecular Biology PCR techniques and gene expression lecture notes review.', 'approved', '14', '15', '05:00:00'),
(11, '2026-12-05', 'Research paper literature review formatting and IEEE citation check.', 'completed', '16', '17', '01:00:00'),
(12, '2026-12-06', 'Responsive Bootstrap 5 navbar and dashboard card layout debugging session.', 'approved', '18', '19', '06:00:00'),
(13, '2026-12-07', 'Database ERD modeling, 3NF normalization, and complex SQL joins practice.', 'pending', '20', '21', '04:30:00'),
(14, '2026-12-08', 'Pakistan Studies constitutional history essay outline and exam preparation.', 'cancelled', '22', '23', '10:30:00'),
(15, '2026-12-09', 'Probability distributions and hypothesis testing numericals for Data Science quiz.', 'approved', '24', '25', '02:30:00'),
(16, '2026-12-10', 'Bioinformatics BLAST sequence alignment and phylogenetic tree lab help.', 'pending', '26', '27', '12:00:00'),
(17, '2026-12-11', 'Software Project Management SRS functional requirements and UML use case review.', 'approved', '28', '29', '03:30:00'),
(18, '2026-12-12', 'Thesis defense presentation slides review and spoken English fluency practice.', 'completed', '30', '31', '05:30:00'),
(19, '2026-12-13', 'Operating Systems CPU scheduling algorithms and TCP/IP subnetting lab prep.', 'pending', '32', '33', '07:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `skill_categories`
--

CREATE TABLE `skill_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skill_categories`
--

INSERT INTO `skill_categories` (`category_id`, `category_name`, `description`, `created_at`) VALUES
(1, 'Mathematics', 'Algebra, calculus, trigonometry, geometry, and statistics tutoring.', '2026-11-28 07:37:23'),
(2, 'Computer Science & IT', 'Programming, web development, databases, algorithms, and software fundamentals.', '2026-11-28 07:37:23'),
(3, 'Physics', 'Mechanics, electromagnetism, thermodynamics, optics, and modern physics.', '2026-11-28 07:37:23'),
(4, 'Chemistry', 'Organic chemistry, inorganic chemistry, physical chemistry, and lab concepts.', '2026-11-28 07:37:23'),
(5, 'Biology', 'Cell biology, genetics, human physiology, botany, and zoology.', '2026-11-28 07:37:23'),
(6, 'English Language & Literature', 'Grammar, essay writing, spoken English, comprehension, and literature.', '2026-11-28 07:37:23'),
(7, 'Urdu & Islamic Studies', 'Urdu composition, grammar, translation, and Islamic studies.', '2026-11-28 07:37:23'),
(8, 'Accounting & Finance', 'Bookkeeping, financial accounting, cost accounting, and economics.', '2026-11-28 07:37:23'),
(9, 'Business & Management', 'Marketing, management principles, entrepreneurship, and business studies.', '2026-11-28 07:37:23'),
(10, 'Web & Graphic Design', 'HTML, CSS, UI/UX basics, Photoshop, Illustrator, and digital design.', '2026-11-28 07:37:23'),
(11, 'Test & Exam Preparation', 'MDCAT, ECAT, entry tests, board exam prep, and past paper practice.', '2026-11-28 07:37:23'),
(12, 'Spoken & Exam English (IELTS/TOEFL)', 'Speaking fluency, listening, reading, writing, and exam strategies.', '2026-11-28 07:37:23');

-- --------------------------------------------------------

--
-- Table structure for table `tutor_skills`
--

CREATE TABLE `tutor_skills` (
  `skill_id` int(11) NOT NULL,
  `tutorId` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `skill_title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tutor_skills`
--

INSERT INTO `tutor_skills` (`skill_id`, `tutorId`, `category_id`, `skill_title`, `description`, `created_at`) VALUES
(1, 4, 1, 'Multivariable Calculus & Analytical Geometry', 'Limits, partial derivatives, multiple integrals, and vector calculus for BSCS/BSSE and Engineering semesters.', '2026-11-28 07:45:55'),
(2, 4, 1, 'Discrete Structures & Linear Algebra', 'Propositional logic, graph theory, matrices, eigenvalues, and vector spaces for university CS students.', '2026-11-28 07:45:55'),
(3, 6, 3, 'Applied Physics & Circuit Analysis', 'Electromagnetism, semiconductor physics, Kirchhoff laws, and lab problem solving for BS freshmen.', '2026-11-28 07:45:55'),
(4, 6, 11, 'Graduate & University Entry Test (GAT / HAT)', 'Quantitative reasoning, analytical problem solving, and subject-specific prep for MS/MPhil admissions.', '2026-11-28 07:45:55'),
(5, 8, 2, 'Full-Stack Web Engineering (PHP & MySQL)', 'Session authentication, relational database integration, REST APIs, and Final Year Project (FYP) guidance.', '2026-11-28 07:45:55'),
(6, 8, 2, 'Object-Oriented Programming (C++ & Java)', 'Encapsulation, inheritance, polymorphism, exception handling, and semester lab project mentoring.', '2026-11-28 07:45:55'),
(7, 10, 4, 'Organic & Analytical Chemistry (BS Level)', 'Spectroscopy (NMR, IR, UV), reaction mechanisms, and chromatography concepts for BS Chemistry.', '2026-11-28 07:45:55'),
(8, 10, 4, 'Biochemistry & Molecular Analysis', 'Enzyme kinetics, metabolic pathways, and lab report preparation for life sciences undergrads.', '2026-11-28 07:45:55'),
(9, 12, 8, 'Financial Statement Analysis & Corporate Finance', 'Ratio analysis, NPV/IRR capital budgeting, and cash flow modeling for BBA and BS Accounting students.', '2026-11-28 07:45:55'),
(10, 12, 9, 'Managerial Economics & Econometrics', 'Demand forecasting, regression models, and SPSS/Excel data interpretation for business majors.', '2026-11-28 07:45:55'),
(11, 14, 5, 'Molecular Biology & Genetics (BS Level)', 'Gene expression, PCR techniques, recombinant DNA technology, and research paper discussion.', '2026-11-28 07:45:55'),
(12, 14, 5, 'Microbiology & Immunology', 'Bacterial genetics, host-pathogen interactions, and diagnostic lab fundamentals for BS Bio/Biotech.', '2026-11-28 07:45:55'),
(13, 16, 6, 'Technical & Academic Research Writing', 'Thesis formatting, literature review, APA/IEEE citations, and plagiarism-free academic writing.', '2026-11-28 07:45:55'),
(14, 16, 12, 'IELTS Academic & Study Abroad Prep', 'Academic Task 1 & 2 essay evaluation, speaking fluency drills, and scholarship SOP review.', '2026-11-28 07:45:55'),
(15, 18, 10, 'Responsive Frontend with Bootstrap 5', 'Building modern mobile-friendly layouts using HTML5, CSS3, and Bootstrap components.', '2026-11-28 07:45:55'),
(16, 18, 10, 'UI/UX Prototyping with Figma', 'Wireframing, user flows, design systems, and interactive prototypes for Human-Computer Interaction (HCI).', '2026-11-28 07:45:55'),
(17, 20, 2, 'Database Systems & SQL Query Optimization', 'ERD modeling, 3NF normalization, stored procedures, indexing, and complex multi-table joins.', '2026-11-28 07:45:55'),
(18, 20, 2, 'Data Structures & Design of Algorithms', 'Trees, graphs, dynamic programming, time complexity (Big-O), and coding problem solving.', '2026-11-28 07:45:55'),
(19, 22, 7, 'Pakistan Studies & Islamic History (Compulsory BS)', 'Constitutional history, Islamic civilization, and structured answer writing for university exams.', '2026-11-28 07:45:55'),
(20, 22, 7, 'Classical & Modern Urdu Literature (BS Urdu)', 'Literary criticism, prose analysis, and research methodology for undergraduate Urdu students.', '2026-11-28 07:45:55'),
(21, 24, 1, 'Probability & Statistical Inference', 'Random variables, hypothesis testing, ANOVA, and statistical modeling for CS and Data Science.', '2026-11-28 07:45:55'),
(22, 24, 1, 'Numerical Analysis & Differential Equations', 'Root-finding methods, Runge-Kutta techniques, and MATLAB/Python numerical implementations.', '2026-11-28 07:45:55'),
(23, 26, 5, 'Bioinformatics & Sequence Alignment', 'BLAST, phylogenetic trees, protein structure databases, and computational biology basics.', '2026-11-28 07:45:55'),
(24, 26, 4, 'Environmental & Industrial Chemistry', 'Water quality analysis, green chemistry principles, and industrial process case studies.', '2026-11-28 07:45:55'),
(25, 28, 9, 'Software Project Management & Agile Scrum', 'SRS documentation, SDLC models, sprint planning, and UML diagramming for BSSE/BSCS.', '2026-11-28 07:45:55'),
(26, 28, 9, 'Digital Marketing & E-Commerce Strategy', 'SEO fundamentals, social media analytics, and business plan development for BBA capstone projects.', '2026-11-28 07:45:55'),
(27, 30, 6, 'Business Communication & Presentation Skills', 'Executive report writing, thesis defense presentation prep, and professional interview coaching.', '2026-11-28 07:45:55'),
(28, 30, 12, 'TOEFL iBT & Academic Speaking', 'Integrated speaking/writing tasks, academic listening notes, and university admission prep.', '2026-11-28 07:45:55'),
(29, 32, 2, 'Operating Systems & Computer Networks', 'Process scheduling, deadlocks, TCP/IP subnetting, routing protocols, and packet tracer labs.', '2026-11-28 07:45:55'),
(30, 32, 3, 'Digital Logic Design (DLD) & Microprocessors', 'Boolean algebra, Karnaugh maps, combinational/sequential circuits, and assembly basics.', '2026-11-28 07:45:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userId` int(11) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `role` enum('admin','tutor','student') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userId`, `fullname`, `username`, `password`, `email`, `phone`, `city`, `role`, `created_at`) VALUES
(1, 'Administrator', 'admin', '123', 'admin@gmail.com', '034342323232', 'Lahore', 'admin', '2024-01-25 12:53:58'),
(4, 'Prof. Zahid Mehmood', 'zahid_mehmood', 'zahid123', 'zahid.mehmood@gmail.com', '0300-4123501', 'Lahore', 'tutor', '2026-11-28 05:09:49'),
(5, 'Ayesha Farooq', 'ayesha_farooq', 'ayesha123', 'ayesha.farooq@gmail.com', '0301-4123502', 'Karachi', 'student', '2026-11-28 05:09:49'),
(6, 'Dr. Tariq Jamil', 'tariq_jamil', 'tariq123', 'tariq.jamil@gmail.com', '0302-4123503', 'Islamabad', 'tutor', '2026-11-28 05:09:49'),
(7, 'Zainab Bibi', 'zainab_bibi', 'zainab123', 'zainab.bibi@gmail.com', '0303-4123504', 'Rawalpindi', 'student', '2026-11-28 05:09:49'),
(8, 'Prof. Khalid Hussain', 'khalid_hussain', 'khalid123', 'khalid.hussain@gmail.com', '0304-4123505', 'Faisalabad', 'tutor', '2026-11-28 05:09:49'),
(9, 'Muhammad Saad', 'muhammad_saad', 'saad123', 'muhammad.saad@gmail.com', '0305-4123506', 'Multan', 'student', '2026-11-28 05:09:49'),
(10, 'Prof. Rubina Yasmeen', 'rubina_yasmeen', 'rubina123', 'rubina.yasmeen@gmail.com', '0306-4123507', 'Peshawar', 'tutor', '2026-11-28 05:09:49'),
(11, 'Hamza Tariq', 'hamza_tariq', 'hamza123', 'hamza.tariq@gmail.com', '0307-4123508', 'Quetta', 'student', '2026-11-28 05:09:49'),
(12, 'Prof. Nasir Abbas', 'nasir_abbas', 'nasir123', 'nasir.abbas@gmail.com', '0308-4123509', 'Sialkot', 'tutor', '2026-11-28 05:09:49'),
(13, 'Hafsa Noor', 'hafsa_noor', 'hafsa123', 'hafsa.noor@gmail.com', '0309-4123510', 'Gujranwala', 'student', '2026-11-28 05:09:49'),
(14, 'Dr. Farhan Siddiqui', 'farhan_siddiqui', 'farhan123', 'farhan.siddiqui@gmail.com', '0310-4123511', 'Hyderabad', 'tutor', '2026-11-28 05:09:49'),
(15, 'Usman Ghani', 'usman_ghani', 'usman123', 'usman.ghani@gmail.com', '0311-4123512', 'Bahawalpur', 'student', '2026-11-28 05:09:49'),
(16, 'Prof. Shumaila Naz', 'shumaila_naz', 'shumaila123', 'shumaila.naz@gmail.com', '0312-4123513', 'Sargodha', 'tutor', '2026-11-28 05:09:49'),
(17, 'Bilal Aslam', 'bilal_aslam', 'bilal123', 'bilal.aslam@gmail.com', '0313-4123514', 'Abbottabad', 'student', '2026-11-28 05:09:49'),
(18, 'Prof. Imran Qureshi', 'imran_qureshi', 'imran123', 'imran.qureshi@gmail.com', '0314-4123515', 'Mardan', 'tutor', '2026-11-28 05:09:49'),
(19, 'Maryam Batool', 'maryam_batool', 'maryam123', 'maryam.batool@gmail.com', '0315-4123516', 'Sukkur', 'student', '2026-11-28 05:09:49'),
(20, 'Dr. Kamran Rashid', 'kamran_rashid', 'kamran123', 'kamran.rashid@gmail.com', '0316-4123517', 'Gujrat', 'tutor', '2026-11-28 05:09:49'),
(21, 'Daniyal Ahmed', 'daniyal_ahmed', 'daniyal123', 'daniyal.ahmed@gmail.com', '0317-4123518', 'Sahiwal', 'student', '2026-11-28 05:09:49'),
(22, 'Prof. Samina Kausar', 'samina_kausar', 'samina123', 'samina.kausar@gmail.com', '0318-4123519', 'Swat', 'tutor', '2026-11-28 05:09:49'),
(23, 'Laiba Shakeel', 'laiba_shakeel', 'laiba123', 'laiba.shakeel@gmail.com', '0319-4123520', 'Larkana', 'student', '2026-11-28 05:09:49'),
(24, 'Prof. Waqar Younis', 'waqar_younis', 'waqar123', 'waqar.younis@gmail.com', '0320-4123521', 'Sheikhupura', 'tutor', '2026-11-28 05:09:49'),
(25, 'Taha Zubair', 'taha_zubair', 'taha123', 'taha.zubair@gmail.com', '0321-4123522', 'Jhelum', 'student', '2026-11-28 05:09:49'),
(26, 'Dr. Nadia Parveen', 'nadia_parveen', 'nadia123', 'nadia.parveen@gmail.com', '0322-4123523', 'Kasur', 'tutor', '2026-11-28 05:09:49'),
(27, 'Areeba Khalid', 'areeba_khalid', 'areeba123', 'areeba.khalid@gmail.com', '0323-4123524', 'Rahim Yar Khan', 'student', '2026-11-28 05:09:49'),
(28, 'Prof. Salman Haider', 'salman_haider', 'salman123', 'salman.haider@gmail.com', '0324-4123525', 'Okara', 'tutor', '2026-11-28 05:09:49'),
(29, 'Huzaifa Akram', 'huzaifa_akram', 'huzaifa123', 'huzaifa.akram@gmail.com', '0331-4123526', 'Mirpur', 'student', '2026-11-28 05:09:49'),
(30, 'Prof. Tahira Bano', 'tahira_bano', 'tahira123', 'tahira.bano@gmail.com', '0332-4123527', 'Muzaffarabad', 'tutor', '2026-11-28 05:09:49'),
(31, 'Eman Fatima', 'eman_fatima', 'eman123', 'eman.fatima@gmail.com', '0333-4123528', 'Dera Ghazi Khan', 'student', '2026-11-28 05:09:49'),
(32, 'Dr. Zubair Anwar', 'zubair_anwar', 'zubair123', 'zubair.anwar@gmail.com', '0334-4123529', 'Chiniot', 'tutor', '2026-11-28 05:09:49'),
(33, 'Awais Raza', 'awais_raza', 'awais123', 'awais.raza@gmail.com', '0335-4123530', 'Gilgit', 'student', '2026-11-28 05:09:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hiering`
--
ALTER TABLE `hiering`
  ADD PRIMARY KEY (`hId`);

--
-- Indexes for table `skill_categories`
--
ALTER TABLE `skill_categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `tutor_skills`
--
ALTER TABLE `tutor_skills`
  ADD PRIMARY KEY (`skill_id`),
  ADD KEY `tutorId` (`tutorId`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hiering`
--
ALTER TABLE `hiering`
  MODIFY `hId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `skill_categories`
--
ALTER TABLE `skill_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tutor_skills`
--
ALTER TABLE `tutor_skills`
  MODIFY `skill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tutor_skills`
--
ALTER TABLE `tutor_skills`
  ADD CONSTRAINT `tutor_skills_ibfk_1` FOREIGN KEY (`tutorId`) REFERENCES `users` (`userId`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tutor_skills_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `skill_categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
