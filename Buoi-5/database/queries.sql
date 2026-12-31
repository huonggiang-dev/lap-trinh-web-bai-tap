-- Truy vấn cá nhân: hệ thống tin tức. Chạy sau seed.sql
SET NAMES utf8mb4;
USE newsdb;

-- 1. Danh sách bài đã đăng, mới nhất trước, phân trang (trang 1)
SELECT p.id, p.title, p.summary, c.name AS category_name,
       u.full_name AS author_name, p.published_at
FROM posts p
JOIN categories c ON c.id = p.category_id
JOIN users u ON u.id = p.author_id
WHERE p.status = 'published' AND c.status = 'active'
ORDER BY p.published_at DESC, p.id DESC
LIMIT 10 OFFSET 0;

-- 2. Chi tiết một bài theo slug
SELECT p.title, p.content, c.name AS category_name,
       u.full_name AS author_name, p.published_at
FROM posts p
JOIN categories c ON c.id = p.category_id
JOIN users u ON u.id = p.author_id
WHERE p.slug = 'lam-quen-voi-mysql' AND p.status = 'published' AND c.status = 'active';

-- 3. Bài viết theo chuyên mục
SELECT p.title, p.published_at
FROM posts p
JOIN categories c ON c.id = p.category_id
WHERE c.slug = 'cong-nghe' AND c.status = 'active' AND p.status = 'published'
ORDER BY p.published_at DESC;

-- 4. Tìm kiếm theo từ khóa
SELECT p.title, p.summary, c.name AS category_name
FROM posts p
JOIN categories c ON c.id = p.category_id
WHERE p.status = 'published' AND c.status = 'active'
  AND (p.title LIKE '%học%' OR p.summary LIKE '%học%' OR p.content LIKE '%học%')
ORDER BY p.published_at DESC;

-- 5. Số bài đã đăng của mỗi chuyên mục (kể cả chuyên mục chưa có bài)
SELECT c.name, COUNT(p.id) AS total_posts
FROM categories c
LEFT JOIN posts p ON p.category_id = c.id AND p.status = 'published'
WHERE c.status = 'active'
GROUP BY c.id, c.name
ORDER BY total_posts DESC, c.name;
