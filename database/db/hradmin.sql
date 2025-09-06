-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 26, 2025 at 01:57 PM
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
-- Database: `hradmin`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `unique_id` varchar(255) NOT NULL,
  `name` text DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` text DEFAULT NULL,
  `check_password` text DEFAULT NULL,
  `check_otp` text DEFAULT NULL,
  `role` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `digital_signature` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `unique_id`, `name`, `email`, `password`, `check_password`, `check_otp`, `role`, `created_at`, `updated_at`, `status`, `digital_signature`) VALUES
(1, 'ALP-HR-0001', 'Sandeep Singh', 'akash@alephindia.in', '$2y$10$/9wzxvhznV3VaG5uBj48X.lzd3XfUaubi4wpCveQtUeUA3VfI9T8O', '1111', NULL, '1', NULL, '2025-08-26 09:50:55', 1, 'upload/hr-signature/Sandeep Singh-HR/1756201855_Digital_Signature.png'),
(21, 'ALP-HR-0002', 'Test Sub HR', 'akashchauhan00091@gmail.com', '$2y$10$L5koV5Y90EXVAMoZVr16leIYECF2qq3068klqZy9cb2OnVEWxMJQK', '1111', '339711', '2', '2025-07-04 04:47:40', '2025-08-26 09:51:14', 1, 'upload/hr-signature/Test Sub HR-HR/1756201874_Digital_Signature.png');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `department_name` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `department_name`, `created_at`, `updated_at`) VALUES
(21, 'Operations Department', '2025-08-21 04:43:48', '2025-08-21 04:43:48'),
(22, 'Technical & Quality Department', '2025-08-21 04:43:55', '2025-08-21 04:43:55'),
(23, 'Finance Department', '2025-08-21 04:44:04', '2025-08-21 04:44:04'),
(24, 'HR & Administration Department', '2025-08-21 04:44:17', '2025-08-21 04:44:17'),
(25, 'IT Department', '2025-08-21 04:44:24', '2025-08-21 04:44:24'),
(26, 'Business Development Department', '2025-08-21 04:44:30', '2025-08-21 04:44:30'),
(27, 'Digital Marketing Department', '2025-08-21 04:44:36', '2025-08-21 04:44:36'),
(28, 'Support & General Staff', '2025-08-21 04:44:43', '2025-08-21 04:44:43');

-- --------------------------------------------------------

--
-- Table structure for table `designations`
--

CREATE TABLE `designations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `designation_name` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `job_description` longtext DEFAULT NULL,
  `salary_range` text DEFAULT NULL,
  `office_location` text DEFAULT NULL,
  `experience` text DEFAULT NULL,
  `work_scope` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `designations`
--

