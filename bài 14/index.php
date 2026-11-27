<?php
$page = isset($_GET['page']) && is_string($_GET['page']) ? $_GET['page'] : 'trangchu';
$pages = [
    'trangchu',
    'theloai',
    'themtheloai',
    'capnhattheloai',
    'xoatheloai',
    'daodien',
    'themdaodien',
    'capnhatdaodien',
    'xoadaodien',
    'taikhoan',
    'themtaikhoan',
    'capnhattaikhoan',
    'xoataikhoan',
    'phim',
    'themphim',
    'capnhatphim',
    'xoaphim'
];

if (!in_array($page, $pages, true)) {
    $page = 'trangchu';
}

$activePage = $page;
if (in_array($page, ['themtheloai', 'capnhattheloai', 'xoatheloai'], true)) {
    $activePage = 'theloai';
} elseif (in_array($page, ['themdaodien', 'capnhatdaodien', 'xoadaodien'], true)) {
    $activePage = 'daodien';
} elseif (in_array($page, ['themtaikhoan', 'capnhattaikhoan', 'xoataikhoan'], true)) {
    $activePage = 'taikhoan';
} elseif (in_array($page, ['themphim', 'capnhatphim', 'xoaphim'], true)) {
    $activePage = 'phim';
}

ob_start();
switch ($page) {
    case 'theloai':
        include 'theloai/theloai.php';
        break;
    case 'themtheloai':
        include 'theloai/themtheloai.php';
        break;
    case 'capnhattheloai':
        include 'theloai/capnhattheloai.php';
        break;
    case 'xoatheloai':
        include 'theloai/xoatheloai.php';
        break;
    case 'daodien':
        include 'daodien/daodien.php';
        break;
    case 'themdaodien':
        include 'daodien/themdaodien.php';
        break;
    case 'capnhatdaodien':
        include 'daodien/capnhatdaodien.php';
        break;
    case 'xoadaodien':
        include 'daodien/xoadao_dien.php';
        break;
    case 'taikhoan':
        include 'taikhoan/taikhoan.php';
        break;
    case 'themtaikhoan':
        include 'taikhoan/themtaikhoan.php';
        break;
    case 'capnhattaikhoan':
        include 'taikhoan/capnhattaikhoan.php';
        break;
    case 'xoataikhoan':
        include 'taikhoan/xoataikhoan.php';
        break;
    case 'phim':
        include 'phim/phim.php';
        break;
    case 'themphim':
        include 'phim/themphim.php';
        break;
    case 'capnhatphim':
        include 'phim/capnhatphim.php';
        break;
    case 'xoaphim':
        include 'phim/xoaphim.php';
        break;
    case 'trangchu':
    default:
        include 'trangchu/trangchu.php';
        break;
}
$content = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý phim</title>
    <style>
    body {
        margin: 0;
    }

    nav {
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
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

    nav a:hover,
    nav a.active {
        background-color: #1e3a8a;
    }

    .content {
        padding: 58px 16px 16px;
    }
    </style>
</head>

<body>
    <nav>
        <ul>
            <li><a class="<?php echo $activePage === 'trangchu' ? 'active' : ''; ?>"
                    href="index.php?page=trangchu">Trang chủ</a></li>
            <li><a class="<?php echo $activePage === 'theloai' ? 'active' : ''; ?>"
                    href="index.php?page=theloai">Thể loại</a></li>
            <li><a class="<?php echo $activePage === 'daodien' ? 'active' : ''; ?>"
                    href="index.php?page=daodien">Đạo diễn</a></li>
            <li><a class="<?php echo $activePage === 'taikhoan' ? 'active' : ''; ?>"
                    href="index.php?page=taikhoan">Tài khoản</a></li>
            <li><a class="<?php echo $activePage === 'phim' ? 'active' : ''; ?>"
                    href="index.php?page=phim">Phim</a></li>
        </ul>
    </nav>
    <div class="content">
        <?php echo $content; ?>
    </div>
</body>

</html>
