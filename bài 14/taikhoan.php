<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách tài khoản</title>
</head>

<body>
    <h1>Tài khoản</h1>
    <a href="themtaikhoan.php">Thêm tài khoản</a>
    <br><br>

    <?php
    include 'connect.php';
    $sql = "SELECT * FROM nguoi_dung";
    $result = mysqli_query($conn, $sql);
    ?>

    <div>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Email</th>
                <th>Họ tên</th>
                <th>Ngày sinh</th>
                <th>Số điện thoại</th>
                <th>Giới tính</th>
                <th>Chức năng</th>
            </tr>
            <?php while ($row = mysqli_fetch_array($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['ten_dang_nhap']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['ho_ten']; ?></td>
                <td><?php echo $row['ngay_sinh']; ?></td>
                <td><?php echo $row['so_dien_thoai']; ?></td>
                <td><?php echo $row['gioi_tinh'] == 1 ? 'Nam' : 'Nữ'; ?></td>
                <td>
                    <a href="capnhattaikhoan.php?id=<?php echo $row['id']; ?>">Cập nhật</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>

</html>