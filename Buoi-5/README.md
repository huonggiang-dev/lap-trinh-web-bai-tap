# Bài 5: CRUD chuyên mục (PHP PDO + MySQL)

Chức năng: xem, thêm, sửa, xóa, tìm kiếm chuyên mục.

## Cách chạy
1. Chạy database/schema.sql rồi database/seed.sql trong MySQL.
2. Tạo file config.php:
   <?php return ['user' => 'ten_tai_khoan', 'password' => 'mat_khau'];
3. Đặt thư mục vào htdocs, bật Apache, mở localhost/bai5_canhan/

## Test case
| # | Dữ liệu nhập | Kết quả mong đợi |
|---|---|---|
| 1 | Âm nhạc / am-nhac | Thêm thành công |
| 2 | Bỏ trống cả hai ô | Báo nhập đủ tên và slug |
| 3 | Ẩm thực / Ẩm thực | Báo slug sai định dạng |
| 4 | Thử / cong-nghe | Báo slug đã tồn tại |
| 5 | Sửa, để trống tên | Báo nhập đủ tên và slug |