-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: Aug 24, 2025 at 05:14 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.12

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
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_08_21_154052_create_posts_table', 1),
(6, '2025_08_23_071530_add_image_column_to_posts_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `author` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `slug`, `image`, `content`, `author`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Ragam Hidangan Nasi Khas Nusantara yang Wajib Dicoba!', 'ragam-hidangan-nasi-khas-nusantara', NULL, '1. Nasi Liwet Asal dari Solo dan sekitarnya, nasi liwet terkenal karena dimasak dengan santan dan bumbu rempah yang harum. Ditambah suwiran ayam, telur rebus, dan teri goreng, nasi liwet jadi makanan yang cocok untuk makan rame-rame bareng keluarga. 2. Nasi Uduk Berasal dari Betawi, nasi uduk adalah salah satu olahan nasi paling populer di Indonesia. Dimasak dengan santan, daun pandan, serai, dan daun salam, rasanya gurih, lembut, dan wangi. 3. Nasi Ulam Nah, kalau nasi uduk terasa gurih karena santan, nasi ulam punya keunikan tersendiri dari campuran bumbu rempah, kelapa sangrai, dan aneka pelengkap seperti emping, telur rebus, sampai dendeng.', 1, '2025-08-23 21:35:20', '2025-08-23 21:35:20', NULL),
(2, 'Kenali Ragam Masakan Khas Betawi yang Melegenda hingga Kini', 'ragam-masakan-khas-betawi', NULL, 'Ciri Khas Makanan Khas Betawi 1. Perpaduan Budaya dalam Rasa Karena lahir dari akulturasi budaya, masakan Betawi sering menggabungkan bumbu dan teknik masak dari berbagai etnis. Misalnya, penggunaan santan kental khas Melayu, rempah seperti kapulaga dan kayu manis ala Arab, hingga saus kacang yang dipengaruhi masakan Tionghoa. 2. Bumbu Rempah yang Kuat Makanan Betawi terkenal dengan penggunaan bumbu yang cukup “medok”. Rempah-rempah seperti kemiri, lengkuas, serai, daun salam, hingga kunyit sering jadi andalan untuk bikin rasa lebih kaya. 3. Pakai Santan Kental Banyak masakan Betawi yang gurih karena santan kental, seperti soto Betawi dan sayur babanci. Santan ini biasanya diolah lama agar bumbunya meresap dan aromanya harum.', 2, '2025-08-23 21:35:20', '2025-08-23 21:35:20', NULL),
(3, 'Resep dan Lauk Pendamping Nasi Kuning yang Gurih dan Pulen', 'resep-dan-lauk-pendamping-nasi-kuning', NULL, 'Resep Nasi Kuning</strong></h2><p>Nah, supaya nasi kuning buatanmu tidak hanya cantik, tapi juga pulen dan gurih, berikut resep yang bisa kamu coba di rumah. 2 gelas beras (sekitar 400 gram, cuci bersih dan tiriskan) 400 ml santan encer (dari 1/4 butir kelapa atau santan instan yang diencerkan) 2 lembar daun salam 1 batang serai, digeprek atau dimemarkan agar aromanya keluar 1 ruas lengkuas (sekitar 3 cm), dimemarkan 1 sdt garam 1 sdt penyedap rasa (boleh pakai kaldu bubuk ayam/sapi sesuai selera) 1/2 sdt gula pasir (untuk menyeimbangkan rasa) <p>1 sdt kunyit bubuk atau 3 cm kunyit segar yang sudah dihaluskan Cara Membuat: Cuci beras hingga bersih, lalu tiriskan. Pastikan beras sudah tidak berair agar takarannya pas saat dimasak. Masukkan beras ke dalam rice cooker atau panci. Tuangkan santan encer. Tambahkan kunyit, daun salam, serai, dan lengkuas ke dalam panci Bumbui dengan garam, gula pasir, dan penyedap rasa Aduk semua bahan hingga tercampur rata agar bumbu dan santan meresap merata ke dalam beras Nyalakan rice cooker atau kukus beras hingga matang. Bila menggunakan rice cooker, aduk sesekali saat proses memasak berlangsung agar santan tidak menggumpal atau mengendap di bagian bawah. Setelah nasi matang, diamkan dulu sekitar 10 menit agar uap menghilang dan bumbu lebih meresap ke dalam nasi. Ini adalah kunci agar nasi tidak lembek dan hasilnya lebih pulen.', 1, '2025-08-23 21:35:20', '2025-08-23 21:35:20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `fullname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `password`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Jhone Due', 'jhonDue', 'jhon@gmail.com', '$2y$10$i9pOuqLjqF/Aql/0Ib4vw.oLA7Z7SZZ8vKn5q7BmWMSKKPlTGoOSO', '2025-08-23 21:35:19', '2025-08-23 21:35:19', NULL),
(2, 'Jane Doe', 'janeDoe', 'jane@gmail.com', '$2y$10$T/3cIae.HprETvzvn8GEnel.J.GLH6AQ/RhbHp.mWXj1pDmi.Icba', '2025-08-23 21:35:19', '2025-08-23 21:35:19', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `posts_author_foreign` (`author`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_author_foreign` FOREIGN KEY (`author`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
