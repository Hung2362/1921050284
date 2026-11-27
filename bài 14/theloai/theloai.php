<h1>Thể loại</h1>
<a href="index.php?page=themtheloai">Thêm thể loại</a>
<br><br>

<?php
include_once __DIR__ . '/../connect.php';
$sql = "SELECT * FROM the_loai";
$result = mysqli_query($conn, $sql);

if (!$result) {
    http_response_code(500);
    exit("Lỗi truy vấn danh sách thể loại: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
}

function theloai_h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<div>
    <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Tên thể loại</th>
                <th>Chức năng</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo theloai_h($row['id']); ?></td>
                <td><?php echo theloai_h($row['ten_the_loai']); ?></td>
                <td>
                    <a href="index.php?page=capnhattheloai&amp;id=<?php echo theloai_h($row['id']); ?>">Cập nhật</a>
                    <a href="index.php?page=xoatheloai&amp;id=<?php echo theloai_h($row['id']); ?>"
                        onclick="return confirm('Bạn có chắc muốn xóa thể loại này?');">Xóa</a>
                </td>
            </tr>
            <?php } ?>
    </table>
</div>