-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 10.200.8.138
-- Tiempo de generación: 14-12-2026 a las 19:30:37
-- Versión del servidor: 11.8.0-MariaDB
-- Versión de PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `taulerempleu`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ai_audit_logs`
--

CREATE TABLE `ai_audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `orientador_id` int(11) NOT NULL,
  `action_name` varchar(100) NOT NULL,
  `model_used` varchar(100) NOT NULL DEFAULT 'local-rule-engine',
  `anonymization_stats` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`anonymization_stats`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ai_reviews`
--

CREATE TABLE `ai_reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `orientador_id` int(11) NOT NULL,
  `cv_text_anonymized` mediumtext NOT NULL,
  `strengths` text DEFAULT NULL,
  `weaknesses` text DEFAULT NULL,
  `missing_keywords` text DEFAULT NULL,
  `sector_match_score` int(11) DEFAULT 0,
  `orientador_notes` mediumtext DEFAULT NULL,
  `status` enum('draft_orientador','approved_to_candidate','rejected') NOT NULL DEFAULT 'draft_orientador',
  `consent_confirmed` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time DEFAULT NULL,
  `duration_minutes` int(11) DEFAULT 60,
  `location` varchar(180) DEFAULT NULL,
  `zone` varchar(50) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `meeting_url` varchar(500) DEFAULT NULL,
  `meeting_room_id` varchar(100) DEFAULT NULL,
  `has_whiteboard` tinyint(1) NOT NULL DEFAULT 1,
  `related_type` varchar(50) DEFAULT NULL,
  `related_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `reminder_sent` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(11) NOT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `title`, `appointment_date`, `appointment_time`, `duration_minutes`, `location`, `zone`, `latitude`, `longitude`, `meeting_url`, `meeting_room_id`, `has_whiteboard`, `related_type`, `related_id`, `notes`, `reminder_sent`, `created_by`, `is_archived`, `created_at`, `updated_at`) VALUES
(1, 1, 'reunió amb Sarah', '2026-08-10', '11:00:00', 60, 'centre civic', 'malgrat', NULL, NULL, NULL, NULL, 1, NULL, NULL, 'cap anotació', 0, 1, 0, '2026-08-09 14:46:55', '2026-08-09 14:46:55');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `attachments`
--

CREATE TABLE `attachments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `attachable_type` varchar(50) NOT NULL,
  `attachable_id` int(11) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `original_name` varchar(255) NOT NULL,
  `stored_name` varchar(255) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `extension` varchar(10) NOT NULL,
  `size_bytes` bigint(20) NOT NULL,
  `sha256` varchar(64) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `uploaded_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `attachments`
--

INSERT INTO `attachments` (`id`, `user_id`, `attachable_type`, `attachable_id`, `category`, `original_name`, `stored_name`, `mime_type`, `extension`, `size_bytes`, `sha256`, `description`, `uploaded_by`, `created_at`, `deleted_at`) VALUES
(1, 1, 'job', 1, 'cover_letter', '51aplecsardaness2025.jpg', 'fbfb49b440eb497dac085ace5cda7c1f.jpg', 'image/jpeg', 'jpg', 41162, '704b37f0f6d1dd202c6dab821b90268c19d375fdf5ef5fc427d69ef4c5e0b69c', 'dasadsad', 1, '2026-08-09 14:48:52', NULL),
(2, 1, 'job', 1, 'cv', 'su-talla-propuesta0508261833.pdf', '8b9885f3bee7f138ab5293fa84bd6a22.pdf', 'application/pdf', 'pdf', 101676, '1039cb5a368822bd6882f20b9704f67f0332f08d7dc0ab37c3f7ac7ad84ff7d1', 'sutalla', 1, '2026-08-10 05:43:22', NULL),
(3, 1, 'job', 1, 'cv', 'su-talla-propuesta0508261833.odt', 'e52670c097fef84f4f0e8ff4f4b87291.odt', 'application/vnd.oasis.opendocument.text', 'odt', 44889, 'beda0e6e5541553fab0a78bb83437a140404a9ab8fc924e687360013fd4294ef', 'su talla odt', 1, '2026-08-10 05:45:13', '2026-08-10 05:46:04'),
(4, 1, 'job', 1, 'cv', 'su-talla-propuesta0508261833.odt', 'df4b187c249690e4aafe7bb1b0938ebe.odt', 'application/vnd.oasis.opendocument.text', 'odt', 44889, 'beda0e6e5541553fab0a78bb83437a140404a9ab8fc924e687360013fd4294ef', 'su talla odt', 1, '2026-08-10 05:46:25', NULL),
(5, 1, 'job', 1, 'cv', 'su-talla-propuesta0508261833.odt', 'f1d1325994c57aca9ef565d382ed8a2b.odt', 'application/vnd.oasis.opendocument.text', 'odt', 44889, 'beda0e6e5541553fab0a78bb83437a140404a9ab8fc924e687360013fd4294ef', 'erwerew', 1, '2026-08-10 05:52:04', '2026-08-10 06:15:45'),
(6, 1, 'job', 1, 'cv', 'su-talla-propuesta0508261833.pdf', 'a9c26fed14f69da319883bea461025f7.pdf', 'application/pdf', 'pdf', 101676, '1039cb5a368822bd6882f20b9704f67f0332f08d7dc0ab37c3f7ac7ad84ff7d1', 'erewr', 1, '2026-08-10 05:53:07', '2026-08-10 06:15:39'),
(7, 1, 'job', 1, 'cv', 'su-talla-propuesta0508261833.pdf', '492c664f6def6efea80f48ad1c6cbaa0.pdf', 'application/pdf', 'pdf', 101676, '1039cb5a368822bd6882f20b9704f67f0332f08d7dc0ab37c3f7ac7ad84ff7d1', 'rtgdgdf', 1, '2026-08-10 05:53:34', '2026-08-10 06:15:34'),
(8, 1, 'self_app', 1, 'cv', 'sardana.jpg', '77cfa7f3ff4620185e4539d8d1edcf4e.jpg', 'image/jpeg', 'jpg', 13119, 'c55a67b61d6d17357b5b8dbf52efcf18411a2b186d2f70ba8b7cd3d6f62a0272', 'fetert', 1, '2026-08-10 06:15:14', NULL),
(9, 1, 'training', 1, 'cv', 'competencies.jpg', '92fe75907259ae332ed8a0bef7523fb0.jpg', 'image/jpeg', 'jpg', 230421, 'fba802295fe0485d9f56ec9b5696df6e5ea0e8a5ce34309b4a91bfde491cea0d', 'fdsdfd', 1, '2026-08-10 06:54:45', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `chat_conversations`
--

CREATE TABLE `chat_conversations` (
  `id` int(11) NOT NULL,
  `user1_id` int(11) NOT NULL,
  `user2_id` int(11) NOT NULL,
  `last_message_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL,
  `conversation_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `attachment_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contact_info`
--

CREATE TABLE `contact_info` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `contactable_type` varchar(50) NOT NULL,
  `contactable_id` int(11) NOT NULL,
  `contact_name` varchar(180) DEFAULT NULL,
  `contact_phone` varchar(50) DEFAULT NULL,
  `contact_email` varchar(180) DEFAULT NULL,
  `contact_role` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `contact_info`
--

INSERT INTO `contact_info` (`id`, `user_id`, `contactable_type`, `contactable_id`, `contact_name`, `contact_phone`, `contact_email`, `contact_role`, `updated_at`) VALUES
(1, 1, 'job', 2, 'errew', NULL, 'rewr@esrr.es', 'ewre', '2026-08-10 06:00:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `counselor_notes`
--

CREATE TABLE `counselor_notes` (
  `id` int(11) NOT NULL,
  `orientador_id` int(11) NOT NULL,
  `candidato_id` int(11) NOT NULL,
  `is_private` tinyint(1) NOT NULL DEFAULT 1,
  `title` varchar(180) NOT NULL,
  `content` mediumtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `counselor_tasks`
--

CREATE TABLE `counselor_tasks` (
  `id` int(11) NOT NULL,
  `orientador_id` int(11) NOT NULL,
  `candidato_id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('pending','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  `counselor_feedback` text DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cv_educations`
--

CREATE TABLE `cv_educations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `institution` varchar(180) NOT NULL,
  `degree` varchar(180) NOT NULL,
  `field_of_study` varchar(180) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cv_experiences`
--

CREATE TABLE `cv_experiences` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `position` varchar(180) NOT NULL,
  `company` varchar(180) NOT NULL,
  `location` varchar(150) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cv_experiences`
--

INSERT INTO `cv_experiences` (`id`, `user_id`, `position`, `company`, `location`, `start_date`, `end_date`, `is_current`, `description`, `sort_order`) VALUES
(1, 1, 'Técnic especialista Full Stack', 'None', NULL, '2026-12-21', NULL, 1, 'All you need is Love', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cv_languages`
--

CREATE TABLE `cv_languages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `language_name` varchar(100) NOT NULL,
  `proficiency` varchar(50) NOT NULL DEFAULT 'B2',
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cv_profiles`
--

CREATE TABLE `cv_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `headline` varchar(200) DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `driving_license` varchar(50) DEFAULT NULL,
  `availability` varchar(100) DEFAULT NULL,
  `gdpr_ai_consent` tinyint(1) NOT NULL DEFAULT 0,
  `gdpr_ai_consent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cv_skills`
--

CREATE TABLE `cv_skills` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `skill_name` varchar(100) NOT NULL,
  `level` varchar(50) DEFAULT 'intermedio',
  `category` varchar(50) DEFAULT 'tecnica',
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_applications`
--

CREATE TABLE `job_applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `position` varchar(180) NOT NULL,
  `company` varchar(180) NOT NULL,
  `portal_seen` varchar(150) DEFAULT NULL,
  `reference_seen` varchar(150) DEFAULT NULL,
  `portal_applied` varchar(150) DEFAULT NULL,
  `reference_applied` varchar(150) DEFAULT NULL,
  `offer_url` varchar(500) DEFAULT NULL,
  `location` varchar(180) DEFAULT NULL,
  `salary_range` varchar(100) DEFAULT NULL,
  `application_date` date DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'inscrito',
  `notes` text DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `full_description` mediumtext DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `job_applications`
--

INSERT INTO `job_applications` (`id`, `user_id`, `position`, `company`, `portal_seen`, `reference_seen`, `portal_applied`, `reference_applied`, `offer_url`, `location`, `salary_range`, `application_date`, `status`, `notes`, `requirements`, `full_description`, `is_archived`, `created_at`, `updated_at`) VALUES
(1, 1, '3423', '433', '34', '3442', '343', '34', NULL, '34234', NULL, '2026-08-08', 'inscrito', '34324324', NULL, NULL, 0, '2026-08-08 16:19:25', '2026-08-08 16:19:25'),
(2, 1, 'Desarrollador PHP', 'Acme Corp', 'tecnoempleo', 't409544', NULL, NULL, NULL, '08019', NULL, '2026-08-09', 'inscrito', 'evolució 1', NULL, NULL, 0, '2026-08-09 14:21:53', '2026-08-09 14:21:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `languages`
--

CREATE TABLE `languages` (
  `code` char(2) NOT NULL,
  `name_es` varchar(50) NOT NULL,
  `name_native` varchar(50) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `languages`
--

INSERT INTO `languages` (`code`, `name_es`, `name_native`, `is_active`, `sort_order`) VALUES
('ca', 'Català', 'Català', 1, 2),
('en', 'Inglés', 'English', 1, 5),
('es', 'Castellano', 'Castellano', 1, 1),
('eu', 'Euskera', 'Euskara', 1, 3),
('gl', 'Gallego', 'Galego', 1, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL,
  `identifier` varchar(190) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `identifier`, `ip_address`, `success`, `attempted_at`) VALUES
(1, 'josewebdevelopment@gmail.com', '127.0.0.1', 0, '2026-08-12 10:49:35'),
(4, 'admin@tauler.local', '127.0.0.1', 1, '2026-08-12 11:04:11'),
(5, 'admin@tauler.local', '127.0.0.1', 1, '2026-08-14 15:08:31'),
(6, 'josewebdevelopment@gmail.com', '::1', 0, '2026-08-29 14:00:38'),
(11, 'admin@tauler.local', '::1', 1, '2026-08-29 14:04:04'),
(12, 'josewebdevelopment@gmail.com', '::1', 0, '2026-09-01 14:48:21'),
(13, 'admin@tauler.local', '::1', 1, '2026-09-01 14:52:07'),
(14, 'josewebdevelopment@gmail.com', '127.0.0.1', 0, '2026-09-05 11:43:38'),
(15, 'admin@tauler.local', '127.0.0.1', 1, '2026-09-05 11:44:15'),
(21, 'admin@tauler.local', '188.77.214.206', 1, '2026-09-13 17:48:46'),
(24, 'admin@tauler.local', '188.77.214.6', 1, '2026-10-28 18:06:53'),
(25, 'admin@tauler.local', '188.77.214.6', 1, '2026-10-28 20:33:05'),
(26, 'josewebdevelopment@gmail.com', '188.77.214.6', 0, '2026-11-22 16:25:26'),
(27, 'admin@demo.local', '188.77.214.6', 0, '2026-11-22 16:25:42'),
(28, 'admin@tauler.local', '188.77.214.6', 1, '2026-12-01 14:55:14'),
(29, 'admin@tauler.local', '188.77.214.6', 1, '2026-12-01 15:20:18'),
(30, 'admin@tauler.local', '188.77.214.6', 1, '2026-12-02 15:08:30'),
(31, 'admin@tauler.local', '188.77.214.6', 1, '2026-12-02 15:49:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `title` varchar(180) NOT NULL,
  `message` text NOT NULL,
  `action_type` varchar(50) NOT NULL DEFAULT 'info',
  `entity_type` varchar(50) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `data_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data_payload`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notification_groups`
--

CREATE TABLE `notification_groups` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `group_type` enum('admins','candidatos','mixed') NOT NULL DEFAULT 'mixed',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notification_group_members`
--

CREATE TABLE `notification_group_members` (
  `id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `option_lists`
--

CREATE TABLE `option_lists` (
  `id` int(11) NOT NULL,
  `list_key` varchar(100) NOT NULL,
  `code` varchar(100) NOT NULL,
  `label_es` varchar(180) NOT NULL,
  `label_ca` varchar(180) DEFAULT NULL,
  `label_eu` varchar(180) DEFAULT NULL,
  `label_gl` varchar(180) DEFAULT NULL,
  `label_en` varchar(180) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `option_lists`
--

INSERT INTO `option_lists` (`id`, `list_key`, `code`, `label_es`, `label_ca`, `label_eu`, `label_gl`, `label_en`, `sort_order`, `is_active`, `is_system`, `created_at`, `updated_at`) VALUES
(1, 'job_status', 'inscrito', 'Inscrito', 'Inscrit', 'Izena emanda', 'Inscrito', 'Applied', 1, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(2, 'job_status', 'pendiente_leer', 'Pendiente de leer', 'Pendent de llegir', 'Irakurtzeko zain', 'Pendente de ler', 'Pending to read', 2, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(3, 'job_status', 'en_proceso', 'En proceso / Revisado', 'En procés / Revisat', 'Prozesuan / Berrikusita', 'En proceso / Revisado', 'In process / Reviewed', 4, 1, 1, '2026-08-09 13:05:28', '2026-08-14 15:14:12'),
(4, 'job_status', 'entrevista_programada', 'Entrevista programada', 'Entrevista programada', 'Elkarrizketa programatuta', 'Entrevista programada', 'Interview scheduled', 6, 1, 1, '2026-08-09 13:05:28', '2026-08-14 15:14:31'),
(5, 'job_status', 'descartado', 'Descartado', 'Descartat', 'Baztertuta', 'Descartado', 'Rejected', 5, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(6, 'training_modality', 'presencial', 'Presencial', 'Presencial', 'Presencial', 'Presencial', 'In-person', 1, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(7, 'training_modality', 'online', 'Online / Teleformación', 'Online / Teleformació', 'Online / Teleformazioa', 'Online / Teleformación', 'Online', 2, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(8, 'training_modality', 'mixta', 'Mixta', 'Mixta', 'Mixta', 'Mixta', 'Blended', 3, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(9, 'training_status', 'preinscrito', 'Preinscrito', 'Preinscrit', 'Aurreinskribatuta', 'Preinscrito', 'Pre-registered', 1, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(10, 'training_status', 'entrevista_acceso', 'Entrevista de acceso', 'Entrevista d\'accés', 'Sarrera-elkarrizketa', 'Entrevista de acceso', 'Access interview', 2, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(11, 'training_status', 'admitido', 'Admitido / Lista de espera', 'Admès / Llista d\'espera', 'Onartua / Itxaron-zerrendan', 'Admitido / Lista de espera', 'Admitted / Waiting list', 3, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(12, 'training_status', 'en_curso', 'En curso', 'En curs', 'Abian', 'En curso', 'In progress', 4, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(13, 'training_status', 'finalizado', 'Finalizado', 'Finalitzat', 'Amaituta', 'Finalizado', 'Completed', 5, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(14, 'training_status', 'descartado_training', 'Descartado', 'Descartat', 'Baztertuta', 'Descartado', 'Discarded', 6, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(15, 'self_app_method', 'email', 'Email / Correo electrónico', 'Email / Correu electrònic', 'Email / Posta elektronikoa', 'Email / Correo electrónico', 'Email', 1, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(16, 'self_app_method', 'web_form', 'Formulario web', 'Formulari web', 'Web formularioa', 'Formulario web', 'Web form', 2, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(17, 'self_app_method', 'linkedin', 'LinkedIn', 'LinkedIn', 'LinkedIn', 'LinkedIn', 'LinkedIn', 3, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(18, 'self_app_method', 'in_person', 'Presencial', 'Presencial', 'Aurrez aurre', 'Presencial', 'In person', 4, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(19, 'self_app_method', 'postal', 'Correo postal', 'Correu postal', 'Posta arrunta', 'Correo postal', 'Postal mail', 5, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(20, 'self_app_method', 'phone', 'Teléfono', 'Telèfon', 'Telefonoa', 'Teléfono', 'Phone', 6, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(21, 'self_app_status', 'enviada', 'Enviada', 'Enviada', 'Bidalita', 'Enviada', 'Sent', 1, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(22, 'self_app_status', 'confirmacion_recepcion', 'Confirmación de recepción', 'Confirmació de recepció', 'Jasotako baieztapena', 'Confirmación de recepción', 'Receipt confirmed', 2, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(23, 'self_app_status', 'en_valoracion', 'En valoración', 'En valoració', 'Balorazioan', 'En valoración', 'Under consideration', 3, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(24, 'self_app_status', 'entrevista_programada_self', 'Entrevista programada', 'Entrevista programada', 'Elkarrizketa programatuta', 'Entrevista programada', 'Interview scheduled', 4, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(25, 'self_app_status', 'sin_respuesta', 'Sin respuesta', 'Sense resposta', 'Erantzunik gabe', 'Sen resposta', 'No response', 5, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(26, 'self_app_status', 'descartada', 'Descartada', 'Descartada', 'Baztertuta', 'Descartada', 'Rejected', 6, 1, 1, '2026-08-09 13:05:28', '2026-08-09 13:05:28'),
(27, 'appointment_zone', 'barcelona', 'Barcelona', 'Barcelona', 'Bartzelona', 'Barcelona', 'Barcelona', 1, 1, 0, '2026-08-09 14:31:23', '2026-08-09 14:31:23'),
(28, 'appointment_zone', 'malgrat', 'Malgrat de Mar', 'Malgrat de Mar', 'Malgrat de Mar', 'Malgrat de Mar', 'Malgrat de Mar', 2, 1, 0, '2026-08-09 14:31:23', '2026-08-09 14:31:23'),
(29, 'appointment_zone', 'remote', 'Remota / Online', 'Remota / Online', 'Urrunekoa / Online', 'Remota / Online', 'Remote / Online', 3, 1, 0, '2026-08-09 14:31:23', '2026-08-09 14:31:23'),
(30, 'appointment_zone', 'other', 'Otra zona', 'Altra zona', 'Bestelako zona', 'Outra zona', 'Other zone', 4, 1, 0, '2026-08-09 14:31:23', '2026-08-09 14:31:23'),
(31, 'job_status', 'leido', 'Leído', 'Llegit', 'Irakurri', 'Ler', 'Read', 3, 1, 0, '2026-08-14 15:13:07', '2026-08-14 15:13:22'),
(32, 'job_status', 'proceso_finalizado', 'Proceso finalizado', 'Procés finalitzat', 'Prozesua amaitu da', 'Proceso completado', 'Process completed', 7, 1, 0, '2026-08-14 15:16:23', '2026-08-14 15:16:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `organization_settings`
--

CREATE TABLE `organization_settings` (
  `key_name` varchar(100) NOT NULL,
  `value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `organization_settings`
--

INSERT INTO `organization_settings` (`key_name`, `value`) VALUES
('org_accent_color', '#E8C27A'),
('org_favicon_url', 'https://puntomalgratdemar.com/tauler2/public/logoTauler.png'),
('org_logo_url', 'https://puntomalgratdemar.com/tauler2/public/logoTauler.png'),
('org_name', 'Tauler de Selecció Professional'),
('org_primary_color', '#1B4332'),
('org_secondary_color', '#2D5A45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `platforms`
--

CREATE TABLE `platforms` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `platform_name` varchar(150) NOT NULL,
  `website_url` varchar(500) NOT NULL,
  `username` varchar(180) DEFAULT NULL,
  `encrypted_password` text DEFAULT NULL,
  `category` varchar(100) DEFAULT 'general',
  `notes` text DEFAULT NULL,
  `api_docs_url` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `process_steps`
--

CREATE TABLE `process_steps` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `stepable_type` varchar(50) NOT NULL,
  `stepable_id` int(11) NOT NULL,
  `step_date` date NOT NULL,
  `description` text NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `process_steps`
--

INSERT INTO `process_steps` (`id`, `user_id`, `stepable_type`, `stepable_id`, `step_date`, `description`, `created_by`, `created_at`) VALUES
(1, 1, 'job', 2, '2026-08-10', 'rerere', 1, '2026-08-10 06:00:37'),
(2, 1, 'job', 2, '2026-08-10', 'errewr', 1, '2026-08-10 06:53:39'),
(3, 1, 'training', 1, '2026-08-10', 'dfdsf', 1, '2026-08-10 06:55:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`) VALUES
(1, 'superadmin', 'Administrador del sistema'),
(2, 'orientador', 'Orientador laboral / Administrador de entidad'),
(3, 'candidato', 'Persona en búsqueda de empleo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `self_applications`
--

CREATE TABLE `self_applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `company` varchar(180) NOT NULL,
  `position_area` varchar(180) NOT NULL,
  `submission_method` varchar(100) NOT NULL,
  `reference` varchar(150) DEFAULT NULL,
  `location` varchar(180) DEFAULT NULL,
  `submission_date` date DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'enviada',
  `notes` text DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `self_applications`
--

INSERT INTO `self_applications` (`id`, `user_id`, `company`, `position_area`, `submission_method`, `reference`, `location`, `submission_date`, `status`, `notes`, `is_archived`, `created_at`, `updated_at`) VALUES
(1, 1, 'vxxcvxcv', 'cvcv', 'web_form', 'cvvxv', 'cvxvxcv', '2026-08-15', 'enviada', 'vxcvcxcvcxsdfdfd', 0, '2026-08-08 16:20:21', '2026-08-10 05:51:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `settings`
--

CREATE TABLE `settings` (
  `key_name` varchar(100) NOT NULL,
  `value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `settings`
--

INSERT INTO `settings` (`key_name`, `value`) VALUES
('allow_registration', '1'),
('app_name', 'Tauler de Selecció Professional'),
('available_languages', 'es,ca,eu,gl,en'),
('default_language', 'ca'),
('upload_max_size', '41943040');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sponsors`
--

CREATE TABLE `sponsors` (
  `id` int(11) NOT NULL,
  `name` varchar(180) NOT NULL,
  `logo_url` varchar(500) DEFAULT NULL,
  `website_url` varchar(500) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `trainings`
--

CREATE TABLE `trainings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_name` varchar(180) NOT NULL,
  `organism` varchar(180) NOT NULL,
  `modality` varchar(50) NOT NULL DEFAULT 'presencial',
  `reference` varchar(150) DEFAULT NULL,
  `location` varchar(180) DEFAULT NULL,
  `schedule` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'preinscrito',
  `notes` text DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `trainings`
--

INSERT INTO `trainings` (`id`, `user_id`, `course_name`, `organism`, `modality`, `reference`, `location`, `schedule`, `start_date`, `end_date`, `status`, `notes`, `is_archived`, `created_at`, `updated_at`) VALUES
(1, 1, 'ertrt', 'ertre', 'presencial', 'tre', 'tert', 'ert', '2026-08-09', '2026-08-08', 'preinscrito', 'rtretrt', 0, '2026-08-08 16:19:50', '2026-08-08 16:19:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `organization` varchar(180) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `language_code` char(2) DEFAULT 'es',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `phone`, `organization`, `notes`, `password_hash`, `is_active`, `last_login_at`, `language_code`, `created_at`, `updated_at`) VALUES
(1, 1, 'Super Admin', 'admin@tauler.local', NULL, NULL, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, 'ca', '2026-08-08 14:56:20', '2026-08-09 13:36:44'),
(2, 2, 'Orientador Demo', 'orientador@tauler.local', '+34 600 000 000', 'Entidad Demo', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, 'es', '2026-08-10 05:46:52', '2026-08-10 05:46:52'),
(3, 3, 'Candidato Demo', 'candidato@tauler.local', '+34 600 000 001', NULL, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, 'es', '2026-08-10 05:46:52', '2026-08-10 05:46:52');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_assignments`
--

CREATE TABLE `user_assignments` (
  `id` int(11) NOT NULL,
  `orientador_id` int(11) NOT NULL,
  `candidato_id` int(11) NOT NULL,
  `assigned_by` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `valid_from` date DEFAULT NULL,
  `valid_until` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `video_cvs`
--

CREATE TABLE `video_cvs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `version_number` int(11) NOT NULL DEFAULT 1,
  `title` varchar(180) NOT NULL,
  `video_type` enum('youtube','local') NOT NULL DEFAULT 'youtube',
  `video_url` varchar(500) DEFAULT NULL,
  `stored_filename` varchar(255) DEFAULT NULL,
  `duration_seconds` int(11) NOT NULL DEFAULT 0,
  `candidate_notes` text DEFAULT NULL,
  `counselor_feedback` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ai_audit_logs`
--
ALTER TABLE `ai_audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `orientador_id` (`orientador_id`);

--
-- Indices de la tabla `ai_reviews`
--
ALTER TABLE `ai_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `orientador_id` (`orientador_id`),
  ADD KEY `status` (`status`);

--
-- Indices de la tabla `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_date` (`user_id`,`appointment_date`),
  ADD KEY `idx_date` (`appointment_date`);

--
-- Indices de la tabla `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_attachable` (`attachable_type`,`attachable_id`),
  ADD KEY `idx_user` (`user_id`);

--
-- Indices de la tabla `chat_conversations`
--
ALTER TABLE `chat_conversations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users` (`user1_id`,`user2_id`),
  ADD KEY `user1_id` (`user1_id`),
  ADD KEY `user2_id` (`user2_id`);

--
-- Indices de la tabla `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conversation_id` (`conversation_id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `is_read` (`is_read`);

--
-- Indices de la tabla `contact_info`
--
ALTER TABLE `contact_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_contactable` (`contactable_type`,`contactable_id`),
  ADD KEY `fk_contact_user` (`user_id`);

--
-- Indices de la tabla `counselor_notes`
--
ALTER TABLE `counselor_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orientador_id` (`orientador_id`),
  ADD KEY `candidato_id` (`candidato_id`);

--
-- Indices de la tabla `counselor_tasks`
--
ALTER TABLE `counselor_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orientador_id` (`orientador_id`),
  ADD KEY `candidato_id` (`candidato_id`);

--
-- Indices de la tabla `cv_educations`
--
ALTER TABLE `cv_educations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `cv_experiences`
--
ALTER TABLE `cv_experiences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `cv_languages`
--
ALTER TABLE `cv_languages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `cv_profiles`
--
ALTER TABLE `cv_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `user_id_2` (`user_id`);

--
-- Indices de la tabla `cv_skills`
--
ALTER TABLE `cv_skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `job_applications`
--
ALTER TABLE `job_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `languages`
--
ALTER TABLE `languages`
  ADD PRIMARY KEY (`code`);

--
-- Indices de la tabla `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_identifier_time` (`identifier`,`attempted_at`),
  ADD KEY `idx_ip_time` (`ip_address`,`attempted_at`);

--
-- Indices de la tabla `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `is_read` (`is_read`),
  ADD KEY `action_type` (`action_type`);

--
-- Indices de la tabla `notification_groups`
--
ALTER TABLE `notification_groups`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `notification_group_members`
--
ALTER TABLE `notification_group_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_group_user` (`group_id`,`user_id`),
  ADD KEY `group_id` (`group_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `option_lists`
--
ALTER TABLE `option_lists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_option_list_code` (`list_key`,`code`);

--
-- Indices de la tabla `organization_settings`
--
ALTER TABLE `organization_settings`
  ADD PRIMARY KEY (`key_name`);

--
-- Indices de la tabla `platforms`
--
ALTER TABLE `platforms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `process_steps`
--
ALTER TABLE `process_steps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_stepable` (`stepable_type`,`stepable_id`),
  ADD KEY `fk_step_user` (`user_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `self_applications`
--
ALTER TABLE `self_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`key_name`);

--
-- Indices de la tabla `sponsors`
--
ALTER TABLE `sponsors`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `trainings`
--
ALTER TABLE `trainings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `fk_user_language` (`language_code`);

--
-- Indices de la tabla `user_assignments`
--
ALTER TABLE `user_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_assignment` (`orientador_id`,`candidato_id`),
  ADD KEY `idx_candidato` (`candidato_id`),
  ADD KEY `fk_assign_by` (`assigned_by`);

--
-- Indices de la tabla `video_cvs`
--
ALTER TABLE `video_cvs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `ai_audit_logs`
--
ALTER TABLE `ai_audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ai_reviews`
--
ALTER TABLE `ai_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `attachments`
--
ALTER TABLE `attachments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `chat_conversations`
--
ALTER TABLE `chat_conversations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `contact_info`
--
ALTER TABLE `contact_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `counselor_notes`
--
ALTER TABLE `counselor_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `counselor_tasks`
--
ALTER TABLE `counselor_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cv_educations`
--
ALTER TABLE `cv_educations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cv_experiences`
--
ALTER TABLE `cv_experiences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `cv_languages`
--
ALTER TABLE `cv_languages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cv_profiles`
--
ALTER TABLE `cv_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cv_skills`
--
ALTER TABLE `cv_skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `job_applications`
--
ALTER TABLE `job_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de la tabla `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `notification_groups`
--
ALTER TABLE `notification_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `notification_group_members`
--
ALTER TABLE `notification_group_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `option_lists`
--
ALTER TABLE `option_lists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `platforms`
--
ALTER TABLE `platforms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `process_steps`
--
ALTER TABLE `process_steps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `self_applications`
--
ALTER TABLE `self_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `sponsors`
--
ALTER TABLE `sponsors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `trainings`
--
ALTER TABLE `trainings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `user_assignments`
--
ALTER TABLE `user_assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `video_cvs`
--
ALTER TABLE `video_cvs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `fk_app_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `attachments`
--
ALTER TABLE `attachments`
  ADD CONSTRAINT `fk_att_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `contact_info`
--
ALTER TABLE `contact_info`
  ADD CONSTRAINT `fk_contact_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `job_applications`
--
ALTER TABLE `job_applications`
  ADD CONSTRAINT `fk_job_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `process_steps`
--
ALTER TABLE `process_steps`
  ADD CONSTRAINT `fk_step_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `self_applications`
--
ALTER TABLE `self_applications`
  ADD CONSTRAINT `fk_self_app_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `trainings`
--
ALTER TABLE `trainings`
  ADD CONSTRAINT `fk_training_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_user_language` FOREIGN KEY (`language_code`) REFERENCES `languages` (`code`),
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Filtros para la tabla `user_assignments`
--
ALTER TABLE `user_assignments`
  ADD CONSTRAINT `fk_assign_by` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_assign_candidato` FOREIGN KEY (`candidato_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_assign_orientador` FOREIGN KEY (`orientador_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
