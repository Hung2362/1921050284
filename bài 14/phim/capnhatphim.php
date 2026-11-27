<?php
include_once __DIR__ . '/../connect.php';

if (!isset($_GET['id']) || !is_scalar($_GET['id']) ||
    !ctype_digit((string) $_GET['id']) || (int) $_GET['id'] <= 0) {
    http_response_code(400);
    exit('ID phim không hợp lệ.');
}

$id = (int) $_GET['id'];
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, ten_phim, dao_dien_id, nam_phat_hanh, the_loai_id FROM phim WHERE id = ?"
);
if (!$stmt) {
    http_response_code(500);
    exit('Lỗi tạo truy vấn phim: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
}
mysqli_stmt_bind_param($stmt, 'i', $id);
if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    exit('Lỗi lấy thông tin phim: ' . htmlspecialchars(mysqli_stmt_error($stmt), ENT_QUOTES, 'UTF-8'));
}
$result = mysqli_stmt_get_result($stmt);
$phim = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$phim) {
    http_response_code(404);
    exit('Không tìm thấy phim.');
}

$error = '';
$formData = [];
foreach (['ten_phim', 'dao_dien_id', 'nam_phat_hanh', 'the_loai_id'] as $field) {
    $formData[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? trim($_POST[$field]) : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenPhim = $formData['ten_phim'];
    $daoDienId = $formData['dao_dien_id'];
    $namPhatHanh = $formData['nam_phat_hanh'];
    $theLoaiId = $formData['the_loai_id'];

    if ($tenPhim === '' || !ctype_digit($daoDienId) || (int) $daoDienId <= 0 ||
        !ctype_digit($namPhatHanh) || (int) $namPhatHanh <= 0 ||
        !ctype_digit($theLoaiId) || (int) $theLoaiId <= 0) {
        $error = 'Vui lòng nhập tên phim, đạo diễn, năm phát hành hợp lệ và chọn thể loại.';
        $phim = array_merge($phim, [
            'ten_phim' => $tenPhim,
            'dao_dien_id' => $daoDienId,
            'nam_phat_hanh' => $namPhatHanh,
            'the_loai_id' => $theLoaiId
        ]);
    } else {
        $daoDienId = (int) $daoDienId;
        $namPhatHanh = (int) $namPhatHanh;
        $theLoaiId = (int) $theLoaiId;
        $updateStmt = mysqli_prepare(
            $conn,
            "UPDATE phim
             SET ten_phim = ?, dao_dien_id = ?, nam_phat_hanh = ?, the_loai_id = ?
             WHERE id = ?"
        );

        if (!$updateStmt) {
            http_response_code(500);
            exit('Lỗi tạo truy vấn cập nhật: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
        }

        mysqli_stmt_bind_param(
            $updateStmt,
            'siiii',
            $tenPhim,
            $daoDienId,
            $namPhatHanh,
            $theLoaiId,
            $id
        );
        if (mysqli_stmt_execute($updateStmt)) {
            mysqli_stmt_close($updateStmt);
            header('Location: index.php?page=phim');
            exit();
        }
        $error = 'Lỗi cập nhật phim: ' . mysqli_stmt_error($updateStmt);
        mysqli_stmt_close($updateStmt);
        $phim = array_merge($phim, [
            'ten_phim' => $tenPhim,
            'dao_dien_id' => $daoDienId,
            'nam_phat_hanh' => $namPhatHanh,
            'the_loai_id' => $theLoaiId
        ]);
    }
}

$theLoaiResult = mysqli_query($conn, "SELECT id, ten_the_loai FROM the_loai ORDER BY ten_the_loai");
if (!$theLoaiResult) {
    http_response_code(500);
    exit('Lỗi lấy danh sách thể loại: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
}

$daoDienResult = mysqli_query($conn, "SELECT id, ten_dao_dien FROM dao_dien ORDER BY ten_dao_dien");
if (!$daoDienResult) {
    http_response_code(500);
    exit('Lỗi lấy danh sách đạo diễn: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
}

function phim_form_h($value)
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

    .i-text input,
    .i-text select {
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
        <h1>Cập nhật phim</h1>
        <?php if ($error !== '') { ?>
        <p style="color: red;"><?php echo phim_form_h($error); ?></p>
        <?php } ?>
        <form action="index.php?page=capnhatphim&amp;id=<?php echo (int) $phim['id']; ?>" method="POST">
            <div class="i-text">
                <input type="text" name="ten_phim" value="<?php echo phim_form_h($phim['ten_phim']); ?>"
                    placeholder="Tên phim" required>
            </div>
            <div class="i-text">
                <select name="dao_dien_id" required>
                    <option value="">-- Chọn đạo diễn --</option>
                    <?php while ($daoDien = mysqli_fetch_assoc($daoDienResult)) { ?>
                    <option value="<?php echo (int) $daoDien['id']; ?>"
                        <?php echo (string) $phim['dao_dien_id'] === (string) $daoDien['id'] ? 'selected' : ''; ?>>
                        <?php echo phim_form_h($daoDien['ten_dao_dien']); ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
            <div class="i-text">
                <input type="number" name="nam_phat_hanh"
                    value="<?php echo phim_form_h($phim['nam_phat_hanh']); ?>" placeholder="Năm phát hành" required>
            </div>
            <div class="i-text">
                <select name="the_loai_id" required>
                    <option value="">-- Chọn thể loại --</option>
                    <?php while ($theLoai = mysqli_fetch_assoc($theLoaiResult)) { ?>
                    <option value="<?php echo (int) $theLoai['id']; ?>"
                        <?php echo (string) $phim['the_loai_id'] === (string) $theLoai['id'] ? 'selected' : ''; ?>>
                        <?php echo phim_form_h($theLoai['ten_the_loai']); ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit">Cập nhật</button>
        </form>
    </div>
