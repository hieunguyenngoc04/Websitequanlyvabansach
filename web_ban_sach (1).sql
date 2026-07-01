-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 03, 2026 at 03:35 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_ban_sach`
--

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `biography` text DEFAULT NULL,
  `avatar_url` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `nationality` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`id`, `name`, `slug`, `biography`, `avatar_url`, `dob`, `nationality`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Nam Cao', 'nam-cao', 'Nhà văn hiện thực xuất sắc của văn học Việt Nam.', NULL, NULL, 'Việt Nam', '2026-04-18 04:45:50', '2026-04-18 04:45:50', NULL),
(2, 'Ngô Tất Tố', 'ngo-tat-to', 'Tác giả của tác phẩm Tắt đèn nổi tiếng.', NULL, NULL, 'Việt Nam', '2026-04-18 04:45:50', '2026-04-18 04:45:50', NULL),
(3, 'Tô Hoài', 'to-hoai', 'Tác giả của Dế Mèn Phiêu Lưu Ký.', NULL, NULL, 'Việt Nam', '2026-04-18 04:45:50', '2026-04-18 04:45:50', NULL),
(4, 'Dale Carnegie', 'dale-carnegie', 'Tác giả của Đắc Nhân Tâm.', NULL, NULL, 'Mỹ', '2026-04-18 04:45:50', '2026-04-18 04:45:50', NULL),
(5, 'Haruki Murakami', 'haruki-murakami', 'Nhà văn nổi tiếng thế giới với phong cách hiện thực huyền ảo.', NULL, NULL, 'Nhật Bản', '2026-04-18 04:45:50', '2026-04-18 04:45:50', NULL),
(6, 'Nguyên Hồng', 'nguyen-hong', 'Tác giả của Những ngày thơ ấu.', NULL, NULL, 'Việt Nam', '2026-04-18 04:45:50', '2026-04-18 04:45:50', NULL),
(7, 'Phan Ngọc', 'phan-ngoc', NULL, NULL, NULL, 'Việt Nam', '2026-05-06 21:26:41', '2026-05-06 21:26:41', NULL),
(9, 'SGK', 'sgk', 'Sách giáo khoa cho học sinh các cấp', NULL, NULL, 'Việt Nam', '2026-05-06 21:31:14', '2026-05-06 21:31:14', NULL),
(10, 'Phùng Quán', 'phung-quan', NULL, NULL, NULL, 'Việt Nam', '2026-05-06 21:36:26', '2026-05-06 21:36:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `author_id` bigint(20) UNSIGNED NOT NULL,
  `publisher_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(100) DEFAULT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `original_price` decimal(12,2) NOT NULL,
  `selling_price` decimal(12,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `cover_image` varchar(255) DEFAULT NULL,
  `publication_year` int(11) DEFAULT NULL,
  `pages` int(11) DEFAULT NULL,
  `format` enum('Paperback','Hardcover') DEFAULT 'Paperback',
  `weight` decimal(8,2) DEFAULT NULL,
  `dimensions` varchar(50) DEFAULT NULL,
  `view_count` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `author_id`, `publisher_id`, `title`, `slug`, `sku`, `isbn`, `summary`, `description`, `original_price`, `selling_price`, `stock_quantity`, `cover_image`, `publication_year`, `pages`, `format`, `weight`, `dimensions`, `view_count`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 'Mắt Biếc', 'mat-biec', 'SKU-QDFQVO', '9785921806305', 'Tác phẩm được yêu thích của Nam Cao. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.', 'Cuốn sách Mắt Biếc mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Nam Cao đã khắc họa thành công những thông điệp ý nghĩa.', 125000.00, 110000.00, 19, 'books/mat_biec.png', NULL, NULL, 'Paperback', NULL, NULL, 8, 1, '2026-04-18 08:37:32', '2026-06-03 05:55:11', NULL),
