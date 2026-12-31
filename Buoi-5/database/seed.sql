-- Dữ liệu mẫu. Chạy sau schema.sql
SET NAMES utf8mb4;
USE newsdb;

INSERT INTO users (id, email, password_hash, full_name, role) VALUES
(1,'admin@example.com','hash_mau','Nguyễn Văn An','admin'),
(2,'binh@example.com','hash_mau','Trần Thị Bình','author'),
(3,'cuong@example.com','hash_mau','Lê Minh Cường','author'),
(4,'dung@example.com','hash_mau','Phạm Thu Dung','reader');

INSERT INTO categories (id, slug, name) VALUES
(1,'cong-nghe','Công nghệ'),
(2,'giao-duc','Giáo dục'),
(3,'the-thao','Thể thao'),
(4,'du-lich','Du lịch');

INSERT INTO posts (id, category_id, author_id, slug, title, summary, content, status, published_at) VALUES
(1,1,2,'lam-quen-voi-mysql','Làm quen với MySQL','Những bước đầu tiên với cơ sở dữ liệu.','MySQL là hệ quản trị cơ sở dữ liệu quan hệ phổ biến.','published','2026-12-20 08:00:00'),
(2,1,3,'tri-tue-nhan-tao-trong-hoc-tap','Trí tuệ nhân tạo trong học tập','Dùng công cụ AI sao cho hiệu quả.','Sinh viên nên kiểm tra lại thông tin do công cụ AI đưa ra.','published','2026-12-22 09:30:00'),
(3,2,2,'kinh-nghiem-on-thi-cuoi-ky','Kinh nghiệm ôn thi cuối kỳ','Lập kế hoạch ôn tập hợp lý.','Chia nhỏ nội dung và ôn lại nhiều lần giúp nhớ lâu hơn.','published','2026-12-24 07:15:00'),
(4,3,3,'giai-bong-da-sinh-vien','Giải bóng đá sinh viên','Không khí sôi nổi tại sân trường.','Các đội đã thi đấu hết mình trong ngày khai mạc.','published','2026-12-25 16:00:00'),
(5,1,2,'bai-nhap-ve-php','Bài nháp về PHP','Nội dung đang soạn.','Đang cập nhật.','draft',NULL);

INSERT INTO tags (id, slug, name) VALUES
(1,'co-so-du-lieu','Cơ sở dữ liệu'),
(2,'sinh-vien','Sinh viên'),
(3,'lap-trinh','Lập trình');

INSERT INTO post_tags (post_id, tag_id) VALUES
(1,1),(1,3),(2,2),(3,2),(4,2),(5,3);

INSERT INTO comments (post_id, user_id, content, status) VALUES
(1,4,'Bài viết rất dễ hiểu.','approved'),
(3,4,'Cảm ơn tác giả đã chia sẻ.','approved'),
(3,3,'Mình sẽ áp dụng thử.','pending');
