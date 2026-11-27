<h1>Tài khoản</h1>
<a href="index.php?page=themtaikhoan">Thêm tài khoản</a>
<br><br>

<?php
include_once __DIR__ . '/../connect.php';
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
                    <a href="index.php?page=capnhattaikhoan&amp;id=<?php echo $row['id']; ?>">Cập nhật</a>
                    <a href="index.php?page=xoataikhoan&amp;id=<?php echo $row['id']; ?>"
                        onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?');">Xóa</a>
                </td>
            </tr>
            <?php } ?>
    </table>
</div>