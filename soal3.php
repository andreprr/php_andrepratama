<?php
include 'koneksi.php';

$nama   = isset($_GET['nama']) ? $_GET['nama'] : '';
$alamat = isset($_GET['alamat']) ? $_GET['alamat'] : '';
$hobi   = isset($_GET['hobi']) ? $_GET['hobi'] : '';

$where = [];
if ($nama != '')   $where[] = "p.nama LIKE '%$nama%'";
if ($alamat != '') $where[] = "p.alamat LIKE '%$alamat%'";
if ($hobi != '')   $where[] = "h.hobi LIKE '%$hobi%'";

$whereSql = count($where) ? "WHERE " . implode(" AND ", $where) : "";

$sql = "
SELECT p.nama, p.alamat, GROUP_CONCAT(h.hobi SEPARATOR ', ') AS hobi
FROM person p
LEFT JOIN hobi h ON p.id = h.person_id
$whereSql
GROUP BY p.id
";

$result = mysqli_query($conn, $sql);
?>

<form method="get">
    Nama : <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>"><br><br>
    Alamat : <input type="text" name="alamat" value="<?= htmlspecialchars($alamat) ?>"><br><br>
    Hobi : <input type="text" name="hobi" value="<?= htmlspecialchars($hobi) ?>"><br><br>
    <input type="submit" value="SEARCH">
</form>

<br>


<table border="1" cellpadding="5">
    <tr>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Hobi</th>
    </tr>

    <?php if ($result && mysqli_num_rows($result) > 0) { ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['alamat']) ?></td>
            <td><?= htmlspecialchars($row['hobi']) ?></td>
        </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="3" align="center">Data tidak ditemukan</td>
        </tr>
    <?php } ?>
</table>
