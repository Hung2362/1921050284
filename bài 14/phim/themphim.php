<?php
include_once __DIR__ . '/../connect.php';

$error = '';
$errors = [];
$formData = [];
foreach (['ten_phim', 'dao_dien_id', 'nam_phat_hanh', 'the_loai_id'] as $field) {
    $formData[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? trim($_POST[$field]) : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploadOk = 1;
    $upload = isset($_FILES['fileToUpload']) && is_array($_FILES['fileToUpload'])
        ? $_FILES['fileToUpload']
        : null;
    $uploadDir = __DIR__ . '/upload/';
    $fileName = '';

    if ($upload === null || !isset($upload['error']) || $upload['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Vui lòng chọn một file ảnh để tải lên.';
        $uploadOk = 0;
    } elseif ($upload['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Không thể tải file ảnh lên. Vui lòng thử lại.';
        $uploadOk = 0;
    } else {
        if (!isset($upload['size']) || $upload['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Kích thước file ảnh không được vượt quá 5 MB.';
            $uploadOk = 0;
        }

        $fileName = isset($upload['name']) ? basename((string) $upload['name']) : '';
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if (!in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'], true)) {
            $errors[] = 'Chỉ chấp nhận file ảnh có định dạng jpg, jpeg, png hoặc gif.';
            $uploadOk = 0;
        }

        if ($uploadOk === 1 && (!isset($upload['tmp_name']) || !is_string($upload['tmp_name']) ||
            @getimagesize($upload['tmp_name']) === false)) {
            $errors[] = 'File đã chọn không phải là ảnh hợp lệ.';
            $uploadOk = 0;
        }

        if ($uploadOk === 1 && !is_dir($uploadDir) &&
            !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            $errors[] = 'Không thể tạo thư mục lưu ảnh upload/.';
            $uploadOk = 0;
        }

        if ($uploadOk === 1 && file_exists($uploadDir . $fileName)) {
            $errors[] = 'File ảnh đã tồn tại. Vui lòng đổi tên file trước khi tải lên.';
            $uploadOk = 0;
        }
    }

    $tenPhim = $formData['ten_phim'];
    $daoDienId = $formData['dao_dien_id'];
    $namPhatHanh = $formData['nam_phat_hanh'];
    $theLoaiId = $formData['the_loai_id'];

    if ($tenPhim === '' || !ctype_digit($daoDienId) || (int) $daoDienId <= 0 ||
        !ctype_digit($namPhatHanh) || (int) $namPhatHanh <= 0 ||
        !ctype_digit($theLoaiId) || (int) $theLoaiId <= 0) {
        $errors[] = 'Vui lòng nhập tên phim, đạo diễn, năm phát hành hợp lệ và chọn thể loại.';
    }

    if ($uploadOk === 1 && count($errors) === 0) {
        if (!move_uploaded_file($upload['tmp_name'], $uploadDir . $fileName)) {
            $errors[] = 'Không thể lưu file ảnh vào thư mục upload/.';
            $uploadOk = 0;
        }
    }

    if ($uploadOk === 1 && count($errors) === 0) {
        $daoDienId = (int) $daoDienId;
        $namPhatHanh = (int) $namPhatHanh;
        $theLoaiId = (int) $theLoaiId;

        if (!mysqli_begin_transaction($conn)) {
            $errors[] = 'Không thể bắt đầu lưu dữ liệu phim: ' . mysqli_error($conn);
            unlink($uploadDir . $fileName);
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO phim (ten_phim, dao_dien_id, nam_phat_hanh, the_loai_id, poster)
                 VALUES (?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                mysqli_rollback($conn);
                unlink($uploadDir . $fileName);
                $errors[] = 'Lỗi tạo truy vấn thêm phim: ' . mysqli_error($conn);
            } else {
                $poster = 'phim/upload/' . $fileName;
                mysqli_stmt_bind_param(
                    $stmt,
                    'siiis',
                    $tenPhim,
                    $daoDienId,
                    $namPhatHanh,
                    $theLoaiId,
                    $poster
                );
                if (!mysqli_stmt_execute($stmt)) {
                    $errors[] = 'Lỗi thêm phim: ' . mysqli_stmt_error($stmt);
                    mysqli_stmt_close($stmt);
                    mysqli_rollback($conn);
                    unlink($uploadDir . $fileName);
                } else {
                    $phimId = mysqli_insert_id($conn);
                    mysqli_stmt_close($stmt);

                    $theLoaiStmt = mysqli_prepare(
                        $conn,
                        "INSERT INTO phim_the_loai (phim_id, the_loai_id) VALUES (?, ?)"
                    );
                    if (!$theLoaiStmt) {
                        $errors[] = 'Lỗi tạo truy vấn thêm thể loại phim: ' . mysqli_error($conn);
                        mysqli_rollback($conn);
                        unlink($uploadDir . $fileName);
                    } else {
                        mysqli_stmt_bind_param($theLoaiStmt, 'ii', $phimId, $theLoaiId);
                        if (!mysqli_stmt_execute($theLoaiStmt)) {
                            $errors[] = 'Lỗi thêm thể loại phim: ' . mysqli_stmt_error($theLoaiStmt);
                            mysqli_stmt_close($theLoaiStmt);
                            mysqli_rollback($conn);
                            unlink($uploadDir . $fileName);
                        } else {
                            mysqli_stmt_close($theLoaiStmt);
                            if (mysqli_commit($conn)) {
                                header('Location: index.php?page=phim');
                                exit();
                            }
                            mysqli_rollback($conn);
                            unlink($uploadDir . $fileName);
                            $errors[] = 'Không thể hoàn tất lưu dữ liệu phim: ' . mysqli_error($conn);
                        }
                    }
                }
            }
        }
    }

    $error = implode(' ', $errors);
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
    <form class="khoi" action="index.php?page=themphim" method="POST" enctype="multipart/form-data">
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
        <div class="i-text">
            <input type="file" name="fileToUpload" accept=".jpg,.jpeg,.png,.gif" required>
        </div>
        <button type="submit">Thêm</button>
    </form>