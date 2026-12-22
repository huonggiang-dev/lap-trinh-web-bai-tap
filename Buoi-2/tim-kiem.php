<?php
// Giao diện: Tìm kiếm (thiết kế tĩnh). Lấy từ khóa người dùng nhập:
$q = isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tìm kiếm - News24H</title>
<link rel="stylesheet" href="css/bai-viet.css">
</head>
<body>
<header>
  <div class="container top">
    <a class="logo" href="index.php">NEWS<span>24H</span></a>
    <form class="search-box" action="tim-kiem.php" method="get">
      <input type="text" name="q" placeholder="Tìm kiếm tin tức...">
      <button type="submit">Tìm</button>
    </form>
  </div>
  <nav><div class="container"><ul>
    <li><a href="index.php">Trang chủ</a></li>
    <li><a href="#">Thời sự</a></li>
    <li><a href="#">Thế giới</a></li>
    <li><a href="#">Kinh doanh</a></li>
    <li><a href="#">Công nghệ</a></li>
    <li><a href="#">Giáo dục</a></li>
    <li><a href="#">Giải trí</a></li>
  </ul></div></nav>
</header>
<div class="container layout">
  <main class="card search-page">
    <div class="breadcrumb"><a href="index.php">Trang chủ</a> / Tìm kiếm</div>
    <h1>Kết quả tìm kiếm cho: "<?= $q ?>"</h1>
    <div class="count">Tìm thấy 4 bài viết</div>
    <form class="filter" action="tim-kiem.php" method="get">
      <input type="text" name="q" value="<?= $q ?>" placeholder="Nhập từ khóa...">
      <select name="danhmuc">
        <option value="">Tất cả danh mục</option>
        <option>Thời sự</option><option>Thế giới</option><option>Kinh doanh</option>
        <option>Công nghệ</option><option>Giáo dục</option><option>Giải trí</option>
      </select>
      <button type="submit">Tìm kiếm</button>
    </form>
    <div class="result"><div class="img"></div><div><span class="tag">Công nghệ</span><h3><a href="chi-tiet-bai-viet.php">Tiêu đề bài viết kết quả số 1</a></h3><p>Mô tả ngắn của bài viết, hiển thị vài dòng đầu nội dung...</p></div></div>
    <div class="result"><div class="img"></div><div><span class="tag">Giáo dục</span><h3><a href="chi-tiet-bai-viet.php">Tiêu đề bài viết kết quả số 2</a></h3><p>Mô tả ngắn của bài viết, hiển thị vài dòng đầu nội dung...</p></div></div>
    <div class="result"><div class="img"></div><div><span class="tag">Giải trí</span><h3><a href="chi-tiet-bai-viet.php">Tiêu đề bài viết kết quả số 3</a></h3><p>Mô tả ngắn của bài viết, hiển thị vài dòng đầu nội dung...</p></div></div>
    <div class="result"><div class="img"></div><div><span class="tag">Kinh doanh</span><h3><a href="chi-tiet-bai-viet.php">Tiêu đề bài viết kết quả số 4</a></h3><p>Mô tả ngắn của bài viết, hiển thị vài dòng đầu nội dung...</p></div></div>
    <div class="pagination"><a class="current" href="#">1</a><a href="#">2</a><a href="#">3</a><a href="#">Sau »</a></div>
  </main>
  <aside class="card side">
  <h3>Tin xem nhiều</h3>
  <a class="item" href="chi-tiet-bai-viet.php"><div class="img"></div><h4>Những xu hướng công nghệ nổi bật hiện nay</h4></a>
  <a class="item" href="chi-tiet-bai-viet.php"><div class="img"></div><h4>Cập nhật thông tin giáo dục mới nhất</h4></a>
  <a class="item" href="chi-tiet-bai-viet.php"><div class="img"></div><h4>Khám phá những sự kiện giải trí nổi bật</h4></a>
  <a class="item" href="chi-tiet-bai-viet.php"><div class="img"></div><h4>Kinh tế quý IV: những con số đáng chú ý</h4></a>
</aside>
</div>
<footer><div class="logo">NEWS<span style="color:#d9232d">24H</span></div><div>Website tin tức - Bài tập lớn PHP cơ bản</div><div>© 2026 News24H. All rights reserved.</div></footer>
</body>
</html>
