<?php
// ===== 1. Mảng 5 sinh viên =====
$students = [
    ['name' => 'Nguyễn Văn An',  'class' => 'CNTT1', 'a11' => 8.0, 'a12' => 7.5, 'a2' => 9.0],
    ['name' => 'Trần Thị Bình',  'class' => 'CNTT1', 'a11' => 7.0, 'a12' => 6.5, 'a2' => 7.0],
    ['name' => 'Lê Minh Chi',    'class' => 'CNTT2', 'a11' => 5.0, 'a12' => 6.0, 'a2' => 5.5],
    ['name' => 'Phạm Quốc Dũng', 'class' => 'CNTT2', 'a11' => 4.0, 'a12' => 3.5, 'a2' => 4.5],
    ['name' => 'Hoàng Thu Em',   'class' => 'CNTT3', 'a11' => 9.0, 'a12' => 8.0, 'a2' => 8.5],
];

// ===== 2. Hàm tính điểm tổng kết (A11 30%, A12 30%, A2 40%) =====
function calculateFinal($a11, $a12, $a2) {
    return $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
}

// ===== 3. Hàm phân loại =====
function classify($final) {
    if ($final >= 8)   return 'Giỏi';
    if ($final >= 6.5) return 'Khá';
    if ($final >= 5)   return 'Trung bình';
    return 'Yếu';
}

// ===== Yêu cầu 2: xử lý form =====
$errors = [];
$result = null;
$name = $class = $a11 = $a12 = $a2 = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $a11   = trim($_POST['a11'] ?? '');
    $a12   = trim($_POST['a12'] ?? '');
    $a2    = trim($_POST['a2'] ?? '');

    // Validate
    if ($name === '')  $errors[] = 'Tên không được để trống.';
    if ($class === '') $errors[] = 'Lớp không được để trống.';

    foreach (['a11' => 'Điểm A11', 'a12' => 'Điểm A12', 'a2' => 'Điểm A2'] as $key => $label) {
        $value = $$key;
        if ($value === '') {
            $errors[] = "$label không được để trống.";
        } elseif (!is_numeric($value)) {
            $errors[] = "$label phải là số.";
        } elseif ($value < 0 || $value > 10) {
            $errors[] = "$label phải nằm trong khoảng từ 0 đến 10.";
        }
    }

    // Không có lỗi thì tính kết quả
    if (empty($errors)) {
        $final = calculateFinal((float)$a11, (float)$a12, (float)$a2);
        $result = [
            'name'  => $name,
            'final' => $final,
            'rank'  => classify($final),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điểm sinh viên</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; }
        h2 { color: #00b050; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background: #00b050; color: #fff; }
        form div { margin-bottom: 10px; }
        label { display: inline-block; width: 120px; }
        .error { color: red; }
        .result { background: #e8f8ee; border: 1px solid #00b050; padding: 10px; margin-top: 15px; }
    </style>
</head>
<body>

<h2>Yêu cầu 1: Danh sách 5 sinh viên</h2>
<table>
    <thead>
        <tr>
            <th>STT</th>
            <th>Tên</th>
            <th>Lớp</th>
            <th>A11 (30%)</th>
            <th>A12 (30%)</th>
            <th>A2 (40%)</th>
            <th>Điểm tổng kết</th>
            <th>Phân loại</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($students as $i => $s): ?>
            <?php $final = calculateFinal($s['a11'], $s['a12'], $s['a2']); ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td><?= htmlspecialchars($s['class']) ?></td>
                <td><?= $s['a11'] ?></td>
                <td><?= $s['a12'] ?></td>
                <td><?= $s['a2'] ?></td>
                <td><?= number_format($final, 2) ?></td>
                <td><?= classify($final) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>

<?php if (!empty($errors)): ?>
    <div class="error">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="">
    <div>
        <label for="name">Tên:</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>">
    </div>
    <div>
        <label for="class">Lớp:</label>
        <input type="text" id="class" name="class" value="<?= htmlspecialchars($class) ?>">
    </div>
    <div>
        <label for="a11">Điểm A11:</label>
        <input type="text" id="a11" name="a11" value="<?= htmlspecialchars($a11) ?>">
    </div>
    <div>
        <label for="a12">Điểm A12:</label>
        <input type="text" id="a12" name="a12" value="<?= htmlspecialchars($a12) ?>">
    </div>
    <div>
        <label for="a2">Điểm A2:</label>
        <input type="text" id="a2" name="a2" value="<?= htmlspecialchars($a2) ?>">
    </div>
    <button type="submit">Tính kết quả</button>
</form>

<?php if ($result): ?>
    <div class="result">
        <p><b>Tên:</b> <?= htmlspecialchars($result['name']) ?></p>
        <p><b>Điểm tổng kết:</b> <?= number_format($result['final'], 2) ?></p>
        <p><b>Phân loại:</b> <?= $result['rank'] ?></p>
    </div>
<?php endif; ?>

</body>
</html>