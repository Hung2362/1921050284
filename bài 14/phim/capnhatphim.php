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
    "SELECT id, ten_phim, dao_dien_id, nam_phat_hanh, the_loai_id, poster FROM phim WHERE id = ?"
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
    $poster = (string) $phim['poster'];
    $uploadOk = 1;
    $newPosterFile = null;
    $upload = isset($_FILES['fileToUpload']) && is_array($_FILES['fileToUpload'])
        ? $_FILES['fileToUpload']
        : null;

    if ($tenPhim === '' || !ctype_digit($daoDienId) || (int) $daoDienId <= 0 ||
        !ctype_digit($namPhatHanh) || (int) $namPhatHanh <= 0 ||
        !ctype_digit($theLoaiId) || (int) $theLoaiId <= 0) {
        $error = 'Vui lòng nhập tên phim, đạo diễn, năm phát hành hợp lệ và chọn thể loại.';
    }

    if ($upload !== null && (!isset($upload['error']) ||
        $upload['error'] !== UPLOAD_ERR_NO_FILE)) {
        if (isset($upload['error']) &&
            ($upload['error'] === UPLOAD_ERR_INI_SIZE || $upload['error'] === UPLOAD_ERR_FORM_SIZE)) {
            $error = 'Kích thước file ảnh không được vượt quá 5 MB.';
            $uploadOk = 0;
        } elseif (!isset($upload['error']) || $upload['error'] !== UPLOAD_ERR_OK) {
            $error = 'Không thể tải file ảnh lên. Vui lòng thử lại.';
            $uploadOk = 0;
        } elseif (!isset($upload['size']) || $upload['size'] > 5 * 1024 * 1024) {
            $error = 'Kích thước file ảnh không được vượt quá 5 MB.';
            $uploadOk = 0;
        } else {
            $fileName = isset($upload['name']) ? basename((string) $upload['name']) : '';
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            if (!in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'], true)) {
                $error = 'Chỉ chấp nhận file ảnh có định dạng jpg, jpeg, png hoặc gif.';
                $uploadOk = 0;
            } elseif (!isset($upload['tmp_name']) || !is_string($upload['tmp_name']) ||
                @getimagesize($upload['tmp_name']) === false) {
                $error = 'File đã chọn không phải là ảnh hợp lệ.';
                $uploadOk = 0;
            }

            $uploadDir = __DIR__ . '/upload/';
            if ($uploadOk === 1 && !is_dir($uploadDir) &&
                !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                $error = 'Không thể tạo thư mục lưu ảnh phim/upload/.';
                $uploadOk = 0;
            }

            if ($uploadOk === 1 && file_exists($uploadDir . $fileName)) {
                $baseName = pathinfo($fileName, PATHINFO_FILENAME);
                $timestamp = time();
                $suffix = 0;
                do {
                    $suffixText = $suffix === 0 ? '' : '_' . $suffix;
                    $candidateName = $baseName . '_' . $timestamp . $suffixText . '.' . $fileExtension;
                    $suffix++;
                } while (file_exists($uploadDir . $candidateName));
                $fileName = $candidateName;
            }
        }
    } else {
        $uploadDir = __DIR__ . '/upload/';
    }

    if ($uploadOk === 1 && $error === '' &&
        $upload !== null && isset($upload['error']) && $upload['error'] === UPLOAD_ERR_OK) {
        if (!move_uploaded_file($upload['tmp_name'], $uploadDir . $fileName)) {
            $error = 'Không thể lưu file ảnh vào thư mục phim/upload/.';
            $uploadOk = 0;
        } else {
            $newPosterFile = $uploadDir . $fileName;
            $poster = 'phim/upload/' . $fileName;
        }
    }

    if ($uploadOk === 1 && $error === '') {
        $daoDienId = (int) $daoDienId;
        $namPhatHanh = (int) $namPhatHanh;
        $theLoaiId = (int) $theLoaiId;
        $updateStmt = mysqli_prepare(
            $conn,
            "UPDATE phim
             SET ten_phim = ?, dao_dien_id = ?, nam_phat_hanh = ?, the_loai_id = ?, poster = ?
             WHERE id = ?"
        );

        if (!$updateStmt) {
            $error = 'Lỗi tạo truy vấn cập nhật: ' . mysqli_error($conn);
            if ($newPosterFile !== null) {
                unlink($newPosterFile);
            }
        } else {
            mysqli_stmt_bind_param(
                $updateStmt,
                'siiisi',
                $tenPhim,
                $daoDienId,
                $namPhatHanh,
                $theLoaiId,
                $poster,
                $id
            );
            if (mysqli_stmt_execute($updateStmt)) {
                mysqli_stmt_close($updateStmt);

                $oldPoster = (string) $phim['poster'];
                if ($poster !== $oldPoster && strpos($oldPoster, 'phim/upload/') === 0) {
                    $oldFileName = substr($oldPoster, strlen('phim/upload/'));
                    if ($oldFileName !== '' && basename($oldFileName) === $oldFileName) {
                        $oldPosterFile = __DIR__ . '/upload/' . $oldFileName;
                        if (is_file($oldPosterFile) && !unlink($oldPosterFile)) {
                            $error = 'Poster đã được cập nhật nhưng không thể xóa file ảnh cũ.';
                        }
                    }
                }

                if ($error === '') {
                    header('Location: index.php?page=phim');
                    exit();
                }
                $phim['poster'] = $poster;
            } else {
                $error = 'Lỗi cập nhật phim: ' . mysqli_stmt_error($updateStmt);
                mysqli_stmt_close($updateStmt);
                if ($newPosterFile !== null) {
                    unlink($newPosterFile);
                }
            }
        }
    }

    $phim = array_merge($phim, [
        'ten_phim' => $tenPhim,
        'dao_dien_id' => $daoDienId,
        'nam_phat_hanh' => $namPhatHanh,
        'the_loai_id' => $theLoaiId
    ]);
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
        <form action="index.php?page=capnhatphim&amp;id=<?php echo (int) $phim['id']; ?>" method="POST"
            enctype="multipart/form-data">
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
            <div class="i-text">
                <input type="file" name="fileToUpload" accept=".jpg,.jpeg,.png,.gif">
            </div>
            <button type="submit">Cập nhật</button>
        </form>
    </div>
