<?php
// ===== BÀI B3: Form tìm kiếm an toàn (validation phía server) =====
// Chưa lưu CSDL, chỉ kiểm tra và hiển thị lại dữ liệu.

// Hàm mã hóa dữ liệu khi in ra HTML (chống XSS)
function e($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Danh sách danh mục hợp lệ (whitelist)
$danhMucHopLe = ['Thời sự', 'Thế giới', 'Kinh doanh', 'Công nghệ', 'Giáo dục', 'Giải trí'];

$q = '';
$danhmuc = '';
$errors = [];
$daGui = isset($_GET['q']) || isset($_GET['danhmuc']);

if ($daGui) {
    // 1. Chuẩn hóa dữ liệu đầu vào: lấy chuỗi, bỏ khoảng trắng đầu/cuối,
    //    gộp nhiều khoảng trắng liên tiếp thành 1
    $q = isset($_GET['q']) ? (string)$_GET['q'] : '';
    $q = trim(preg_replace('/\s+/u', ' ', $q));
    $danhmuc = isset($_GET['danhmuc']) ? trim((string)$_GET['danhmuc']) : '';

    // 2. Kiểm tra từ khóa
    if ($q === '') {
        $errors['q'] = 'Vui lòng nhập từ khóa tìm kiếm.';
    } elseif (mb_strlen($q, 'UTF-8') < 2) {
        $errors['q'] = 'Từ khóa phải có ít nhất 2 ký tự.';
    } elseif (mb_strlen($q, 'UTF-8') > 100) {
        $errors['q'] = 'Từ khóa không được dài quá 100 ký tự.';
    } elseif (!preg_match('/^[\p{L}\p{N}\s\-_.,]+$/u', $q)) {
        // Chỉ cho phép chữ cái (có dấu), số, khoảng trắng và - _ . ,
        $errors['q'] = 'Từ khóa chỉ được chứa chữ, số, khoảng trắng và các ký tự - _ . ,';
    }

    // 3. Kiểm tra danh mục: có thể để trống, nhưng nếu có thì phải nằm trong whitelist
    if ($danhmuc !== '' && !in_array($danhmuc, $danhMucHopLe, true)) {
        $errors['danhmuc'] = 'Danh mục không hợp lệ.';
    }
}

$hopLe = $daGui && empty($errors);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tìm kiếm - News24H</title>
<link rel="stylesheet" href="css/bai-viet.css">
<style>
    /* Style cho thông báo lỗi và ô bị lỗi */
    .field{flex:1;min-width:180px}
    .field input,.field select{width:100%}
    .has-error{border-color:#d9232d !important;background:#fff5f5}
    .error-msg{color:#d9232d;font-size:13px;margin-top:4px}
    .filter{align-items:flex-start}
    .ok-msg{color:#2e7d32;font-size:14px;margin-bottom:12px}
</style>
</head>
<body>
<header>
  <div class="container top">
    <a class="logo" href="index.php">NEWS<span>24H</span></a>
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

    <?php if ($hopLe): ?>
      <h1>Kết quả tìm kiếm cho: "<?= e($q) ?>"</h1>
      <div class="count">Tìm thấy 4 bài viết<?= $danhmuc !== '' ? ' trong danh mục ' . e($danhmuc) : '' ?></div>
    <?php else: ?>
      <h1>Tìm kiếm bài viết</h1>
    <?php endif; ?>

    <form class="filter" action="tim-kiem.php" method="get" novalidate>
      <div class="field">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Nhập từ khóa..."
               class="<?= isset($errors['q']) ? 'has-error' : '' ?>">
        <?php if (isset($errors['q'])): ?>
          <div class="error-msg"><?= e($errors['q']) ?></div>
        <?php endif; ?>
      </div>

      <div class="field">
        <select name="danhmuc" class="<?= isset($errors['danhmuc']) ? 'has-error' : '' ?>">
          <option value="">Tất cả danh mục</option>
          <?php foreach ($danhMucHopLe as $dm): ?>
            <option value="<?= e($dm) ?>" <?= $danhmuc === $dm ? 'selected' : '' ?>><?= e($dm) ?></option>
          <?php endforeach; ?>
        </select>
        <?php if (isset($errors['danhmuc'])): ?>
          <div class="error-msg"><?= e($errors['danhmuc']) ?></div>
        <?php endif; ?>
      </div>

      <button type="submit">Tìm kiếm</button>
    </form>

    <?php if ($hopLe): ?>
      <div class="result"><div class="img"></div><div><span class="tag">Công nghệ</span><h3><a href="chi-tiet-bai-viet.php">Tiêu đề bài viết kết quả số 1</a></h3><p>Mô tả ngắn của bài viết, hiển thị vài dòng đầu nội dung...</p></div></div>
      <div class="result"><div class="img"></div><div><span class="tag">Giáo dục</span><h3><a href="chi-tiet-bai-viet.php">Tiêu đề bài viết kết quả số 2</a></h3><p>Mô tả ngắn của bài viết, hiển thị vài dòng đầu nội dung...</p></div></div>
      <div class="result"><div class="img"></div><div><span class="tag">Giải trí</span><h3><a href="chi-tiet-bai-viet.php">Tiêu đề bài viết kết quả số 3</a></h3><p>Mô tả ngắn của bài viết, hiển thị vài dòng đầu nội dung...</p></div></div>
      <div class="result"><div class="img"></div><div><span class="tag">Kinh doanh</span><h3><a href="chi-tiet-bai-viet.php">Tiêu đề bài viết kết quả số 4</a></h3><p>Mô tả ngắn của bài viết, hiển thị vài dòng đầu nội dung...</p></div></div>
      <div class="pagination"><a class="current" href="#">1</a><a href="#">2</a><a href="#">3</a><a href="#">Sau »</a></div>
    <?php endif; ?>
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