INSERT INTO `designations` (`id`, `designation_name`, `created_at`, `updated_at`, `department_id`, `job_description`, `salary_range`, `office_location`, `experience`, `work_scope`) VALUES
(23, 'Senior Manager (Operations Head)', '2025-08-21 04:56:58', '2025-08-26 11:25:42', 21, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Senior Manager (Operations Head)</strong> is responsible for overseeing the entire Operations and Technical functions of Aleph INDIA. Acting as the immediate authority below the Director, this role supervises the Assistant Manager – Operations, Technical Manager, and their respective teams.</p><p>The Senior Manager ensures that client projects are delivered on time, regulatory compliance processes are correctly followed, and teams operate at peak efficiency. This position also requires strategic planning, coordination across departments, escalation handling, and performance monitoring.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Departmental Leadership</td><td>Lead Operations and Technical departments, ensuring alignment with company objectives.</td></tr><tr><td>Team Supervision</td><td>Manage and guide Assistant Manager – Operations and Technical Manager.</td></tr><tr><td>Project Oversight</td><td>Ensure smooth execution of compliance and certification projects.</td></tr><tr><td>Escalation Handling</td><td>Resolve escalated issues from Assistant/Technical Managers.</td></tr><tr><td>Strategic Planning</td><td>Develop operational strategies for efficiency and quality improvement.</td></tr><tr><td>Performance Monitoring</td><td>Track KPIs and evaluate team outputs.</td></tr><tr><td>Compliance Assurance</td><td>Ensure Indian standards and regulatory compliance processes are adhered to.</td></tr><tr><td>Reporting</td><td>Report departmental progress and risks to Director.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>MBA/Engineering or equivalent.</li><li>10+ years of leadership/management experience.</li><li>Strong knowledge of Indian standards and regulatory compliance processes.</li><li>Proven ability to manage large teams across multiple functions.</li><li>Excellent analytical, decision-making, and leadership skills.</li></ul><p>To apply, send your resume to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a> or apply via LinkedIn.</p>', 'Up to INR 10,00,000/- pa', 'On-Site, Noida', 'Min 10+ years', '<p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Senior Manager (Operations Head)</strong> is responsible for overseeing the entire Operations and Technical functions of Aleph INDIA. Acting as the immediate authority below the Director, this role supervises the Assistant Manager – Operations, Technical Manager, and their respective teams.</p><p>The Senior Manager ensures that client projects are delivered on time, regulatory compliance processes are correctly followed, and teams operate at peak efficiency. This position also requires strategic planning, coordination across departments, escalation handling, and performance monitoring.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Departmental Leadership</td><td>Lead Operations and Technical departments, ensuring alignment with company objectives.</td></tr><tr><td>Team Supervision</td><td>Manage and guide Assistant Manager – Operations and Technical Manager.</td></tr><tr><td>Project Oversight</td><td>Ensure smooth execution of compliance and certification projects.</td></tr><tr><td>Escalation Handling</td><td>Resolve escalated issues from Assistant/Technical Managers.</td></tr><tr><td>Strategic Planning</td><td>Develop operational strategies for efficiency and quality improvement.</td></tr><tr><td>Performance Monitoring</td><td>Track KPIs and evaluate team outputs.</td></tr><tr><td>Compliance Assurance</td><td>Ensure Indian standards and regulatory compliance processes are adhered to.</td></tr><tr><td>Reporting</td><td>Report departmental progress and risks to Director.</td></tr></tbody></table></figure>'),
(24, 'Assistant Manager – Operations', '2025-08-21 05:01:31', '2025-08-21 08:05:33', 21, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Assistant Manager – Operations</strong> will serve as the team leader for the Operations Department, supervising Sr. Operations Executives and Operations Executives. This role demands strong leadership, regulatory knowledge, and decision-making abilities to ensure smooth execution of compliance projects. You will be responsible for planning, delegating tasks, reviewing work accuracy, and ensuring deadlines are consistently met.</p><p>As the key link between executives and top management, the Assistant Manager must also resolve escalations, provide guidance to clients on complex compliance requirements, and optimize operational workflows. You will play a vital role in training team members, maintaining quality standards, and aligning operations with Aleph INDIA’s compliance framework.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Team Leadership</td><td>Supervise and guide Sr. &amp; Jr. Operations Executives in handling client projects and documentation.</td></tr><tr><td>Regulatory Oversight</td><td>Ensure projects comply with BIS, ISI, CRS, and other regulatory requirements.</td></tr><tr><td>Decision-Making</td><td>Handle escalated issues, approve project submissions, and coordinate with management for critical decisions.</td></tr><tr><td>Client Engagement</td><td>Communicate with clients on complex compliance matters and ensure clarity on project timelines.</td></tr><tr><td>Coordination with Authorities</td><td>Lead discussions with government bodies and labs for timely project completion.</td></tr><tr><td>Process Optimization</td><td>Review operational workflows and suggest improvements for efficiency and accuracy.</td></tr><tr><td>Training &amp; Development</td><td>Provide knowledge sessions and mentoring to executives for continuous improvement.</td></tr><tr><td>Reporting</td><td>Submit weekly/monthly status reports to Technical Manager/Directors.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Bachelor’s/Master’s in Technology, Regulatory Affairs, or Operations Management.</li><li>5+ years of experience in compliance operations, with at least 2 years in a supervisory role.</li><li>Strong leadership and people management skills.</li><li>Excellent knowledge of regulatory frameworks and compliance procedures.</li><li>Strong problem-solving, decision-making, and conflict resolution skills.</li><li>High proficiency in MS Office, CRM tools, and regulatory portals.</li><li>Ability to train, mentor, and motivate teams for high performance.</li></ul><p>To apply, send your resume to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a> or apply via LinkedIn.</p>', 'Up to INR 6,00,000/- pa', 'On-Site, Noida', 'Min 5+ years', NULL),
(25, 'Sr. Operations Executive', '2025-08-21 05:15:29', '2025-08-21 08:05:11', 21, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>We are seeking a <strong>Sr. Operations Executive</strong> to oversee compliance operations, documentation, and client support across multiple regulatory projects. This role requires a detail-oriented individual who can lead operational processes, interact with government authorities and laboratories, and ensure timely delivery of certifications. You will be a key link between clients, internal teams, and external stakeholders, ensuring accuracy, efficiency, and compliance at every stage of the project lifecycle.</p><p>The Sr. Operations Executive is also expected to support junior team members, optimize workflows, and generate regular reports for management. This role is ideal for someone who enjoys problem-solving, thrives under deadlines, and can handle complex regulatory requirements with precision.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Regulatory Research &amp; Interpretation</td><td>Interpret and apply relevant certification and compliance standards (BIS, ISI, CRS, etc.) to client projects.</td></tr><tr><td>Coordination with Authorities &amp; Labs</td><td>Act as the liaison for submitting applications, ensuring accuracy and timely responses.</td></tr><tr><td>Documentation Management</td><td>Prepare, verify, and maintain records required for certification projects.</td></tr><tr><td>Project Coordination</td><td>Ensure all project milestones are achieved within deadlines; manage communication between stakeholders.</td></tr><tr><td>Client Support &amp; Guidance</td><td>Provide clients with clear step-by-step assistance through regulatory processes.</td></tr><tr><td>Process Optimization</td><td>Identify inefficiencies and propose solutions to streamline operational workflows.</td></tr><tr><td>Reporting</td><td>Draft weekly/monthly reports for management and clients, outlining project status, challenges, and updates.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Bachelor’s in Technology/Operations/Regulatory Affairs or equivalent.</li><li>3–4 years of regulatory compliance/project operations experience.</li><li>Strong documentation, organizational, and multitasking skills.</li><li>Proficiency in MS Office, CRM, and regulatory portals.</li><li>Problem-solving and adaptability in complex compliance scenarios.</li><li>Strong accountability, accuracy, and proactive follow-up.</li></ul><p>To apply, send your resume to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a> or apply via LinkedIn.</p>', 'Up to INR 4,80,000/- pa', 'On-Site, Noida', 'Min 3–4 years', NULL),
(26, 'Operations Executive', '2025-08-21 05:16:40', '2025-08-21 08:04:57', 21, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Operations Executive</strong> will be responsible for executing regulatory compliance projects, managing documentation, and coordinating with authorities, labs, and clients. This role demands attention to detail and accuracy, as even small errors in regulatory submissions can delay certifications. You will assist in end-to-end project execution while maintaining clear communication with internal teams and clients.</p><p>This position is ideal for individuals who are methodical, have strong research abilities, and enjoy supporting clients in navigating complex compliance requirements.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Regulatory Research</td><td>Conduct research on applicable regulatory requirements.</td></tr><tr><td>Authority &amp; Lab Coordination</td><td>Submit documents and applications to regulators/labs; follow up as required.</td></tr><tr><td>Documentation Support</td><td>Prepare, verify, and maintain compliance-related documents.</td></tr><tr><td>Project Tracking</td><td>Support project managers in ensuring timely completion of deliverables.</td></tr><tr><td>Client Assistance</td><td>Provide support to clients regarding compliance requirements and queries.</td></tr><tr><td>Internal Communication</td><td>Collaborate with BD, Technical, and Finance teams to align project execution.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Bachelor’s in Technology/Operations/Science or related field.</li><li>1–3 years’ experience in operations/regulatory compliance.</li><li>Strong organizational and documentation abilities.</li><li>Excellent communication skills for client and authority interaction.</li><li>Proficiency in MS Office and CRM tools.</li><li>Accountability and commitment to accuracy.</li></ul><p>To apply, send your resume to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a> or apply via LinkedIn.</p>', 'Up to INR 4,00,000/- pa', 'On-Site, Noida', 'Min 1–3 years', NULL),
(27, 'Technical Manager', '2025-08-21 05:18:45', '2025-08-21 08:04:15', 22, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Technical Manager</strong> will lead the technical and quality department, overseeing compliance testing, certification, and technical documentation. This role demands expertise in product testing standards, coordination with accredited labs, and supervision of quality engineers. You will play a strategic role in ensuring all certifications meet regulatory requirements while maintaining client satisfaction.</p><p>The Technical Manager will also be responsible for driving innovation, ensuring technical accuracy, mentoring engineers, and managing escalations. This role is best suited for individuals with deep technical knowledge, strong leadership abilities, and proven experience in regulatory compliance.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Team Leadership</td><td>Supervise Quality Engineers, assign tasks, and ensure project delivery.</td></tr><tr><td>Technical Oversight</td><td>Review and validate technical documents before submission.</td></tr><tr><td>Lab Coordination</td><td>Coordinate with BIS and accredited labs for product testing.</td></tr><tr><td>Standards Compliance</td><td>Ensure projects adhere to updated Indian and international standards.</td></tr><tr><td>Escalation Handling</td><td>Resolve client and internal escalations regarding technical issues.</td></tr><tr><td>Innovation &amp; R&amp;D</td><td>Identify improvements and new testing methods to strengthen compliance processes.</td></tr><tr><td>Training &amp; Mentoring</td><td>Guide Quality Engineers and Trainees to build strong technical expertise.</td></tr><tr><td>Reporting</td><td>Submit reports to Directors regarding technical operations and compliance status.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Bachelor’s/Master’s degree in Engineering (Electrical, Mechanical, or relevant).</li><li>6+ years in testing, quality assurance, or compliance.</li><li>Knowledge of Indian standards and regulatory compliance processes.</li><li>Strong leadership, mentoring, and problem-solving skills.</li><li>High attention to detail and accuracy.</li><li>Excellent technical documentation skills.</li></ul><p>To apply, send your resume to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a> or apply via LinkedIn.</p>', 'Up to INR 7,20,000/- pa', 'On-Site, Noida', 'Min 6+ years', NULL),
(28, 'Sr. Quality Engineer', '2025-08-21 05:20:22', '2025-08-21 08:03:49', 22, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Sr. Quality Engineer</strong> will be responsible for managing product testing, preparing compliance reports, and ensuring adherence to Indian standards. Acting as a bridge between clients, labs, and internal teams, this role requires accuracy, deep technical knowledge, and strong coordination abilities.</p><p>You will also review reports prepared by junior engineers, troubleshoot technical challenges, and ensure timely completion of testing activities. This role is suitable for engineers who enjoy technical problem-solving and are keen on ensuring world-class compliance standards.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Product Testing</td><td>Coordinate and supervise testing activities with labs.</td></tr><tr><td>Documentation</td><td>Prepare and review technical documents, test reports, and compliance files.</td></tr><tr><td>Standards Implementation</td><td>Apply relevant Indian and international standards to projects.</td></tr><tr><td>Client Support</td><td>Provide technical clarifications and guidance to clients.</td></tr><tr><td>Training</td><td>Mentor junior engineers and trainees on technical tasks.</td></tr><tr><td>Reporting</td><td>Submit regular updates to the Technical Manager.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Bachelor’s in Engineering (Electrical/Mechanical preferred).</li><li>3–4 years of testing/quality experience.</li><li>Knowledge of Indian standards and regulatory compliance processes.</li><li>Strong problem-solving and analytical abilities.</li></ul><p>High accuracy in technical documentation.</p><p>To apply, send your resume to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a> or apply via LinkedIn.</p>', 'Up to INR 4,80,000/- pa', 'On-Site, Noida', 'Min 3–4 years', NULL),
(29, 'Quality Engineer', '2025-08-21 05:21:23', '2025-08-21 08:03:36', 22, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Quality Engineer</strong> will execute product testing activities, prepare technical documentation, and support compliance submissions. This role demands precision, technical knowledge, and effective coordination with laboratories and clients.</p><p>You will be accountable for ensuring that projects meet technical standards, assisting senior engineers, and learning advanced compliance procedures. This position provides an excellent foundation for engineers looking to specialize in regulatory testing and quality assurance.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Product Testing</td><td>Conduct tests in collaboration with labs and document results.</td></tr><tr><td>Documentation</td><td>Prepare test reports and compliance documents.</td></tr><tr><td>Standards Application</td><td>Apply technical standards accurately in project execution.</td></tr><tr><td>Support Role</td><td>Assist Sr. Engineers in client projects and technical troubleshooting.</td></tr><tr><td>Continuous Learning</td><td>Stay updated on evolving testing standards and certifications.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Bachelor’s in Engineering (Electrical/Mechanical).</li><li>1–3 years of experience in product testing or compliance.</li><li>Knowledge of Indian standards and regulatory compliance processes.</li><li>Strong technical writing and documentation skills.</li><li>Detail-oriented with strong coordination ability.</li></ul><p>To apply, send your resume to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a> or apply via LinkedIn.</p>', 'Up to INR 3,60,000/- pa', 'On-Site, Noida', 'Min 1–3 years', NULL),
(30, 'Quality Engineer Trainee', '2025-08-21 05:22:47', '2025-08-21 08:03:25', 22, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Quality Engineer Trainee</strong> will support testing, documentation, and compliance submissions under the guidance of senior engineers. This entry-level role is ideal for fresh engineering graduates eager to start their career in regulatory compliance and technical certification.</p><p>The role provides hands-on exposure to compliance testing, documentation, and client interaction, with ample opportunity to learn from senior team members.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Support Testing</td><td>Assist in test procedures and sample preparation.</td></tr><tr><td>Documentation</td><td>Prepare basic reports and maintain compliance files.</td></tr><tr><td>Learning &amp; Development</td><td>Undergo training in technical standards and compliance.</td></tr><tr><td>Client Interaction</td><td>Provide basic updates to clients under supervision.</td></tr><tr><td>Reporting</td><td>Submit daily/weekly progress to Sr. Engineers.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Bachelor’s in Engineering (Electrical/Mechanical).</li><li>Fresher with willingness to learn regulatory compliance.</li><li>Knowledge of Indian standards and regulatory compliance processes.</li><li>Strong interest in quality and testing.</li><li>Good documentation and analytical skills.</li><li>Ability to adapt and learn quickly in a professional environment.</li></ul><p>To apply, send your resume to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a> or apply via LinkedIn.</p>', 'Up to INR 2,40,000/- pa', 'On-Site, Noida', 'Fresher', NULL),
(31, 'Finance Manager', '2025-08-21 05:28:00', '2025-08-21 08:03:12', 23, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Finance Manager</strong> will be responsible for overseeing financial planning, analysis, and compliance across the organization. This includes budgeting, cash flow management, audits, and financial reporting. You will also ensure compliance with taxation and statutory obligations while providing financial insights to support decision-making by the senior management team.</p><p>As the leader of the Finance Department, you will manage the finance team, coordinate with external auditors and regulatory authorities, and drive improvements in financial systems and processes. This role requires strong analytical, leadership, and problem-solving skills.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Budgeting &amp; Forecasting</td><td>Develop and monitor annual budgets and financial forecasts.</td></tr><tr><td>Financial Reporting</td><td>Prepare monthly, quarterly, and annual financial reports for management.</td></tr><tr><td>Compliance</td><td>Ensure compliance with GST, TDS, Income Tax, and other statutory requirements.</td></tr><tr><td>Cash Flow Management</td><td>Monitor and manage cash flow to maintain financial stability.</td></tr><tr><td>Audit Management</td><td>Coordinate with auditors for statutory and internal audits.</td></tr><tr><td>Financial Analysis</td><td>Provide insights into profitability, cost management, and risk control.</td></tr><tr><td>Team Leadership</td><td>Supervise finance executives and trainees.</td></tr><tr><td>Process Improvement</td><td>Implement financial systems and best practices for efficiency.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>CA/MBA (Finance) or equivalent qualification.</li><li>6+ years of experience in financial management.</li><li>Strong knowledge of taxation, statutory compliance, and audits.</li><li>Advanced proficiency in MS Excel, Tally, and ERP systems.</li><li>Leadership, problem-solving, and analytical decision-making.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 7,00,000/- pa', 'On-Site, Noida', 'Min 6+ years', NULL),
(32, 'Sr. Finance Executive/Accountant', '2025-08-21 05:29:12', '2025-08-21 08:03:01', 23, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Sr. Finance Executive/Accountant</strong> will manage day-to-day accounting, financial reconciliations, and compliance filings. This role requires a detail-oriented professional with strong knowledge of taxation, statutory compliance, and reporting. You will work closely with the Finance Manager to ensure accuracy in financial data and timely submissions of regulatory requirements.</p><p>This position also involves mentoring junior finance executives, managing vendor payments, and preparing MIS reports.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Accounting Management</td><td>Maintain books of accounts and ensure accuracy of financial records.</td></tr><tr><td>Tax Compliance</td><td>Prepare and file GST, TDS, and other statutory returns.</td></tr><tr><td>Reconciliation</td><td>Conduct monthly bank and vendor reconciliations.</td></tr><tr><td>Financial Reports</td><td>Assist in preparing MIS and financial summaries for management.</td></tr><tr><td>Vendor Payments</td><td>Process vendor bills, verify documentation, and ensure timely payment.</td></tr><tr><td>Support Audits</td><td>Assist auditors with required documentation and clarifications.</td></tr><tr><td>Team Support</td><td>Mentor finance executives and trainees.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>CA Inter/MBA (Finance)/M.Com preferred.</li><li>3–4 years of accounting/finance experience.</li><li>Knowledge of Indian taxation and compliance processes.</li><li>Strong attention to detail and accuracy.</li><li>Proficiency in Tally, Excel, and ERP software.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 4,80,000/- pa', 'On-Site, Noida', 'Min 3–4 years', NULL),
(33, 'Finance Executive / Accounts Executive', '2025-08-21 05:30:23', '2025-08-21 08:02:50', 23, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Finance Executive</strong> will handle daily bookkeeping, invoices, and tax compliance tasks. You will work closely with the Sr. Finance Executive and Finance Manager to ensure accurate accounting and timely submission of statutory requirements. This role is suited for individuals who have strong numerical skills and a passion for finance and compliance.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Bookkeeping</td><td>Record daily financial transactions in Tally/ERP.</td></tr><tr><td>Invoicing</td><td>Generate client invoices and verify vendor bills.</td></tr><tr><td>Tax Filing Support</td><td>Assist in GST, TDS, and other return filings.</td></tr><tr><td>Reconciliation</td><td>Perform bank and ledger reconciliations.</td></tr><tr><td>Documentation</td><td>Maintain finance and tax-related files for audits.</td></tr><tr><td>Support MIS</td><td>Prepare expense reports and assist in MIS preparation.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>B.Com/M.Com or equivalent.</li><li>1–3 years of finance/accounting experience.</li><li>Knowledge of Indian taxation and compliance processes.</li><li>Proficiency in Tally, Excel, and accounting software.</li><li>Strong organizational skills with accuracy and accountability.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 3,60,000/- pa', 'On-Site, Noida', 'Min 1–3 years', NULL),
(34, 'Finance Executive Trainee', '2025-08-21 05:31:13', '2025-08-21 08:02:41', 23, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Finance Executive Trainee</strong> will support finance executives in daily accounting, invoicing, and compliance tasks. This entry-level role is designed to provide exposure to financial operations, statutory compliance, and audit preparation under the guidance of senior team members.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Accounting Support</td><td>Assist in recording financial entries.</td></tr><tr><td>Invoice Processing</td><td>Support invoice generation and verification.</td></tr><tr><td>Compliance Learning</td><td>Learn GST, TDS, and other compliance processes.</td></tr><tr><td>Reconciliation Support</td><td>Assist in bank and ledger reconciliations.</td></tr><tr><td>Documentation</td><td>Help in maintaining finance files and audit records.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>B.Com or equivalent.</li><li>Fresher with an interest in finance and compliance.</li><li>Knowledge of Indian taxation and compliance processes (preferred).</li><li>Proficiency in MS Excel and basic accounting software.</li><li>Eagerness to learn and adapt quickly.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 2,40,000/- pa', 'On-Site, Noida', 'Fresher', NULL),
(35, 'HR Manager', '2025-08-21 05:34:25', '2025-08-21 08:02:30', 24, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>HR Manager</strong> will lead all HR functions including recruitment, performance management, employee engagement, policy implementation, and compliance. This role demands a strategic thinker with strong leadership skills to align HR practices with organizational goals. You will serve as a bridge between employees and management, fostering a culture of growth, accountability, and compliance with labor laws.</p><p>The HR Manager will also oversee administrative functions, ensuring smooth office operations, vendor management, and compliance with statutory requirements.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Recruitment &amp; Onboarding</td><td>Develop hiring strategies, conduct interviews, and oversee onboarding.</td></tr><tr><td>Policy Implementation</td><td>Ensure HR policies are updated and communicated.</td></tr><tr><td>Payroll Management</td><td>Oversee payroll processing, salary disbursement, and compliance with statutory deductions.</td></tr><tr><td>Employee Engagement</td><td>Drive engagement initiatives, feedback sessions, and retention programs.</td></tr><tr><td>Performance Management</td><td>Oversee appraisals, KRAs, and competency mapping.</td></tr><tr><td>Statutory Compliance</td><td>Ensure compliance with PF, ESIC, labor laws, and HR audits.</td></tr><tr><td>Administration Oversight</td><td>Manage office administration, vendor coordination, and facilities.</td></tr><tr><td>Training &amp; Development</td><td>Identify skill gaps and arrange training programs.</td></tr><tr><td>Reporting</td><td>Provide HR analytics and workforce reports to management.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>MBA/PGDM in HR or related field.</li><li>6+ years of HR management experience.</li><li>Strong knowledge of Indian labor laws and compliance.</li><li>Excellent communication and people management skills.</li><li>Ability to lead employee engagement and cultural initiatives.</li><li>Proficiency in HRMS, MS Office, and payroll software.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 6,60,000/- pa', 'On-Site, Noida', 'Min 6+ years', NULL),
(36, 'HR Executive', '2025-08-21 05:35:18', '2025-08-21 08:02:18', 24, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>HR Executive</strong> will support daily HR operations including recruitment, onboarding, payroll, compliance, and employee engagement. You will be the first point of contact for employees on HR-related queries and play a critical role in maintaining workforce satisfaction and compliance with HR policies.</p><p>This role requires an organized professional with excellent interpersonal skills and a passion for people development.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Recruitment</td><td>Source, screen, and schedule interviews.</td></tr><tr><td>Onboarding</td><td>Conduct inductions and maintain employee records.</td></tr><tr><td>Payroll Support</td><td>Assist in salary processing, attendance management, and compliance with statutory deductions.</td></tr><tr><td>Compliance Support</td><td>Assist in PF, ESIC, and statutory filings.</td></tr><tr><td>Employee Engagement</td><td>Support engagement events and feedback initiatives.</td></tr><tr><td>Documentation</td><td>Maintain HR records, offer letters, and contracts.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>MBA/PGDM in HR or Graduate with relevant experience.</li><li>1–3 years of HR experience.</li><li>Knowledge of Indian labor laws and compliance.</li><li>Excellent interpersonal and organizational skills.</li><li>Proficiency in MS Office and HRMS tools.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 3,60,000/- pa', 'On-Site, Noida', 'Min 1–3 years', NULL),
(37, 'Executive Assistant', '2025-08-21 05:36:07', '2025-08-21 08:02:05', 24, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Executive Assistant</strong> will be responsible for ensuring smooth office operations, vendor management, facility upkeep, and administrative support. This role requires a proactive individual who can manage multiple tasks, coordinate with internal teams, and handle day-to-day office administration efficiently.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Office Administration</td><td>Oversee office maintenance, supplies, and facilities.</td></tr><tr><td>Vendor Management</td><td>Liaise with vendors for procurement and services.</td></tr><tr><td>Documentation</td><td>Maintain administrative records and files.</td></tr><tr><td>Event Support</td><td>Assist HR in organizing employee events and meetings.</td></tr><tr><td>Travel &amp; Logistics</td><td>Manage travel bookings and logistics for staff.</td></tr><tr><td>Compliance Support</td><td>Ensure administrative compliance as per company policies.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Graduate in any discipline.</li><li>1–2 years of administrative experience preferred.</li><li>Strong organizational and multitasking skills.</li><li>Basic knowledge of vendor and facilities management.</li><li>Proficiency in MS Office.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 3,00,000/- pa', 'On-Site, Noida', 'Min 1–2 years', NULL),
(38, 'IT Manager/Sr Web Developer', '2025-08-21 05:37:57', '2025-08-21 08:01:52', 25, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>IT Manager/Sr Web Devloper</strong> will oversee all IT infrastructure, software systems, cybersecurity, and digital transformation initiatives. This role involves managing IT policies, maintaining system security, implementing ERP/CRM tools, and ensuring smooth technology operations across the organization. You will also lead IT projects that improve efficiency and security while managing IT staff and external vendors.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>IT Infrastructure Management</td><td>Oversee servers, networks, and hardware to ensure uptime.</td></tr><tr><td>Cybersecurity</td><td>Implement policies for data security, firewalls, and user access controls.</td></tr><tr><td>Software &amp; ERP Systems</td><td>Deploy and manage ERP, CRM, and HRMS systems.</td></tr><tr><td>IT Policies</td><td>Develop and enforce IT usage policies and SOPs.</td></tr><tr><td>Vendor Management</td><td>Coordinate with IT vendors for procurement and services.</td></tr><tr><td>IT Projects</td><td>Lead digital initiatives to improve business operations.</td></tr><tr><td>Team Leadership</td><td>Supervise IT Executives and Trainees.</td></tr><tr><td>Reporting</td><td>Provide regular IT updates and risk assessments to management.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>B.Tech/MCA in Computer Science, IT, or related field.</li><li>6+ years of IT management experience.</li><li>Strong knowledge of IT infrastructure, ERP, and cybersecurity.</li><li>Leadership and vendor management skills.</li><li>Proficiency in network and system administration.</li><li>Problem-solving and project management skills.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 7,00,000/- pa', 'On-Site, Noida', 'Min 6+ years', NULL),
(39, 'IT Executive/Web Developer', '2025-08-21 05:39:04', '2025-08-21 08:01:38', 25, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Web Developer</strong> will be responsible for maintaining day-to-day IT operations including troubleshooting, user support, and system monitoring. This role requires hands-on experience in IT systems, networking, and security protocols to ensure smooth functioning of office technology.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>IT Support</td><td>Provide technical support for hardware, software, and network issues.</td></tr><tr><td>Troubleshooting</td><td>Resolve IT-related queries of employees promptly.</td></tr><tr><td>System Maintenance</td><td>Monitor and maintain systems, backups, and updates.</td></tr><tr><td>Network Monitoring</td><td>Ensure network stability and resolve connectivity issues.</td></tr><tr><td>Documentation</td><td>Maintain IT logs, software licenses, and inventory.</td></tr><tr><td>Cybersecurity Support</td><td>Assist in implementing IT security policies.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>BCA/B.Tech/MCA in IT/Computer Science.</li><li>1–3 years of IT support experience.</li><li>Knowledge of IT infrastructure, networking, and security.</li><li>Strong problem-solving and troubleshooting abilities.</li><li>Good communication and coordination skills.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 3,60,000/- pa', 'On-Site, Noida', 'Min 1–3 years', NULL),
(40, 'IT Trainee', '2025-08-21 05:40:03', '2025-08-21 08:01:21', 25, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>IT Trainee</strong> will assist the IT team in system support, troubleshooting, and maintaining office IT infrastructure. This entry-level position is ideal for fresh graduates who wish to build their career in IT management and support.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>IT Support</td><td>Assist in troubleshooting hardware/software issues.</td></tr><tr><td>System Setup</td><td>Help configure systems, accounts, and basic IT tools.</td></tr><tr><td>Documentation</td><td>Maintain records of IT assets and support activities.</td></tr><tr><td>Learning</td><td>Gain exposure to networking, security, and ERP systems.</td></tr><tr><td>Team Support</td><td>Assist IT executives in day-to-day IT operations.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>BCA/B.Tech/MCA or equivalent.</li><li>Fresher with strong interest in IT systems.</li><li>Knowledge of computer hardware/software basics.</li><li>Eagerness to learn IT infrastructure and cybersecurity.</li><li>Strong analytical and problem-solving ability.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 2,40,000/- pa', 'On-Site, Noida', 'Fresher', NULL);
INSERT INTO `designations` (`id`, `designation_name`, `created_at`, `updated_at`, `department_id`, `job_description`, `salary_range`, `office_location`, `experience`, `work_scope`) VALUES
(41, 'Sr. Business Development Manager', '2025-08-21 05:54:19', '2025-08-21 08:01:07', 26, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Sr. Business Development Manager</strong> will lead and oversee the business development function, driving client acquisition, building long-term partnerships, and ensuring revenue growth. This role requires strategic planning, strong client engagement, and leadership to guide BD Managers and Executives.</p><p>As a senior leader in BD, you will represent Aleph INDIA in high-level negotiations, build corporate partnerships, and ensure that the BD function contributes directly to overall organizational goals.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><thead><tr><th><strong>Responsibility/Task</strong></th><th><strong>Details</strong></th></tr></thead><tbody><tr><td>Strategic Planning</td><td>Develop BD strategies aligned with company growth targets.</td></tr><tr><td>Revenue Growth</td><td>Ensure achievement of monthly/annual sales targets.</td></tr><tr><td>Client Acquisition</td><td>Lead efforts to secure large corporate and institutional clients.</td></tr><tr><td>Team Leadership</td><td>Mentor BD Managers, Executives, and Trainees.</td></tr><tr><td>Partnership Building</td><td>Establish strategic alliances with industry partners.</td></tr><tr><td>Market Insights</td><td>Identify emerging opportunities and regulatory trends.</td></tr><tr><td>Reporting</td><td>Provide BD performance reports to Senior Management.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>MBA in Marketing/Sales or equivalent.</li><li>8+ years of experience in business development, with leadership exposure.</li><li>Strong knowledge of Indian standards and regulatory compliance processes.</li><li>Excellent negotiation, communication, and networking skills.</li><li>Proven track record in achieving sales targets.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 9,00,000/- pa', 'On-Site, Noida', 'Min 8+ years', NULL),
(42, 'Business Development Manager', '2025-08-21 05:55:12', '2025-08-21 08:00:55', 26, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Business Development Manager</strong> will be responsible for driving business growth, expanding the client base, and ensuring consistent revenue generation. This role involves developing strategic business plans, nurturing client relationships, and leading a team of BD Executives to achieve targets.</p><p>As a senior leader, you will represent Aleph INDIA in client meetings, industry events, and regulatory discussions, ensuring that the company is positioned as the preferred compliance partner for Indian and international clients.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Business Strategy</td><td>Develop and execute strategies to drive business growth.</td></tr><tr><td>Client Acquisition</td><td>Identify and acquire new clients through networking and outreach.</td></tr><tr><td>Revenue Targets</td><td>Achieve monthly and annual revenue goals.</td></tr><tr><td>Team Leadership</td><td>Supervise and mentor BD Executives.</td></tr><tr><td>Market Research</td><td>Track regulatory changes and identify business opportunities.</td></tr><tr><td>Client Relationship Management</td><td>Maintain long-term relationships with key clients.</td></tr><tr><td>Proposal &amp; Negotiations</td><td>Prepare proposals and lead negotiations for large accounts.</td></tr><tr><td>Reporting</td><td>Submit sales performance and pipeline reports to management.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>MBA in Sales/Marketing or equivalent.</li><li>6+ years of experience in business development.</li><li>Strong knowledge of Indian standards and regulatory compliance processes.</li><li>Excellent negotiation, communication, and leadership skills.</li><li>Proven ability to achieve revenue targets and build client networks.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 7,20,000/- pa', 'On-Site, Noida', 'Min 6+ years', NULL),
(43, 'Business Development Executive', '2025-08-21 05:56:09', '2025-08-21 08:00:47', 26, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Business Development Executive</strong> will support client acquisition, relationship management, and business expansion activities. This role requires a motivated individual with excellent communication skills to identify opportunities, convert leads, and maintain strong client engagement.</p><p>You will play a critical role in achieving business targets and building Aleph INDIA’s reputation as a trusted compliance partner.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Lead Generation</td><td>Identify and pursue potential clients through calls, emails, and networking.</td></tr><tr><td>Client Engagement</td><td>Build relationships with prospective clients and maintain regular follow-ups.</td></tr><tr><td>Proposal Preparation</td><td>Draft and share proposals with clients in coordination with Operations/Technical teams.</td></tr><tr><td>Targets</td><td>Meet monthly/quarterly revenue targets.</td></tr><tr><td>Market Research</td><td>Keep updated on regulatory developments and industry needs.</td></tr><tr><td>Coordination</td><td>Work with Operations and Technical teams for client project alignment.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>MBA/Graduate in Marketing, Sales, or related field.</li><li>1–3 years of business development experience (B2B preferred).</li><li>Knowledge of Indian standards and regulatory compliance processes.</li><li>Strong persuasion and communication skills.</li><li>Proficiency in MS Office and CRM software.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 3,60,000/- pa', 'On-Site, Noida', 'Min 1–3 years', NULL),
(44, 'Business Development Trainee', '2025-08-21 05:57:01', '2025-08-21 08:00:39', 26, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Business Development Trainee</strong> will assist the BD team in lead generation, client communication, and proposal preparation. This entry-level role provides exposure to B2B business development and compliance industry dynamics, offering a strong foundation for a career in business development.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Lead Support</td><td>Assist in identifying and qualifying leads.</td></tr><tr><td>Client Communication</td><td>Support BD executives in follow-up calls and emails.</td></tr><tr><td>Proposal Assistance</td><td>Help prepare proposals and presentations.</td></tr><tr><td>Documentation</td><td>Maintain client databases and records.</td></tr><tr><td>Learning</td><td>Gain exposure to compliance industry and BD practices.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Graduate/MBA (pursuing or fresher).</li><li>Strong interest in business development and client relationship management.</li><li>Knowledge of Indian standards and regulatory compliance processes (preferred).</li><li>Good communication and organizational skills.</li><li>Proficiency in MS Office.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 2,40,000/- pa', 'On-Site, Noida', 'Fresher', NULL),
(45, 'Digital Marketing Manager', '2025-08-21 06:04:04', '2025-08-21 08:00:29', 27, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Digital Marketing Manager</strong> will lead the company’s online marketing strategy, brand positioning, and digital campaigns. This role requires expertise in SEO, SEM, content marketing, social media, and analytics to drive digital visibility and generate leads. You will also oversee the performance of the marketing team, collaborate with business development teams, and ensure marketing efforts align with Aleph INDIA’s growth goals.</p><p>As a leader, you will design campaigns, monitor KPIs, and implement innovative digital strategies to increase engagement and business inquiries.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Strategy Development</td><td>Design and implement digital marketing strategies aligned with business goals.</td></tr><tr><td>SEO &amp; SEM</td><td>Manage SEO strategies, Google Ads, and search campaigns.</td></tr><tr><td>Content Marketing</td><td>Supervise content creation for blogs, website, and social media.</td></tr><tr><td>Social Media Management</td><td>Build engagement across LinkedIn, Facebook, Twitter, and other platforms.</td></tr><tr><td>Analytics</td><td>Track and analyze campaign performance using analytics tools.</td></tr><tr><td>Team Leadership</td><td>Supervise digital executives and interns.</td></tr><tr><td>Collaboration</td><td>Work with BD and Operations for lead conversion campaigns.</td></tr><tr><td>Reporting</td><td>Share campaign performance reports with management.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>MBA/Graduate in Marketing or related field.</li><li>5+ years of digital marketing experience.</li><li>Strong knowledge of SEO, SEM, Google Analytics, and social media tools.</li><li>Leadership and project management skills.</li><li>Excellent content and communication skills.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 6,60,000/- pa', 'On-Site, Noida', 'Min 5+ years', NULL),
(46, 'Digital Marketing Executive', '2025-08-21 06:05:28', '2025-08-21 08:00:18', 27, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Digital Marketing Executive</strong> will execute online marketing campaigns, manage social media accounts, and support SEO/SEM activities. You will be responsible for creating engaging content, running ads, and analyzing digital campaign performance.</p><p>This role requires creativity, strong technical understanding of digital platforms, and the ability to multitask across different campaigns.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Campaign Execution</td><td>Implement digital campaigns across channels.</td></tr><tr><td>SEO &amp; SEM</td><td>Optimize website content and run PPC campaigns.</td></tr><tr><td>Social Media</td><td>Manage daily social media posts and engagement.</td></tr><tr><td>Content Creation</td><td>Create blogs, creatives, and email campaigns.</td></tr><tr><td>Analytics</td><td>Monitor campaign data and prepare performance reports.</td></tr><tr><td>Collaboration</td><td>Work with Marketing Manager and BD teams.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Graduate/MBA in Marketing or relevant field.</li><li>1–3 years of experience in digital marketing.</li><li>Knowledge of SEO, SEM, content, and social media marketing.</li><li>Proficiency in Google Analytics, Ads, and MS Office.</li><li>Creative and analytical mindset.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 3,60,000/- pa', 'On-Site, Noida', 'Min 1–3 years', NULL),
(47, 'Digital Marketing Trainee', '2025-08-21 06:06:16', '2025-08-21 06:06:16', 27, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Digital Marketing Trainee</strong> will support the digital marketing team in campaign execution, content creation, and analytics. This entry-level role is designed to provide practical experience in SEO, social media management, and digital advertising.</p><p>You will assist the marketing executives and manager in implementing campaigns and tracking results, while developing skills to build a career in digital marketing.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Campaign Support</td><td>Assist in executing digital campaigns.</td></tr><tr><td>Content Assistance</td><td>Help create social media posts, blogs, and emailers.</td></tr><tr><td>SEO Basics</td><td>Support optimization of website and blog content.</td></tr><tr><td>Social Media</td><td>Assist in daily social media posting and monitoring.</td></tr><tr><td>Learning</td><td>Gain hands-on experience with digital tools and strategies.</td></tr></tbody></table></figure><p>&nbsp;</p><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Graduate/MBA (pursuing or fresher).</li><li>Strong interest in digital marketing and content creation.</li><li>Basic knowledge of SEO, social media, and online ads.</li><li>Good communication and creativity.</li><li>Eagerness to learn digital tools.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 2,40,000/- pa', 'On-Site, Noida', 'Fresher', NULL),
(48, 'Field Manager', '2025-08-21 06:08:14', '2025-08-21 08:00:07', 28, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Field Manager</strong> will be responsible for managing field operations, coordinating with clients, ensuring timely inspections, and overseeing compliance-related site activities. This role requires frequent travel, strong operational knowledge, and the ability to manage field staff effectively.</p><p>The Field Manager ensures that on-ground activities meet compliance standards, project timelines, and client expectations while maintaining clear reporting to the Operations Department.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><thead><tr><th><strong>Responsibility/Task</strong></th><th><strong>Details</strong></th></tr></thead><tbody><tr><td>Field Operations</td><td>Oversee and manage compliance inspections and audits on-site.</td></tr><tr><td>Client Coordination</td><td>Act as client POC during field visits and inspections.</td></tr><tr><td>Team Supervision</td><td>Lead field staff and ensure task completion.</td></tr><tr><td>Reporting</td><td>Submit daily/weekly reports to Operations Department.</td></tr><tr><td>Compliance</td><td>Ensure adherence to Indian standards and regulatory compliance processes in field work.</td></tr><tr><td>Travel Management</td><td>Manage travel logistics for site visits across India.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Graduate/Engineering background preferred.</li><li>4+ years of field operations/inspection management experience.</li><li>Strong knowledge of Indian standards and compliance requirements.</li><li>Ability to travel frequently across India.</li><li>Strong communication and reporting skills.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 4,80,000/- pa', 'On-Site, Noida', 'Min 4+ years', NULL),
(49, 'Front Desk Executive', '2025-08-21 06:15:53', '2025-08-21 07:59:57', 28, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Front Desk Executive</strong> will be responsible for managing reception duties, welcoming visitors, handling calls, and supporting basic administrative tasks. This role requires a professional, approachable, and well-organized individual with strong communication skills to serve as the first point of contact for clients and guests.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Reception Management</td><td>Greet and assist visitors, clients, and staff professionally.</td></tr><tr><td>Call Handling</td><td>Answer and transfer calls; manage front desk inquiries.</td></tr><tr><td>Visitor Records</td><td>Maintain visitor log and ensure security protocols are followed.</td></tr><tr><td>Administrative Support</td><td>Assist with filing, document handling, and courier management.</td></tr><tr><td>Meeting Coordination</td><td>Support scheduling and arrangements for client/management meetings.</td></tr><tr><td>Office Presentation</td><td>Ensure reception and front office area are well-maintained.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Graduate in any discipline.</li><li>1–2 years’ experience in front desk or customer-facing roles.</li><li>Excellent communication and presentation skills.</li><li>Proficiency in MS Office.</li><li>Professional approach and multitasking ability.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 2,80,000/- pa', 'On-Site, Noida', 'Min 1–2 years', NULL),
(50, 'Office Assistant', '2025-08-21 06:16:43', '2025-08-21 07:59:48', 28, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Office Assistant</strong> will provide general office support including filing, document handling, and assisting staff with administrative and operational tasks. This role requires a dependable and organized individual who can handle multiple support tasks efficiently.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Documentation Support</td><td>Assist in filing, scanning, and maintaining records.</td></tr><tr><td>Courier Handling</td><td>Manage incoming and outgoing mail/packages.</td></tr><tr><td>Administrative Assistance</td><td>Support HR/Admin team in daily operations.</td></tr><tr><td>Office Maintenance</td><td>Help maintain cleanliness and order in office premises.</td></tr><tr><td>Errands</td><td>Perform tasks such as purchasing supplies or coordinating logistics.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>10+2/Graduate.</li><li>Experience in office support preferred; freshers may apply.</li><li>Good organizational and time management skills.</li><li>Basic computer knowledge (MS Office).</li><li>Dependable and proactive attitude.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 2,40,000/- pa', 'On-Site, Noida', 'Min 1 year/Fresher', NULL),
(51, 'Office Staff', '2025-08-21 06:19:21', '2025-08-21 07:59:37', 28, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Office Staff</strong> will support day-to-day office operations including serving refreshments, handling office errands, and maintaining cleanliness of work areas. This role requires reliability, discipline, and a willingness to assist staff and management as needed.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Refreshments</td><td>Serve tea, coffee, and water to staff and guests.</td></tr><tr><td>Office Cleanliness</td><td>Ensure office areas are clean and presentable.</td></tr><tr><td>Errands</td><td>Assist with photocopying, scanning, and courier handling.</td></tr><tr><td>Support Staff</td><td>Help administrative and HR teams in small tasks.</td></tr><tr><td>Visitor Support</td><td>Assist front desk in welcoming and directing guests.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Basic education (10th pass).</li><li>Fresher with willingness to work.</li><li>Punctual, disciplined, and professional behavior.</li><li>Ability to follow instructions and support teams.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', 'Up to INR 1,80,000/- pa', 'On-Site, Noida', 'Fresher', NULL),
(52, 'Operations Executive Trainee', '2025-08-21 09:26:09', '2025-08-26 11:24:25', 21, '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Operations Executive Trainee</strong> is an entry-level role designed to introduce freshers to the regulatory compliance domain. You will learn about certification processes, regulatory requirements, and documentation procedures under close supervision. This role is a stepping stone to grow into a full-time Operations Executive role within the company.</p><p>You will assist the operations team in day-to-day tasks, prepare draft documents, coordinate with internal teams, and gradually take responsibility for client communications as you gain expertise.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Learning &amp; Development</td><td>Participate in structured training programs and shadow senior executives.</td></tr><tr><td>Documentation Assistance</td><td>Support in preparing draft compliance documents and applications.</td></tr><tr><td>Research</td><td>Conduct preliminary research on regulations, standards, and compliance frameworks.</td></tr><tr><td>Coordination Support</td><td>Help in coordinating with internal departments for project execution.</td></tr><tr><td>Client Support</td><td>Observe client interactions and gradually handle basic queries under supervision.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Bachelor’s in Technology/Operations/Science (Freshers can apply).</li><li>Strong willingness to learn regulatory compliance operations.</li><li>Good communication and interpersonal skills.</li><li>Basic MS Office knowledge.</li><li>Proactive, adaptable, and eager to grow within the organization.</li><li>To apply, send your resume to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a> or apply via LinkedIn.</li></ul>', 'Up to INR 2,40,000/- pa', 'On-Site, Noida', '0–1 year (Fresher)', '<p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Operations Executive Trainee</strong> is an entry-level role designed to introduce freshers to the regulatory compliance domain. You will learn about certification processes, regulatory requirements, and documentation procedures under close supervision. This role is a stepping stone to grow into a full-time Operations Executive role within the company.</p><p>You will assist the operations team in day-to-day tasks, prepare draft documents, coordinate with internal teams, and gradually take responsibility for client communications as you gain expertise.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Learning &amp; Development</td><td>Participate in structured training programs and shadow senior executives.</td></tr><tr><td>Documentation Assistance</td><td>Support in preparing draft compliance documents and applications.</td></tr><tr><td>Research</td><td>Conduct preliminary research on regulations, standards, and compliance frameworks.</td></tr><tr><td>Coordination Support</td><td>Help in coordinating with internal departments for project execution.</td></tr><tr><td>Client Support</td><td>Observe client interactions and gradually handle basic queries under supervision.</td></tr></tbody></table></figure>');

-- --------------------------------------------------------

--
-- Table structure for table `directors`
--

CREATE TABLE `directors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text DEFAULT NULL,
  `email` text DEFAULT NULL,
  `password` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `profile_status` int(11) DEFAULT NULL,
  `check_password` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `directors`
--

INSERT INTO `directors` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`, `profile_status`, `check_password`) VALUES
(1, 'Director Alepha', 'akash@alephindia.in', '$2y$10$5HMggFMHDIy44zPCLIAiQ.HLXWU60.KBVWrTbrHkbms4sjP.lHGMu', NULL, '2025-08-18 07:21:57', 1, '1111');

-- --------------------------------------------------------

--
-- Table structure for table `generalquestionpapaers`
--

CREATE TABLE `generalquestionpapaers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `general_question_paper_code` text DEFAULT NULL,
  `set_1_question_1` text DEFAULT NULL,
  `set_1_question_1_ans_1` text DEFAULT NULL,
  `set_1_question_1_ans_2` text DEFAULT NULL,
  `set_1_question_1_ans_3` text DEFAULT NULL,
  `set_1_question_1_ans_4` text DEFAULT NULL,
  `set_1_question_1_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_2` text DEFAULT NULL,
  `set_1_question_2_ans_1` text DEFAULT NULL,
  `set_1_question_2_ans_2` text DEFAULT NULL,
  `set_1_question_2_ans_3` text DEFAULT NULL,
  `set_1_question_2_ans_4` text DEFAULT NULL,
  `set_1_question_2_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_3` text DEFAULT NULL,
  `set_1_question_3_ans_1` text DEFAULT NULL,
  `set_1_question_3_ans_2` text DEFAULT NULL,
  `set_1_question_3_ans_3` text DEFAULT NULL,
  `set_1_question_3_ans_4` text DEFAULT NULL,
  `set_1_question_3_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_4` text DEFAULT NULL,
  `set_1_question_4_ans_1` text DEFAULT NULL,
  `set_1_question_4_ans_2` text DEFAULT NULL,
  `set_1_question_4_ans_3` text DEFAULT NULL,
  `set_1_question_4_ans_4` text DEFAULT NULL,
  `set_1_question_4_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_5` text DEFAULT NULL,
  `set_1_question_5_ans_1` text DEFAULT NULL,
  `set_1_question_5_ans_2` text DEFAULT NULL,
  `set_1_question_5_ans_3` text DEFAULT NULL,
  `set_1_question_5_ans_4` text DEFAULT NULL,
  `set_1_question_5_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_6` text DEFAULT NULL,
  `set_1_question_6_ans_1` text DEFAULT NULL,
  `set_1_question_6_ans_2` text DEFAULT NULL,
  `set_1_question_6_ans_3` text DEFAULT NULL,
  `set_1_question_6_ans_4` text DEFAULT NULL,
  `set_1_question_6_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_7` text DEFAULT NULL,
  `set_1_question_7_ans_1` text DEFAULT NULL,
  `set_1_question_7_ans_2` text DEFAULT NULL,
  `set_1_question_7_ans_3` text DEFAULT NULL,
  `set_1_question_7_ans_4` text DEFAULT NULL,
  `set_1_question_7_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_8` text DEFAULT NULL,
  `set_1_question_8_ans_1` text DEFAULT NULL,
  `set_1_question_8_ans_2` text DEFAULT NULL,
  `set_1_question_8_ans_3` text DEFAULT NULL,
  `set_1_question_8_ans_4` text DEFAULT NULL,
  `set_1_question_8_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_9` text DEFAULT NULL,
  `set_1_question_9_ans_1` text DEFAULT NULL,
  `set_1_question_9_ans_2` text DEFAULT NULL,
  `set_1_question_9_ans_3` text DEFAULT NULL,
  `set_1_question_9_ans_4` text DEFAULT NULL,
  `set_1_question_9_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_10` text DEFAULT NULL,
  `set_1_question_10_ans_1` text DEFAULT NULL,
  `set_1_question_10_ans_2` text DEFAULT NULL,
  `set_1_question_10_ans_3` text DEFAULT NULL,
  `set_1_question_10_ans_4` text DEFAULT NULL,
  `set_1_question_10_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_11` text DEFAULT NULL,
  `set_1_question_11_ans_1` text DEFAULT NULL,
  `set_1_question_11_ans_2` text DEFAULT NULL,
  `set_1_question_11_ans_3` text DEFAULT NULL,
  `set_1_question_11_ans_4` text DEFAULT NULL,
  `set_1_question_11_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_12` text DEFAULT NULL,
  `set_1_question_12_ans_1` text DEFAULT NULL,
  `set_1_question_12_ans_2` text DEFAULT NULL,
  `set_1_question_12_ans_3` text DEFAULT NULL,
  `set_1_question_12_ans_4` text DEFAULT NULL,
  `set_1_question_12_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_13` text DEFAULT NULL,
  `set_1_question_13_ans_1` text DEFAULT NULL,
  `set_1_question_13_ans_2` text DEFAULT NULL,
  `set_1_question_13_ans_3` text DEFAULT NULL,
  `set_1_question_13_ans_4` text DEFAULT NULL,
  `set_1_question_13_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_14` text DEFAULT NULL,
  `set_1_question_14_ans_1` text DEFAULT NULL,
  `set_1_question_14_ans_2` text DEFAULT NULL,
  `set_1_question_14_ans_3` text DEFAULT NULL,
  `set_1_question_14_ans_4` text DEFAULT NULL,
  `set_1_question_14_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_15` text DEFAULT NULL,
  `set_1_question_15_ans_1` text DEFAULT NULL,
  `set_1_question_15_ans_2` text DEFAULT NULL,
  `set_1_question_15_ans_3` text DEFAULT NULL,
  `set_1_question_15_ans_4` text DEFAULT NULL,
  `set_1_question_15_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_16` text DEFAULT NULL,
  `set_1_question_16_ans_1` text DEFAULT NULL,
  `set_1_question_16_ans_2` text DEFAULT NULL,
  `set_1_question_16_ans_3` text DEFAULT NULL,
  `set_1_question_16_ans_4` text DEFAULT NULL,
  `set_1_question_16_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_17` text DEFAULT NULL,
  `set_1_question_17_ans_1` text DEFAULT NULL,
  `set_1_question_17_ans_2` text DEFAULT NULL,
  `set_1_question_17_ans_3` text DEFAULT NULL,
  `set_1_question_17_ans_4` text DEFAULT NULL,
  `set_1_question_17_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_18` text DEFAULT NULL,
  `set_1_question_18_ans_1` text DEFAULT NULL,
  `set_1_question_18_ans_2` text DEFAULT NULL,
  `set_1_question_18_ans_3` text DEFAULT NULL,
  `set_1_question_18_ans_4` text DEFAULT NULL,
  `set_1_question_18_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_19` text DEFAULT NULL,
  `set_1_question_19_ans_1` text DEFAULT NULL,
  `set_1_question_19_ans_2` text DEFAULT NULL,
  `set_1_question_19_ans_3` text DEFAULT NULL,
  `set_1_question_19_ans_4` text DEFAULT NULL,
  `set_1_question_19_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_20` text DEFAULT NULL,
  `set_1_question_20_ans_1` text DEFAULT NULL,
  `set_1_question_20_ans_2` text DEFAULT NULL,
  `set_1_question_20_ans_3` text DEFAULT NULL,
  `set_1_question_20_ans_4` text DEFAULT NULL,
  `set_1_question_20_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_21` text DEFAULT NULL,
  `set_1_question_21_ans_1` text DEFAULT NULL,
  `set_1_question_21_ans_2` text DEFAULT NULL,
  `set_1_question_21_ans_3` text DEFAULT NULL,
  `set_1_question_21_ans_4` text DEFAULT NULL,
  `set_1_question_21_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_22` text DEFAULT NULL,
  `set_1_question_22_ans_1` text DEFAULT NULL,
  `set_1_question_22_ans_2` text DEFAULT NULL,
  `set_1_question_22_ans_3` text DEFAULT NULL,
  `set_1_question_22_ans_4` text DEFAULT NULL,
  `set_1_question_22_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_23` text DEFAULT NULL,
  `set_1_question_23_ans_1` text DEFAULT NULL,
  `set_1_question_23_ans_2` text DEFAULT NULL,
  `set_1_question_23_ans_3` text DEFAULT NULL,
  `set_1_question_23_ans_4` text DEFAULT NULL,
  `set_1_question_23_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_24` text DEFAULT NULL,
  `set_1_question_24_ans_1` text DEFAULT NULL,
  `set_1_question_24_ans_2` text DEFAULT NULL,
  `set_1_question_24_ans_3` text DEFAULT NULL,
  `set_1_question_24_ans_4` text DEFAULT NULL,
  `set_1_question_24_ans_final` varchar(255) DEFAULT NULL,
  `set_1_question_25` text DEFAULT NULL,
  `set_1_question_25_ans_1` text DEFAULT NULL,
  `set_1_question_25_ans_2` text DEFAULT NULL,
  `set_1_question_25_ans_3` text DEFAULT NULL,
  `set_1_question_25_ans_4` text DEFAULT NULL,
  `set_1_question_25_ans_final` varchar(255) DEFAULT NULL,
  `set_2_question_1` text DEFAULT NULL,
  `set_2_question_1_ans_1` text DEFAULT NULL,
  `set_2_question_1_ans_2` text DEFAULT NULL,
  `set_2_question_2` text DEFAULT NULL,
  `set_2_question_2_ans_1` text DEFAULT NULL,
  `set_2_question_2_ans_2` text DEFAULT NULL,
  `set_2_question_3` text DEFAULT NULL,
  `set_2_question_3_ans_1` text DEFAULT NULL,
  `set_2_question_3_ans_2` text DEFAULT NULL,
  `set_2_question_4` text DEFAULT NULL,
  `set_2_question_4_ans_1` text DEFAULT NULL,
  `set_2_question_4_ans_2` text DEFAULT NULL,
  `set_2_question_5` text DEFAULT NULL,
  `set_2_question_5_ans_1` text DEFAULT NULL,
  `set_2_question_5_ans_2` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `generalquestionpapaers`
--

INSERT INTO `generalquestionpapaers` (`id`, `general_question_paper_code`, `set_1_question_1`, `set_1_question_1_ans_1`, `set_1_question_1_ans_2`, `set_1_question_1_ans_3`, `set_1_question_1_ans_4`, `set_1_question_1_ans_final`, `set_1_question_2`, `set_1_question_2_ans_1`, `set_1_question_2_ans_2`, `set_1_question_2_ans_3`, `set_1_question_2_ans_4`, `set_1_question_2_ans_final`, `set_1_question_3`, `set_1_question_3_ans_1`, `set_1_question_3_ans_2`, `set_1_question_3_ans_3`, `set_1_question_3_ans_4`, `set_1_question_3_ans_final`, `set_1_question_4`, `set_1_question_4_ans_1`, `set_1_question_4_ans_2`, `set_1_question_4_ans_3`, `set_1_question_4_ans_4`, `set_1_question_4_ans_final`, `set_1_question_5`, `set_1_question_5_ans_1`, `set_1_question_5_ans_2`, `set_1_question_5_ans_3`, `set_1_question_5_ans_4`, `set_1_question_5_ans_final`, `set_1_question_6`, `set_1_question_6_ans_1`, `set_1_question_6_ans_2`, `set_1_question_6_ans_3`, `set_1_question_6_ans_4`, `set_1_question_6_ans_final`, `set_1_question_7`, `set_1_question_7_ans_1`, `set_1_question_7_ans_2`, `set_1_question_7_ans_3`, `set_1_question_7_ans_4`, `set_1_question_7_ans_final`, `set_1_question_8`, `set_1_question_8_ans_1`, `set_1_question_8_ans_2`, `set_1_question_8_ans_3`, `set_1_question_8_ans_4`, `set_1_question_8_ans_final`, `set_1_question_9`, `set_1_question_9_ans_1`, `set_1_question_9_ans_2`, `set_1_question_9_ans_3`, `set_1_question_9_ans_4`, `set_1_question_9_ans_final`, `set_1_question_10`, `set_1_question_10_ans_1`, `set_1_question_10_ans_2`, `set_1_question_10_ans_3`, `set_1_question_10_ans_4`, `set_1_question_10_ans_final`, `set_1_question_11`, `set_1_question_11_ans_1`, `set_1_question_11_ans_2`, `set_1_question_11_ans_3`, `set_1_question_11_ans_4`, `set_1_question_11_ans_final`, `set_1_question_12`, `set_1_question_12_ans_1`, `set_1_question_12_ans_2`, `set_1_question_12_ans_3`, `set_1_question_12_ans_4`, `set_1_question_12_ans_final`, `set_1_question_13`, `set_1_question_13_ans_1`, `set_1_question_13_ans_2`, `set_1_question_13_ans_3`, `set_1_question_13_ans_4`, `set_1_question_13_ans_final`, `set_1_question_14`, `set_1_question_14_ans_1`, `set_1_question_14_ans_2`, `set_1_question_14_ans_3`, `set_1_question_14_ans_4`, `set_1_question_14_ans_final`, `set_1_question_15`, `set_1_question_15_ans_1`, `set_1_question_15_ans_2`, `set_1_question_15_ans_3`, `set_1_question_15_ans_4`, `set_1_question_15_ans_final`, `set_1_question_16`, `set_1_question_16_ans_1`, `set_1_question_16_ans_2`, `set_1_question_16_ans_3`, `set_1_question_16_ans_4`, `set_1_question_16_ans_final`, `set_1_question_17`, `set_1_question_17_ans_1`, `set_1_question_17_ans_2`, `set_1_question_17_ans_3`, `set_1_question_17_ans_4`, `set_1_question_17_ans_final`, `set_1_question_18`, `set_1_question_18_ans_1`, `set_1_question_18_ans_2`, `set_1_question_18_ans_3`, `set_1_question_18_ans_4`, `set_1_question_18_ans_final`, `set_1_question_19`, `set_1_question_19_ans_1`, `set_1_question_19_ans_2`, `set_1_question_19_ans_3`, `set_1_question_19_ans_4`, `set_1_question_19_ans_final`, `set_1_question_20`, `set_1_question_20_ans_1`, `set_1_question_20_ans_2`, `set_1_question_20_ans_3`, `set_1_question_20_ans_4`, `set_1_question_20_ans_final`, `set_1_question_21`, `set_1_question_21_ans_1`, `set_1_question_21_ans_2`, `set_1_question_21_ans_3`, `set_1_question_21_ans_4`, `set_1_question_21_ans_final`, `set_1_question_22`, `set_1_question_22_ans_1`, `set_1_question_22_ans_2`, `set_1_question_22_ans_3`, `set_1_question_22_ans_4`, `set_1_question_22_ans_final`, `set_1_question_23`, `set_1_question_23_ans_1`, `set_1_question_23_ans_2`, `set_1_question_23_ans_3`, `set_1_question_23_ans_4`, `set_1_question_23_ans_final`, `set_1_question_24`, `set_1_question_24_ans_1`, `set_1_question_24_ans_2`, `set_1_question_24_ans_3`, `set_1_question_24_ans_4`, `set_1_question_24_ans_final`, `set_1_question_25`, `set_1_question_25_ans_1`, `set_1_question_25_ans_2`, `set_1_question_25_ans_3`, `set_1_question_25_ans_4`, `set_1_question_25_ans_final`, `set_2_question_1`, `set_2_question_1_ans_1`, `set_2_question_1_ans_2`, `set_2_question_2`, `set_2_question_2_ans_1`, `set_2_question_2_ans_2`, `set_2_question_3`, `set_2_question_3_ans_1`, `set_2_question_3_ans_2`, `set_2_question_4`, `set_2_question_4_ans_1`, `set_2_question_4_ans_2`, `set_2_question_5`, `set_2_question_5_ans_1`, `set_2_question_5_ans_2`, `created_at`, `updated_at`) VALUES
(1, 'GEN0001', 'For the series: 2, 1, (1/2), (1/4), … what number should follow next?', '(1/5)', '(1/8)', '(1/3)', '(1/7)', '(1/8)', 'For the series: 36, 34, 30, 28, 24, … what number should follow next?', '22', '23', '26', '38', '22', 'Find the missing element for the series: SCD, TEE, UGH, ___, WKL', 'WKI', 'VJJ', 'VIJ', 'PPE', 'VIJ', 'Choose the correct statements based on facts:\r\nI. Most fish have blue eyes\r\nII. Some fish are mammals\r\nIII. Two of the children have brown eyes\r\nIV. The last child has the most beautiful eyes\r\nFact: The children are: Reesh, Priyam, Rauf, and Ratul.', 'I & III only', 'II & III only', 'III only', 'All of the above', 'III only', 'Suman does NOT belong with the others:', 'Pronunciation', 'Spelling', 'Proposition', 'Noun', 'Proposition', 'Reesh, Priyam, Rauf, Ratul, all in one room. Rauf is playing dress. Priyam is folding clothes. Reesh is reading. What is Ratul doing?', 'Reading', 'Folding clothes', 'Playing chess', 'None', 'Playing chess', 'If it is 5:40, the hour hand is at what time in the mirror?', '6:20', '4:30', '3:40', '5:20', '4:30', 'Given the input: 25 36 49 64 – what will be the sequential output?', '30 42 58 73', '28 38 48 68', '16 27 36 49', '15 27 36 49', '16 27 36 49', 'In a certain code language, ANIMALS is written as SLAMINA. How is ONLINE written in that code?', 'ENILNO', 'UNLOIN', 'OLINEN', 'UNLINE', 'ENILNO', 'Arrange the words in meaningful sequence:\r\nPresentation, Recommendation, Arrival, Discussion, Introduction', '5, 3, 4, 1, 2', '3, 5, 4, 2, 1', '3, 5, 1, 4, 2', '5, 3, 1, 2, 4', '3, 5, 1, 4, 2', 'Statement: If it rains, the cricket match will be canceled.\r\nWhich of the following conclusions can be drawn?', 'It is raining now.', 'The cricket match is not canceled.', 'If the cricket match is not canceled, then it is not raining.', 'If it is not raining, the match will still be canceled.', 'If the cricket match is not canceled, then it is not raining.', 'Which is the National Standards Body of India?', 'ISI', 'BIS', 'FSSAI', 'BSI', 'BIS', 'What is the National Emblem of India?', 'The Lion Capital of Ashoka', 'The Ashoka Chakra', 'National Flag', 'The Capital of Ashoka', 'The Lion Capital of Ashoka', 'Which planet is known as the \"Red Planet\"?', 'Mars', 'Uranus', 'Jupiter', 'Mercury', 'Mars', 'The air we inhale is a mixture of gases. Which is highest in percentage?', 'Nitrogen', 'Oxygen', 'Carbon Dioxide', 'Ozone', 'Nitrogen', 'Which is the Capital of Germany?', 'Berlin', 'Vienna', 'Washington', 'Ottawa', 'Berlin', 'Find the correctly spelt word:', 'Recommandation', 'Recomandation', 'Recommendation', 'Decommendation', 'Recommendation', 'Fill in the blank: The earth ___ around the sun.', 'move', 'moved', 'moves', 'None of the above', 'moves', 'India is committed ______ a policy of peaceful existence.', 'with', 'for', 'of', 'to', 'to', 'Select the correct active form of the sentence: “Was the message given by him?”', 'Was he given the message?', 'Did he gave the message?', 'Does he give the message?', 'Did he give the message?', 'Did he give the message?', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Write an Essay on any of the following topics:', 'Role of Quality in Product, Service & Life', 'Global Warming & Sustainability', 'Write a Formal Letter on any of the following topics:', 'Payment Request to the Client', 'Job Application', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-21 04:47:28', '2025-07-21 06:06:53'),
(2, 'GEN0002', 'For the series: 5, 10, 20, 40, ... what comes next?', '45', '60', '80', '70', '80', 'Which one is odd in the group?', 'Cat', 'Dog', 'Cow', 'Crow', 'Crow', 'What comes next in the series: SCD, TEE, UGH, ___, WKL?', 'VJI', 'VIJ', 'PPE', 'TJI', 'VJI', 'Choose the correct statements from the following:\r\nI. The sky is blue\r\nII. Fish can walk\r\nIII. Humans need oxygen', 'I & III only', 'I & II only', 'II & III only', 'All of the above', 'I & III only', 'Which does not belong to the group?', 'Adjective', 'Pronoun', 'Verb', 'Tiger', 'Tiger', 'Priya is dancing, Aman is reading, Nisha is singing. What is Aman doing?', 'Dancing', 'Singing', 'Reading', 'Sleeping', 'Reading', 'If the time is 3:40, what is the mirror image?', '8:20', '9:20', '3:40', '6:20', '8:20', 'What is the next number in the pattern: 2, 4, 6, 8, __?', '9', '10', '12', '11', '10', 'In a code, ROSE is written as SPTF. How is LION written?', 'MJPO', 'MJPN', 'KJON', 'NJPO', 'MJPO', 'Choose the correct option: If it rains, the roads will be wet.', 'The roads are wet.', 'It rained.', 'If roads are wet, it rained.', 'If it rains, roads get wet', 'If it rains, roads get wet', 'What is the Capital of India?', 'Mumbai', 'Hyderabad', 'New Delhi', 'Chennai', 'New Delhi', 'Which festival is known as the “Festival of Lights”?', 'Holi', 'Eid', 'Diwali', 'Christmas', 'Diwali', 'Which planet is closest to the sun?', 'Earth', 'Mercury', 'Mars', 'Jupiter', 'Mercury', 'Which gas do we breathe in to stay alive?', 'Hydrogen', 'Oxygen', 'Nitrogen', 'Carbon dioxide', 'Oxygen', 'Find the correctly spelled word:', 'Enviroment', 'Enviornment', 'Environment', 'Enviournment', 'Environment', 'Fill in the blank: The sun ___ in the east.', 'set', 'rise', 'rises', 'rising', 'rises', 'Which shape has three sides?', 'Square', 'Circle', 'Rectangle', 'Triangle', 'Triangle', 'The synonym of “HAPPY” is:', 'Sad', 'Angry', 'Joyful', 'Tired', 'Joyful', 'How many hours are there in 2 days?', '48', '24', '36', '72', '48', 'Which of these is a fruit?', 'Potato', 'Carrot', 'Banana', 'Tomato', 'Banana', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Write an Essay on any ONE of the following topics:', 'My Favourite Festival', 'Importance of Cleanliness', 'Write a Formal Letter on any ONE of the following:', 'Requesting Leave from School/Office', 'Application for a Library Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-21 23:15:59', '2025-07-21 23:15:59');

-- --------------------------------------------------------

--
-- Table structure for table `interviewerlists`
--

CREATE TABLE `interviewerlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text DEFAULT NULL,
  `email` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `interviewerlists`
--

INSERT INTO `interviewerlists` (`id`, `name`, `email`, `created_at`, `updated_at`) VALUES
(1, 'Akash', 'akashchauhan00091@gmail.com', '2025-08-13 11:37:35', '2025-08-13 11:42:19');

-- --------------------------------------------------------

--
-- Table structure for table `job_applications`
--

CREATE TABLE `job_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `candidate_name` text DEFAULT NULL,
  `email` text DEFAULT NULL,
  `phone_number` text DEFAULT NULL,
  `father_name` text DEFAULT NULL,
  `nationality` text DEFAULT NULL,
  `caste_category` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `position_applied` text DEFAULT NULL,
  `source_of_vacancy` text DEFAULT NULL,
  `presently_employed` text DEFAULT NULL,
  `total_experience` text DEFAULT NULL,
  `resume_cv` text DEFAULT NULL,
  `last_position` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `application_status` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `vacancy_id` int(11) DEFAULT NULL,
  `is_round_1_mail_sent` int(11) DEFAULT NULL,
  `hr_confirm_round` int(11) DEFAULT NULL,
  `is_round_2_mail_sent` int(11) DEFAULT NULL,
  `is_round_3_mail_sent` int(11) DEFAULT NULL,
  `is_candidate_pass` int(11) DEFAULT NULL,
  `all_round_completed` int(11) DEFAULT NULL,
  `final_result` int(11) DEFAULT NULL,
  `application_reject` int(11) DEFAULT NULL,
  `reject_level` int(11) DEFAULT NULL,
  `state` text DEFAULT NULL,
  `application_reject_message` longtext DEFAULT NULL,
  `final_comment` longtext DEFAULT NULL,
  `final_selection` int(11) DEFAULT NULL,
  `final_mail_message` longtext DEFAULT NULL,
  `is_document_submitted` int(11) DEFAULT NULL,
  `is_document_pending` int(11) DEFAULT NULL,
  `is_document_pending_message` longtext DEFAULT NULL,
  `document_verification_completed` int(11) DEFAULT NULL,
  `hr_id` int(11) DEFAULT NULL,
  `designation_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_applications`
--

INSERT INTO `job_applications` (`id`, `candidate_name`, `email`, `phone_number`, `father_name`, `nationality`, `caste_category`, `address`, `position_applied`, `source_of_vacancy`, `presently_employed`, `total_experience`, `resume_cv`, `last_position`, `created_at`, `updated_at`, `application_status`, `user_id`, `department_id`, `vacancy_id`, `is_round_1_mail_sent`, `hr_confirm_round`, `is_round_2_mail_sent`, `is_round_3_mail_sent`, `is_candidate_pass`, `all_round_completed`, `final_result`, `application_reject`, `reject_level`, `state`, `application_reject_message`, `final_comment`, `final_selection`, `final_mail_message`, `is_document_submitted`, `is_document_pending`, `is_document_pending_message`, `document_verification_completed`, `hr_id`, `designation_id`) VALUES
(67, 'Test', 'akash@alephindia.in', '9876543210', 'Test Father', 'India', 'General', 'Flat No 15, Sector 20, Noida 103229', 'Senior Manager (Operations Head)', 'Facebook', 'Yes', '2 Years', 'upload/cv/22-Aug-2025_58_test.pdf', 'Designer', '2025-08-22 05:52:02', '2025-08-26 04:54:19', '0', 58, 21, 16, 1, 1, 1, 1, 1, 1, NULL, 0, NULL, 'Uttar Pradesh', NULL, 'Good Candidate', 1, '<p>Dear <strong>Test</strong>,</p><p>Congratulations! 🎉</p><p>We are pleased to inform you that you have successfully completed all rounds of the recruitment process for <strong>Senior Manager (Operations Head)</strong> at <strong>Aleph INDIA</strong>. We truly appreciate the time, dedication, and effort you invested throughout the interview process.</p><p>You have been <strong>selected for the position</strong>, and we are excited to welcome you to our team.</p><p>👉 To proceed with your onboarding, we kindly request you to <strong>upload the remaining required documents on your Admin Panel within the next 2 working days</strong>.</p><p>Please ensure that the documents are clear and valid to avoid any delays in the joining process.</p><p>If you have any queries or face difficulties during the upload, feel free to reach out to our HR team at <strong>hr@alephindia.in</strong>.</p><p>We look forward to working with you and wish you great success in your journey with us.</p><p>Warm regards,<br><strong>Sandeep Singh</strong><br>HR Department<br>Aleph INDIA®<br>🌐 <a href=\"http://www.alephindia.in\">www.alephindia.in</a></p>', 1, 0, NULL, 1, 1, 23),
(69, 'komal', 'komal@gmail.com', '9876543210', 'Test Father', 'India', 'General', 'sector 20, noida 103293', 'Operations Executive Trainee', 'Facebook', 'Yes', '1 year', 'upload/cv/22-Aug-2025_59_komal.pdf', 'Designer', '2025-08-22 07:49:32', '2025-08-22 08:46:36', '0', 59, 21, 17, 1, 1, 1, 1, 1, 1, NULL, 0, NULL, 'Uttar Pradesh', NULL, 'good Candidate', NULL, NULL, NULL, NULL, NULL, NULL, 1, 52);

-- --------------------------------------------------------

--
-- Table structure for table `job_application_final_rounds`
--

CREATE TABLE `job_application_final_rounds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `application_id` text DEFAULT NULL,
  `user_id` text DEFAULT NULL,
  `round_1_map_id` text DEFAULT NULL,
  `round_1_total_question` text DEFAULT NULL,
  `round_1_result` text DEFAULT NULL,
  `round_2_map_id` text DEFAULT NULL,
  `round_2_total_question` text DEFAULT NULL,
  `round_2_result` text DEFAULT NULL,
  `round_3_map_id` text DEFAULT NULL,
  `round_3_rating` text DEFAULT NULL,
  `final_result` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `final_comment` longtext DEFAULT NULL,
  `appearance_and_attitude` text DEFAULT NULL,
  `communication_skills` text DEFAULT NULL,
  `enthusiam_imitativeness` text DEFAULT NULL,
  `job_specific_awareness` text DEFAULT NULL,
  `job_specific_work_experience` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_application_final_rounds`
--

INSERT INTO `job_application_final_rounds` (`id`, `application_id`, `user_id`, `round_1_map_id`, `round_1_total_question`, `round_1_result`, `round_2_map_id`, `round_2_total_question`, `round_2_result`, `round_3_map_id`, `round_3_rating`, `final_result`, `created_at`, `updated_at`, `final_comment`, `appearance_and_attitude`, `communication_skills`, `enthusiam_imitativeness`, `job_specific_awareness`, `job_specific_work_experience`) VALUES
(20, '67', '58', '35', '20', '17', '21', '20', '20', '21', '17', '1', '2025-08-22 07:40:11', '2025-08-22 07:40:11', 'Good Candidate', '3', '4', '4', '3', '3'),
(21, '69', '59', '36', '20', '17', '22', '20', '13', '22', '19', '1', '2025-08-22 08:46:36', '2025-08-22 08:46:36', 'good Candidate', '4', '3', '4', '5', '3');

-- --------------------------------------------------------

--
-- Table structure for table `job_application_round1s`
--

CREATE TABLE `job_application_round1s` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `application_id` text DEFAULT NULL,
  `user_id` text DEFAULT NULL,
  `round_1_message_input` text DEFAULT NULL,
  `is_round_1_mail_sent` text DEFAULT NULL,
  `is_round_1_pass` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `general_question_paper` int(11) DEFAULT NULL,
  `is_round_1_completed` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_application_round1s`
--

INSERT INTO `job_application_round1s` (`id`, `application_id`, `user_id`, `round_1_message_input`, `is_round_1_mail_sent`, `is_round_1_pass`, `created_at`, `updated_at`, `general_question_paper`, `is_round_1_completed`) VALUES
(35, '67', '58', '<p>Dear Test,</p><p>Thank you for applying to Aleph INDIA.</p><p>We are pleased to inform you that your application has been shortlisted for the ** Round 1 - HR Level ** of our recruitment process. This round consists of a **General Knowledge / Aptitude Test**, which you are required to complete online.</p><p>Kindly find the details below:</p><p>📝 **Test Link:** &nbsp;<br>http://127.0.0.1:8000/user/general-question-set?id=1&qid=GEN0001&aid=67&uid=58</p><p>🔐 **Admin Panel Login:** &nbsp;<br>http://127.0.0.1:8000/user-login &nbsp;<br>Email: akash@alephindia.in&nbsp;<br>Password: Test12345</p><p>📌 **Instructions:** &nbsp;<br>- Please login using the credentials provided above. &nbsp;<br>- Complete the test carefully and submit it within the given time. &nbsp;<br>- Ensure a stable internet connection while attempting the test.</p><p>We recommend completing this test **within the next 24 hours** to proceed to the next round.</p><p>If you have any questions or face any issues during login, feel free to reach out to us.</p><p>We wish you all the best!</p><p>Warm regards, &nbsp;<br>**HR Department** &nbsp;<br>Aleph INDIA &nbsp;<br>hr@alephindia.in<br>+91 9876543210&nbsp;</p>', '1', '1', '2025-08-22 06:03:02', '2025-08-22 06:13:05', 1, 1),
(36, '69', '59', '<p>Dear komal,</p><p>Thank you for applying to Aleph INDIA.</p><p>We are pleased to inform you that your application has been shortlisted for the ** Round 1 - HR Level ** of our recruitment process. This round consists of a **General Knowledge / Aptitude Test**, which you are required to complete online.</p><p>Kindly find the details below:</p><p>📝 **Test Link:** &nbsp;<br>http://127.0.0.1:8000/user/general-question-set?id=1&qid=GEN0001&aid=69&uid=59</p><p>🔐 **Admin Panel Login:** &nbsp;<br>http://127.0.0.1:8000/user-login &nbsp;<br>Email: komal@gmail.com&nbsp;<br>Password: koma12345</p><p>📌 **Instructions:** &nbsp;<br>- Please login using the credentials provided above. &nbsp;<br>- Complete the test carefully and submit it within the given time. &nbsp;<br>- Ensure a stable internet connection while attempting the test.</p><p>We recommend completing this test **within the next 24 hours** to proceed to the next round.</p><p>If you have any questions or face any issues during login, feel free to reach out to us.</p><p>We wish you all the best!</p><p>Warm regards, &nbsp;<br>**HR Department** &nbsp;<br>Aleph INDIA &nbsp;<br>hr@alephindia.in<br>+91 9876543210&nbsp;</p>', '1', '1', '2025-08-22 07:50:47', '2025-08-22 07:51:46', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `job_application_round1_answers`
--

CREATE TABLE `job_application_round1_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` text DEFAULT NULL,
  `department_id` text DEFAULT NULL,
  `vacancy_id` text DEFAULT NULL,
  `application_id` text DEFAULT NULL,
  `general_question_paper_id` text DEFAULT NULL,
  `round_1_set_1_answer_1` text DEFAULT NULL,
  `round_1_set_1_answer_2` text DEFAULT NULL,
  `round_1_set_1_answer_3` text DEFAULT NULL,
  `round_1_set_1_answer_4` text DEFAULT NULL,
  `round_1_set_1_answer_5` text DEFAULT NULL,
  `round_1_set_1_answer_6` text DEFAULT NULL,
  `round_1_set_1_answer_7` text DEFAULT NULL,
  `round_1_set_1_answer_8` text DEFAULT NULL,
  `round_1_set_1_answer_9` text DEFAULT NULL,
  `round_1_set_1_answer_10` text DEFAULT NULL,
  `round_1_set_1_answer_11` text DEFAULT NULL,
  `round_1_set_1_answer_12` text DEFAULT NULL,
  `round_1_set_1_answer_13` text DEFAULT NULL,
  `round_1_set_1_answer_14` text DEFAULT NULL,
  `round_1_set_1_answer_15` text DEFAULT NULL,
  `round_1_set_1_answer_16` text DEFAULT NULL,
  `round_1_set_1_answer_17` text DEFAULT NULL,
  `round_1_set_1_answer_18` text DEFAULT NULL,
  `round_1_set_1_answer_19` text DEFAULT NULL,
  `round_1_set_1_answer_20` text DEFAULT NULL,
  `round_1_set_1_answer_21` text DEFAULT NULL,
  `round_1_set_1_answer_22` text DEFAULT NULL,
  `round_1_set_1_answer_23` text DEFAULT NULL,
  `round_1_set_1_answer_24` text DEFAULT NULL,
  `round_1_set_1_answer_25` text DEFAULT NULL,
  `round_1_set_2_answer_1` longtext DEFAULT NULL,
  `round_1_set_2_answer_2` longtext DEFAULT NULL,
  `round_1_set_2_answer_3` longtext DEFAULT NULL,
  `round_1_set_2_answer_4` longtext DEFAULT NULL,
  `round_1_set_2_answer_5` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `total_questions` int(11) DEFAULT NULL,
  `total_correct_answers` int(11) DEFAULT NULL,
  `total_wrong_answers` int(11) DEFAULT NULL,
  `general_test_start_time` text DEFAULT NULL,
  `general_test_end_time` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_application_round1_answers`
--

INSERT INTO `job_application_round1_answers` (`id`, `user_id`, `department_id`, `vacancy_id`, `application_id`, `general_question_paper_id`, `round_1_set_1_answer_1`, `round_1_set_1_answer_2`, `round_1_set_1_answer_3`, `round_1_set_1_answer_4`, `round_1_set_1_answer_5`, `round_1_set_1_answer_6`, `round_1_set_1_answer_7`, `round_1_set_1_answer_8`, `round_1_set_1_answer_9`, `round_1_set_1_answer_10`, `round_1_set_1_answer_11`, `round_1_set_1_answer_12`, `round_1_set_1_answer_13`, `round_1_set_1_answer_14`, `round_1_set_1_answer_15`, `round_1_set_1_answer_16`, `round_1_set_1_answer_17`, `round_1_set_1_answer_18`, `round_1_set_1_answer_19`, `round_1_set_1_answer_20`, `round_1_set_1_answer_21`, `round_1_set_1_answer_22`, `round_1_set_1_answer_23`, `round_1_set_1_answer_24`, `round_1_set_1_answer_25`, `round_1_set_2_answer_1`, `round_1_set_2_answer_2`, `round_1_set_2_answer_3`, `round_1_set_2_answer_4`, `round_1_set_2_answer_5`, `created_at`, `updated_at`, `total_questions`, `total_correct_answers`, `total_wrong_answers`, `general_test_start_time`, `general_test_end_time`) VALUES
(123, '58', '21', '16', '67', '1', '(1/8)', '22', 'VIJ', 'III only', 'Proposition', 'Playing chess', '4:30', '16 27 36 49', 'UNLOIN', '3, 5, 1, 4, 2', 'If the cricket match is not canceled, then it is not raining.', 'BIS', 'The Lion Capital of Ashoka', 'Mars', 'Nitrogen', 'Berlin', 'Recommendation', 'moves', 'of', 'Does he give the message?', NULL, NULL, NULL, NULL, NULL, '. Role of Quality in Product, Service & Life\r\n. Global Warming & Sustainability', '. Payment Request to the Client\r\n. Job Application', NULL, NULL, NULL, '2025-08-22 06:13:05', '2025-08-22 06:13:05', 20, 17, 3, '11:42 AM', '11:43 AM'),
(124, '59', '21', '17', '69', '1', '(1/8)', '22', 'VIJ', 'III only', 'Proposition', 'Playing chess', '4:30', '16 27 36 49', 'UNLOIN', '3, 5, 1, 4, 2', 'If the cricket match is not canceled, then it is not raining.', 'BIS', 'The Lion Capital of Ashoka', 'Mars', 'Nitrogen', 'Berlin', 'Recommendation', 'moves', 'of', 'Does he give the message?', NULL, NULL, NULL, NULL, NULL, '. Role of Quality in Product, Service & Life\r\n. Global Warming & Sustainability', '. Payment Request to the Client\r\n. Job Application', NULL, NULL, NULL, '2025-08-22 07:51:46', '2025-08-22 07:51:46', 20, 17, 3, '01:20 PM', '01:21 PM');

-- --------------------------------------------------------

--
-- Table structure for table `job_application_round2s`
--

CREATE TABLE `job_application_round2s` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `application_id` text DEFAULT NULL,
  `user_id` text DEFAULT NULL,
  `round_2_message_input` text DEFAULT NULL,
  `is_round_2_mail_sent` text DEFAULT NULL,
  `is_round_2_pass` text DEFAULT NULL,
  `department_question_paper` text DEFAULT NULL,
  `is_round_2_completed` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `round_1_id` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_application_round2s`
--

INSERT INTO `job_application_round2s` (`id`, `application_id`, `user_id`, `round_2_message_input`, `is_round_2_mail_sent`, `is_round_2_pass`, `department_question_paper`, `is_round_2_completed`, `created_at`, `updated_at`, `round_1_id`) VALUES
(21, '67', '58', '<p>Dear Test,</p><p>Greetings from Aleph INDIA!</p><p>We are pleased to inform you that you have successfully completed the ** Round 1 - HR Level (General Knowledge / Aptitude Test)** of our hiring process.</p><p>You have now been shortlisted for the ** Round 2 - Department Level **, which will be conducted online through your dashboard.</p><p>🔐 **Admin Panel Login:** &nbsp;<br>http://127.0.0.1:8000/user-login &nbsp;<br>Email: akash@alephindia.in &nbsp;<br>Password: Test12345</p><p>📝 **Second Round Test Link:** &nbsp;<br>http://127.0.0.1:8000/user/department-question-set?id=10&qid=OPE-SEN-0001&aid=67&uid=58</p><p>📌 **Instructions:** &nbsp;<br>- Please login to your panel using the above credentials. &nbsp;<br>- Attempt the second round as per the instructions on the screen. &nbsp;<br>- Submit the test within the given time frame. &nbsp;</p><p>We recommend completing the second round **within the next 24 hours** to stay in the selection process.</p><p>If you have any questions or face any technical issues, feel free to reach out to us.</p><p>Wishing you all the best!</p><p>Warm regards, &nbsp;<br>**HR Department** &nbsp;<br>Aleph INDIA &nbsp;<br>hr@alephindia.in<br>+91 9876543212</p>', '1', '1', '10', '1', '2025-08-22 07:13:17', '2025-08-22 07:20:21', '35'),
(22, '69', '59', '<p>Dear komal,</p><p>Greetings from Aleph INDIA!</p><p>We are pleased to inform you that you have successfully completed the ** Round 1 - HR Level (General Knowledge / Aptitude Test)** of our hiring process.</p><p>You have now been shortlisted for the ** Round 2 - Department Level **, which will be conducted online through your dashboard.</p><p>🔐 **Admin Panel Login:** &nbsp;<br>http://127.0.0.1:8000/user-login &nbsp;<br>Email: komal@gmail.com &nbsp;<br>Password: koma12345</p><p>📝 **Second Round Test Link:** &nbsp;<br>http://127.0.0.1:8000/user/department-question-set?id=13&qid=OPE-OPE-0001&aid=69&uid=59</p><p>📌 **Instructions:** &nbsp;<br>- Please login to your panel using the above credentials. &nbsp;<br>- Attempt the second round as per the instructions on the screen. &nbsp;<br>- Submit the test within the given time frame. &nbsp;</p><p>We recommend completing the second round **within the next 24 hours** to stay in the selection process.</p><p>If you have any questions or face any technical issues, feel free to reach out to us.</p><p>Wishing you all the best!</p><p>Warm regards, &nbsp;<br>**HR Department** &nbsp;<br>Aleph INDIA &nbsp;<br>hr@alephindia.in<br>+91 9876543212</p>', '1', '1', '13', '1', '2025-08-22 08:01:32', '2025-08-22 08:43:29', '36');

-- --------------------------------------------------------

--
-- Table structure for table `job_application_round2_answers`
--

CREATE TABLE `job_application_round2_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` text DEFAULT NULL,
  `department_id` text DEFAULT NULL,
  `vacancy_id` text DEFAULT NULL,
  `application_id` text DEFAULT NULL,
  `department_question_paper_id` text DEFAULT NULL,
  `round_2_answer_1` text DEFAULT NULL,
  `round_2_answer_2` text DEFAULT NULL,
  `round_2_answer_3` text DEFAULT NULL,
  `round_2_answer_4` text DEFAULT NULL,
  `round_2_answer_5` text DEFAULT NULL,
  `round_2_answer_6` text DEFAULT NULL,
  `round_2_answer_7` text DEFAULT NULL,
  `round_2_answer_8` text DEFAULT NULL,
  `round_2_answer_9` text DEFAULT NULL,
  `round_2_answer_10` text DEFAULT NULL,
  `round_2_answer_11` text DEFAULT NULL,
  `round_2_answer_12` text DEFAULT NULL,
  `round_2_answer_13` text DEFAULT NULL,
  `round_2_answer_14` text DEFAULT NULL,
  `round_2_answer_15` text DEFAULT NULL,
  `round_2_answer_16` text DEFAULT NULL,
  `round_2_answer_17` text DEFAULT NULL,
  `round_2_answer_18` text DEFAULT NULL,
  `round_2_answer_19` text DEFAULT NULL,
  `round_2_answer_20` text DEFAULT NULL,
  `round_2_answer_21` text DEFAULT NULL,
  `round_2_answer_22` text DEFAULT NULL,
  `round_2_answer_23` text DEFAULT NULL,
  `round_2_answer_24` text DEFAULT NULL,
  `round_2_answer_25` text DEFAULT NULL,
  `total_questions` text DEFAULT NULL,
  `total_correct_answers` text DEFAULT NULL,
  `total_wrong_answers` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `department_test_start_time` varchar(10) DEFAULT NULL,
  `department_test_end_time` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_application_round2_answers`
--

INSERT INTO `job_application_round2_answers` (`id`, `user_id`, `department_id`, `vacancy_id`, `application_id`, `department_question_paper_id`, `round_2_answer_1`, `round_2_answer_2`, `round_2_answer_3`, `round_2_answer_4`, `round_2_answer_5`, `round_2_answer_6`, `round_2_answer_7`, `round_2_answer_8`, `round_2_answer_9`, `round_2_answer_10`, `round_2_answer_11`, `round_2_answer_12`, `round_2_answer_13`, `round_2_answer_14`, `round_2_answer_15`, `round_2_answer_16`, `round_2_answer_17`, `round_2_answer_18`, `round_2_answer_19`, `round_2_answer_20`, `round_2_answer_21`, `round_2_answer_22`, `round_2_answer_23`, `round_2_answer_24`, `round_2_answer_25`, `total_questions`, `total_correct_answers`, `total_wrong_answers`, `created_at`, `updated_at`, `department_test_start_time`, `department_test_end_time`) VALUES
(24, '58', '21', '16', '67', '10', 'Overseeing production and delivery of goods/services efficiently', 'Reducing waste and improving efficiency', 'Pareto Chart', 'Production efficiency and quality', 'Achieving near-zero defects in processes', 'Autocratic', 'A stage that slows down the overall process', 'Continuous small improvements', 'Matching production with demand', 'Delphi method', 'Guiding teams through process/system transitions', 'Order Fulfillment Cycle Time', 'Producing goods only when needed', 'Marketing strategy development', 'Finance, Customers, Internal Processes, Learning & Growth', 'Employee absenteeism rate', 'Finding underlying cause of operational problems', 'ISO 9001', 'Ensuring operational strategy aligns with organizational goals', 'Facilitate mediation and find win-win solution', NULL, NULL, NULL, NULL, NULL, '20', '20', '0', '2025-08-22 07:20:21', '2025-08-22 07:20:21', '12:48 PM', '12:50 PM'),
(25, '59', '21', '17', '69', '13', 'Support day-to-day business operations and ensure smooth workflow', 'All of the above', 'Standard Operating Procedure', 'MS Excel', 'The total time between placing an order and receiving it', 'Time management', 'Fast In, Fast Out', 'Packing List', 'To update routine tasks, progress, and issues', 'Process efficiency', 'Sort, Set in Order, Shine, Standardize, Sustain', 'Identify the problem clearly', 'Fishbone (Ishikawa) Diagram', 'Supply Chain/Logistics', 'Clear, concise, and polite communication', 'Innovation', 'It prevents downtime', 'Scheduling and tracking tasks over time', 'MS Excel knowledge', '80% of results come from 20% of efforts', NULL, NULL, NULL, NULL, NULL, '20', '13', '7', '2025-08-22 08:43:29', '2025-08-22 08:43:29', '02:11 PM', '02:13 PM');

-- --------------------------------------------------------

--
-- Table structure for table `job_application_round3s`
--

CREATE TABLE `job_application_round3s` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `application_id` text DEFAULT NULL,
  `user_id` text DEFAULT NULL,
  `round_3_message_input` text DEFAULT NULL,
  `is_round_3_mail_sent` text DEFAULT NULL,
  `is_round_3_pass` text DEFAULT NULL,
  `is_round_3_completed` text DEFAULT NULL,
  `round_1_id` text DEFAULT NULL,
  `round_2_id` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `interview_type` text DEFAULT NULL,
  `interview_date` text NOT NULL,
  `interview_time` text DEFAULT NULL,
  `interviewer_name_id` text DEFAULT NULL,
  `round_3_message_input_for_interviewer` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_application_round3s`
--

INSERT INTO `job_application_round3s` (`id`, `application_id`, `user_id`, `round_3_message_input`, `is_round_3_mail_sent`, `is_round_3_pass`, `is_round_3_completed`, `round_1_id`, `round_2_id`, `created_at`, `updated_at`, `interview_type`, `interview_date`, `interview_time`, `interviewer_name_id`, `round_3_message_input_for_interviewer`) VALUES
(21, '67', '58', '<p>Dear Test,</p><p>Greetings from Aleph INDIA!</p><p>We are pleased to inform you that you have successfully completed the first two rounds of our recruitment process. We appreciate your continued interest and performance throughout.</p><p>You are now shortlisted for the ** Round 3 - Manager Level ** – &nbsp;** <strong>(</strong> <strong>Face To Face )</strong> Interview**, scheduled as follows:</p><p>🗓️ <strong>Date :</strong>&nbsp;<strong>( 25-8-2025 )</strong><br>⏰<strong> Time :&nbsp;( 11:00 AM )</strong><br>📍 <strong>Venue :</strong> Aleph INDIA, 2A, NCPL Web Tower, Sector 9,Noida 201301 (Delhi NCR)<br>📍 <strong>Meeting Link :&nbsp;</strong>&nbsp;</p><p>### 📌 Important Instructions:<br>- Please bring a copy of your updated resume and original documents (if not already submitted).<br>- Dress in formal attire and arrive 10–15 minutes before your scheduled time.<br>- If you are unable to attend at the given time, please inform us in advance.</p><p>Google Map Link - <a href=\"https://maps.app.goo.gl/QmXMjU9sfSHHfq38A\">\"https://maps.app.goo.gl/QmXMjU9sfSHHfq38A\"</a></p><p>We look forward to meeting you in person and concluding the final step of the selection process.</p><p>Best regards, &nbsp;<br>** Sandeep Singh ** &nbsp;<br>HR Department &nbsp;<br>Aleph INDIA &nbsp;<br>hr@alephindia.in &nbsp;<br>+91 9876543219</p>', '1', '1', '1', '35', '21', '2025-08-22 07:30:57', '2025-08-22 07:40:11', 'face to face', '2025-08-25', '11:00', '1', '<p>Dear <strong>( Akash )</strong>,</p><p>This is to inform you that an interview has been scheduled as per the details below:</p><p><strong>Candidate Name:</strong> Test &nbsp;<br><strong>Position Applied:</strong> Senior Manager (Operations Head) &nbsp;<br><strong>Interview Round:</strong> Round 3 – Manager Level &nbsp;<br><strong>Interview Type:</strong> &nbsp;<strong>( Face To Face )</strong> &nbsp;<br><strong>Date:&nbsp;</strong>&nbsp;<strong>( 25-08-2025 )</strong><br><strong>Time: &nbsp; ( 11:00 AM )</strong></p><p>If Virtual:<br>Meeting Link:&nbsp;</p><p>Additional Notes - No<br>Please ensure you have reviewed the candidate’s resume and assessment details before the interview.</p><p>Best regards, &nbsp;<br>Sandeep Singh &nbsp;<br>HR Department &nbsp;<br>Aleph INDIA &nbsp;<br>hr@alephindia.in &nbsp;<br>+91 9876543219</p>'),
(22, '69', '59', '<p>Dear komal,</p><p>Greetings from Aleph INDIA!</p><p>We are pleased to inform you that you have successfully completed the first two rounds of our recruitment process. We appreciate your continued interest and performance throughout.</p><p>You are now shortlisted for the ** Round 3 - Manager Level ** – &nbsp;** <strong>( Face To Face )</strong> Interview**, scheduled as follows:</p><p>🗓️ <strong>Date :</strong>&nbsp;<strong>( 26-08-2025 )</strong><br>⏰<strong> Time :&nbsp;( 11:00 AM )</strong><br>📍 <strong>Venue :</strong> Aleph INDIA, 2A, NCPL Web Tower, Sector 9,Noida 201301 (Delhi NCR)<br>📍 <strong>Meeting Link :&nbsp;</strong>&nbsp;</p><p>### 📌 Important Instructions:<br>- Please bring a copy of your updated resume and original documents (if not already submitted).<br>- Dress in formal attire and arrive 10–15 minutes before your scheduled time.<br>- If you are unable to attend at the given time, please inform us in advance.</p><p>Google Map Link - <a href=\"https://maps.app.goo.gl/QmXMjU9sfSHHfq38A\">\"https://maps.app.goo.gl/QmXMjU9sfSHHfq38A\"</a></p><p>We look forward to meeting you in person and concluding the final step of the selection process.</p><p>Best regards, &nbsp;<br>** Sandeep Singh ** &nbsp;<br>HR Department &nbsp;<br>Aleph INDIA &nbsp;<br>hr@alephindia.in &nbsp;<br>+91 9876543219</p>', '1', '1', '1', '36', '22', '2025-08-22 08:46:05', '2025-08-22 08:46:36', 'face to face', '2025-08-26', '11:00', '1', '<p>Dear <strong>( Akash )</strong>,</p><p>This is to inform you that an interview has been scheduled as per the details below:</p><p><strong>Candidate Name:</strong> komal &nbsp;<br><strong>Position Applied:</strong> Operations Executive Trainee &nbsp;<br><strong>Interview Round:</strong> Round 3 – Manager Level &nbsp;<br><strong>Interview Type:</strong> &nbsp;<strong>( Face To Face )</strong> &nbsp;<br><strong>Date:&nbsp;</strong>&nbsp;<strong>( 26-08-2025 )</strong><br><strong>Time: &nbsp; ( 11:00 AM )</strong></p><p>If Virtual:<br>Meeting Link:&nbsp;</p><p>Additional Notes - No<br>Please ensure you have reviewed the candidate’s resume and assessment details before the interview.</p><p>Best regards, &nbsp;<br>Sandeep Singh &nbsp;<br>HR Department &nbsp;<br>Aleph INDIA &nbsp;<br>hr@alephindia.in &nbsp;<br>+91 9876543219</p>');

-- --------------------------------------------------------

--
-- Table structure for table `mailformats`
--

CREATE TABLE `mailformats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` text DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mailformats`
--

INSERT INTO `mailformats` (`id`, `title`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Round 1', '<p>Dear {{ $user_name }},</p><p>Thank you for applying to Aleph INDIA.</p><p>We are pleased to inform you that your application has been shortlisted for the ** Round 1 - HR Level ** of our recruitment process. This round consists of a **General Knowledge / Aptitude Test**, which you are required to complete online.</p><p>Kindly find the details below:</p><p>📝 **Test Link:** &nbsp;<br>{{ $generalpaperlink }}</p><p>🔐 **Admin Panel Login:** &nbsp;<br>http://127.0.0.1:8000/user-login &nbsp;<br>Email: {{ $email }}&nbsp;<br>Password: {{ $password }}</p><p>📌 **Instructions:** &nbsp;<br>- Please login using the credentials provided above. &nbsp;<br>- Complete the test carefully and submit it within the given time. &nbsp;<br>- Ensure a stable internet connection while attempting the test.</p><p>We recommend completing this test **within the next 24 hours** to proceed to the next round.</p><p>If you have any questions or face any issues during login, feel free to reach out to us.</p><p>We wish you all the best!</p><p>Warm regards, &nbsp;<br>**HR Department** &nbsp;<br>Aleph INDIA &nbsp;<br>hr@alephindia.in<br>+91 9876543210&nbsp;</p>', '2025-07-22 03:17:34', '2025-08-12 11:10:38'),
(2, 'Round 2', '<p>Dear {{ $user_name }},</p><p>Greetings from Aleph INDIA!</p><p>We are pleased to inform you that you have successfully completed the ** Round 1 - HR Level (General Knowledge / Aptitude Test)** of our hiring process.</p><p>You have now been shortlisted for the ** Round 2 - Department Level **, which will be conducted online through your dashboard.</p><p>🔐 **Admin Panel Login:** &nbsp;<br>http://127.0.0.1:8000/user-login &nbsp;<br>Email: {{ $email }} &nbsp;<br>Password: {{ $password }}</p><p>📝 **Second Round Test Link:** &nbsp;<br>{{ $departmentpaperlink }}</p><p>📌 **Instructions:** &nbsp;<br>- Please login to your panel using the above credentials. &nbsp;<br>- Attempt the second round as per the instructions on the screen. &nbsp;<br>- Submit the test within the given time frame. &nbsp;</p><p>We recommend completing the second round **within the next 24 hours** to stay in the selection process.</p><p>If you have any questions or face any technical issues, feel free to reach out to us.</p><p>Wishing you all the best!</p><p>Warm regards, &nbsp;<br>**HR Department** &nbsp;<br>Aleph INDIA &nbsp;<br>hr@alephindia.in<br>+91 9876543212</p>', '2025-07-22 03:41:21', '2025-08-12 11:11:48'),
(3, 'Round 3 - candidate', '<p>Dear {{ $user_name }},</p><p>Greetings from Aleph INDIA!</p><p>We are pleased to inform you that you have successfully completed the first two rounds of our recruitment process. We appreciate your continued interest and performance throughout.</p><p>You are now shortlisted for the ** Round 3 - Manager Level ** – &nbsp;** <strong>( ENTER INTERVIEW TYPE )</strong> Interview**, scheduled as follows:</p><p>🗓️ <strong>Date :</strong>&nbsp;<strong>( ENTER DATE )</strong><br>⏰<strong> Time :&nbsp;( ENTER TIME )</strong><br>📍 <strong>Venue :</strong> Aleph INDIA, 2A, NCPL Web Tower, Sector 9,Noida 201301 (Delhi NCR)<br>📍 <strong>Meeting Link :&nbsp;</strong>&nbsp;</p><p>### 📌 Important Instructions:<br>- Please bring a copy of your updated resume and original documents (if not already submitted).<br>- Dress in formal attire and arrive 10–15 minutes before your scheduled time.<br>- If you are unable to attend at the given time, please inform us in advance.</p><p>Google Map Link - <a href=\"https://maps.app.goo.gl/QmXMjU9sfSHHfq38A\">\"https://maps.app.goo.gl/QmXMjU9sfSHHfq38A\"</a></p><p>We look forward to meeting you in person and concluding the final step of the selection process.</p><p>Best regards, &nbsp;<br>** {{ $hr_name}} ** &nbsp;<br>HR Department &nbsp;<br>Aleph INDIA &nbsp;<br>hr@alephindia.in &nbsp;<br>+91 9876543219</p>', '2025-07-22 03:43:13', '2025-08-14 07:18:06'),
(4, 'Hiring Mail', '<p>Dear <strong>{{ user_name }}</strong>,</p><p>Congratulations! 🎉</p><p>We are pleased to inform you that you have successfully completed all rounds of the recruitment process for <strong>{{ job_position }}</strong> at <strong>Aleph INDIA</strong>. We truly appreciate the time, dedication, and effort you invested throughout the interview process.</p><p>You have been <strong>selected for the position</strong>, and we are excited to welcome you to our team.</p><p>👉 To proceed with your onboarding, we kindly request you to <strong>upload the remaining required documents on your Admin Panel within the next 2 working days</strong>.</p><p>Please ensure that the documents are clear and valid to avoid any delays in the joining process.</p><p>If you have any queries or face difficulties during the upload, feel free to reach out to our HR team at <strong>hr@alephindia.in</strong>.</p><p>We look forward to working with you and wish you great success in your journey with us.</p><p>Warm regards,<br><strong>{{ hr_name }}</strong><br>HR Department<br>Aleph INDIA®<br>🌐 <a href=\"http://www.alephindia.in\">www.alephindia.in</a></p>', '2025-08-04 07:36:14', '2025-08-19 05:57:07'),
(5, 'Round 3 - Interviewer', '<p>Dear <strong>( ENTER NAME )</strong>,</p><p>This is to inform you that an interview has been scheduled as per the details below:</p><p><strong>Candidate Name:</strong> {{ $candidate_name }} &nbsp;<br><strong>Position Applied:</strong> {{ $job_title }} &nbsp;<br><strong>Interview Round:</strong> Round 3 – Manager Level &nbsp;<br><strong>Interview Type:</strong> &nbsp;<strong>( ENTER TYPE )</strong> &nbsp;<br><strong>Date:&nbsp;</strong>&nbsp;<strong>( ENTER DATE )</strong><br><strong>Time: &nbsp; ( ENTER TIME )</strong></p><p>If Virtual:<br>Meeting Link:&nbsp;</p><p>Additional Notes - No<br>Please ensure you have reviewed the candidate’s resume and assessment details before the interview.</p><p>Best regards, &nbsp;<br>{{ $hr_name }} &nbsp;<br>HR Department &nbsp;<br>Aleph INDIA &nbsp;<br>hr@alephindia.in &nbsp;<br>+91 9876543219</p>', '2025-08-13 10:49:27', '2025-08-22 08:44:21'),
(6, 'UAN Tutorial Mail', '<p>Dear <strong>[Candidate Name]</strong>,</p><p>We have received your details successfully. However, we noticed that your <strong>UAN (Universal Account Number)</strong> has not been provided.</p><p>UAN is mandatory for document verification and further processing.<br>You can generate your UAN through the official EPFO portal:</p><p>🔗 EPFO UAN Member Portal - https://unifiedportal-mem.epfindia.gov.in/memberinterface/<br>📺 How to Register for UAN &nbsp;- https://www.youtube.com/watch?v=fE0KnDujx7c</p><p>Once your UAN is generated, kindly update it in your profile or share it with us at the earliest for smooth processing of your application.</p><p>Regards,<br><strong>HR Team</strong><br>Aleph INDIA</p>', '2025-08-25 10:02:14', '2025-08-25 11:20:21');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(2, '2025_07_01_073211_create_admins_table', 1),
(3, '2025_07_05_075713_create_departments_table', 2),
(4, '2025_07_05_111529_create_designations_table', 3),
(5, '2025_07_07_044727_create_qualifications_table', 4),
(6, '2025_07_07_053915_create_vacancies_table', 5),
(7, '2025_07_10_052546_create_questionpapers_table', 6),
(8, '2025_07_16_070905_create_job_applications_table', 7),
(9, '2014_10_12_000000_create_users_table', 8),
(10, '2025_07_21_092323_create_generalquestionpapaers_table', 9),
(11, '2025_07_22_073348_create_mailformats_table', 10),
(12, '2025_07_23_062459_create_job_application_round1s_table', 11),
(13, '2025_07_24_095441_create_job_application_round1_answers_table', 12),
(14, '2025_07_28_055200_create_job_application_round2s_table', 13),
(15, '2025_07_28_074805_create_job_application_round2_answers_table', 14),
(16, '2025_07_29_051655_create_job_application_round3s_table', 15),
(17, '2025_07_30_052220_create_job_application_final_rounds_table', 16),
(18, '2025_08_05_150904_create_userdocuments_table', 17),
(19, '2025_08_11_112715_create_thirdpartyverifications_table', 18),
(20, '2025_08_13_165500_create_interviewerlists_table', 19),
(21, '2025_08_18_095616_create_directors_table', 20);

-- --------------------------------------------------------

--
-- Table structure for table `qualifications`
--

CREATE TABLE `qualifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `qualification_name` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `designation_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `qualifications`
--

INSERT INTO `qualifications` (`id`, `qualification_name`, `created_at`, `updated_at`, `designation_id`, `department_id`) VALUES
(17, 'B.Tech / B.E.', '2025-07-07 02:23:58', '2025-07-07 02:23:58', 16, 13),
(18, 'B.Tech / B.E. /  M.Tech', '2025-07-07 02:27:55', '2025-07-07 02:27:55', 15, 13),
(19, 'M.Tech / MBA (Tech)', '2025-07-07 02:28:44', '2025-07-07 02:28:44', 8, 13),
(20, 'M.Tech / MBA (Tech)', '2025-07-07 02:28:56', '2025-07-07 02:28:56', 2, 13),
(21, 'BBA / BA / B.Com / Diploma in Office Administration', '2025-07-07 02:30:22', '2025-07-07 02:30:22', 16, 12),
(22, 'BBA / MBA / PGDM (Admin/Management)', '2025-07-07 02:30:52', '2025-07-07 02:30:52', 12, 12),
(23, 'LLB/BA,  LLB/BBA , LLB', '2025-07-07 03:12:24', '2025-07-07 03:12:24', 16, 11),
(24, 'LLB / LLM', '2025-07-07 03:13:19', '2025-07-07 03:13:19', 9, 11),
(25, 'BBA / B.Com / B.Sc / MBA', '2025-07-07 03:14:07', '2025-07-07 03:14:07', 16, 10),
(26, 'MBA (SCM), PGDM, or Engineering + SCM cert.', '2025-07-07 03:15:37', '2025-07-07 03:15:37', 7, 10),
(27, 'BBA / B.Tech, MBA', '2025-07-07 03:16:28', '2025-07-07 03:16:28', 12, 9),
(28, 'MBA (Ops/Logistics)', '2025-07-07 03:17:09', '2025-07-07 03:17:09', 3, 9),
(29, 'B.Tech / M.Tech / M.Sc', '2025-07-07 03:17:47', '2025-07-07 03:17:47', 16, 8),
(30, 'Ph.D. / M.Tech', '2025-07-07 03:18:13', '2025-07-07 03:18:13', 5, 8),
(31, 'BCA / B.Sc (CS) / B.Tech (CS/IT)', '2025-07-07 03:18:33', '2025-07-07 03:18:33', 16, 7),
(32, 'MCA / B.Tech / M.Tech (CS)', '2025-07-07 03:18:53', '2025-07-07 03:18:53', 15, 7),
(33, 'BA/BBA', '2025-07-07 03:21:36', '2025-07-07 03:21:36', 15, 6),
(34, 'MBA', '2025-07-07 03:22:31', '2025-07-07 03:22:31', 10, 6),
(35, 'BBA / BA (Marketing), BMM, Mass Comm.', '2025-07-07 03:22:47', '2025-07-07 03:22:47', 16, 5),
(36, 'MBA (Marketing), PGDM (Brand, Digital)', '2025-07-07 03:23:09', '2025-07-07 03:23:09', 7, 5),
(37, 'BBA / B.Com / Any Graduate', '2025-07-07 03:23:35', '2025-07-07 03:23:35', 16, 4),
(38, 'MBA (Sales), PGDM (B2B, Channel Mgmt)', '2025-07-07 03:23:58', '2025-07-07 03:23:58', 6, 4),
(39, 'B.Com / M.Com / CA (Inter), Tally, GST knowledge', '2025-07-07 03:24:17', '2025-07-07 03:24:17', 16, 3),
(40, 'CA / CMA / MBA (Finance)', '2025-07-07 03:24:35', '2025-07-07 03:24:35', 4, 3),
(41, 'B.Com / BBA / CFA', '2025-07-07 03:24:57', '2025-07-07 03:24:57', 16, 2),
(42, 'CA / CFA / MBA (Finance), CPA', '2025-07-07 03:25:31', '2025-07-07 03:25:31', 4, 2),
(43, 'BBA (HR), BA (Psychology/Sociology), MA (HRM)', '2025-07-07 03:25:46', '2025-07-07 03:25:46', 16, 1),
(44, 'MBA (HR), PGDM, labor law certifications', '2025-07-07 03:26:09', '2025-07-07 03:26:09', 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `questionpapers`
--

CREATE TABLE `questionpapers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `question_1` longtext DEFAULT NULL,
  `question_1_ans_1` text DEFAULT NULL,
  `question_1_ans_2` text DEFAULT NULL,
  `question_1_ans_3` text DEFAULT NULL,
  `question_1_ans_4` text DEFAULT NULL,
  `question_1_ans_final` varchar(255) DEFAULT NULL,
  `question_2` longtext DEFAULT NULL,
  `question_2_ans_1` text DEFAULT NULL,
  `question_2_ans_2` text DEFAULT NULL,
  `question_2_ans_3` text DEFAULT NULL,
  `question_2_ans_4` text DEFAULT NULL,
  `question_2_ans_final` varchar(255) DEFAULT NULL,
  `question_3` longtext DEFAULT NULL,
  `question_3_ans_1` text DEFAULT NULL,
  `question_3_ans_2` text DEFAULT NULL,
  `question_3_ans_3` text DEFAULT NULL,
  `question_3_ans_4` text DEFAULT NULL,
  `question_3_ans_final` varchar(255) DEFAULT NULL,
  `question_4` longtext DEFAULT NULL,
  `question_4_ans_1` text DEFAULT NULL,
  `question_4_ans_2` text DEFAULT NULL,
  `question_4_ans_3` text DEFAULT NULL,
  `question_4_ans_4` text DEFAULT NULL,
  `question_4_ans_final` varchar(255) DEFAULT NULL,
  `question_5` longtext DEFAULT NULL,
  `question_5_ans_1` text DEFAULT NULL,
  `question_5_ans_2` text DEFAULT NULL,
  `question_5_ans_3` text DEFAULT NULL,
  `question_5_ans_4` text DEFAULT NULL,
  `question_5_ans_final` varchar(255) DEFAULT NULL,
  `question_6` longtext DEFAULT NULL,
  `question_6_ans_1` text DEFAULT NULL,
  `question_6_ans_2` text DEFAULT NULL,
  `question_6_ans_3` text DEFAULT NULL,
  `question_6_ans_4` text DEFAULT NULL,
  `question_6_ans_final` varchar(255) DEFAULT NULL,
  `question_7` longtext DEFAULT NULL,
  `question_7_ans_1` text DEFAULT NULL,
  `question_7_ans_2` text DEFAULT NULL,
  `question_7_ans_3` text DEFAULT NULL,
  `question_7_ans_4` text DEFAULT NULL,
  `question_7_ans_final` varchar(255) DEFAULT NULL,
  `question_8` longtext DEFAULT NULL,
  `question_8_ans_1` text DEFAULT NULL,
  `question_8_ans_2` text DEFAULT NULL,
  `question_8_ans_3` text DEFAULT NULL,
  `question_8_ans_4` text DEFAULT NULL,
  `question_8_ans_final` varchar(255) DEFAULT NULL,
  `question_9` longtext DEFAULT NULL,
  `question_9_ans_1` text DEFAULT NULL,
  `question_9_ans_2` text DEFAULT NULL,
  `question_9_ans_3` text DEFAULT NULL,
  `question_9_ans_4` text DEFAULT NULL,
  `question_9_ans_final` varchar(255) DEFAULT NULL,
  `question_10` longtext DEFAULT NULL,
  `question_10_ans_1` text DEFAULT NULL,
  `question_10_ans_2` text DEFAULT NULL,
  `question_10_ans_3` text DEFAULT NULL,
  `question_10_ans_4` text DEFAULT NULL,
  `question_10_ans_final` varchar(255) DEFAULT NULL,
  `question_11` longtext DEFAULT NULL,
  `question_11_ans_1` text DEFAULT NULL,
  `question_11_ans_2` text DEFAULT NULL,
  `question_11_ans_3` text DEFAULT NULL,
  `question_11_ans_4` text DEFAULT NULL,
  `question_11_ans_final` varchar(255) DEFAULT NULL,
  `question_12` longtext DEFAULT NULL,
  `question_12_ans_1` text DEFAULT NULL,
  `question_12_ans_2` text DEFAULT NULL,
  `question_12_ans_3` text DEFAULT NULL,
  `question_12_ans_4` text DEFAULT NULL,
  `question_12_ans_final` varchar(255) DEFAULT NULL,
  `question_13` longtext DEFAULT NULL,
  `question_13_ans_1` text DEFAULT NULL,
  `question_13_ans_2` text DEFAULT NULL,
  `question_13_ans_3` text DEFAULT NULL,
  `question_13_ans_4` text DEFAULT NULL,
  `question_13_ans_final` varchar(255) DEFAULT NULL,
  `question_14` longtext DEFAULT NULL,
  `question_14_ans_1` text DEFAULT NULL,
  `question_14_ans_2` text DEFAULT NULL,
  `question_14_ans_3` text DEFAULT NULL,
  `question_14_ans_4` text DEFAULT NULL,
  `question_14_ans_final` varchar(255) DEFAULT NULL,
  `question_15` longtext DEFAULT NULL,
  `question_15_ans_1` text DEFAULT NULL,
  `question_15_ans_2` text DEFAULT NULL,
  `question_15_ans_3` text DEFAULT NULL,
  `question_15_ans_4` text DEFAULT NULL,
  `question_15_ans_final` varchar(255) DEFAULT NULL,
  `question_16` longtext DEFAULT NULL,
  `question_16_ans_1` text DEFAULT NULL,
  `question_16_ans_2` text DEFAULT NULL,
  `question_16_ans_3` text DEFAULT NULL,
  `question_16_ans_4` text DEFAULT NULL,
  `question_16_ans_final` varchar(255) DEFAULT NULL,
  `question_17` longtext DEFAULT NULL,
  `question_17_ans_1` text DEFAULT NULL,
  `question_17_ans_2` text DEFAULT NULL,
  `question_17_ans_3` text DEFAULT NULL,
  `question_17_ans_4` text DEFAULT NULL,
  `question_17_ans_final` varchar(255) DEFAULT NULL,
  `question_18` longtext DEFAULT NULL,
  `question_18_ans_1` text DEFAULT NULL,
  `question_18_ans_2` text DEFAULT NULL,
  `question_18_ans_3` text DEFAULT NULL,
  `question_18_ans_4` text DEFAULT NULL,
  `question_18_ans_final` varchar(255) DEFAULT NULL,
  `question_19` longtext DEFAULT NULL,
  `question_19_ans_1` text DEFAULT NULL,
  `question_19_ans_2` text DEFAULT NULL,
  `question_19_ans_3` text DEFAULT NULL,
  `question_19_ans_4` text DEFAULT NULL,
  `question_19_ans_final` varchar(255) DEFAULT NULL,
  `question_20` longtext DEFAULT NULL,
  `question_20_ans_1` text DEFAULT NULL,
  `question_20_ans_2` text DEFAULT NULL,
  `question_20_ans_3` text DEFAULT NULL,
  `question_20_ans_4` text DEFAULT NULL,
  `question_20_ans_final` varchar(255) DEFAULT NULL,
  `question_21` longtext DEFAULT NULL,
  `question_21_ans_1` text DEFAULT NULL,
  `question_21_ans_2` text DEFAULT NULL,
  `question_21_ans_3` text DEFAULT NULL,
  `question_21_ans_4` text DEFAULT NULL,
  `question_21_ans_final` varchar(255) DEFAULT NULL,
  `question_22` longtext DEFAULT NULL,
  `question_22_ans_1` text DEFAULT NULL,
  `question_22_ans_2` text DEFAULT NULL,
  `question_22_ans_3` text DEFAULT NULL,
  `question_22_ans_4` text DEFAULT NULL,
  `question_22_ans_final` varchar(255) DEFAULT NULL,
  `question_23` longtext DEFAULT NULL,
  `question_23_ans_1` text DEFAULT NULL,
  `question_23_ans_2` text DEFAULT NULL,
  `question_23_ans_3` text DEFAULT NULL,
  `question_23_ans_4` text DEFAULT NULL,
  `question_23_ans_final` varchar(255) DEFAULT NULL,
  `question_24` longtext DEFAULT NULL,
  `question_24_ans_1` text DEFAULT NULL,
  `question_24_ans_2` text DEFAULT NULL,
  `question_24_ans_3` text DEFAULT NULL,
  `question_24_ans_4` text DEFAULT NULL,
  `question_24_ans_final` varchar(255) DEFAULT NULL,
  `question_25` longtext DEFAULT NULL,
  `question_25_ans_1` text DEFAULT NULL,
  `question_25_ans_2` text DEFAULT NULL,
  `question_25_ans_3` text DEFAULT NULL,
  `question_25_ans_4` text DEFAULT NULL,
  `question_25_ans_final` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `question_paper_code` text NOT NULL,
  `designation_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questionpapers`
--

INSERT INTO `questionpapers` (`id`, `department_id`, `question_1`, `question_1_ans_1`, `question_1_ans_2`, `question_1_ans_3`, `question_1_ans_4`, `question_1_ans_final`, `question_2`, `question_2_ans_1`, `question_2_ans_2`, `question_2_ans_3`, `question_2_ans_4`, `question_2_ans_final`, `question_3`, `question_3_ans_1`, `question_3_ans_2`, `question_3_ans_3`, `question_3_ans_4`, `question_3_ans_final`, `question_4`, `question_4_ans_1`, `question_4_ans_2`, `question_4_ans_3`, `question_4_ans_4`, `question_4_ans_final`, `question_5`, `question_5_ans_1`, `question_5_ans_2`, `question_5_ans_3`, `question_5_ans_4`, `question_5_ans_final`, `question_6`, `question_6_ans_1`, `question_6_ans_2`, `question_6_ans_3`, `question_6_ans_4`, `question_6_ans_final`, `question_7`, `question_7_ans_1`, `question_7_ans_2`, `question_7_ans_3`, `question_7_ans_4`, `question_7_ans_final`, `question_8`, `question_8_ans_1`, `question_8_ans_2`, `question_8_ans_3`, `question_8_ans_4`, `question_8_ans_final`, `question_9`, `question_9_ans_1`, `question_9_ans_2`, `question_9_ans_3`, `question_9_ans_4`, `question_9_ans_final`, `question_10`, `question_10_ans_1`, `question_10_ans_2`, `question_10_ans_3`, `question_10_ans_4`, `question_10_ans_final`, `question_11`, `question_11_ans_1`, `question_11_ans_2`, `question_11_ans_3`, `question_11_ans_4`, `question_11_ans_final`, `question_12`, `question_12_ans_1`, `question_12_ans_2`, `question_12_ans_3`, `question_12_ans_4`, `question_12_ans_final`, `question_13`, `question_13_ans_1`, `question_13_ans_2`, `question_13_ans_3`, `question_13_ans_4`, `question_13_ans_final`, `question_14`, `question_14_ans_1`, `question_14_ans_2`, `question_14_ans_3`, `question_14_ans_4`, `question_14_ans_final`, `question_15`, `question_15_ans_1`, `question_15_ans_2`, `question_15_ans_3`, `question_15_ans_4`, `question_15_ans_final`, `question_16`, `question_16_ans_1`, `question_16_ans_2`, `question_16_ans_3`, `question_16_ans_4`, `question_16_ans_final`, `question_17`, `question_17_ans_1`, `question_17_ans_2`, `question_17_ans_3`, `question_17_ans_4`, `question_17_ans_final`, `question_18`, `question_18_ans_1`, `question_18_ans_2`, `question_18_ans_3`, `question_18_ans_4`, `question_18_ans_final`, `question_19`, `question_19_ans_1`, `question_19_ans_2`, `question_19_ans_3`, `question_19_ans_4`, `question_19_ans_final`, `question_20`, `question_20_ans_1`, `question_20_ans_2`, `question_20_ans_3`, `question_20_ans_4`, `question_20_ans_final`, `question_21`, `question_21_ans_1`, `question_21_ans_2`, `question_21_ans_3`, `question_21_ans_4`, `question_21_ans_final`, `question_22`, `question_22_ans_1`, `question_22_ans_2`, `question_22_ans_3`, `question_22_ans_4`, `question_22_ans_final`, `question_23`, `question_23_ans_1`, `question_23_ans_2`, `question_23_ans_3`, `question_23_ans_4`, `question_23_ans_final`, `question_24`, `question_24_ans_1`, `question_24_ans_2`, `question_24_ans_3`, `question_24_ans_4`, `question_24_ans_final`, `question_25`, `question_25_ans_1`, `question_25_ans_2`, `question_25_ans_3`, `question_25_ans_4`, `question_25_ans_final`, `created_at`, `updated_at`, `question_paper_code`, `designation_id`) VALUES
(10, 21, 'Which of the following best defines Operations Management?', 'Managing marketing campaigns', 'Overseeing production and delivery of goods/services efficiently', 'Handling financial reporting', 'Supervising recruitment processes', 'Overseeing production and delivery of goods/services efficiently', 'Lean management primarily focuses on:', 'Increasing product features', 'Reducing waste and improving efficiency', 'Increasing workforce size', 'Expanding product portfolio', 'Reducing waste and improving efficiency', 'Which tool is commonly used for process improvement?', 'SWOT Analysis', 'Pareto Chart', 'Financial Ratios', 'Balanced Scorecard', 'Pareto Chart', 'The primary KPI for an Operations Head in a manufacturing unit is:', 'Employee turnover', 'Production efficiency and quality', 'Customer satisfaction surveys', 'Marketing spend', 'Production efficiency and quality', 'Six Sigma methodology aims at:', 'Reducing marketing costs', 'Achieving near-zero defects in processes', 'Expanding product range', 'Automating customer service', 'Achieving near-zero defects in processes', 'Which leadership style is most effective for operations heads in crisis management?', 'Autocratic', 'Democratic', 'Laissez-faire', 'Transactional', 'Autocratic', 'A bottleneck in operations refers to:', 'The highest performing stage in a process', 'A stage that slows down the overall process', 'The point where customer demand increases', 'A shortage of financial resources', 'A stage that slows down the overall process', 'Kaizen refers to:', 'Large-scale process redesign', 'Continuous small improvements', 'Crisis management technique', 'Outsourcing strategy', 'Continuous small improvements', 'Capacity Planning helps in:', 'Determining number of new employees', 'Estimating marketing budget', 'Matching production with demand', 'Increasing product features', 'Matching production with demand', 'Which of these is a qualitative forecasting method?', 'Time series analysis', 'Regression analysis', 'Delphi method', 'Moving averages', 'Delphi method', 'Change Management in operations primarily deals with:', 'Advertising new products', 'Guiding teams through process/system transitions', 'Hiring external consultants', 'Reducing financial risks only', 'Guiding teams through process/system transitions', 'Which metric is critical for supply chain performance?', 'Order Fulfillment Cycle Time', 'Number of new hires', 'Net profit margin', 'Social media engagement', 'Order Fulfillment Cycle Time', 'In Just-in-Time (JIT) inventory system, the goal is:', 'Maintaining maximum stock', 'Producing goods only when needed', 'Bulk purchasing for discounts', 'Increasing warehouse capacity', 'Producing goods only when needed', 'Which of the following is NOT a role of an Operations Head?', 'Process optimization', 'Marketing strategy development', 'Resource allocation', 'Quality control', 'Marketing strategy development', 'The Balanced Scorecard evaluates performance across:', 'Finance, Customers, Internal Processes, Learning & Growth', 'Sales, HR, Finance, Legal', 'Employees, Competitors, Suppliers, Customers', 'Marketing, Sales, HR, IT', 'Finance, Customers, Internal Processes, Learning & Growth', 'Which HR-related metric should an Operations Head monitor closely?', 'Employee absenteeism rate', 'Marketing conversion rate', 'Customer churn rate', 'Gross profit margin', 'Employee absenteeism rate', 'Root Cause Analysis (RCA) is mainly used for:', 'Identifying marketing opportunities', 'Finding underlying cause of operational problems', 'Creating financial reports', 'Conducting employee appraisals', 'Finding underlying cause of operational problems', 'Which international standard focuses on Quality Management Systems?', 'ISO 14001', 'ISO 45001', 'ISO 9001', 'ISO 27001', 'ISO 9001', 'A Key responsibility of Senior Operations Head during strategic planning is:', 'Ensuring operational strategy aligns with organizational goals', 'Designing product packaging', 'Conducting customer focus groups', 'Creating advertisements', 'Ensuring operational strategy aligns with organizational goals', 'In conflict resolution between teams, an Operations Head should ideally:', 'Ignore conflicts', 'Escalate directly to CEO', 'Facilitate mediation and find win-win solution', 'Transfer employees immediately', 'Facilitate mediation and find win-win solution', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-22 06:33:25', '2025-08-22 06:33:25', 'OPE-SEN-0001', 23),
(11, 21, 'What is the primary responsibility of an Assistant Manager in Operations?', 'Setting company vision', 'Supervising daily processes and ensuring efficiency', 'Approving annual budgets', 'Designing marketing campaigns', 'Setting company vision', 'In a production process, reducing cycle time directly improves:', 'Product pricing', 'Customer satisfaction and throughput', 'Recruitment rate', 'Employee benefits', 'Customer satisfaction and throughput', 'Which tool is most suitable for tracking daily operational performance?', 'SWOT Analysis', 'KPI Dashboard', 'Customer Focus Group', 'Annual Report', 'KPI Dashboard', 'Which of the following best describes Standard Operating Procedures (SOPs)?', 'Marketing policies', 'Detailed step-by-step guidelines for routine tasks', 'Employee incentive plans', 'Legal compliance documents only', 'Detailed step-by-step guidelines for routine tasks', 'Which method is commonly used to identify inefficiencies in workflow?', 'Flowchart Mapping', 'Advertising Strategy', 'Customer Survey', 'Risk Hedging', 'Flowchart Mapping', 'Which of the following KPIs is most relevant for operations staff productivity?', 'Revenue Growth %', 'Output per Employee', 'Social Media Reach', 'Market Share', 'Output per Employee', 'An Assistant Manager needs to handle a delay in supply delivery. The first step should be:', 'Escalate to CEO immediately', 'Analyze impact and coordinate with supplier for solution', 'Terminate supplier contract', 'Increase workforce size', 'Analyze impact and coordinate with supplier for solution', 'Inventory Turnover Ratio measures:', 'Speed of recruitment', 'Number of times inventory is sold and replaced', 'Customer complaints', 'Profit margin', 'Number of times inventory is sold and replaced', 'Which quality control tool helps identify the most frequent problems in operations?', 'Gantt Chart', 'Pareto Chart (80/20 rule)', 'Forecasting Model', 'Brainstorming', 'Pareto Chart (80/20 rule)', 'Delegation of tasks by an Assistant Manager improves:', 'Employee ownership and efficiency', 'Cost of marketing', 'Financial audits', 'Stock market value', 'Employee ownership and efficiency', 'Which approach is best for motivating frontline staff?', 'Providing clear feedback and recognition', 'Increasing paperwork load', 'Frequent restructuring', 'Reducing training opportunities', 'Providing clear feedback and recognition', 'Which scheduling tool is widely used for monitoring project timelines?', 'SWOT Analysis', 'PERT/CPM Chart', 'Financial Ratios', 'Customer Survey', 'PERT/CPM Chart', 'In customer service operations, the key metric to track is:', 'Average Handling Time (AHT)', 'Social Media Followers', 'Recruitment Cost', 'Employee Turnover', 'Average Handling Time (AHT)', 'If a process has recurring breakdowns, the Assistant Manager should:', 'Ignore the issue until senior management notices', 'Conduct a Root Cause Analysis (RCA)', 'Fire the team', 'Reduce production hours', 'Conduct a Root Cause Analysis (RCA)', 'Which principle does Just-in-Time (JIT) inventory follow?', 'Store maximum goods', 'Produce or order goods only when required', 'Increase safety stock', 'Reduce supplier dependency', 'Produce or order goods only when required', 'Which skill is MOST important for an Assistant Operations Manager?', 'Negotiation and people management', 'Graphic design', 'Legal contract drafting', 'Website coding', 'Negotiation and people management', 'Which report should an Assistant Manager regularly prepare for senior management?', 'Daily Operations Performance Report', 'Quarterly Marketing Plan', 'Investor Relations Report', 'Social Media Engagement Report', 'Daily Operations Performance Report', 'Kaizen in operations refers to:', 'Major system overhaul', 'Continuous small improvements', 'Customer relationship strategy', 'Product pricing method', 'Continuous small improvements', 'Which of the following is NOT part of operations management?', 'Workforce Scheduling', 'Production Planning', 'Quality Control', 'Celebrity Endorsements', 'Celebrity Endorsements', 'If employee absenteeism is increasing in operations, the Assistant Manager should first:', 'Collect data and identify common reasons', 'Terminate absent employees immediately', 'Reduce work shifts', 'Cancel performance reviews', 'Collect data and identify common reasons', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-22 06:52:11', '2025-08-22 06:52:11', 'OPE-ASS-0001', 24),
(12, 21, 'Which of the following is the MOST critical role of an Operations Head?', 'Managing financial audits', 'Ensuring strategic alignment of operations with business goals', 'Hiring interns', 'Designing product logos', 'Ensuring strategic alignment of operations with business goals', 'A Balanced Scorecard is used to:', 'Record daily attendance', 'Measure organizational performance across multiple perspectives', 'Track warehouse inventory', 'Monitor marketing advertisements', 'Measure organizational performance across multiple perspectives', 'Which risk management strategy is MOST suitable for operational disruptions due to supplier failure?', 'Sole sourcing', 'Dual sourcing and backup suppliers', 'Increasing advertising spend', 'Increasing employee benefits', 'Dual sourcing and backup suppliers', 'In Business Continuity Planning (BCP), the focus is on:', 'Maintaining brand image', 'Ensuring critical operations continue during disruptions', 'Cutting HR costs', 'Enhancing product design', 'Ensuring critical operations continue during disruptions', 'Which of these is an example of a leading KPI in operations?', 'Customer complaints', 'On-time delivery rate', 'Machine downtime forecast', 'Net profit margin', 'Machine downtime forecast', 'Which lean tool is commonly used for visual workflow management?', 'Gantt Chart', 'Kanban Board', 'PERT Chart', 'Pareto Diagram', 'Kanban Board', 'The Theory of Constraints (TOC) emphasizes:', 'Focusing improvement efforts on the weakest link in the process', 'Increasing marketing budgets', 'Expanding into new markets', 'Reducing employee turnover', 'Focusing improvement efforts on the weakest link in the process', 'Which international standard deals with Occupational Health and Safety?', 'ISO 14001', 'ISO 9001', 'ISO 27001', 'ISO 45001', 'ISO 45001', 'A strategic sourcing decision is mainly concerned with:', 'Selecting suppliers based on long-term value and risk management', 'Daily attendance reporting', 'Hiring sales agents', 'Setting product pricing', 'Selecting suppliers based on long-term value and risk management', 'Benchmarking in operations means:', 'Comparing against legal requirements only', 'Setting internal budgets', 'Comparing company practices with industry best practices', 'Testing employee skills', 'Comparing company practices with industry best practices', 'In operational excellence, Hoshin Kanri refers to:', 'Cost-cutting initiative', 'Strategic goal deployment method aligning all levels', 'A quality inspection technique', 'Supplier payment process', 'Strategic goal deployment method aligning all levels', 'What is the primary objective of Total Productive Maintenance (TPM)?', 'Reducing number of employees', 'Eliminating machine breakdowns and improving efficiency', 'Expanding product portfolio', 'Increasing marketing leads', 'Eliminating machine breakdowns and improving efficiency', 'Which decision is MOST appropriate for improving supply chain resilience?', 'Reduce warehouse capacity', 'Rely on a single logistics partner', 'Diversify suppliers and adopt digital tracking', 'Avoid staff training', 'Diversify suppliers and adopt digital tracking', 'An Operations Head is reviewing a “Cost of Poor Quality” (COPQ) report. Which cost is included?', 'Advertising cost', 'Rework and warranty claims', 'Employee salaries', 'Rent of office space', 'Rework and warranty claims', 'In strategic leadership, transformational leadership style is best described as:', 'Inspiring and motivating teams towards vision and change', 'Focusing only on strict supervision', 'Avoiding risks and maintaining status quo', 'Delegating everything to juniors', 'Inspiring and motivating teams towards vision and change', 'Which metric best measures operational agility?', 'Employee engagement survey', 'Speed of adapting to market demand changes', 'Office rent cost', 'Profit margin only', 'Speed of adapting to market demand changes', 'In risk management, FMEA (Failure Mode and Effects Analysis) is used for:', 'Tracking HR turnover', 'Identifying potential failures and their impact before they occur', 'Analyzing competitor pricing', 'Forecasting revenue growth', 'Identifying potential failures and their impact before they occur', 'What is the role of an Operations Head in digital transformation?', 'Ignore technology adoption', 'Ensure operational processes are digitized for efficiency', 'Focus only on traditional paperwork', 'Reduce IT budget', 'Ensure operational processes are digitized for efficiency', 'Which of these directly contributes to sustainable operations management?', 'Energy-efficient processes and waste reduction', 'Hiring only part-time workers', 'Increasing supplier credit period', 'Shifting operations abroad', 'Energy-efficient processes and waste reduction', 'In conflict management at a senior level, the Operations Head should:', 'Use negotiation and collaboration techniques for win-win', 'Punish both parties immediately', 'Transfer employees to other teams', 'Avoid interference', 'Use negotiation and collaboration techniques for win-win', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-22 07:12:14', '2025-08-22 07:12:14', 'OPE-SEN-0002', 23),
(13, 21, 'The primary role of an Operations Executive Trainee is to:', 'Manage company accounts', 'Support day-to-day business operations and ensure smooth workflow', 'Create company advertisements', 'Handle legal disputes', 'Support day-to-day business operations and ensure smooth workflow', 'Which of the following is an example of an operational activity?', 'Manufacturing products', 'Customer delivery scheduling', 'Maintaining inventory records', 'All of the above', 'All of the above', 'The term SOP in operations stands for:', 'Standard Operating Procedure', 'System of Productivity', 'Sales Order Processing', 'Safety of People', 'Standard Operating Procedure', 'Which software is MOST commonly used for data analysis in operations?', 'MS Word', 'MS Excel', 'Photoshop', 'AutoCAD', 'MS Excel', 'Lead Time refers to:', 'The time taken to hire employees', 'The total time between placing an order and receiving it', 'The break time of employees', 'The machine setup time only', 'The total time between placing an order and receiving it', 'Which one is a soft skill required for an Operations Trainee?', 'Communication', 'Teamwork', 'Time management', 'All of the above', 'All of the above', 'FIFO method in inventory management stands for:', 'First In, First Out', 'Fast In, Fast Out', 'Financial Input, Final Output', 'Fixed Inventory, Fixed Order', 'First In, First Out', 'Which document is MOST important while dispatching goods?', 'Sales Invoice', 'Delivery Challan', 'Packing List', 'All of the above', 'All of the above', 'The main purpose of a Daily Operations Report is:', 'To record advertisements', 'To update routine tasks, progress, and issues', 'To check employee birthdays', 'To review competitor sales', 'To update routine tasks, progress, and issues', 'Which of the following is a Key Performance Indicator (KPI) in operations?', 'On-time delivery rate', 'Customer satisfaction', 'Process efficiency', 'All of the above', 'All of the above', 'The 5S Methodology in operations includes:', 'Sort, Set in Order, Shine, Standardize, Sustain', 'Sell, Save, Supply, Send, Support', 'Simple, Smart, Safe, Secure, Standard', 'Short, Small, Safe, Slow, Save', 'Sort, Set in Order, Shine, Standardize, Sustain', 'In problem-solving, the first step is:', 'Implement solution', 'Identify the problem clearly', 'Review performance', 'Collect competitor data', 'Identify the problem clearly', 'Which tool is used for root cause analysis in operations?', 'Pareto Chart', 'Fishbone (Ishikawa) Diagram', 'SWOT Analysis', 'Gantt Chart', 'Fishbone (Ishikawa) Diagram', 'Which department works MOST closely with Operations?', 'HR', 'Finance', 'Supply Chain/Logistics', 'All of the above', 'All of the above', 'In business communication, the most effective way is:', 'Clear, concise, and polite communication', 'Using difficult words', 'Sending long emails with no headings', 'Avoiding reports', 'Clear, concise, and polite communication', 'Which one is NOT a type of waste in Lean Operations?', 'Overproduction', 'Waiting', 'Transportation', 'Innovation', 'Innovation', 'Safety in operations is important because:', 'It improves employee morale and reduces accidents', 'It reduces insurance costs', 'It prevents downtime', 'All of the above', 'All of the above', 'A Gantt Chart is used for:', 'Scheduling and tracking tasks over time', 'Calculating profit', 'Preparing invoices', 'Designing logos', 'Scheduling and tracking tasks over time', 'Which skill is MOST useful for Operations Executive Trainees in handling reports?', 'Data entry accuracy', 'Analytical thinking', 'MS Excel knowledge', 'All of the above', 'All of the above', 'In time management, the 80/20 rule (Pareto Principle) means:', '80% of results come from 20% of efforts', '80% of people work 20% of time', '20% of tasks are not important', '80% of time is wasted in operations', '80% of results come from 20% of efforts', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-22 08:01:13', '2025-08-22 08:01:13', 'OPE-OPE-0001', 52);

-- --------------------------------------------------------

--
-- Table structure for table `thirdpartyverifications`
--

CREATE TABLE `thirdpartyverifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text DEFAULT NULL,
  `email` text DEFAULT NULL,
  `phone` text DEFAULT NULL,
  `password` text DEFAULT NULL,
  `status` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `check_password` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `thirdpartyverifications`
--

INSERT INTO `thirdpartyverifications` (`id`, `name`, `email`, `phone`, `password`, `status`, `created_at`, `updated_at`, `check_password`) VALUES
(1, 'Alepha Agent', 'akashchauhan00091@gmail.com', '0987654321', '$2y$10$c4qJWGpO1w5wfZp2iw8U3Ooivzb2vajQclUMzhy8/VNfkzUAr2e9y', '1', '2025-08-11 10:42:15', '2025-08-11 11:04:00', '1111');

-- --------------------------------------------------------

--
-- Table structure for table `userdocuments`
--

CREATE TABLE `userdocuments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` text DEFAULT NULL,
  `passport_size_photograph` text DEFAULT NULL,
  `aadhar_card_front_back` text DEFAULT NULL,
  `pan_card` text DEFAULT NULL,
  `medical_fitness_certificate` text DEFAULT NULL,
  `address_proof_if_different_from_aadhar` text DEFAULT NULL,
  `10th_certificate` text DEFAULT NULL,
  `12th_certificate` text DEFAULT NULL,
  `graduation_certificate` text DEFAULT NULL,
  `post_graduation_certificate` text DEFAULT NULL,
  `experience_letters` text DEFAULT NULL,
  `relieving_letter_from_last_employer` text DEFAULT NULL,
  `salary_slips_1` text DEFAULT NULL,
  `salary_slips_2` text DEFAULT NULL,
  `salary_slips_3` text DEFAULT NULL,
  `bank_name` text DEFAULT NULL,
  `account_number` text DEFAULT NULL,
  `ifsc_code` text DEFAULT NULL,
  `cancelled_cheque_or_bank_passbook_copy` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `application_id` text DEFAULT NULL,
  `is_bank_details_verified` int(11) DEFAULT NULL,
  `is_cancelled_cheque_or_bank_passbook_copy_verified` int(11) DEFAULT NULL,
  `is_passport_size_photograph_verified` int(11) DEFAULT NULL,
  `is_aadhar_card_front_back_verified` int(11) DEFAULT NULL,
  `is_pan_card_verified` int(11) DEFAULT NULL,
  `is_medical_fitness_certificate_verified` int(11) DEFAULT NULL,
  `is_address_proof_if_different_from_aadhar_verified` int(11) DEFAULT NULL,
  `is_10th_certificate_verified` int(11) DEFAULT NULL,
  `is_12th_certificate_verified` int(11) DEFAULT NULL,
  `is_graduation_certificate_verified` int(11) DEFAULT NULL,
  `is_post_graduation_certificate_verified` int(11) DEFAULT NULL,
  `is_experience_letters_verified` int(11) DEFAULT NULL,
  `is_relieving_letter_from_last_employer_verified` int(11) DEFAULT NULL,
  `is_salary_slips_1_verified` int(11) DEFAULT NULL,
  `is_salary_slips_2_verified` int(11) DEFAULT NULL,
  `is_salary_slips_3_verified` int(11) DEFAULT NULL,
  `ask_candidate_pending_document` int(11) DEFAULT NULL,
  `document_verification_completed` int(11) DEFAULT NULL,
  `document_verification_mail_by_user_to_hr` text DEFAULT NULL,
  `is_have_uan_account` text DEFAULT NULL,
  `uan_account_number` text DEFAULT NULL,
  `uan_account_generate_steps_mail` longtext DEFAULT NULL,
  `uan_account_generate_steps_mail_sent` int(11) DEFAULT NULL,
  `is_uan_account_number_verified` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `userdocuments`
--

INSERT INTO `userdocuments` (`id`, `user_id`, `passport_size_photograph`, `aadhar_card_front_back`, `pan_card`, `medical_fitness_certificate`, `address_proof_if_different_from_aadhar`, `10th_certificate`, `12th_certificate`, `graduation_certificate`, `post_graduation_certificate`, `experience_letters`, `relieving_letter_from_last_employer`, `salary_slips_1`, `salary_slips_2`, `salary_slips_3`, `bank_name`, `account_number`, `ifsc_code`, `cancelled_cheque_or_bank_passbook_copy`, `created_at`, `updated_at`, `application_id`, `is_bank_details_verified`, `is_cancelled_cheque_or_bank_passbook_copy_verified`, `is_passport_size_photograph_verified`, `is_aadhar_card_front_back_verified`, `is_pan_card_verified`, `is_medical_fitness_certificate_verified`, `is_address_proof_if_different_from_aadhar_verified`, `is_10th_certificate_verified`, `is_12th_certificate_verified`, `is_graduation_certificate_verified`, `is_post_graduation_certificate_verified`, `is_experience_letters_verified`, `is_relieving_letter_from_last_employer_verified`, `is_salary_slips_1_verified`, `is_salary_slips_2_verified`, `is_salary_slips_3_verified`, `ask_candidate_pending_document`, `document_verification_completed`, `document_verification_mail_by_user_to_hr`, `is_have_uan_account`, `uan_account_number`, `uan_account_generate_steps_mail`, `uan_account_generate_steps_mail_sent`, `is_uan_account_number_verified`) VALUES
(7, '58', 'upload/documents/Test/1756114346_user.png', 'upload/documents/Test/1756114346_Aadhar Card (front) .png', 'upload/documents/Test/1756114346_PAN Card .png', 'upload/documents/Test/1756114346_Medical Fitness Certificate (if applicable) .png', 'upload/documents/Test/1756183320_Address Proof (if different from Aadhar) .png', 'upload/documents/Test/1756114346_10th Certificates .png', 'upload/documents/Test/1756114346_12th Certificates .png', 'upload/documents/Test/1756114346_Graduation Certificates .png', 'upload/documents/Test/1756114346_Post Graduation Certificates .png', 'upload/documents/Test/1756114346_Experience Letters .png', 'upload/documents/Test/1756114346_Relieving Letter from Last Employer .png', 'upload/documents/Test/1756114346_Slip 1 .png', 'upload/documents/Test/1756114346_Slip 2 .png', 'upload/documents/Test/1756114346_Slip 3 .png', NULL, NULL, NULL, 'upload/documents/Test/1756183320_Cancelled Cheque or Bank Passbook Copy .png', '2025-08-25 09:32:26', '2025-08-26 04:54:19', '67', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, NULL, '1', '745812369025', '<p>Dear <strong>Test</strong>,</p><p>We have received your details successfully. However, we noticed that your <strong>UAN (Universal Account Number)</strong> has not been provided.</p><p>UAN is mandatory for document verification and further processing.<br>You can generate your UAN through the official EPFO portal:</p><p>🔗 EPFO UAN Member Portal - https://unifiedportal-mem.epfindia.gov.in/memberinterface/<br>📺 How to Register for UAN &nbsp;- https://www.youtube.com/watch?v=fE0KnDujx7c</p><p>Once your UAN is generated, kindly update it in your profile or share it with us at the earliest for smooth processing of your application.</p><p>Regards,<br><strong>HR Team</strong><br>Aleph INDIA</p>', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` text DEFAULT NULL,
  `father_name` text DEFAULT NULL,
  `nationality` text DEFAULT NULL,
  `caste_category` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `presently_employed` text DEFAULT NULL,
  `total_experience` text DEFAULT NULL,
  `resume_cv` text DEFAULT NULL,
  `last_position` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `password` text DEFAULT NULL,
  `profile_status` int(11) DEFAULT NULL,
  `password_dumy` text DEFAULT NULL,
  `state` text DEFAULT NULL,
  `name_title` text DEFAULT NULL,
  `first_name` text DEFAULT NULL,
  `middle_name` text DEFAULT NULL,
  `last_name` text DEFAULT NULL,
  `gender` text DEFAULT NULL,
  `mother_name` text DEFAULT NULL,
  `dob` text DEFAULT NULL,
  `personal_email` text DEFAULT NULL,
  `personal_contact` text DEFAULT NULL,
  `emergency_contact` text DEFAULT NULL,
  `religion` text DEFAULT NULL,
  `blood_group` text DEFAULT NULL,
  `identification_mark` text DEFAULT NULL,
  `marital_status` text DEFAULT NULL,
  `marriage_anniversary` text DEFAULT NULL,
  `permanent_address` longtext DEFAULT NULL,
  `temporary_address` longtext DEFAULT NULL,
  `highest_qualification` text DEFAULT NULL,
  `completed_year` text DEFAULT NULL,
  `university_detail` text DEFAULT NULL,
  `professional_course` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone_number`, `father_name`, `nationality`, `caste_category`, `address`, `presently_employed`, `total_experience`, `resume_cv`, `last_position`, `remember_token`, `created_at`, `updated_at`, `password`, `profile_status`, `password_dumy`, `state`, `name_title`, `first_name`, `middle_name`, `last_name`, `gender`, `mother_name`, `dob`, `personal_email`, `personal_contact`, `emergency_contact`, `religion`, `blood_group`, `identification_mark`, `marital_status`, `marriage_anniversary`, `permanent_address`, `temporary_address`, `highest_qualification`, `completed_year`, `university_detail`, `professional_course`) VALUES
(58, 'Test', 'akash@alephindia.in', '9876543210', 'Test Father', 'India', 'General', 'Flat No 15, Sector 20, Noida 103229', 'Yes', '2 Years', 'upload/cv/22-Aug-2025_58_test.pdf', 'Designer', NULL, '2025-08-22 05:51:58', '2025-08-25 06:31:50', '$2y$10$39NDvhdscMXFCShirANIRe2xDmmzbfuC9JAGnl3JkJ9f7zykyACLe', 1, 'Test12345', 'Uttar Pradesh', 'Mr.', 'Test', NULL, 'Chauhan', 'Male', 'Test Mother', '14-01-2000', 'akash@alephindia.in', '9876543218', '8976543214', 'Hindu', 'A+', 'No', 'Single', 'no', 'Flat no 15, Sector 20, Noida 10429839', 'Flat no 10, Sector 12, Noida 10429839', 'BBA', '2025', 'CCSU', 'Computer Science'),
(59, 'komal', 'komal@gmail.com', '9876543210', 'Test Father', 'India', 'General', 'sector 20, noida 103293', 'Yes', '1 year', 'upload/cv/22-Aug-2025_59_komal.pdf', 'Designer', NULL, '2025-08-22 07:49:27', '2025-08-22 07:49:32', '$2y$10$7YXy9iIWJZ0WH6zxJZ6YVeweoKESlWHDNYooLvgfLja5iZ9SkBYYi', 1, 'koma12345', 'Uttar Pradesh', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vacancies`
--

CREATE TABLE `vacancies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jod_code` text DEFAULT NULL,
  `job_title` text DEFAULT NULL,
  `department_id` text DEFAULT NULL,
  `job_role` text DEFAULT NULL,
  `location` text DEFAULT NULL,
  `number_of_vacancies` text DEFAULT NULL,
  `employment_type` text DEFAULT NULL,
  `minimum_qualification` text DEFAULT NULL,
  `experience_required` text DEFAULT NULL,
  `job_description` longtext DEFAULT NULL,
  `skills_required` longtext DEFAULT NULL,
  `salary_range` text DEFAULT NULL,
  `application_deadline` text DEFAULT NULL,
  `status` text DEFAULT NULL,
  `posting_date` text DEFAULT NULL,
  `contact_email` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `vacancy_generated_by_id_hr` int(11) DEFAULT NULL,
  `tl_user_id` int(11) DEFAULT NULL,
  `tl_user_name` text DEFAULT NULL,
  `tl_user_email` text DEFAULT NULL,
  `is_vacancy_completed` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vacancies`
--

INSERT INTO `vacancies` (`id`, `jod_code`, `job_title`, `department_id`, `job_role`, `location`, `number_of_vacancies`, `employment_type`, `minimum_qualification`, `experience_required`, `job_description`, `skills_required`, `salary_range`, `application_deadline`, `status`, `posting_date`, `contact_email`, `created_at`, `updated_at`, `vacancy_generated_by_id_hr`, `tl_user_id`, `tl_user_name`, `tl_user_email`, `is_vacancy_completed`) VALUES
(16, 'VAN0001', 'Senior Manager (Operations Head)', '21', '23', 'On-Site, Noida', '0', 'Full Time', NULL, 'Min 10+ years', '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Senior Manager (Operations Head)</strong> is responsible for overseeing the entire Operations and Technical functions of Aleph INDIA. Acting as the immediate authority below the Director, this role supervises the Assistant Manager – Operations, Technical Manager, and their respective teams.</p><p>The Senior Manager ensures that client projects are delivered on time, regulatory compliance processes are correctly followed, and teams operate at peak efficiency. This position also requires strategic planning, coordination across departments, escalation handling, and performance monitoring.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Departmental Leadership</td><td>Lead Operations and Technical departments, ensuring alignment with company objectives.</td></tr><tr><td>Team Supervision</td><td>Manage and guide Assistant Manager – Operations and Technical Manager.</td></tr><tr><td>Project Oversight</td><td>Ensure smooth execution of compliance and certification projects.</td></tr><tr><td>Escalation Handling</td><td>Resolve escalated issues from Assistant/Technical Managers.</td></tr><tr><td>Strategic Planning</td><td>Develop operational strategies for efficiency and quality improvement.</td></tr><tr><td>Performance Monitoring</td><td>Track KPIs and evaluate team outputs.</td></tr><tr><td>Compliance Assurance</td><td>Ensure Indian standards and regulatory compliance processes are adhered to.</td></tr><tr><td>Reporting</td><td>Report departmental progress and risks to Director.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>MBA/Engineering or equivalent.</li><li>10+ years of leadership/management experience.</li><li>Strong knowledge of Indian standards and regulatory compliance processes.</li><li>Proven ability to manage large teams across multiple functions.</li><li>Excellent analytical, decision-making, and leadership skills.</li></ul><p>To apply, send your resume to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a> or apply via LinkedIn.</p>', NULL, 'Up to INR 10,00,000/- pa', '20-09-2025', '0', '21-08-2025', 'hr@alephindia.in', '2025-08-21 08:46:13', '2025-08-22 09:09:14', 1, NULL, NULL, NULL, 1),
(17, 'VAN0002', 'Operations Executive Trainee', '21', '52', 'On-Site, Noida', '1', 'Full Time', NULL, '0–1 year (Fresher)', '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>Operations Executive Trainee</strong> is an entry-level role designed to introduce freshers to the regulatory compliance domain. You will learn about certification processes, regulatory requirements, and documentation procedures under close supervision. This role is a stepping stone to grow into a full-time Operations Executive role within the company.</p><p>You will assist the operations team in day-to-day tasks, prepare draft documents, coordinate with internal teams, and gradually take responsibility for client communications as you gain expertise.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>Learning &amp; Development</td><td>Participate in structured training programs and shadow senior executives.</td></tr><tr><td>Documentation Assistance</td><td>Support in preparing draft compliance documents and applications.</td></tr><tr><td>Research</td><td>Conduct preliminary research on regulations, standards, and compliance frameworks.</td></tr><tr><td>Coordination Support</td><td>Help in coordinating with internal departments for project execution.</td></tr><tr><td>Client Support</td><td>Observe client interactions and gradually handle basic queries under supervision.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>Bachelor’s in Technology/Operations/Science (Freshers can apply).</li><li>Strong willingness to learn regulatory compliance operations.</li><li>Good communication and interpersonal skills.</li><li>Basic MS Office knowledge.</li><li>Proactive, adaptable, and eager to grow within the organization.</li></ul><p>To apply, send your resume to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a> or apply via LinkedIn.</p>', NULL, 'Up to INR 2,40,000/- pa', '20-09-2025', '1', '21-08-2025', 'hr@alephindia.in', '2025-08-21 09:26:27', '2025-08-21 09:27:04', 1, NULL, NULL, NULL, 0),
(19, 'VAN0003', 'IT Trainee', '25', '40', 'On-Site, Noida', '1', 'Full Time', NULL, 'Fresher', '<p><strong>ABOUT ALEPH INDIA</strong></p><p>Aleph INDIA GROUP is a dynamic confluence of three pioneering companies: Aleph INDIA QMS, Aleph Accreditation &amp; Testing Centre Pvt. Ltd., and Aleph Industries [India] Pvt. Ltd. Founded in 2009, incorporated in 2013, and reformed in 2019, the company has established itself as a trusted leader in the Indian market for Product Technical Certification &amp; Regulatory Compliance.</p><p><strong>ABOUT THE ROLE</strong></p><p>The <strong>IT Trainee</strong> will assist the IT team in system support, troubleshooting, and maintaining office IT infrastructure. This entry-level position is ideal for fresh graduates who wish to build their career in IT management and support.</p><p><strong>KEY RESPONSIBILITIES</strong></p><figure class=\"table\"><table><tbody><tr><td><strong>Responsibility/Task</strong></td><td><strong>Details</strong></td></tr><tr><td>IT Support</td><td>Assist in troubleshooting hardware/software issues.</td></tr><tr><td>System Setup</td><td>Help configure systems, accounts, and basic IT tools.</td></tr><tr><td>Documentation</td><td>Maintain records of IT assets and support activities.</td></tr><tr><td>Learning</td><td>Gain exposure to networking, security, and ERP systems.</td></tr><tr><td>Team Support</td><td>Assist IT executives in day-to-day IT operations.</td></tr></tbody></table></figure><p><strong>SKILLS, QUALIFICATIONS &amp; COMPETENCIES</strong></p><ul><li>BCA/B.Tech/MCA or equivalent.</li><li>Fresher with strong interest in IT systems.</li><li>Knowledge of computer hardware/software basics.</li><li>Eagerness to learn IT infrastructure and cybersecurity.</li><li>Strong analytical and problem-solving ability.</li></ul><p>Interested&nbsp;candidates&nbsp;may&nbsp;share&nbsp;their&nbsp;resume&nbsp;to&nbsp;<a href=\"mailto:hr@alephindia.in\">hr@alephindia.in</a>&nbsp;or&nbsp;apply&nbsp;via&nbsp;LinkedIn.</p>', NULL, 'Up to INR 2,40,000/- pa', '21-09-2025', '1', '22-08-2025', 'hr@alephindia.in', '2025-08-22 04:48:05', '2025-08-22 04:48:05', NULL, 127, 'Naveen Kumar Gupta', 'naveen@alephindia.in', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_unique_id_unique` (`unique_id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `designations`
--
ALTER TABLE `designations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `directors`
--
ALTER TABLE `directors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `generalquestionpapaers`
--
ALTER TABLE `generalquestionpapaers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interviewerlists`
--
ALTER TABLE `interviewerlists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_application_final_rounds`
--
ALTER TABLE `job_application_final_rounds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_application_round1s`
--
ALTER TABLE `job_application_round1s`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_application_round1_answers`
--
ALTER TABLE `job_application_round1_answers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_application_round2s`
--
ALTER TABLE `job_application_round2s`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_application_round2_answers`
--
ALTER TABLE `job_application_round2_answers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_application_round3s`
--
ALTER TABLE `job_application_round3s`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mailformats`
--
ALTER TABLE `mailformats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `qualifications`
--
ALTER TABLE `qualifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `questionpapers`
--
ALTER TABLE `questionpapers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `thirdpartyverifications`
--
ALTER TABLE `thirdpartyverifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `userdocuments`
--
ALTER TABLE `userdocuments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vacancies`
--
ALTER TABLE `vacancies`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `designations`
--
ALTER TABLE `designations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `directors`
--
ALTER TABLE `directors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `generalquestionpapaers`
--
ALTER TABLE `generalquestionpapaers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `interviewerlists`
--
ALTER TABLE `interviewerlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `job_applications`
--
ALTER TABLE `job_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `job_application_final_rounds`
--
ALTER TABLE `job_application_final_rounds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `job_application_round1s`
--
ALTER TABLE `job_application_round1s`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `job_application_round1_answers`
--
ALTER TABLE `job_application_round1_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=125;

--
-- AUTO_INCREMENT for table `job_application_round2s`
--
ALTER TABLE `job_application_round2s`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `job_application_round2_answers`
--
ALTER TABLE `job_application_round2_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `job_application_round3s`
--
ALTER TABLE `job_application_round3s`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `mailformats`
--
ALTER TABLE `mailformats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `qualifications`
--
ALTER TABLE `qualifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `questionpapers`
--
ALTER TABLE `questionpapers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `thirdpartyverifications`
--
ALTER TABLE `thirdpartyverifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `userdocuments`
--
ALTER TABLE `userdocuments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `vacancies`
--
ALTER TABLE `vacancies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
