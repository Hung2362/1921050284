<?php
include_once __DIR__ . '/../connect.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id']) || (int) $_GET['id'] <= 0) {
    http_response_code(400);
    echo 'ID tài khoản không hợp lệ.';
    return;
}

$id = (int) $_GET['id'];
$sql = "DELETE FROM nguoi_dung WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    $indexPath = basename($_SERVER['SCRIPT_NAME']) === 'index.php' ? 'index.php' : '../index.php';
    header("Location: $indexPath?page=taikhoan");
    exit();
}

http_response_code(500);
echo "Lỗi xóa tài khoản: " . mysqli_error($conn);
