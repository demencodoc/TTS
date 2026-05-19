-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 19, 2026 at 06:31 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mini_cms`
--

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `created_at`) VALUES
(1, 'hào milk', 'sỹ đẹp zai!', '2026-05-18 14:59:28'),
(2, 'Hướng dẫn sử dụng PHP 8 và các tính năng mới đáng chú ý', 'PHP 8 mang lại nhiều cải tiến vượt trội bao gồm Constructor Property Promotion, Union Types, Match Expression và đặc biệt là JIT Compiler giúp tối ưu hiệu năng đáng kể cho các ứng dụng lớn.', '2026-05-18 17:05:44'),
(3, 'Laravel Herd là gì? Giải pháp tối ưu môi trường phát triển PHP', 'Laravel Herd là một môi trường phát triển PHP cực kỳ nhanh chóng trên macOS và Windows. Nó cung cấp sẵn PHP, nginx, dnsmasq mà không cần đến Docker hay cấu hình thủ công phức tạp như trước.', '2026-05-18 17:05:44'),
(4, 'Tìm hiểu về Singleton Pattern trong thiết kế phần mềm', 'Singleton Pattern đảm bảo rằng một lớp chỉ có duy nhất một thực thể và cung cấp một điểm truy cập toàn cục cho thực thể đó. Đây là pattern được ứng dụng rất nhiều khi khởi tạo kết nối Database.', '2026-05-18 17:05:44'),
(5, 'Cách xây dựng một Database Wrapper an toàn với PDO', 'Sử dụng PDO kết hợp với Prepared Statements giúp bảo vệ ứng dụng của bạn khỏi lỗ hổng SQL Injection nguy hiểm. Bài viết này hướng dẫn cách đóng gói PDO thành một Class tiện dụng.', '2026-05-18 17:05:44'),
(6, 'Kiểm thử phần mềm: Phân vùng tương đương và Phân tích giá trị biên', 'Phân vùng tương đương (Equivalence Partitioning) và Phân tích giá trị biên (Boundary Value Analysis) là hai kỹ thuật thiết kế hộp đen kinh điển giúp kiểm thử viên tối ưu hóa số lượng test case cần chạy.', '2026-05-18 17:05:44'),
(7, 'Kiến trúc MVC là gì? Tại sao lập trình viên Backend cần nắm vững?', 'MVC chia ứng dụng thành ba thành phần độc lập: Model (Dữ liệu), View (Giao diện) và Controller (Điều hướng). Cấu trúc này giúp mã nguồn dễ bảo trì, dễ mở rộng và tăng khả năng làm việc nhóm.', '2026-05-18 17:05:44'),
(8, 'CSRF Token hoạt động thế nào để bảo vệ ứng dụng Web của bạn?', 'CSRF là cuộc tấn công giả mạo chủ thể. Bằng cách sinh ra một token duy nhất lưu vào Session và đối chiếu mỗi khi gửi request POST, hệ thống của bạn sẽ chặn đứng các hành vi tấn công trái phép.', '2026-05-18 17:05:44'),
(9, 'Chia sẻ lộ trình tự học tiếng Anh giao tiếp hiệu quả từ con số 0', 'Để làm việc tại các công ty công nghệ lớn hoặc chuẩn bị cho môi trường quốc tế, việc xây dựng nền tảng từ vựng, phát âm chuẩn và luyện phản xạ hàng ngày là chìa khóa cốt lõi giúp bạn tự tin giao tiếp.', '2026-05-18 17:05:44'),
(10, 'Tầm quan trọng của tư duy giải thuật trong Competitive Programming', 'Tham gia các nền tảng như LeetCode hay Codeforces không chỉ giúp nâng cao kỹ năng code thuần túy, mà còn rèn luyện tư duy tối ưu thuật toán, cấu trúc dữ liệu và xử lý các bài toán hóc búa một cách tối ưu.', '2026-05-18 17:05:44'),
(11, 'Văn hóa làm việc Agile/Scrum tại các công ty công nghệ hiện nay', 'Agile và Scrum giúp các đội ngũ phát triển phần mềm làm việc linh hoạt, thích ứng nhanh với thay đổi của thị trường thông qua các kỳ Sprint ngắn, các buổi họp Daily và cải tiến quy trình liên tục.', '2026-05-18 17:05:44');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$AjkjtXE8XQR7cuB69NnHBOEUHvEmSW.e8mbwuZn/4t5Ico7Y9Ah.W', '2026-05-17 17:15:06'),
(2, 'admin2', '$2y$10$wK66K1X39P8bI3vO2vYIe.K/A/6oG5VneS4gXwK3nZ.gXQ8J3vGfS', '2026-05-18 13:37:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
