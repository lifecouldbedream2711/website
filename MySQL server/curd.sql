-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 09, 2025 lúc 10:12 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `curd`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(16, 'Quynh Phạm', 'phampt987321@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(21, 'Quynh Phạm', 'quynh@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(22, 'Quynh Phạm', '271125pq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(23, 'Quynh Phạm', '271125kk@gmail.com', 'bdd333bd4c0e20ab08ee2d12ba64a1ba'),
(24, 'pq', '1@gmail.com', 'bdd333bd4c0e20ab08ee2d12ba64a1ba'),
(25, 'Quynh', 'quynh2@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(26, 'Quynh', '12@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(27, 'pquynh', 'jj@gmail.com', 'hilo'),
(28, 'Quynh', 'quynh23@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b'),
(29, 'Quynh Phạm', '271125p2q@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(30, 'Quynh', 'quynhq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(31, 'q', 'phamqpt987321@gmail.com', '7694f4a66316e53c8cdd9d9954bd611d'),
(32, 'Quynh', '2711q25pq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(33, 'Quynh Phạm', 'quywnh@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(34, 'Quynh Phạm', '27q1125pq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(35, 'Quynh Phạm', '271125pqq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(36, 'Quynh Phạm', 'quynhpn.b23cn704@stu.ptit.edu.vn', '3d3817de53ed48d3339093ac676bf54e'),
(37, 'Quynh Phạm', '27112q5pq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(38, 'Quynh', 'qquynh@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(39, 'Quynh Phạm', '27q1125kk@gmail.com', 'bdd333bd4c0e20ab08ee2d12ba64a1ba'),
(40, 'Quynh Phạm', 'phaqmpt987321@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(41, 'Quynh Phạm', '27a1125pq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(42, 'Quynh', 'phadmpt987321@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(43, 'Quynh Phạm', '271a125pq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(44, 'Quynh', 'phamst987321@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(45, 'Quynh Phạm', '27a1125kk@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(46, 'Quynh Phạm', '271125dpq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(47, 'Quynh Phạm', '271g125pq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(48, 'Quynh Phạm', '27112h5pq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(49, 'Quynh Phạm', '2711f25pq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(50, 'Quynh Phạm', 'quynhfpn.b23cn704@stu.ptit.edu.vn', '3d3817de53ed48d3339093ac676bf54e'),
(51, 'Quynh Phạm', 'phampqt987321@gmail.com', 'bdd333bd4c0e20ab08ee2d12ba64a1ba'),
(52, 'Quynh Phạm', '271125pgq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(53, 'Quynh Phạm', 'phampt98d7321@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(54, 'Quynh Phạm', '271125pqg@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(55, 'Quynh Phạm', 'quyndh@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(56, 'Quynh Phạm', 'phamptg987321@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(57, 'Quynh Phạm', '271125pqd@gmail.com', 'bdd333bd4c0e20ab08ee2d12ba64a1ba'),
(58, 'Quynh Phạm', 'quynhd@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(59, 'Quynh Phạm', '27112s5pq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(60, 'Quynh', '27112sa5pq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(61, 'Quynh Phạm', 'quynhg@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(62, 'Quynh', 'phampt9fg87321@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(63, 'Quynh', 'phampfht987321@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(64, 'Quynh Phạm', '271125pfq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(65, 'Quynh Phạm', '271125fhpq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(66, 'Quynh Phạm', 'phamptdf987321@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(67, 'Quynh Phạm', '271125dfghpq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(68, 'Quynh Phạm', 'phampt9dfhg87321@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(69, 'Quynh Phạm', '271125dfhpq@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(70, 'Quynh Phạm', '271125pqdfgh@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(71, 'Quynh Phạm', 'quynhpn.fdb23cn704@stu.ptit.edu.vn', 'bdd333bd4c0e20ab08ee2d12ba64a1ba'),
(72, 'Quynh Phạm', 'phampdgt987321@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(73, 'Quynh Phạm', 'quynhdfg@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(74, 'Quynh Phạm', 'quynhdf@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(75, 'Quynh Phạm', 'quynhdgh@gmail.com', '3d3817de53ed48d3339093ac676bf54e'),
(76, 'Quynh', '123@gmail.com', 'bdd333bd4c0e20ab08ee2d12ba64a1ba'),
(77, 'quynh', 'pham22pt987321@gmail.com', 'bdd333bd4c0e20ab08ee2d12ba64a1ba');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
