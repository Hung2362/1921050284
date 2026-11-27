<?php
include_once __DIR__ . '/../connect.php';

$error = '';
$tenDaoDien = isset($_POST['ten_dao_dien']) && is_string($_POST['ten_dao_dien'])
    ? trim($_POST['ten_dao_dien'])
    : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tenDaoDien === '') {
        $error = 'Vui lòng nhập tên đạo diễn.';
    } else {
        $checkStmt = mysqli_prepare($conn, "SELECT id FROM dao_dien WHERE ten_dao_dien = ? LIMIT 1");
        if (!$checkStmt) {
            http_response_code(500);
            exit('Lỗi tạo truy vấn kiểm tra đạo diễn: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
        }

        mysqli_stmt_bind_param($checkStmt, 's', $tenDaoDien);
        if (!mysqli_stmt_execute($checkStmt)) {
            $error = 'Lỗi kiểm tra tên đạo diễn: ' . mysqli_stmt_error($checkStmt);
            mysqli_stmt_close($checkStmt);
        } else {
            $checkResult = mysqli_stmt_get_result($checkStmt);
            $exists = mysqli_fetch_assoc($checkResult);
            mysqli_stmt_close($checkStmt);

            if ($exists) {
                $error = 'Tên đạo diễn đã tồn tại.';
            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO dao_dien (ten_dao_dien) VALUES (?)");
                if (!$stmt) {
                    http_response_code(500);
                    exit('Lỗi tạo truy vấn thêm đạo diễn: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
                }

                mysqli_stmt_bind_param($stmt, 's', $tenDaoDien);
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    header('Location: index.php?page=daodien');
                    exit();
                }
                $error = 'Lỗi thêm đạo diễn: ' . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
            }
        }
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
<h1>Thêm đạo diễn</h1>
    <form class="khoi" action="index.php?page=themdaodien" method="POST">
        <?php if ($error !== '') { ?>
        <p style="color: red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php } ?>
        <div class="i-text">
            <input type="text" name="ten_dao_dien" placeholder="Tên đạo diễn" required
                value="<?php echo htmlspecialchars($tenDaoDien, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <button type="submit">Thêm</button>
    </form>
