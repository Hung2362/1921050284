<?php
include_once __DIR__ . '/../connect.php';

if (!isset($_GET['id']) || !is_scalar($_GET['id']) ||
    !ctype_digit((string) $_GET['id']) || (int) $_GET['id'] <= 0) {
    http_response_code(400);
    exit('ID đạo diễn không hợp lệ.');
}

$id = (int) $_GET['id'];
$stmt = mysqli_prepare($conn, "SELECT id, ten_dao_dien FROM dao_dien WHERE id = ?");
if (!$stmt) {
    http_response_code(500);
    exit('Lỗi tạo truy vấn đạo diễn: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
}
mysqli_stmt_bind_param($stmt, 'i', $id);
if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    exit('Lỗi lấy thông tin đạo diễn: ' . htmlspecialchars(mysqli_stmt_error($stmt), ENT_QUOTES, 'UTF-8'));
}
$result = mysqli_stmt_get_result($stmt);
$daoDien = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$daoDien) {
    http_response_code(404);
    exit('Không tìm thấy đạo diễn.');
}

$error = '';
$tenDaoDien = $daoDien['ten_dao_dien'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenDaoDien = isset($_POST['ten_dao_dien']) && is_string($_POST['ten_dao_dien'])
        ? trim($_POST['ten_dao_dien'])
        : '';

    if ($tenDaoDien === '') {
        $error = 'Vui lòng nhập tên đạo diễn.';
    } else {
        $checkStmt = mysqli_prepare(
            $conn,
            "SELECT id FROM dao_dien WHERE ten_dao_dien = ? AND id <> ? LIMIT 1"
        );
        if (!$checkStmt) {
            http_response_code(500);
            exit('Lỗi tạo truy vấn kiểm tra đạo diễn: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
        }

        mysqli_stmt_bind_param($checkStmt, 'si', $tenDaoDien, $id);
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
                $updateStmt = mysqli_prepare($conn, "UPDATE dao_dien SET ten_dao_dien = ? WHERE id = ?");
                if (!$updateStmt) {
                    http_response_code(500);
                    exit('Lỗi tạo truy vấn cập nhật: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
                }

                mysqli_stmt_bind_param($updateStmt, 'si', $tenDaoDien, $id);
                if (mysqli_stmt_execute($updateStmt)) {
                    mysqli_stmt_close($updateStmt);
                    header('Location: index.php?page=daodien');
                    exit();
                }
                $error = 'Lỗi cập nhật đạo diễn: ' . mysqli_stmt_error($updateStmt);
                mysqli_stmt_close($updateStmt);
            }
        }
    }
}

function daodien_form_h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<style>
    .khoi {
        border: 1px solid black;
        border-radius: 10px;
        width: 280px;
        margin: 5vh auto;
        background-color: antiquewhite;
        padding: 15px;
    }

    .i-text input {
        padding: 5px;
        margin: 8px 0;
        width: 100%;
        box-sizing: border-box;
    }

    button {
        padding: 7px;
        width: 100%;
        margin-top: 10px;
    }
</style>
    <div class="khoi">
        <h1>Cập nhật đạo diễn</h1>
        <?php if ($error !== '') { ?>
        <p style="color: red;"><?php echo daodien_form_h($error); ?></p>
        <?php } ?>
        <form action="index.php?page=capnhatdaodien&amp;id=<?php echo (int) $daoDien['id']; ?>" method="POST">
            <div class="i-text">
                <input type="text" name="ten_dao_dien" value="<?php echo daodien_form_h($tenDaoDien); ?>"
                    placeholder="Tên đạo diễn" required>
            </div>
            <button type="submit">Cập nhật</button>
        </form>
    </div>
