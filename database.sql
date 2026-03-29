-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th3 29, 2026 lúc 12:20 PM
-- Phiên bản máy phục vụ: 8.0.42
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `ql_ban_sua`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hang_sua`
--

CREATE TABLE `hang_sua` (
  `id` int NOT NULL,
  `ma_hs` varchar(20) COLLATE utf8mb4_bin NOT NULL,
  `ten_hang` varchar(150) COLLATE utf8mb4_bin NOT NULL,
  `dia_chi` varchar(255) COLLATE utf8mb4_bin DEFAULT NULL,
  `dien_thoai` varchar(20) COLLATE utf8mb4_bin DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_bin DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Đang đổ dữ liệu cho bảng `hang_sua`
--

INSERT INTO `hang_sua` (`id`, `ma_hs`, `ten_hang`, `dia_chi`, `dien_thoai`, `email`, `created_at`, `updated_at`) VALUES
(1, 'VNM', 'Vinamilk', '123 Nguyễn Du - Quận 1 - TP.HCM', '8794561', 'vinamilk@vnm.com', '2026-03-22 09:10:59', '2026-03-22 09:10:59'),
(2, 'NTF', 'Nutifood', 'Khu công nghiệp Sóng Thần Bình Dương', '7895632', 'nutifood@ntf.com', '2026-03-22 09:10:59', '2026-03-22 09:10:59'),
(3, 'AB', 'Abbott', 'Công ty nhập khẩu Việt Nam', '8741258', 'abbott@ab.com', '2026-03-22 09:10:59', '2026-03-22 09:10:59'),
(4, 'DS', 'Daisy', 'Khu công nghiệp Sóng Thần Bình Dương', '5789321', 'daisy@ds.com', '2026-03-22 09:10:59', '2026-03-22 09:10:59'),
(5, 'DL', 'Dutch Lady', 'Khu công nghiệp Biên Hòa - Đồng Nai', '7826451', 'dutchlady@dl.com', '2026-03-22 09:10:59', '2026-03-22 09:10:59'),
(7, 'MJ', 'Mead Jonhson', 'Công ty nhập khẩu Việt Nam', '8741258', 'meadjohn@mj.com', '2026-03-22 09:10:59', '2026-03-22 09:10:59'),
(8, 'VMW', 'Vina mother wonder', 'Thăng Long, Hà Nội', '036826272389', 'info@vinamotherwonder.com', '2026-03-29 08:22:37', '2026-03-29 08:23:55'),
(9, 'MAM', 'Mama (cập nhật)', '12 Gò Mô, Hồ Chí minh', '092723432', 'info@mama.com', '2026-03-29 09:36:05', '2026-03-29 09:38:00'),
(10, 'HS10', 'Morinaga', 'Nhật Bản', '0000000000', 'info@morinaga.com', '2026-03-29 09:44:57', '2026-03-29 09:44:57'),
(11, 'HS11', 'Wakodo', 'Nhật Bản', '0000000000', 'info@wakodo.jp', '2026-03-29 09:44:57', '2026-03-29 09:44:57'),
(12, 'HS12', 'Friso', 'Hà Lan', '0000000000', 'info@friso.com', '2026-03-29 09:44:57', '2026-03-29 09:44:57'),
(13, 'HS13', 'Ensure (Abbott)', 'Hoa Kỳ', '0000000000', 'support@abbott.com', '2026-03-29 09:44:57', '2026-03-29 09:44:57'),
(14, 'HS14', 'Similac', 'Hoa Kỳ', '0000000000', 'info@similac.com', '2026-03-29 09:44:57', '2026-03-29 09:44:57'),
(15, 'HS15', 'Pediasure', 'Hoa Kỳ', '0000000000', 'info@pediasure.com', '2026-03-29 09:44:57', '2026-03-29 09:44:57'),
(16, 'HS16', 'Aptamil', 'Đức', '0000000000', 'info@aptamil.com', '2026-03-29 09:44:57', '2026-03-29 09:44:57'),
(17, 'HS17', 'Enfagrow', 'Hoa Kỳ', '0000000000', 'info@enfagrow.com', '2026-03-29 09:44:57', '2026-03-29 09:44:57'),
(18, 'HS18', 'Glico', 'Nhật Bản', '0000000000', 'info@glico.com', '2026-03-29 09:44:57', '2026-03-29 09:44:57'),
(19, 'HS09', 'Meiji', 'Nhật Bản', '0000000000', 'info@meiji.com', '2026-03-29 09:44:57', '2026-03-29 09:44:57');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khach_hang`
--

