<?php
include 'connect.php';

// 1. Khởi tạo giá trị mặc định để tắt cảnh báo màu vàng
$nguoidung = [
    'id' => '',
    'ten_dang_nhap' => '',
    'mat_khau' => '',
    'email' => '',
    'ho_ten' => '',
    'ngay_sinh' => '',
    'so_dien_thoai' => '',
    'gioi_tinh' => 1
];

// 2. Lấy dữ liệu tài khoản cũ từ database theo id trên thanh địa chỉ
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM nguoi_dung WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($result)) {
        $nguoidung = $row;
    }
}

// 3. Xử lý lưu thông tin mới khi người dùng bấm nút Cập nhật
if (isset($_POST['tenDangNhap'])) {
    $id = $_GET['id'];
    $tenDangNhap = $_POST['tenDangNhap'];
    $matKhau = $_POST['matKhau'];
    $email = $_POST['email'];
    $hoten = $_POST['hoten'];
    $ngaysinh = $_POST['ngaysinh'];
    $sdt = $_POST['sdt'];
    $gioitinh = $_POST['gioitinh'];

    $sql_update = "UPDATE nguoi_dung SET 
                    ten_dang_nhap = '$tenDangNhap',
                    mat_khau = '$matKhau',
                    email = '$email',
                    ho_ten = '$hoten',
                    ngay_sinh = '$ngaysinh',
                    so_dien_thoai = '$sdt',
                    gioi_tinh = '$gioitinh'
                   WHERE id = '$id'";

    if (mysqli_query($conn, $sql_update)) {
        header('Location: taikhoan.php');
        exit();
    } else {
        echo "<p style='color:red;'>Lỗi cập nhật: " . mysqli_error($conn) . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật tài khoản</title>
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
</head>

<body>
    <div class="khoi">
        <h1>Cập nhật tài khoản</h1>
        <form action="capnhattaikhoan.php?id=<?php echo $nguoidung['id']; ?>" method="POST">
            <div class="i-text">
                <input type="text" name="tenDangNhap" value="<?php echo $nguoidung['ten_dang_nhap']; ?>"
                    placeholder="Tên đăng nhập" required>
            </div>
            <div class="i-text">
                <input type="password" name="matKhau" value="<?php echo $nguoidung['mat_khau']; ?>"
                    placeholder="Mật khẩu" required>
            </div>
            <div class="i-text">
                <input type="email" name="email" value="<?php echo $nguoidung['email']; ?>" placeholder="Email"
                    required>
            </div>
            <div class="i-text">
                <input type="text" name="hoten" value="<?php echo $nguoidung['ho_ten']; ?>" placeholder="Họ và tên"
                    required>
            </div>
            <div class="i-text">
                <input type="date" name="ngaysinh" value="<?php echo $nguoidung['ngay_sinh']; ?>" required>
            </div>
            <div class="i-text">
                <input type="text" name="sdt" value="<?php echo $nguoidung['so_dien_thoai']; ?>"
                    placeholder="Số điện thoại" required>
            </div>
            <div>
                <input type="radio" name="gioitinh" value="1"
                    <?php if ($nguoidung['gioi_tinh'] == 1) echo 'checked'; ?>> Nam
                <input type="radio" name="gioitinh" value="0"
                    <?php if ($nguoidung['gioi_tinh'] == 0) echo 'checked'; ?>> Nữ
            </div>
            <button type="submit">Cập nhật</button>
        </form>
    </div>
</body>

</html>