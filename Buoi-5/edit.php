<?php
session_start();
require_once __DIR__ . '/CategoryRepository.php';

$id = (int) ($_GET['id'] ?? 0);
$category = findCategoryById($id);
if (!$category) {
    http_response_code(404);
    exit('Không tìm thấy chuyên mục.');
}

$name = $category['name'];
$slug = $category['slug'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '');

    if ($name === '' || $slug === '') {
        $error = 'Vui lòng nhập đủ tên và slug.';
    } elseif (mb_strlen($name) > 120 || strlen($slug) > 100) {
        $error = 'Tên hoặc slug quá dài.';
    } elseif (!preg_match('/^[a-z0-9-]+$/', $slug)) {
        $error = 'Slug chỉ gồm chữ thường không dấu, số và dấu gạch ngang.';
    } else {
        try {
            updateCategory($id, $name, $slug);
            $_SESSION['flash'] = 'Đã sửa chuyên mục.';
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $error = 'Slug đã tồn tại.';
        }
    }
}
?>
<!DOCTYPE html>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<h1>Sửa chuyên mục</h1>
<p style="color:red"><?= htmlspecialchars($error) ?></p>
<form method="post">
    <p>Tên: <input name="name" value="<?= htmlspecialchars($name) ?>"></p>
    <p>Slug: <input name="slug" value="<?= htmlspecialchars($slug) ?>"></p>
    <button>Lưu</button>
</form>
<a href="index.php">Quay lại</a>