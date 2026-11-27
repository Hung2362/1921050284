<?php
include_once __DIR__ . '/../connect.php';

if (!isset($_GET['id']) || !is_scalar($_GET['id']) ||
    !ctype_digit((string) $_GET['id']) || (int) $_GET['id'] <= 0) {
    http_response_code(400);
    echo 'ID thể loại không hợp lệ.';
    return;
}

$id = (int) $_GET['id'];
$stmt = mysqli_prepare($conn, "DELETE FROM the_loai WHERE id = ?");
if (!$stmt) {
    http_response_code(500);
    echo 'Lỗi tạo truy vấn xóa thể loại: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8');
    return;
}

mysqli_stmt_bind_param($stmt, 'i', $id);
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    $indexPath = basename($_SERVER['SCRIPT_NAME']) === 'index.php' ? 'index.php' : '../index.php';
    header("Location: $indexPath?page=theloai");
    exit();
}

$error = mysqli_stmt_error($stmt);
mysqli_stmt_close($stmt);
http_response_code(500);
echo 'Lỗi xóa thể loại: ' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8');
