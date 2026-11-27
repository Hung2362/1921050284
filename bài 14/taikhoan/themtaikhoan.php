<?php
include_once __DIR__ . '/../connect.php';

$error = '';
$fields = ['tenDangNhap', 'matKhau', 'email', 'hoten', 'ngaysinh', 'sdt'];
$formData = [];
foreach ($fields as $field) {
    $formData[$field] = isset($_POST[$field]) && is_string($_POST[$field])
        ? ($field === 'matKhau' ? $_POST[$field] : trim($_POST[$field]))
        : '';
}
$gioitinh = isset($_POST['gioitinh']) && is_string($_POST['gioitinh']) ? $_POST['gioitinh'] : '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $value) {
        if ($value === '') {
            $error = 'Vui lòng nhập đầy đủ thông tin.';
            break;
        }
    }

    if ($error === '' && !in_array($gioitinh, ['0', '1'], true)) {
        $error = 'Vui lòng chọn giới tính hợp lệ.';
    }

    if ($error === '') {
        $genderValue = (int) $gioitinh;
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO nguoi_dung
             (ten_dang_nhap, mat_khau, email, ho_ten, ngay_sinh, so_dien_thoai, gioi_tinh)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            http_response_code(500);
            exit('Lỗi tạo truy vấn thêm tài khoản: ' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
        }

        mysqli_stmt_bind_param(
            $stmt,
            'ssssssi',
            $formData['tenDangNhap'],
            $formData['matKhau'],
            $formData['email'],
            $formData['hoten'],
            $formData['ngaysinh'],
            $formData['sdt'],
            $genderValue
        );
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: index.php?page=taikhoan');
            exit();
        }
        $error = 'Lỗi thêm tài khoản: ' . mysqli_stmt_error($stmt);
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
<h1>Thêm tài khoản</h1>
<form class="khoi" action="index.php?page=themtaikhoan" method="POST">
    <?php if ($error !== '') { ?>
    <p style="color: red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>
    <div class="i-text">
        <input type="text" name="tenDangNhap" placeholder="Tên đăng nhập" required
            value="<?php echo htmlspecialchars($formData['tenDangNhap'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>
    <div class="i-text">
        <input type="password" name="matKhau" placeholder="Mật khẩu" required>
    </div>
    <div class="i-text">
        <input type="email" name="email" placeholder="Email" required
            value="<?php echo htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>
    <div class="i-text">
        <input type="text" name="hoten" placeholder="Họ và tên" required
            value="<?php echo htmlspecialchars($formData['hoten'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>
    <div class="i-text">
        <input type="date" name="ngaysinh" required
            value="<?php echo htmlspecialchars($formData['ngaysinh'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>
    <div class="i-text">
        <input type="text" name="sdt" placeholder="Số điện thoại" required
            value="<?php echo htmlspecialchars($formData['sdt'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>
    <div>
        <input type="radio" name="gioitinh" value="1" <?php echo $gioitinh === '1' ? 'checked' : ''; ?>> Nam
        <input type="radio" name="gioitinh" value="0" <?php echo $gioitinh === '0' ? 'checked' : ''; ?>> Nữ
    </div>
    <button type="submit">Thêm</button>
</form>
