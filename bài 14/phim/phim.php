<h1>Phim</h1>
<a href="index.php?page=themphim">Thêm phim</a>
<br><br>

<?php
include_once __DIR__ . '/../connect.php';
$sql = "SELECT phim.id, phim.ten_phim, phim.poster, phim.dao_dien_id, phim.nam_phat_hanh,
                   the_loai.ten_the_loai, dao_dien.ten_dao_dien
            FROM phim
            LEFT JOIN the_loai ON phim.the_loai_id = the_loai.id
            LEFT JOIN dao_dien ON phim.dao_dien_id = dao_dien.id";
$result = mysqli_query($conn, $sql);

if (!$result) {
    http_response_code(500);
    exit("Lỗi truy vấn danh sách phim: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8'));
}

function phim_h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<div>
    <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Tên phim</th>
                <th>Poster</th>
                <th>Đạo diễn</th>
                <th>Năm phát hành</th>
                <th>Thể loại</th>
                <th>Chức năng</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo phim_h($row['id']); ?></td>
                <td><?php echo phim_h($row['ten_phim']); ?></td>
                <td>
                    <?php if (!empty($row['poster'])) { ?>
                    <img src="<?php echo phim_h($row['poster']); ?>" width="80" height="110"
                        style="object-fit: cover;" alt="Poster">
                    <?php } else { ?>
                    Chưa có ảnh
                    <?php } ?>
                </td>
                <td><?php echo phim_h($row['ten_dao_dien']); ?></td>
                <td><?php echo phim_h($row['nam_phat_hanh']); ?></td>
                <td><?php echo phim_h($row['ten_the_loai']); ?></td>
                <td>
                    <a href="index.php?page=capnhatphim&amp;id=<?php echo phim_h($row['id']); ?>">Cập nhật</a>
                    <a href="index.php?page=xoaphim&amp;id=<?php echo phim_h($row['id']); ?>"
                        onclick="return confirm('Bạn có chắc muốn xóa phim này?');">Xóa</a>
                </td>
            </tr>
            <?php } ?>
    </table>
</div>
