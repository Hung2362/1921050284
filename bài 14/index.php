<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    body {
        margin: 0;
    }

    nav {
        width: 100%;
        background-color: #1e40af;
    }

    nav ul {
        display: flex;
        gap: 8px;
        margin: 0;
        padding: 0 16px;
        list-style: none;
    }

    nav li {
        margin: 0;
    }

    nav a {
        display: block;
        padding: 14px 18px;
        color: #fff;
        text-decoration: none;
        transition: background-color 0.2s ease;
    }

    nav a:hover {
        background-color: #1e3a8a;
    }
    </style>
    <nav>
        <ul>
            <li><a href="trangchu.php">Trang chủ</a></li>
            <li><a href="danhmuc.php">Danh mục</a></li>
            <li><a href="taikhoan.php">Tài khoản</a></li>
            <li><a href="phim.php">Phim</a></li>
        </ul>
    </nav>
</head>
<?php
if (isset($_GET['logout'])) {
    $page = $_GET['page_logout'];
    switch ($page) {
        case 'trangchu':
            include 'trangchu.php';
            break;
        case 'danhmuc':
            include 'danhmuc.php';
            break;
        case 'taikhoan':
            include 'taikhoan.php';
            break;
        case 'phim':
            include 'phim.php';
    }
}
?>

<body>

</body>

</html>