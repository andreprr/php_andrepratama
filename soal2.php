<?php

$step = isset($_POST['step']) ? $_POST['step'] : 1;
$nama = isset($_POST['nama']) ? $_POST['nama'] : '';
$umur = isset($_POST['umur']) ? $_POST['umur'] : '';
$hobi = isset($_POST['hobi']) ? $_POST['hobi'] : '';
?>

<?php if ($step == 1) { ?>
<form method="post">
    Nama Anda :
    <input type="text" name="nama" required>
    <br><br>
    <input type="hidden" name="step" value="2">
    <input type="submit" value="SUBMIT">
</form>

<?php } elseif ($step == 2) { ?>

<form method="post">
    Umur Anda :
    <input type="number" name="umur" required>
    <br><br>
    <input type="hidden" name="nama" value="<?= $nama ?>">
    <input type="hidden" name="step" value="3">
    <input type="submit" value="SUBMIT">
</form>

<?php } elseif ($step == 3) { ?>

<form method="post">
    Hobi Anda :
    <input type="text" name="hobi" required>
    <br><br>
    <input type="hidden" name="nama" value="<?= $nama ?>">
    <input type="hidden" name="umur" value="<?= $umur ?>">
    <input type="hidden" name="step" value="4">
    <input type="submit" value="SUBMIT">
</form>

<?php } else { ?>
<div style="border:1px solid #000; padding:10px; width:200px">
    Nama: <?= $nama ?><br>
    Umur: <?= $umur ?><br>
    Hobi: <?= $hobi ?>
</div>
<?php } ?>
