<?php // Giao diện: Chi tiết bài viết (thiết kế tĩnh, sau này thay dữ liệu từ CSDL) ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Chi tiết bài viết - News24H</title>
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
  <main>
    <article class="card article">
      <div class="breadcrumb"><a href="index.php">Trang chủ</a> / <a href="#">Công nghệ</a> / Chi tiết</div>
      <span class="tag">Công nghệ</span>
      <h1>Công nghệ số và những ứng dụng trong cuộc sống hằng ngày</h1>
      <div class="meta">Đăng bởi <b>Ban biên tập</b> • 18/12/2026 09:30 • 1.250 lượt xem</div>
      <p class="sapo">Công nghệ số đang thay đổi cách chúng ta làm việc, học tập và giải trí mỗi ngày.</p>
      <div class="thumb">Ảnh bài viết</div>
      <div class="caption">Chú thích ảnh minh họa</div>
      <p>Nội dung đoạn 1 của bài viết. Đây là nội dung mẫu dùng để thiết kế giao diện, sau này sẽ được lấy từ cơ sở dữ liệu bằng PHP.</p>
      <p>Nội dung đoạn 2 của bài viết. Nội dung mẫu nội dung mẫu nội dung mẫu nội dung mẫu nội dung mẫu nội dung mẫu.</p>
      <p>Nội dung đoạn 3 của bài viết. Nội dung mẫu nội dung mẫu nội dung mẫu nội dung mẫu nội dung mẫu nội dung mẫu.</p>
      <div class="share"><a href="#">Facebook</a><a href="#">Twitter</a><a href="#">Sao chép liên kết</a></div>
    </article>
    <section class="card related">
      <h3>Tin liên quan</h3>
      <div class="grid3">
        <a class="mini" href="#"><div class="img"></div><h4>Tin liên quan số 1</h4></a>
        <a class="mini" href="#"><div class="img"></div><h4>Tin liên quan số 2</h4></a>
        <a class="mini" href="#"><div class="img"></div><h4>Tin liên quan số 3</h4></a>
      </div>
    </section>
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