CREATE TABLE `khach_hang` (
  `id` int NOT NULL,
  `ma_kh` varchar(20) COLLATE utf8mb4_bin NOT NULL,
  `ho_ten` varchar(150) COLLATE utf8mb4_bin NOT NULL,
  `gioi_tinh` enum('Nam','Nu','Khac') COLLATE utf8mb4_bin DEFAULT 'Khac',
  `ngay_sinh` date DEFAULT NULL,
  `dia_chi` varchar(255) COLLATE utf8mb4_bin DEFAULT NULL,
  `dien_thoai` varchar(20) COLLATE utf8mb4_bin DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_bin DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Đang đổ dữ liệu cho bảng `khach_hang`
--

INSERT INTO `khach_hang` (`id`, `ma_kh`, `ho_ten`, `gioi_tinh`, `ngay_sinh`, `dia_chi`, `dien_thoai`, `email`, `created_at`, `updated_at`) VALUES
(1, 'KH01', 'Nguyễn Văn An', 'Nam', '1995-05-10', 'Hà Nội', '0901234567', 'an.nguyen@gmail.com', '2026-03-29 08:11:41', '2026-03-29 08:11:41'),
(2, 'KH02', 'Trần Thị Bình', '', '1998-08-21', 'Thành phố Hồ Chí Minh', '0912345678', 'binh.tran@gmail.com', '2026-03-29 08:11:41', '2026-03-29 08:11:41'),
(3, 'KH03', 'Lê Văn Cường', 'Nam', '1992-12-01', 'Đà Nẵng', '0923456789', 'cuong.le@gmail.com', '2026-03-29 08:11:41', '2026-03-29 08:11:41'),
(4, 'KH04', 'Phạm Thị Dung', '', '2000-03-15', 'Cần Thơ', '0934567890', 'dung.pham@gmail.com', '2026-03-29 08:11:41', '2026-03-29 08:11:41'),
(5, 'KH05', 'Hoàng Văn Em', 'Nam', '1998-07-07', 'Hải Phòng', '0945678901', 'em.hoang@gmail.com', '2026-03-29 08:11:41', '2026-03-29 08:37:27'),
(6, 'KH06', 'Đỗ Thị Hoa', '', '1996-09-09', 'Huế', '0956789012', 'hoa.do@gmail.com', '2026-03-29 08:11:41', '2026-03-29 08:11:41'),
(7, 'KH07', 'Nguyễn Văn Khoa', 'Nam', '1994-11-11', 'Bình Dương', '0967890123', 'khoa.nguyen@gmail.com', '2026-03-29 08:11:41', '2026-03-29 08:11:41'),
(8, 'KH08', 'Trần Thị Lan', '', '1999-01-25', 'Đồng Nai', '0978901234', 'lan.tran@gmail.com', '2026-03-29 08:11:41', '2026-03-29 08:11:41'),
(9, 'KH09', 'Lê Văn Minh', 'Nam', '1993-04-18', 'Quảng Ninh', '0989012345', 'minh.le@gmail.com', '2026-03-29 08:11:41', '2026-03-29 08:11:41'),
(10, 'KH10', 'Phạm Thị Nga', '', '2001-06-30', 'Nam Định', '0990123456', 'nga.pham@gmail.com', '2026-03-29 08:11:41', '2026-03-29 08:11:41'),
(11, 'KH0011', 'Lê Văn Nam', 'Nam', '1996-02-12', 'Hà Nội', '0988765764', 'nam@nn.com', '2026-03-29 08:15:41', '2026-03-29 08:38:18'),
(12, 'KH0012', 'Nguyễn Thị Hoa (cập nhật)', 'Khac', '1998-03-24', 'VInh', '0955328763', 'hoa@lie.com', '2026-03-29 08:16:43', '2026-03-29 09:56:00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sua`
--

CREATE TABLE `sua` (
  `id` int NOT NULL,
  `ma_sua` varchar(20) COLLATE utf8mb4_bin NOT NULL,
  `ten_sua` varchar(150) COLLATE utf8mb4_bin NOT NULL,
  `hang_sua_id` int NOT NULL,
  `loai_sua` varchar(100) COLLATE utf8mb4_bin DEFAULT NULL,
  `trong_luong_gram` int DEFAULT NULL,
  `don_gia` decimal(12,2) DEFAULT '0.00',
  `han_su_dung` date DEFAULT NULL,
  `mo_ta` text COLLATE utf8mb4_bin,
  `hinh_anh` varchar(255) COLLATE utf8mb4_bin DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Đang đổ dữ liệu cho bảng `sua`
--

INSERT INTO `sua` (`id`, `ma_sua`, `ten_sua`, `hang_sua_id`, `loai_sua`, `trong_luong_gram`, `don_gia`, `han_su_dung`, `mo_ta`, `hinh_anh`, `created_at`, `updated_at`) VALUES
(1, 'MS01', 'Fristi', 1, 'Sữa tươi', 180, 3600.00, NULL, NULL, NULL, '2026-03-29 05:38:02', '2026-03-29 05:38:02'),
(2, 'MS02', 'Sữa chua Plus', 2, 'Sữa chua', 120, 4000.00, NULL, NULL, NULL, '2026-03-29 05:38:18', '2026-03-29 05:38:18'),
(3, 'MS03', 'Sữa chua Cô Gái Hà Lan', 1, 'Sữa chua', 100, 3000.00, NULL, NULL, NULL, '2026-03-29 05:39:07', '2026-03-29 05:39:07'),
(4, 'MS04', 'Sữa chua uống Cô Gái Hà Lan', 1, 'Sữa chua', 110, 2500.00, NULL, NULL, NULL, '2026-03-29 05:39:23', '2026-03-29 05:39:23'),
(5, 'MS05', 'Dielac Sure', 2, 'Sữa bột', 400, 90000.00, NULL, NULL, NULL, '2026-03-29 05:39:36', '2026-03-29 05:39:36'),
(6, 'MS06', 'Sữa tươi Vinamilk không đường', 2, 'Sữa tươi', 1000, 32000.00, NULL, NULL, NULL, '2026-03-29 06:28:34', '2026-03-29 06:28:34'),
(7, 'MS07', 'Sữa tươi Vinamilk có đường', 2, 'Sữa tươi', 1000, 33000.00, NULL, NULL, NULL, '2026-03-29 06:28:34', '2026-03-29 06:28:34'),
(8, 'MS08', 'Sữa chua Vinamilk nha đam', 2, 'Sữa chua', 100, 5000.00, NULL, NULL, NULL, '2026-03-29 06:28:34', '2026-03-29 06:28:34'),
(9, 'MS09', 'Sữa chua Vinamilk dâu', 2, 'Sữa chua', 100, 5000.00, NULL, NULL, NULL, '2026-03-29 06:28:34', '2026-03-29 06:28:34'),
(10, 'MS10', 'Sữa đặc Ông Thọ', 2, 'Sữa đặc', 380, 25000.00, NULL, NULL, NULL, '2026-03-29 06:28:34', '2026-03-29 06:28:34'),
(11, 'MS11', 'Sữa tươi Dutch Lady có đường', 1, 'Sữa tươi', 180, 7000.00, NULL, NULL, NULL, '2026-03-29 06:28:34', '2026-03-29 06:28:34'),
(12, 'MS12', 'Sữa tươi Dutch Lady không đường', 1, 'Sữa tươi', 180, 6800.00, NULL, NULL, NULL, '2026-03-29 06:28:34', '2026-03-29 06:28:34'),
(13, 'MS13', 'Sữa chua Dutch Lady dâu', 1, 'Sữa chua', 100, 4500.00, NULL, NULL, NULL, '2026-03-29 06:28:34', '2026-03-29 06:28:34'),
(14, 'MS14', 'Sữa chua Dutch Lady việt quất', 1, 'Sữa chua', 100, 4700.00, NULL, NULL, NULL, '2026-03-29 06:28:34', '2026-03-29 06:28:34'),
(15, 'MS15', 'Sữa bột Dutch Lady 123', 1, 'Sữa bột', 900, 210000.00, '2026-12-31', 'sữa bột từ hạt ngũ cốc', NULL, '2026-03-29 06:28:34', '2026-03-29 08:35:34'),
(16, 'MS16', 'Sữa bột Vinamilk Optimum Gold', 2, 'Sữa bột', 900, 250000.00, NULL, NULL, NULL, '2026-03-29 06:28:34', '2026-03-29 06:28:34'),
(17, 'MS17', 'Sữa bột Vinamilk Dielac Alpha', 2, 'Sữa bột', 900, 210000.00, '2030-11-27', 'Sữa bột Vinamilk Dielac Alpha', NULL, '2026-03-29 06:28:34', '2026-03-29 08:36:40'),
(18, 'MS18', 'Sữa chua uống Vinamilk Probi', 2, 'Sữa chua', 130, 6000.00, NULL, NULL, NULL, '2026-03-29 06:28:34', '2026-03-29 06:28:34'),
(21, 'SUA0021', 'sữa cho mẹ và bé VMW 01', 8, 'sữa bột', 450, 900000.00, '2028-06-20', 'Sữa cho mẹ và bé từ 0 - 1 tháng tuổi', 'sua_69c8e8544e5186.10040325.jpg', '2026-03-29 08:27:22', '2026-03-29 08:52:36'),
(22, 'SUA0022', 'Sữa Óc chó', 1, 'Sữa thực vật', 900, 1000000.00, '2026-11-26', 'Sữa óc chó hàn quốc', 'sua_69c8e924d33c26.57878603.jpg', '2026-03-29 08:56:04', '2026-03-29 08:56:04');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `hang_sua`
--
ALTER TABLE `hang_sua`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_hs` (`ma_hs`);

--
-- Chỉ mục cho bảng `khach_hang`
--
ALTER TABLE `khach_hang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_kh` (`ma_kh`);

--
-- Chỉ mục cho bảng `sua`
--
ALTER TABLE `sua`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_sua` (`ma_sua`),
  ADD KEY `fk_sua_hang_sua` (`hang_sua_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `hang_sua`
--
ALTER TABLE `hang_sua`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT cho bảng `khach_hang`
--
ALTER TABLE `khach_hang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `sua`
--
ALTER TABLE `sua`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `sua`
--
ALTER TABLE `sua`
  ADD CONSTRAINT `fk_sua_hang_sua` FOREIGN KEY (`hang_sua_id`) REFERENCES `hang_sua` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
