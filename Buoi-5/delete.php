<?php
session_start();
require_once __DIR__ . '/CategoryRepository.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        deleteCategory((int) ($_POST['id'] ?? 0));
        $_SESSION['flash'] = 'Đã xóa chuyên mục.';
    } catch (PDOException $e) {
        if ($e->getCode() !== '23000') {
            throw $e;
        }
        $_SESSION['flash'] = 'Không xóa được vì chuyên mục đang có bài viết.';
    }
}
header('Location: index.php');
exit;