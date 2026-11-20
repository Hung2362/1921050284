<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "netflix";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

if (!$conn->set_charset("utf8mb4")) {
    die("Không thể thiết lập bộ mã kết nối: " . $conn->error);
}
?>