(2, 1, 1, 'Cánh Đồng Bất Tận', 'canh-dong-bat-tan', 'SKU-UD57DV', '9789743123451', '<p>Tác phẩm được yêu thích của Nam Cao. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.</p>', '<p>Cuốn sách Cánh Đồng Bất Tận mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Nam Cao đã khắc họa thành công những thông điệp ý nghĩa.</p>', 110000.00, 95000.00, 17, 'books/xxortcuhzrrJGlR5GFZItnDEeSJWVAaZu2AsuPmc.jpg', NULL, NULL, 'Paperback', NULL, NULL, 3, 1, '2026-04-18 08:37:32', '2026-05-27 19:51:16', NULL),
(3, 10, 2, 'Tuổi Thơ Dữ Dội', 'tuoi-tho-du-doi', 'SKU-L5ASKN', '9781842847894', '<p>Tác phẩm được yêu thích của Ngô Tất Tố. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.</p>', '<p>Cuốn sách Tuổi Thơ Dữ Dội mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Ngô Tất Tố đã khắc họa thành công những thông điệp ý nghĩa.</p>', 140000.00, 125000.00, 43, 'books/ZGcDdxyA0lzV6iklA4OorJneuVAuI5FOtJYPIxoW.png', NULL, NULL, 'Paperback', NULL, NULL, 2, 1, '2026-04-18 08:37:32', '2026-05-06 22:13:29', NULL),
(4, 3, 2, 'Dế Mèn Phiêu Lưu Ký', 'de-men-phieu-luu-ky', 'SKU-T9I8T9', '9783731329119', '<p>Tác phẩm được yêu thích của Tô Hoài. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.</p>', '<p>Cuốn sách Dế Mèn Phiêu Lưu Ký mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Tô Hoài đã khắc họa thành công những thông điệp ý nghĩa.</p>', 90000.00, 75000.00, 35, 'books/4KtLnarDRbP8fOwYuNcaAI2NqieS3kUAUDjTk9pj.png', NULL, NULL, 'Paperback', NULL, NULL, 0, 1, '2026-04-18 08:37:32', '2026-05-06 21:36:45', NULL),
(5, 7, 1, 'Bản Sắc Việt Nam', 'ban-sac-viet-nam', 'SKU-KIYMPC', '9781398146676', '<p>Tác phẩm được yêu thích của Ngô Tất Tố. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.</p>', '<p>Cuốn sách Bản Sắc Việt Nam mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Ngô Tất Tố đã khắc họa thành công những thông điệp ý nghĩa.</p>', 165000.00, 150000.00, 8, 'books/5xyigSb0Q1ham95tRkC5imkWBnwIwszuq0ygPff7.png', NULL, NULL, 'Paperback', NULL, NULL, 6, 1, '2026-04-18 08:37:33', '2026-06-03 06:11:34', NULL),
(6, 5, 3, 'Nhà Giả Kim', 'nha-gia-kim', 'SKU-7BULZC', '9782091964193', 'Tác phẩm được yêu thích của Haruki Murakami. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.', 'Cuốn sách Nhà Giả Kim mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Haruki Murakami đã khắc họa thành công những thông điệp ý nghĩa.', 104000.00, 89000.00, 12, 'books/nha_gia_kim.png', NULL, NULL, 'Paperback', NULL, NULL, 10, 1, '2026-04-18 08:37:33', '2026-06-03 06:03:57', NULL),
(7, 4, 3, 'Mật Mã Da Vinci', 'mat-ma-da-vinci', 'SKU-YFXKMM', '9788377578915', '<p>Tác phẩm được yêu thích của Dale Carnegie. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.</p>', '<p>Cuốn sách Mật Mã Da Vinci mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Dale Carnegie đã khắc họa thành công những thông điệp ý nghĩa.</p>', 200000.00, 185000.00, 9, 'books/fiIsJXveS43U7XUcCUGRGU50BtiTgA5tBP04NBUO.jpg', NULL, NULL, 'Paperback', NULL, NULL, 10, 1, '2026-04-18 08:37:33', '2026-05-27 20:01:11', NULL),
(8, 4, 3, 'Hoàng Tử Bé', 'hoang-tu-be', 'SKU-MWZNPJ', '9787839202613', '<p>Tác phẩm được yêu thích của Dale Carnegie. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.</p>', '<p>Cuốn sách Hoàng Tử Bé mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Dale Carnegie đã khắc họa thành công những thông điệp ý nghĩa.</p>', 80000.00, 65000.00, 19, 'books/ilPW5Yn6Wi4KRZ8REdqIQDRnLNh5AL4dIsC16bDi.png', NULL, NULL, 'Paperback', NULL, NULL, 0, 1, '2026-04-18 08:37:33', '2026-05-06 21:29:15', NULL),
(9, 4, 3, 'Bố Già', 'bo-gia', 'SKU-WLL3JV', '9784603300377', '<p>Tác phẩm được yêu thích của Dale Carnegie. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.</p>', '<p>Cuốn sách Bố Già mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Dale Carnegie đã khắc họa thành công những thông điệp ý nghĩa.</p>', 160000.00, 145000.00, 40, 'books/VJgs1eD5WCWrz8rg2dMuWcBtXm0vjDVal1EkcqFP.png', NULL, NULL, 'Paperback', NULL, NULL, 0, 1, '2026-04-18 08:37:33', '2026-05-06 21:29:53', NULL),
(10, 5, 3, 'Rừng Na Uy', 'rung-na-uy', 'SKU-L0SYJI', '9785315315159', '<p>Tác phẩm được yêu thích của Haruki Murakami. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.</p>', '<p>Cuốn sách Rừng Na Uy mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Haruki Murakami đã khắc họa thành công những thông điệp ý nghĩa.</p>', 150000.00, 135000.00, 24, 'books/oHyejlUXR8w4ElhGyNicCxdAxR755v1TC4mqwXgp.png', NULL, NULL, 'Paperback', NULL, NULL, 4, 1, '2026-04-18 08:37:33', '2026-06-03 05:50:27', NULL),
(11, 4, 4, 'Đắc Nhân Tâm', 'dac-nhan-tam', 'SKU-DOSWXE', '9781176735290', 'Tác phẩm được yêu thích của Dale Carnegie. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.', 'Cuốn sách Đắc Nhân Tâm mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Dale Carnegie đã khắc họa thành công những thông điệp ý nghĩa.', 114000.00, 99000.00, 33, 'books/dac_nhan_tam.png', NULL, NULL, 'Paperback', NULL, NULL, 0, 1, '2026-04-18 08:37:33', '2026-05-31 11:49:03', NULL),
(12, 4, 4, 'Quẳng Gánh Lo Đi Và Vui Sống', 'quang-ganh-lo-di-va-vui-song', 'SKU-5J7IHL', '9781102808134', '<p>Tác phẩm được yêu thích của Dale Carnegie. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.</p>', '<p>Cuốn sách Quẳng Gánh Lo Đi Và Vui Sống mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Dale Carnegie đã khắc họa thành công những thông điệp ý nghĩa.</p>', 103000.00, 88000.00, 42, 'books/10hCj4PgSpLyDYptaVwSKXH3Pxq6jfL2KIJDg2Rd.jpg', NULL, NULL, 'Paperback', NULL, NULL, 1, 1, '2026-04-18 08:37:33', '2026-05-06 21:33:57', NULL),
(13, 4, 4, 'Đời Thay Đổi Khi Chúng Ta Thay Đổi', 'doi-thay-doi-khi-chung-ta-thay-doi', 'SKU-XHDM0R', '9789944626906', '<p>Tác phẩm được yêu thích của Dale Carnegie. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.</p>', '<p>Cuốn sách Đời Thay Đổi Khi Chúng Ta Thay Đổi mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Dale Carnegie đã khắc họa thành công những thông điệp ý nghĩa.</p>', 130000.00, 115000.00, 41, 'books/zpdc2yQUZ0Zkh7eXnZ2ruhCgP4R5o6z6QBrNnDGT.jpg', NULL, NULL, 'Paperback', NULL, NULL, 0, 1, '2026-04-18 08:37:33', '2026-05-31 11:49:03', NULL),
(14, 4, 4, 'Hạt Giống Tâm Hồn', 'hat-giong-tam-hon', 'SKU-LB11TJ', '9784296412569', 'Tác phẩm được yêu thích của Dale Carnegie. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.', 'Cuốn sách Hạt Giống Tâm Hồn mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Dale Carnegie đã khắc họa thành công những thông điệp ý nghĩa.', 70000.00, 55000.00, 9, 'books/hat_giong_tam_hon.png', NULL, NULL, 'Paperback', NULL, NULL, 1, 1, '2026-04-18 08:37:33', '2026-05-31 11:49:03', NULL),
(15, 4, 1, 'Cha Giàu Cha Nghèo', 'cha-giau-cha-ngheo', 'SKU-Y95H2M', '9783446486768', 'Tác phẩm được yêu thích của Dale Carnegie. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.', 'Cuốn sách Cha Giàu Cha Nghèo mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Dale Carnegie đã khắc họa thành công những thông điệp ý nghĩa.', 135000.00, 120000.00, 19, 'books/cha_giau_cha_ngheo.png', NULL, NULL, 'Paperback', NULL, NULL, 1, 1, '2026-04-18 08:37:33', '2026-05-31 11:52:09', NULL),
(16, 4, 1, 'Chiến Tranh Tiền Tệ', 'chien-tranh-tien-te', 'SKU-T2GPHG', '9789312815065', 'Tác phẩm được yêu thích của Dale Carnegie. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.', 'Cuốn sách Chiến Tranh Tiền Tệ mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Dale Carnegie đã khắc họa thành công những thông điệp ý nghĩa.', 210000.00, 195000.00, 16, 'books/chien_tranh_tien_te.png', NULL, NULL, 'Paperback', NULL, NULL, 0, 1, '2026-04-18 08:37:33', '2026-05-06 09:15:16', NULL),
(17, 4, 3, 'Tư Duy Nhanh Và Chậm', 'tu-duy-nhanh-va-cham', 'SKU-NSBMVI', '9788559511716', 'Tác phẩm được yêu thích của Dale Carnegie. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.', 'Cuốn sách Tư Duy Nhanh Và Chậm mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Dale Carnegie đã khắc họa thành công những thông điệp ý nghĩa.', 260000.00, 245000.00, 22, 'books/tu_duy_nhanh_cham.png', NULL, NULL, 'Paperback', NULL, NULL, 2, 1, '2026-04-18 08:37:33', '2026-05-31 11:39:12', NULL),
(18, 4, 4, 'Người Giàu Nhất Thành Babylon', 'nguoi-giau-nhat-thanh-babylon', 'SKU-CYFMBA', '9789237973839', 'Tác phẩm được yêu thích của Dale Carnegie. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.', 'Cuốn sách Người Giàu Nhất Thành Babylon mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Dale Carnegie đã khắc họa thành công những thông điệp ý nghĩa.', 90000.00, 75000.00, 26, 'books/nguoi_giau_babylon.png', NULL, NULL, 'Paperback', NULL, NULL, 0, 1, '2026-04-18 08:37:33', '2026-05-06 09:15:16', NULL),
(19, 4, 3, 'Kinh Tế Học Hài Hước', 'kinh-te-hoc-hai-huoc', 'SKU-BXSAMN', '9785311504654', 'Tác phẩm được yêu thích của Dale Carnegie. Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.', 'Cuốn sách Kinh Tế Học Hài Hước mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả Dale Carnegie đã khắc họa thành công những thông điệp ý nghĩa.', 150000.00, 135000.00, 24, 'books/kinh_te_hoc_hai_huoc.png', NULL, NULL, 'Paperback', NULL, NULL, 0, 1, '2026-04-18 08:37:33', '2026-05-06 09:15:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `book_category`
--

CREATE TABLE `book_category` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `book_category`
--

INSERT INTO `book_category` (`id`, `book_id`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(2, 2, 1, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(3, 3, 1, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(4, 4, 4, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(5, 5, 5, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(6, 6, 1, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(7, 7, 1, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(8, 8, 1, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(9, 9, 1, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(10, 10, 1, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(11, 11, 3, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(12, 12, 3, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(13, 13, 3, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(14, 14, 3, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(15, 15, 2, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(16, 16, 2, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(17, 17, 2, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(18, 18, 2, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(19, 19, 2, '2026-04-18 08:37:33', '2026-04-18 08:37:33');

-- --------------------------------------------------------

--
-- Table structure for table `book_images`
--

CREATE TABLE `book_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `icon_url`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, 'Văn học', 'van-hoc', 'Các tác phẩm văn học trong và ngoài nước', 'https://images.unsplash.com/photo-1474932430478-367dbb6832c1?auto=format&fit=crop&q=80&w=300', 1, '2026-04-18 04:45:50', '2026-05-06 09:17:46', NULL),
(2, NULL, 'Kinh tế', 'kinh-te', 'Sách về quản trị, khởi nghiệp, đầu tư', 'https://images.unsplash.com/photo-1611974714024-462cd92e071c?auto=format&fit=crop&q=80&w=300', 1, '2026-04-18 04:45:50', '2026-05-06 09:17:46', NULL),
(3, NULL, 'Kỹ năng sống', 'ky-nang-song', 'Phát triển bản thân, kỹ năng giao tiếp', 'https://images.unsplash.com/photo-1490730141103-6cac27aaab94?auto=format&fit=crop&q=80&w=300', 1, '2026-04-18 04:45:50', '2026-05-06 09:17:46', NULL),
(4, NULL, 'Thiếu nhi', 'thieu-nhi', 'Sách dành cho trẻ em, truyện tranh', 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&q=80&w=300', 1, '2026-04-18 04:45:50', '2026-05-06 09:17:46', NULL),
(5, NULL, 'Lịch sử - Địa lý', 'lich-su-dia-ly', 'Kiến thức về lịch sử và địa lý', 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&q=80&w=300', 1, '2026-04-18 04:45:50', '2026-05-06 09:17:46', NULL),
(6, NULL, 'Ngoại ngữ', 'ngoai-ngu', 'Sách học tiếng Anh, Nhật, Trung...', 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&q=80&w=300', 1, '2026-04-18 04:45:50', '2026-05-06 09:17:46', NULL),
(7, NULL, 'Sach Cu', 'sach-cu', NULL, 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&q=80&w=300', 1, '2026-04-18 08:49:21', '2026-05-06 09:19:25', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','replied') NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `keywords` varchar(255) DEFAULT NULL,
  `order_position` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `keywords`, `order_position`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Thời gian giao hàng mất bao lâu?', 'Thời gian giao hàng dao động từ 1 - 3 ngày đối với khu vực Hà Nội và TP.HCM. Các khu vực tỉnh thành khác từ 3 - 5 ngày làm việc.', 'thoi gian giao hang, bao lau, giao hang nhanh, van chuyen', 1, 1, '2026-05-31 10:59:09', '2026-05-31 10:59:09'),
(2, 'Phí vận chuyển được tính như thế nào?', 'Phí vận chuyển tại cửa hàng được tính theo phương thức giao hàng bạn chọn:\n- Giao hàng tiết kiệm: 25.000đ\n- Giao hàng nhanh: 35.000đ\n- GrabExpress (nội thành hỏa tốc): 50.000đ', 'phi ship, phi van chuyen, cuoc ship, grabexpress, giao hang tiet kiem', 2, 1, '2026-05-31 10:59:09', '2026-05-31 11:04:49'),
(3, 'Chính sách đổi trả sách lỗi như thế nào?', 'Tri Thức Books hỗ trợ đổi trả sách trong vòng 7 ngày kể từ ngày nhận hàng nếu sách bị lỗi in ấn, rách trang hoặc hư hỏng do vận chuyển. Sách đổi trả phải còn nguyên tem/màng co nếu có.', 'doi tra, sach loi, tra hang, hoan tien, doi sach', 3, 1, '2026-05-31 10:59:09', '2026-05-31 10:59:09'),
(4, 'Làm thế nào để liên hệ trực tiếp với cửa hàng?', 'Bạn có thể liên hệ trực tiếp với chúng tôi qua:\n- Hotline: 0123456789\n- Email: admin@gmail.com\n- Địa chỉ: 123 Đường Láng, Đống Đa, Hà Nội.\n- Hoặc gửi tin nhắn tại trang Liên hệ của website.', 'lien he, sdt, dien thoai, hotline, dia chi, email, shop', 4, 1, '2026-05-31 10:59:09', '2026-05-31 11:04:49'),
(5, 'Cửa hàng có những phương thức thanh toán nào?', 'Chúng tôi hỗ trợ các hình thức thanh toán chính:\n1. Thanh toán khi nhận hàng (COD).\n2. Thanh toán điện tử qua cổng VNPAY.', 'thanh toan, cod, vnpay, chuyen khoan, momo, bank', 5, 1, '2026-05-31 10:59:09', '2026-05-31 11:04:49');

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
(1, '2026_04_18_111653_create_settings_table', 1),
(2, '2026_04_18_151619_add_is_read_to_reviews_table', 2),
(3, '2026_04_18_155903_add_soft_deletes_to_masters', 3),
(4, '2026_05_06_150457_create_news_table', 4),
(5, '2026_05_06_173230_add_logo_url_to_shipping_methods_table', 5),
(6, '2026_05_06_172643_create_contacts_table', 6),
(7, '2026_05_31_175753_create_faqs_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `view_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `slug`, `summary`, `content`, `image_url`, `is_active`, `view_count`, `created_at`, `updated_at`) VALUES
(1, 'Tri Thức Books - Hành trình lan tỏa tri thức', 'hanh-trinh-lan-toa-tri-thuc', 'Chào mừng bạn đến với Tri Thức Books, nơi hội tụ những tác phẩm kinh điển và hiện đại.', '<p>Chúng tôi tự hào là đơn vị cung cấp sách hàng đầu với sứ mệnh mang tri thức đến mọi nhà.</p>', 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&q=80&w=600', 1, 3, '2026-05-06 08:11:43', '2026-05-06 09:22:13'),
(2, 'Top 10 cuốn sách nên đọc trong năm 2026', 'top-10-sach-nen-doc-2026', 'Điểm danh những đầu sách đang làm mưa làm gió trên thị trường quốc tế.', '<p>Từ kinh tế đến triết học, đây là danh sách bạn không thể bỏ qua.</p>', 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&q=80&w=600', 1, 1, '2026-05-06 08:11:43', '2026-05-27 12:36:36');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `shipping_method_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_code` varchar(50) NOT NULL,
  `sub_total` decimal(12,2) NOT NULL,
  `shipping_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled','returned') DEFAULT 'pending',
  `payment_method` enum('COD','VNPay','MoMo','BankTransfer') DEFAULT 'COD',
  `shipping_name` varchar(255) NOT NULL,
  `shipping_phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `order_note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `shipping_method_id`, `order_code`, `sub_total`, `shipping_fee`, `discount_amount`, `total_amount`, `status`, `payment_method`, `shipping_name`, `shipping_phone`, `shipping_address`, `order_note`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 4, NULL, 'ORD-GVPEU7DZ', 245000.00, 0.00, 0.00, 245000.00, 'cancelled', 'COD', 'Bà. Mẫn Huyền Hân', '+84-166-279-9951', '4 Phố Tòng Tân Luận, Thôn Đức Ái, Quận Ninh\nHải Phòng', NULL, '2026-04-13 08:37:33', '2026-05-31 11:39:12', NULL),
(2, 8, NULL, 'ORD-ZQQG27KX', 515000.00, 0.00, 0.00, 515000.00, 'pending', 'COD', 'Ông. Lưu Quỳnh', '0969134502', '9 Phố Vi, Xã 17, Huyện Liên Đăng\nCao Bằng', NULL, '2026-04-14 08:37:33', '2026-04-18 08:37:33', NULL),
(3, 10, NULL, 'ORD-FQRJCGHH', 163000.00, 0.00, 0.00, 163000.00, 'shipped', 'COD', 'Chú. Cát Hoa', '0912097078', '6498, Ấp 14, Thôn Thủy Ân, Quận Kiều Sa\nLong An', NULL, '2026-04-17 08:37:33', '2026-05-27 19:45:24', NULL),
(4, 6, NULL, 'ORD-HXSCYW6E', 286000.00, 0.00, 0.00, 286000.00, 'pending', 'COD', 'Đổng Bữu Duy', '(08) 2857 4582', '996 Phố Lục, Phường Bảo, Huyện Cầm Hứa\nBà Rịa - Vũng Tàu', NULL, '2026-04-15 08:37:33', '2026-04-18 08:37:33', NULL),
(5, 13, NULL, 'ORD-QYZKOTXX', 328000.00, 0.00, 0.00, 328000.00, 'pending', 'COD', 'Khu Án', '0998842393', '415, Thôn Liễu, Xã Khu Ngọc Lợi, Huyện Lý Phong Khanh\nLai Châu', NULL, '2026-04-09 08:37:33', '2026-04-18 08:37:33', NULL),
(6, 9, NULL, 'ORD-UIBV73IB', 450000.00, 0.00, 0.00, 450000.00, 'pending', 'COD', 'Hạ Thiên', '0976556591', '6, Ấp 01, Phường Mỹ Hoan, Huyện Trương\nQuảng Bình', NULL, '2026-04-10 08:37:33', '2026-04-18 11:37:01', NULL),
(7, 10, NULL, 'ORD-IELRROP4', 285000.00, 0.00, 0.00, 285000.00, 'pending', 'COD', 'Chú. Cát Hoa', '0912097078', '6498, Ấp 14, Thôn Thủy Ân, Quận Kiều Sa\nLong An', NULL, '2026-04-12 08:37:33', '2026-04-18 08:37:33', NULL),
(8, 4, NULL, 'ORD-93RCS7EI', 110000.00, 0.00, 0.00, 110000.00, 'cancelled', 'COD', 'Bà. Mẫn Huyền Hân', '+84-166-279-9951', '4 Phố Tòng Tân Luận, Thôn Đức Ái, Quận Ninh\nHải Phòng', NULL, '2026-04-13 08:37:33', '2026-05-31 11:45:51', NULL),
(9, 11, NULL, 'ORD-R1STIAE1', 435000.00, 0.00, 0.00, 435000.00, 'delivered', 'COD', 'Anh. Chử Trúc', '0987494197', '6, Ấp Đan Lỳ, Phường Nhuận Nguyệt, Huyện Thái Kiệt Hường\nLào Cai', NULL, '2026-04-15 08:37:33', '2026-04-18 08:37:33', NULL),
(10, 7, NULL, 'ORD-PZZAARXG', 588000.00, 0.00, 0.00, 588000.00, 'delivered', 'COD', 'Em. Liễu Thuận', '0942716782', '8 Phố Đinh Quảng Ngọc, Phường Tú Mẫn, Huyện 89\nHà Nội', NULL, '2026-04-09 08:37:33', '2026-04-18 08:37:33', NULL),
(11, 14, NULL, 'ORD-K7FR4JBG', 198000.00, 0.00, 0.00, 198000.00, 'delivered', 'COD', 'Cái Lương', '0967380025', '3 Phố Thái, Xã Cát Xuyến Kính, Quận 1\nLâm Đồng', NULL, '2026-04-14 08:37:33', '2026-04-18 08:37:33', NULL),
(12, 4, NULL, 'ORD-C1XXJEXU', 219000.00, 0.00, 0.00, 219000.00, 'delivered', 'COD', 'Bà. Mẫn Huyền Hân', '+84-166-279-9951', '4 Phố Tòng Tân Luận, Thôn Đức Ái, Quận Ninh\nHải Phòng', NULL, '2026-04-15 08:37:33', '2026-04-18 08:37:33', NULL),
(13, 9, NULL, 'ORD-WW6X72ZM', 425000.00, 0.00, 0.00, 425000.00, 'delivered', 'COD', 'Hạ Thiên', '0976556591', '6, Ấp 01, Phường Mỹ Hoan, Huyện Trương\nQuảng Bình', NULL, '2026-04-09 08:37:33', '2026-04-18 08:37:33', NULL),
(14, 5, NULL, 'ORD-N2UFDA8T', 185000.00, 0.00, 0.00, 185000.00, 'delivered', 'COD', 'Cù Giang Dân', '(84)(199)965-4016', '843 Phố Tiếp Khanh Nhung, Phường Cần Tâm, Quận Khuê Trung\nĐà Nẵng', NULL, '2026-04-14 08:37:33', '2026-04-18 08:37:33', NULL),
(15, 3, NULL, 'ORD-SBCPWH40', 415000.00, 0.00, 0.00, 415000.00, 'delivered', 'COD', 'La Vọng', '(0168) 298 4236', '5 Phố Tô Phát Nguyệt, Thôn Dương Dinh, Huyện Nhã Tiền\nTây Ninh', NULL, '2026-04-14 08:37:33', '2026-04-18 08:37:33', NULL),
(16, 16, NULL, 'ORD-BUAZ8GO5', 135000.00, 0.00, 0.00, 135000.00, 'delivered', 'COD', 'Bà. Tô Tuyền', '0960692729', '938, Ấp 79, Phường 61, Huyện Lực Bùi\nBạc Liêu', NULL, '2026-04-13 08:37:33', '2026-04-18 08:37:33', NULL),
(17, 9, NULL, 'ORD-XLPF0JAB', 270000.00, 0.00, 0.00, 270000.00, 'delivered', 'COD', 'Hạ Thiên', '0976556591', '6, Ấp 01, Phường Mỹ Hoan, Huyện Trương\nQuảng Bình', NULL, '2026-04-08 08:37:33', '2026-04-18 08:37:33', NULL),
(18, 2, NULL, 'ORD-L4LRLOYG', 150000.00, 0.00, 0.00, 150000.00, 'delivered', 'COD', 'Ca Vi Anh', '+84-73-384-1900', '168 Phố Chiêm Hà Khiêm, Xã Dương Thạch, Quận Hảo Châu\nĐà Nẵng', NULL, '2026-04-12 08:37:33', '2026-04-18 08:37:33', NULL),
(19, 15, NULL, 'ORD-TPZMZ9R2', 273000.00, 0.00, 0.00, 273000.00, 'delivered', 'COD', 'Em. Hùng Đoan Huyền', '0967309542', '4664 Phố Nhâm Huy Lợi, Ấp Tiền Hồng, Quận Trâm\nHà Nội', NULL, '2026-04-13 08:37:33', '2026-04-18 08:37:33', NULL),
(20, 2, NULL, 'ORD-DMGYWL21', 270000.00, 0.00, 0.00, 270000.00, 'delivered', 'COD', 'Ca Vi Anh', '+84-73-384-1900', '168 Phố Chiêm Hà Khiêm, Xã Dương Thạch, Quận Hảo Châu\nĐà Nẵng', NULL, '2026-04-13 08:37:33', '2026-04-18 08:37:33', NULL),
(21, 1, 5, 'ORD-MNYINFCJKY', 185000.00, 50000.00, 0.00, 235000.00, 'processing', 'COD', 'Administrator', '0355666444', 'ABCDE', NULL, '2026-05-06 21:52:45', '2026-06-03 06:23:09', NULL),
(22, 1, 1, 'ORD-R7AAZ6MZIF', 95000.00, 35000.00, 0.00, 130000.00, 'pending', 'VNPay', 'Administrator', '022233444', 'ab', NULL, '2026-05-27 19:45:47', '2026-05-27 19:45:47', NULL),
(23, 1, 1, 'ORD-QSK5WZQHZO', 184000.00, 35000.00, 0.00, 219000.00, 'pending', 'VNPay', 'Administrator', '022333444', 'ABCDE', NULL, '2026-05-27 19:51:16', '2026-05-27 19:51:16', NULL),
(24, 1, 1, 'ORD-N7NZB0IZDQ', 150000.00, 35000.00, 15000.00, 170000.00, 'pending', 'VNPay', 'Administrator', '022233555', 'AB', 'AA', '2026-05-27 19:59:10', '2026-05-27 19:59:10', NULL),
(25, 1, 1, 'ORD-PZ9NLKVFSR', 150000.00, 35000.00, 15000.00, 170000.00, 'pending', 'VNPay', 'Administrator', '022233555', 'AB', 'AA', '2026-05-27 20:01:25', '2026-05-27 20:01:25', NULL),
(26, 1, 1, 'ORD-2DB8NR8YUS', 89000.00, 35000.00, 0.00, 124000.00, 'pending', 'VNPay', 'Administrator', '0333666555', 'a', 'b', '2026-05-31 11:03:44', '2026-05-31 11:03:44', NULL),
(27, 1, 1, 'ORD-8B2JEFVP81', 89000.00, 35000.00, 0.00, 124000.00, 'pending', 'VNPay', 'Administrator', '0333666555', 'Số 1, Phường Mai Dịch, Quận Cầu Giấy, Hà Nội', NULL, '2026-05-31 11:11:09', '2026-05-31 11:11:09', NULL),
(28, 1, 5, 'ORD-HXY2GSYFIJ', 89000.00, 50000.00, 0.00, 139000.00, 'cancelled', 'VNPay', 'Administrator', '0333666555', 'Số 1, Thị trấn Vĩnh Tuy, Huyện Bắc Quang, Hà Giang', NULL, '2026-05-31 11:21:22', '2026-05-31 11:47:15', NULL),
(29, 1, 1, 'ORD-OUG1KZKIA8', 269000.00, 35000.00, 50000.00, 254000.00, 'processing', 'VNPay', 'Administrator', '0901234567', '123A, Xã Bình Giã, Huyện Châu Đức, Bà Rịa - Vũng Tàu', NULL, '2026-05-31 11:49:03', '2026-06-03 06:18:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `book_id`, `quantity`, `unit_price`, `total_price`, `created_at`, `updated_at`) VALUES
(1, 1, 17, 1, 245000.00, 245000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(2, 2, 10, 2, 135000.00, 270000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(3, 2, 17, 1, 245000.00, 245000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(4, 3, 4, 1, 75000.00, 75000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(5, 3, 12, 1, 88000.00, 88000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(6, 4, 12, 2, 88000.00, 176000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(7, 4, 14, 2, 55000.00, 110000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(8, 5, 8, 2, 65000.00, 130000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(9, 5, 11, 2, 99000.00, 198000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(10, 6, 4, 2, 75000.00, 150000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(11, 6, 5, 2, 150000.00, 300000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(12, 7, 13, 2, 115000.00, 230000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(13, 7, 14, 1, 55000.00, 55000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(14, 8, 1, 1, 110000.00, 110000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(15, 9, 5, 2, 150000.00, 300000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(16, 9, 19, 1, 135000.00, 135000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(17, 10, 11, 2, 99000.00, 198000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(18, 10, 16, 2, 195000.00, 390000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(19, 11, 11, 2, 99000.00, 198000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(20, 12, 6, 1, 89000.00, 89000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(21, 12, 8, 2, 65000.00, 130000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(22, 13, 7, 1, 185000.00, 185000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(23, 13, 15, 2, 120000.00, 240000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(24, 14, 7, 1, 185000.00, 185000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(25, 15, 9, 1, 145000.00, 145000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(26, 15, 19, 2, 135000.00, 270000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(27, 16, 19, 1, 135000.00, 135000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(28, 17, 19, 2, 135000.00, 270000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(29, 18, 18, 2, 75000.00, 150000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(30, 19, 11, 2, 99000.00, 198000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(31, 19, 18, 1, 75000.00, 75000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(32, 20, 19, 2, 135000.00, 270000.00, '2026-04-18 08:37:33', '2026-04-18 08:37:33'),
(33, 21, 7, 1, 185000.00, 185000.00, '2026-05-06 21:52:45', '2026-05-06 21:52:45'),
(34, 22, 2, 1, 95000.00, 95000.00, '2026-05-27 19:45:47', '2026-05-27 19:45:47'),
(35, 23, 6, 1, 89000.00, 89000.00, '2026-05-27 19:51:16', '2026-05-27 19:51:16'),
(36, 23, 2, 1, 95000.00, 95000.00, '2026-05-27 19:51:16', '2026-05-27 19:51:16'),
(37, 24, 5, 1, 150000.00, 150000.00, '2026-05-27 19:59:10', '2026-05-27 19:59:10'),
(38, 25, 5, 1, 150000.00, 150000.00, '2026-05-27 20:01:25', '2026-05-27 20:01:25'),
(39, 26, 6, 1, 89000.00, 89000.00, '2026-05-31 11:03:44', '2026-05-31 11:03:44'),
(40, 27, 6, 1, 89000.00, 89000.00, '2026-05-31 11:11:09', '2026-05-31 11:11:09'),
(41, 28, 6, 1, 89000.00, 89000.00, '2026-05-31 11:21:22', '2026-05-31 11:21:22'),
(42, 29, 13, 1, 115000.00, 115000.00, '2026-05-31 11:49:03', '2026-05-31 11:49:03'),
(43, 29, 14, 1, 55000.00, 55000.00, '2026-05-31 11:49:03', '2026-05-31 11:49:03'),
(44, 29, 11, 1, 99000.00, 99000.00, '2026-05-31 11:49:03', '2026-05-31 11:49:03');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_code` varchar(100) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_status` enum('pending','completed','failed','refunded') DEFAULT 'pending',
  `payment_date` datetime DEFAULT NULL,
  `response_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`response_json`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `transaction_code`, `amount`, `payment_status`, `payment_date`, `response_json`, `created_at`, `updated_at`) VALUES
(1, 28, '15563626', 139000.00, 'refunded', '2026-05-31 18:24:10', '{\"vnp_Amount\":\"13900000\",\"vnp_BankCode\":\"NCB\",\"vnp_BankTranNo\":\"VNP15563626\",\"vnp_CardType\":\"ATM\",\"vnp_OrderInfo\":\"Thanh toan don hang #28\",\"vnp_PayDate\":\"20260601012228\",\"vnp_ResponseCode\":\"00\",\"vnp_TmnCode\":\"YQA98Q8W\",\"vnp_TransactionNo\":\"15563626\",\"vnp_TransactionStatus\":\"00\",\"vnp_TxnRef\":\"28\",\"vnp_SecureHash\":\"847a3aae95fbc0847fdf0f79a44d3695aa220cd692f2620bebc86371aad99af9da9b770daf3731a70bd4c439dadf9215fb592c89c4bfe901cbfecc111b81511d\"}', '2026-05-31 11:24:10', '2026-05-31 11:47:15'),
(2, 29, '15563635', 254000.00, 'completed', '2026-05-31 18:49:30', '{\"vnp_Amount\":\"25400000\",\"vnp_BankCode\":\"NCB\",\"vnp_BankTranNo\":\"VNP15563635\",\"vnp_CardType\":\"ATM\",\"vnp_OrderInfo\":\"Thanh toan don hang #29\",\"vnp_PayDate\":\"20260601014926\",\"vnp_ResponseCode\":\"00\",\"vnp_TmnCode\":\"YQA98Q8W\",\"vnp_TransactionNo\":\"15563635\",\"vnp_TransactionStatus\":\"00\",\"vnp_TxnRef\":\"29\",\"vnp_SecureHash\":\"67e16f17a90038912776e69b94a620591ba24da4a794f63dbaa908542cfddeb707cddd3e6a45109dd7be6b85b1539a43f6ba1aab8f94ed763b064b7759153b77\"}', '2026-05-31 11:49:30', '2026-06-03 06:18:47'),
(3, 21, NULL, 235000.00, 'completed', '2026-06-03 13:22:59', NULL, '2026-06-03 06:22:59', '2026-06-03 06:23:06');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `discount_type` enum('percent','fixed') NOT NULL,
  `discount_value` decimal(12,2) NOT NULL,
  `min_order_value` decimal(12,2) DEFAULT 0.00,
  `max_discount_amount` decimal(12,2) DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) DEFAULT 0,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`id`, `code`, `description`, `discount_type`, `discount_value`, `min_order_value`, `max_discount_amount`, `usage_limit`, `used_count`, `start_date`, `end_date`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'TRITHUC10', 'Giảm ngay 10% cho đơn hàng đầu tiên', 'percent', 10.00, 0.00, NULL, NULL, 0, '2026-01-01 00:00:00', '2030-12-31 00:00:00', 1, '2026-05-27 19:38:38', '2026-05-27 19:38:38'),
(2, 'CLASSIC50', 'Giảm tối đa 50k cho đơn từ 200k', 'fixed', 50000.00, 200000.00, 50000.00, NULL, 0, '2026-01-01 00:00:00', '2030-12-31 00:00:00', 1, '2026-05-27 19:38:38', '2026-05-27 19:38:38'),
(3, 'FREESHIP', 'Áp dụng cho mọi đơn hàng toàn quốc', 'fixed', 0.00, 0.00, 0.00, NULL, 0, '2026-01-01 00:00:00', '2030-12-31 00:00:00', 1, '2026-05-27 19:38:38', '2026-05-27 19:38:38');

-- --------------------------------------------------------

--
-- Table structure for table `publishers`
--

CREATE TABLE `publishers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `publishers`
--

INSERT INTO `publishers` (`id`, `name`, `slug`, `address`, `phone`, `email`, `website`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'NXB Trẻ', 'nxb-tre', '161 Lý Chính Thắng, Quận 3, TP.HCM', '0281234567', 'info@nxbtre.com.vn', NULL, NULL, '2026-04-18 04:45:50', '2026-04-18 04:45:50', NULL),
(2, 'NXB Kim Đồng', 'nxb-kim-dong', '55 Quang Trung, Hai Bà Trưng, Hà Nội', '0281234567', 'info@nxbkimdong.com.vn', NULL, NULL, '2026-04-18 04:45:50', '2026-04-18 04:45:50', NULL),
(3, 'Nhã Nam', 'nha-nam', '59 Đỗ Quang, Trung Hòa, Cầu Giấy, Hà Nội', '0281234567', 'contact@nhanam.vn', NULL, NULL, '2026-04-18 04:45:50', '2026-04-18 04:45:50', NULL),
(4, 'First News - Trí Việt', 'first-news', '11H Nguyễn Thị Minh Khai, Quận 1, TP.HCM', '0281234567', 'triviet@firstnews.com.vn', NULL, NULL, '2026-04-18 04:45:50', '2026-04-18 04:45:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(4) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT 0,
  `admin_reply` text DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `book_id`, `rating`, `comment`, `is_approved`, `admin_reply`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 9, 15, 4, 'Sách nội dung sâu sắc, phù hợp cho những ai đang tìm hướng đi mới.', 1, NULL, 1, '2026-04-05 08:37:33', '2026-04-18 08:39:28'),
(2, 10, 4, 4, 'Cuốn này mình tìm mãi mới thấy shop có, mừng quá trời!', 1, NULL, 1, '2026-04-13 08:37:33', '2026-04-18 08:39:28'),
(3, 10, 3, 4, 'Shipper nhiệt tình, sách mới tinh không một vết xước góc nào.', 0, NULL, 1, '2026-04-09 08:37:33', '2026-04-18 08:39:28'),
(5, 5, 5, 5, 'Bìa sách đẹp, giấy chất lượng, chữ in rõ nét không bị nhòe.', 0, NULL, 1, '2026-04-05 08:37:33', '2026-04-18 08:39:28'),
(6, 12, 9, 4, 'Sách nội dung sâu sắc, phù hợp cho những ai đang tìm hướng đi mới.', 1, NULL, 1, '2026-04-15 08:37:33', '2026-04-18 08:39:28'),
(7, 16, 10, 5, 'Giá cả hợp lý, chất lượng sách tuyệt vời so với tầm giá.', 0, NULL, 1, '2026-04-06 08:37:33', '2026-04-18 08:39:28'),
(8, 15, 6, 5, 'Nội dung cực kỳ ý nghĩa, đã đọc xong trong một đêm không ngủ.', 1, NULL, 1, '2026-04-11 08:37:33', '2026-04-18 08:39:28'),
(9, 15, 13, 4, 'Shipper nhiệt tình, sách mới tinh không một vết xước góc nào.', 0, NULL, 1, '2026-04-09 08:37:33', '2026-04-18 08:39:28'),
(10, 3, 17, 4, 'Rất hài lòng với dịch vụ chăm sóc khách hàng của shop.', 1, NULL, 1, '2026-04-07 08:37:33', '2026-04-18 08:39:28'),
(11, 3, 11, 5, 'Một cuốn sách gối đầu giường của mình. Cảm ơn Tri Thức Books!', 1, NULL, 1, '2026-04-13 08:37:33', '2026-04-18 08:37:33'),
(12, 4, 7, 5, 'Một cuốn sách gối đầu giường của mình. Cảm ơn Tri Thức Books!', 1, NULL, 1, '2026-04-11 08:37:33', '2026-04-18 08:37:33'),
(13, 12, 18, 5, 'Giá cả hợp lý, chất lượng sách tuyệt vời so với tầm giá.', 0, NULL, 1, '2026-04-08 08:37:33', '2026-04-18 08:37:33'),
(14, 4, 2, 5, 'Một cuốn sách gối đầu giường của mình. Cảm ơn Tri Thức Books!', 1, NULL, 1, '2026-04-07 08:37:33', '2026-04-18 08:37:33'),
(15, 10, 15, 4, 'Sách rất hay, đóng gói cẩn thận. Giao hàng nhanh hơn dự kiến.', 0, NULL, 1, '2026-04-14 08:37:33', '2026-04-18 08:37:33'),
(16, 12, 1, 4, 'Mua làm quà tặng rất sang trọng, người nhận rất thích.', 1, NULL, 1, '2026-04-14 08:37:33', '2026-04-18 08:37:33'),
(17, 8, 17, 5, 'Cuốn này mình tìm mãi mới thấy shop có, mừng quá trời!', 1, NULL, 1, '2026-04-06 08:37:33', '2026-04-18 08:37:33'),
(18, 15, 8, 5, 'Nội dung cực kỳ ý nghĩa, đã đọc xong trong một đêm không ngủ.', 1, NULL, 1, '2026-04-11 08:37:33', '2026-04-18 08:37:33'),
(19, 15, 19, 4, 'Giá cả hợp lý, chất lượng sách tuyệt vời so với tầm giá.', 1, 'Cam on ban da ung ho shop!', 1, '2026-04-16 08:37:33', '2026-04-18 08:48:30'),
(20, 13, 4, 4, 'Rất hài lòng với dịch vụ chăm sóc khách hàng của shop.', 0, NULL, 1, '2026-04-13 08:37:33', '2026-04-18 08:37:33'),
(21, 11, 7, 4, 'Shipper nhiệt tình, sách mới tinh không một vết xước góc nào.', 0, NULL, 1, '2026-04-04 08:37:33', '2026-04-18 08:37:33'),
(22, 16, 15, 5, 'Nội dung cực kỳ ý nghĩa, đã đọc xong trong một đêm không ngủ.', 0, NULL, 1, '2026-04-05 08:37:33', '2026-04-18 08:37:33'),
(23, 10, 3, 5, 'Shipper nhiệt tình, sách mới tinh không một vết xước góc nào.', 1, NULL, 1, '2026-04-14 08:37:33', '2026-04-18 08:37:33'),
(24, 8, 8, 5, 'Nội dung cực kỳ ý nghĩa, đã đọc xong trong một đêm không ngủ.', 0, 'ok', 1, '2026-04-13 08:37:33', '2026-04-18 10:29:03'),
(25, 8, 11, 5, 'Sách rất hay, đóng gói cẩn thận. Giao hàng nhanh hơn dự kiến.', 0, NULL, 1, '2026-04-14 08:37:33', '2026-04-18 08:37:33'),
(26, 11, 14, 4, 'Sách rất hay, đóng gói cẩn thận. Giao hàng nhanh hơn dự kiến.', 0, NULL, 1, '2026-04-14 08:37:33', '2026-04-18 08:37:33'),
(27, 9, 12, 4, 'Cuốn này mình tìm mãi mới thấy shop có, mừng quá trời!', 1, NULL, 1, '2026-04-12 08:37:33', '2026-04-18 08:37:33'),
(28, 13, 4, 5, 'Shipper nhiệt tình, sách mới tinh không một vết xước góc nào.', 1, NULL, 1, '2026-04-16 08:37:33', '2026-04-18 08:48:07'),
(29, 3, 17, 5, 'Giá cả hợp lý, chất lượng sách tuyệt vời so với tầm giá.', 1, NULL, 1, '2026-04-11 08:37:33', '2026-04-18 08:37:33'),
(30, 11, 14, 5, 'Nội dung cực kỳ ý nghĩa, đã đọc xong trong một đêm không ngủ.', 1, NULL, 1, '2026-04-14 08:37:33', '2026-04-18 08:37:33');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Tiến Thọ Book', '2026-04-18 07:46:46', '2026-05-27 19:16:42'),
(2, 'site_slogan', 'Updated Slogan Test', '2026-04-18 07:46:46', '2026-05-27 12:54:19'),
(3, 'contact_email', 'admin@gmail.com', '2026-04-18 07:46:46', '2026-05-27 12:43:14'),
(4, 'contact_phone', '0123456789', '2026-04-18 07:46:46', '2026-05-27 12:43:14'),
(5, 'contact_address', '123 Duong Lang, Ha Noi', '2026-04-18 07:46:46', '2026-05-27 12:43:14'),
(6, 'facebook_url', 'https://facebook.com/mybooks', '2026-04-18 07:46:46', '2026-05-27 12:54:19'),
(7, 'instagram_url', 'https://instagram.com/mybooks', '2026-04-18 07:46:46', '2026-05-27 12:54:19'),
(8, 'site_logo', 'settings/2PDRt49B57nJL9EeHCf6MfF7e6amaFzQj0M6OIWi.jpg', '2026-04-18 08:09:57', '2026-04-19 08:44:52'),
(9, 'site_favicon', 'settings/Sjtq5FmS64BXVizgSkQVQ2Xp36hsSQ8zMfULVlG9.jpg', '2026-04-18 08:10:12', '2026-04-18 08:10:12'),
(10, 'about_content', 'Chào mừng bạn đến với Tri Thức Books - điểm đến lý tưởng cho những tâm hồn yêu sách. Với sứ mệnh lan tỏa tri thức, chúng tôi cung cấp hàng ngàn tựa sách đa dạng từ văn học, kinh tế, kỹ năng đến sách thiếu nhi. Chúng tôi tin rằng mỗi cuốn sách là một thế giới mới chờ bạn khám phá.', '2026-05-06 10:29:19', '2026-05-06 10:29:19'),
(11, 'store_system_content', 'Hệ thống cửa hàng Tri Thức Books hiện có mặt tại các thành phố lớn: \\n1. Chi nhánh Hà Nội: 123 Đường Láng, Đống Đa.\\n2. Chi nhánh TP.HCM: 456 Lê Lợi, Quận 1.\\n3. Chi nhánh Đà Nẵng: 789 Nguyễn Văn Linh, Hải Châu.', '2026-05-06 10:29:19', '2026-05-06 10:29:19');

-- --------------------------------------------------------

--
-- Table structure for table `shipping_methods`
--

CREATE TABLE `shipping_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `estimated_days` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `shipping_methods`
--

INSERT INTO `shipping_methods` (`id`, `name`, `logo_url`, `cost`, `estimated_days`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Giao Hàng Nhanh (GHN)', 'https://product.hstatic.net/1000405368/product/giao_hang_nhanh_toan_quoc_color.b7d18fe5_39425b03ee544ab2966d465756a00f89.png', 35000.00, NULL, 1, '2026-05-06 10:14:06', '2026-05-07 05:10:15'),
(2, 'Giao Hàng Tiết Kiệm (GHTK)', 'https://www.quanlynhanuoc.vn/wp-content/uploads/2025/07/Screen-Shot-2025-07-06-at-17.13.27.png', 25000.00, NULL, 1, '2026-05-06 10:14:06', '2026-05-07 05:10:58'),
(3, 'Viettel Post', 'https://diendantructuyen.com/wp-content/uploads/2025/08/logo-viettel-post-2.jpg', 30000.00, NULL, 1, '2026-05-06 10:14:06', '2026-05-07 05:11:15'),
(4, 'VNPost (Bưu điện)', 'https://inkythuatso.com/uploads/images/2021/12/logo-vnpost-inkythuatso-04-13-49-06.jpg', 20000.00, NULL, 1, '2026-05-06 10:14:06', '2026-05-07 05:11:34'),
(5, 'GrabExpress', 'https://assets.grab.com/wp-content/uploads/sites/9/2025/03/17110943/GrabExpress_Final_Logo_RGB_green_StackedVersion_align-center-01-1-700x540.png', 50000.00, NULL, 1, '2026-05-06 10:14:06', '2026-05-07 05:11:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar_url` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `is_active` tinyint(1) DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `avatar_url`, `email_verified_at`, `role`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@gmail.com', '$2a$10$lC/1vMNfnf3oOs54MKgm0uENCa9Ja./ZsI5LoINR82w6Py1ZVr9aO', '0901234567', '123 Nguyen Hue, Quan 1', 'avatars/7OkxjpaEO4Q95jsY0upLCB5oArOowg5s1iGMJCcC.jpg', '2026-04-18 04:45:50', 'admin', 1, '0eMlJ9MXKrORMK3sS8WO3hwLmobGDrUEfr9B9umLxHsqXPspJBv9ln5lK6sD', '2026-04-18 04:45:50', '2026-05-31 18:37:13'),
(2, 'Ca Vi Anh', 'customer0@test.com', '$2a$10$lC/1vMNfnf3oOs54MKgm0uENCa9Ja./ZsI5LoINR82w6Py1ZVr9aO', '+84-73-384-1900', '168 Phố Chiêm Hà Khiêm, Xã Dương Thạch, Quận Hảo Châu\nĐà Nẵng', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:19:46', '2026-05-31 18:37:54'),
(3, 'La Vọng', 'customer1@test.com', '$2y$10$68kTndnr2RADaoWR2I4CRObqD5OSJGChJq.wS0XxHLr//Qkr5FB6a', '(0168) 298 4236', '5 Phố Tô Phát Nguyệt, Thôn Dương Dinh, Huyện Nhã Tiền\nTây Ninh', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:19:46', '2026-04-18 08:19:46'),
(4, 'Bà. Mẫn Huyền Hân', 'customer2@test.com', '$2y$10$e8MWru.Tar43NmIcCMTl3e0I4Vat7cSHF5HOT.1NSkeHKfP4wWWga', '+84-166-279-9951', '4 Phố Tòng Tân Luận, Thôn Đức Ái, Quận Ninh\nHải Phòng', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:19:46', '2026-04-18 08:19:46'),
(5, 'Cù Giang Dân', 'customer3@test.com', '$2y$10$oyqlEHZ9jzhUUgpuXNTKNOzLe2TiARq7svD027NeRvF0VI4NXSwiu', '(84)(199)965-4016', '843 Phố Tiếp Khanh Nhung, Phường Cần Tâm, Quận Khuê Trung\nĐà Nẵng', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:19:46', '2026-04-18 08:19:46'),
(6, 'Đổng Bữu Duy', 'customer4@test.com', '$2y$10$9Mow85eUOve5j01wH7sHMeQu6XnMYlPvWlosoUZ.SXKZPjAE5HcjW', '(08) 2857 4582', '996 Phố Lục, Phường Bảo, Huyện Cầm Hứa\nBà Rịa - Vũng Tàu', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:19:46', '2026-04-18 08:19:46'),
(7, 'Em. Liễu Thuận', 'khachhang0278@gmail.com', '$2y$10$diJDM/s6YJB1caoR0R.9Uuyq55XdHhalCC6ObjDy5.S23JOZ.RQyy', '0942716782', '8 Phố Đinh Quảng Ngọc, Phường Tú Mẫn, Huyện 89\nHà Nội', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(8, 'Ông. Lưu Quỳnh', 'khachhang1624@gmail.com', '$2y$10$kGAmvZzbiU8FW67WislJjOqmjWrVIgA8nbORZW.V8L7XzJY1Gyobu', '0969134502', '9 Phố Vi, Xã 17, Huyện Liên Đăng\nCao Bằng', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(9, 'Hạ Thiên', 'khachhang2798@gmail.com', '$2y$10$AAjxeqe.ngz1IMNXjAVoT.OvYxGjaGZGifuAkY0Pqd8pJsNQAcMYG', '0976556591', '6, Ấp 01, Phường Mỹ Hoan, Huyện Trương\nQuảng Bình', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(10, 'Chú. Cát Hoa', 'khachhang3964@gmail.com', '$2y$10$BIvTgBFP6d3YVTTWvbwyiebCYP1PLNazUFYQ7PnOEMnHGATIpjWSW', '0912097078', '6498, Ấp 14, Thôn Thủy Ân, Quận Kiều Sa\nLong An', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(11, 'Anh. Chử Trúc', 'khachhang4901@gmail.com', '$2y$10$YMllcnxwLnHijyeePZROXe045xfGjwwFksrXnHRpJ09R.BS/fQvVC', '0987494197', '6, Ấp Đan Lỳ, Phường Nhuận Nguyệt, Huyện Thái Kiệt Hường\nLào Cai', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(12, 'Chú. Nhiệm Nhân Lý', 'khachhang5330@gmail.com', '$2y$10$LBRIizwyudE72enj/Mu1vOhfBs/r16McJoDlh2j8FSeDIhMVMg4CS', '0972820313', '64, Thôn Thoại Dương, Ấp Bảo Cầm, Quận Khanh Trinh\nBình Phước', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(13, 'Khu Án', 'khachhang6821@gmail.com', '$2y$10$PreUSWwMyJsa3sUkQpguBe9gjNQ1Kk6LLBC09KT8dYAkK1S9Kb1Kq', '0998842393', '415, Thôn Liễu, Xã Khu Ngọc Lợi, Huyện Lý Phong Khanh\nLai Châu', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(14, 'Cái Lương', 'khachhang7310@gmail.com', '$2y$10$B7e2K60fwoX1s9Ide./6suI6yj7yernSx6LEwvH8prBjrzrF63fbS', '0967380025', '3 Phố Thái, Xã Cát Xuyến Kính, Quận 1\nLâm Đồng', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(15, 'Em. Hùng Đoan Huyền', 'khachhang8774@gmail.com', '$2y$10$hyhp2Fj0Rv.r69tVp8OIguxu/i3hD8WzgeRVRxNvF24H0RCczmwEG', '0967309542', '4664 Phố Nhâm Huy Lợi, Ấp Tiền Hồng, Quận Trâm\nHà Nội', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(16, 'Bà. Tô Tuyền', 'khachhang9494@gmail.com', '$2y$10$tZ4mQeoPYTNYEsSGPecKF.ppGvEE3JLbozTkvU/KQ2vcRq9rvirO.', '0960692729', '938, Ấp 79, Phường 61, Huyện Lực Bùi\nBạc Liêu', NULL, NULL, 'customer', 1, NULL, '2026-04-18 08:37:32', '2026-04-18 08:37:32'),
(17, 'Test User 3', 'testuser3@example.com', '$2y$10$IK0yx0Ii3EmsIrNdkE.1menDUvF4iQszuNdpu28iKB47MGTSwGdSW', NULL, NULL, NULL, NULL, 'customer', 1, NULL, '2026-05-27 12:29:53', '2026-05-27 12:29:53'),
(18, 'Test User 3', 'testuser3a@example.com', '$2y$10$1EPb2Yp4UrQH3UF2PeyQJOwV7ZdFlIHEO.2dIwE8zGZR3BAB5LBXy', NULL, NULL, NULL, NULL, 'customer', 1, NULL, '2026-05-27 12:51:37', '2026-05-27 12:51:37');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `price_alert` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `book_id`, `price_alert`, `created_at`, `updated_at`) VALUES
(1, 1, 17, 0, '2026-05-06 21:55:35', '2026-05-06 21:55:35'),
(2, 17, 1, 0, '2026-05-27 12:39:50', '2026-05-27 12:39:50'),
(3, 1, 13, 0, '2026-05-31 11:48:11', '2026-05-31 11:48:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD KEY `author_id` (`author_id`),
  ADD KEY `publisher_id` (`publisher_id`);

--
-- Indexes for table `book_category`
--
ALTER TABLE `book_category`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `book_images`
--
ALTER TABLE `book_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `news_slug_unique` (`slug`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `shipping_method_id` (`shipping_method_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `publishers`
--
ALTER TABLE `publishers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `shipping_methods`
--
ALTER TABLE `shipping_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `book_category`
--
ALTER TABLE `book_category`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `book_images`
--
ALTER TABLE `book_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `publishers`
--
ALTER TABLE `publishers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `shipping_methods`
--
ALTER TABLE `shipping_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `books_ibfk_2` FOREIGN KEY (`publisher_id`) REFERENCES `publishers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `book_category`
--
ALTER TABLE `book_category`
  ADD CONSTRAINT `book_category_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `book_category_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `book_images`
--
ALTER TABLE `book_images`
  ADD CONSTRAINT `book_images_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`shipping_method_id`) REFERENCES `shipping_methods` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
