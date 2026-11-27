<?php
include_once __DIR__ . '/../connect.php';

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
    } else {
        $daoDienId = (int) $daoDienId;
        $namPhatHanh = (int) $namPhatHanh;
        $theLoaiId = (int) $theLoaiId;
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO phim (ten_phim, dao_dien_id, nam_phat_hanh, the_loai_id)
             VALUES (?, ?, ?, ?)"
        );

        if (!$stmt) {
            http_response_code(500);
            exit('Lỗi tạo truy vấn thêm phim: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
        }

        mysqli_stmt_bind_param($stmt, 'siii', $tenPhim, $daoDienId, $namPhatHanh, $theLoaiId);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: index.php?page=phim');
            exit();
        }
        $error = 'Lỗi thêm phim: ' . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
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
?>
<style>
    .khoi {
        border: 1px solid black;
        border-radius: 10px;
        width: 250px;
        margin: 20vh auto;
        background-color: antiquewhite;
    }

    .i-text input,
    .i-text select {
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
<h1>Thêm phim</h1>
    <form class="khoi" action="index.php?page=themphim" method="POST">
        <?php if ($error !== '') { ?>
        <p style="color: red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php } ?>
        <div class="i-text">
            <input type="text" name="ten_phim" placeholder="Tên phim" required
                value="<?php echo htmlspecialchars($formData['ten_phim'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="i-text">
            <select name="dao_dien_id" required>
                <option value="">-- Chọn đạo diễn --</option>
                <?php while ($daoDien = mysqli_fetch_assoc($daoDienResult)) { ?>
                <option value="<?php echo (int) $daoDien['id']; ?>"
                    <?php echo $formData['dao_dien_id'] === (string) $daoDien['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($daoDien['ten_dao_dien'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
                <?php } ?>
            </select>
        </div>
        <div class="i-text">
            <input type="number" name="nam_phat_hanh" placeholder="Năm phát hành" required
                value="<?php echo htmlspecialchars($formData['nam_phat_hanh'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="i-text">
            <select name="the_loai_id" required>
                <option value="">-- Chọn thể loại --</option>
                <?php while ($theLoai = mysqli_fetch_assoc($theLoaiResult)) { ?>
                <option value="<?php echo (int) $theLoai['id']; ?>"
                    <?php echo $formData['the_loai_id'] === (string) $theLoai['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($theLoai['ten_the_loai'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
                <?php } ?>
            </select>
        </div>
        <button type="submit">Thêm</button>
    </form>