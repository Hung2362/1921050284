<h1>Đạo diễn</h1>
<a href="index.php?page=themdaodien">Thêm đạo diễn</a>
<br><br>

<?php
include_once __DIR__ . '/../connect.php';
$result = mysqli_query($conn, "SELECT id, ten_dao_dien FROM dao_dien");

if (!$result) {
    http_response_code(500);
    exit("Lỗi truy vấn danh sách đạo diễn: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
}

function daodien_h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<div>
    <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Tên đạo diễn</th>
                <th>Chức năng</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo daodien_h($row['id']); ?></td>
                <td><?php echo daodien_h($row['ten_dao_dien']); ?></td>
                <td>
                    <a href="index.php?page=capnhatdaodien&amp;id=<?php echo daodien_h($row['id']); ?>">Cập nhật</a>
                    <a href="index.php?page=xoadaodien&amp;id=<?php echo daodien_h($row['id']); ?>"
                        onclick="return confirm('Bạn có chắc muốn xóa đạo diễn này?');">Xóa</a>
                </td>
            </tr>
            <?php } ?>
    </table>
</div>
