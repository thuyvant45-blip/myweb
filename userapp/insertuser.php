<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $uname = trim($_POST['uname'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!empty($uname) && !empty($email)) {
        $sql = "INSERT INTO users (name, email, date_created) VALUES (?, ?, ?)";
        $db = new DbHelper();
        try {
            $last_id = $db->insert($sql, [$uname, $email, date('Y-m-d H:i:s')]);
            $message = "<div class='alert alert-success text-center mt-4'>Thêm người dùng thành công! ID: $last_id</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger text-center mt-4'>Lỗi: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning text-center mt-4'>Vui lòng nhập đầy đủ thông tin!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<title>Kết quả thêm người dùng</title>
	<link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-6">
    <?= $message ?? '' ?>
    <div class="text-center mt-3">
        <a href="newuserinput.php" class="btn btn-outline-primary">← Quay lại nhập dữ liệu</a>
    </div>
</div>
</body>
</html>
