<?php
include_once __DIR__ . '/../connect.php';

$error = '';
$tenTheLoai = isset($_POST['ten_the_loai']) && is_string($_POST['ten_the_loai'])
    ? trim($_POST['ten_the_loai'])
    : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tenTheLoai === '') {
        $error = 'Vui lòng nhập tên thể loại.';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO the_loai (ten_the_loai) VALUES (?)");
        if (!$stmt) {
            http_response_code(500);
            exit('Lỗi tạo truy vấn thêm thể loại: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
        }

        mysqli_stmt_bind_param($stmt, 's', $tenTheLoai);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: index.php?page=theloai');
            exit();
        }
        $error = 'Lỗi thêm thể loại: ' . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    }
}
?>
<style>
    .khoi {
        border: 1px solid black;
        border-radius: 10px;
        width: 250px;
        margin: 20vh auto;
        background-color: antiquewhite;
    }

    .i-text input {
        padding: 5px 0;
        margin: 10px 0;
        width: 100%;
    }

    button {
        padding: 5px 0;
        width: 100%;
    }

    form {
        padding: 10px;
    }

    h1 {
        margin: 5px 0;
    }
</style>
<h1>Thêm thể loại</h1>
    <form class="khoi" action="index.php?page=themtheloai" method="POST">
        <?php if ($error !== '') { ?>
        <p style="color: red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php } ?>
        <div class="i-text">
            <input type="text" name="ten_the_loai" placeholder="Tên thể loại" required
                value="<?php echo htmlspecialchars($tenTheLoai, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <button type="submit">Thêm</button>
    </form>
