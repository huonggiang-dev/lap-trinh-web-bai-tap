<?php
session_start();
require_once __DIR__ . '/CategoryRepository.php';
$q = trim($_GET['q'] ?? '');
$categories = searchCategories($q);
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<h1>Chuyên mục</h1>
<p style="color:green"><?= htmlspecialchars($flash) ?></p>
<a href="create.php">+ Thêm chuyên mục</a>
<form method="get">
    <input name="q" placeholder="Nhập tên cần tìm" value="<?= htmlspecialchars($q) ?>">
    <button>Tìm</button>
</form>
<ul>
<?php foreach ($categories as $c): ?>
    <li>
        <?= htmlspecialchars($c['name']) ?>
        <a href="edit.php?id=<?= (int) $c['id'] ?>">Sửa</a>
        <form method="post" action="delete.php" onsubmit="return confirm('Bạn chắc chắn muốn xóa?')">
            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
            <button class="del">Xóa</button>
        </form>
    </li>
<?php endforeach; ?>
</ul>