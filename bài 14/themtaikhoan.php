<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
</head>

<body>
    <h1>Thêm tài khoản</h1>
    <form class="khoi" action="index.php?page_layout=themtaikhoan.php" method="POST">
        <div class="i-text">
            <input type="text" name="tenDangNhap" id="" placeholder="Tên đăng nhập">
        </div>
        <div class="i-text">
            <input type="password" name="matKhau" id="" placeholder="Mật khẩu">
        </div>
        <div class="i-text">
            <input type="email" name="email" id="" placeholder="Email">
        </div>
        <div class="i-text">
            <input type="text" name="hoten" id="" placeholder="Họ và tên">
        </div>
        <div class="i-text">
            <input type="date" name="ngaysinh" id="" placeholder="Ngày sinh">
        </div>
        <div class="i-text">
            <input type="text" name="sdt" id="" placeholder="Số điện thoại">
        </div>
        <div class="">
            <input type="radio" name="gioitinh" id="" value="1" checked> Nam
            <input type="radio" name="gioitinh" id="" value="0"> Nữ
        </div>
        <button>Thêm</button>
    </form>

    <?php
include 'connect.php';

if (
    isset($_POST['tenDangNhap']) &&
    isset($_POST['matKhau']) &&
    isset($_POST['email']) &&
    isset($_POST['hoten']) &&
    isset($_POST['ngaysinh']) &&
    isset($_POST['sdt']) &&
    isset($_POST['gioitinh'])
) {
    $tenDangNhap = $_POST['tenDangNhap'];
    $matKhau = $_POST['matKhau'];
    $email = $_POST['email'];
    $hoten = $_POST['hoten'];
    $ngaysinh = $_POST['ngaysinh'];
    $sdt = $_POST['sdt'];
    $gioitinh = $_POST['gioitinh'];

    if (
        !empty($tenDangNhap) &&
        !empty($matKhau) &&
        !empty($email) &&
        !empty($hoten) &&
        !empty($ngaysinh) &&
        !empty($sdt) &&
        $gioitinh !== ""
    ) {
        $sql = "INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, email, ho_ten, ngay_sinh, so_dien_thoai, gioi_tinh) 
                VALUES ('$tenDangNhap', '$matKhau', '$email', '$hoten', '$ngaysinh', '$sdt', '$gioitinh')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<p style='color: green;'>Thêm tài khoản thành công!</p>";
        } else {
            echo "<p style='color: red;'>Lỗi: " . mysqli_error($conn) . "</p>";
        }
    } else {
        echo "<p style='color: red;'>Vui lòng nhập đầy đủ thông tin</p>";
    }
}
?>
</body>

</html>
</body>

</html>