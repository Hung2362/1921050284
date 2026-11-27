<?php
include_once __DIR__ . '/../connect.php';

if (!isset($_GET['id']) || !is_scalar($_GET['id']) ||
    !ctype_digit((string) $_GET['id']) || (int) $_GET['id'] <= 0) {
    http_response_code(400);
    exit('ID thể loại không hợp lệ.');
}

$id = (int) $_GET['id'];
$stmt = mysqli_prepare($conn, "SELECT id, ten_the_loai FROM the_loai WHERE id = ?");
if (!$stmt) {
    http_response_code(500);
    exit('Lỗi tạo truy vấn thể loại: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
}
mysqli_stmt_bind_param($stmt, 'i', $id);
if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    exit('Lỗi lấy thông tin thể loại: ' . htmlspecialchars(mysqli_stmt_error($stmt), ENT_QUOTES, 'UTF-8'));
}
$result = mysqli_stmt_get_result($stmt);
$theLoai = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$theLoai) {
    http_response_code(404);
    exit('Không tìm thấy thể loại.');
}

$error = '';
$tenTheLoai = $theLoai['ten_the_loai'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenTheLoai = isset($_POST['ten_the_loai']) && is_string($_POST['ten_the_loai'])
        ? trim($_POST['ten_the_loai'])
        : '';

    if ($tenTheLoai === '') {
        $error = 'Vui lòng nhập tên thể loại.';
    } else {
        $updateStmt = mysqli_prepare($conn, "UPDATE the_loai SET ten_the_loai = ? WHERE id = ?");
        if (!$updateStmt) {
            http_response_code(500);
            exit('Lỗi tạo truy vấn cập nhật: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
        }

        mysqli_stmt_bind_param($updateStmt, 'si', $tenTheLoai, $id);
        if (mysqli_stmt_execute($updateStmt)) {
            mysqli_stmt_close($updateStmt);
            header('Location: index.php?page=theloai');
            exit();
        }
        $error = 'Lỗi cập nhật thể loại: ' . mysqli_stmt_error($updateStmt);
        mysqli_stmt_close($updateStmt);
    }
}

function theloai_form_h($value)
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
        <h1>Cập nhật thể loại</h1>
        <?php if ($error !== '') { ?>
        <p style="color: red;"><?php echo theloai_form_h($error); ?></p>
        <?php } ?>
        <form action="index.php?page=capnhattheloai&amp;id=<?php echo (int) $theLoai['id']; ?>" method="POST">
            <div class="i-text">
                <input type="text" name="ten_the_loai" value="<?php echo theloai_form_h($tenTheLoai); ?>"
                    placeholder="Tên thể loại" required>
            </div>
            <button type="submit">Cập nhật</button>
        </form>
    </div>
