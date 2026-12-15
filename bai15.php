<?php
$config = mysqli_connect('localhost', 'root', '', 'review');
if (mysqli_connect_errno() !== 0) {
    die("Error: Could not connect to the database. " . mysqli_connect_error());
}
mysqli_set_charset($config, 'utf8mb4');

// Xu ly bam "Xem ket qua": cong 1 luot chon roi chuyen sang trang ket qua
if (isset($_GET['Submit']) && isset($_GET['idPA'])) {
    $idPA = (int)$_GET['idPA'];
    $ok1 = mysqli_query($config, "UPDATE binhchon SET SoLanChon = SoLanChon + 1 WHERE idBC = 1");
    $ok2 = mysqli_query($config, "UPDATE phuongan SET SoLanChon = SoLanChon + 1 WHERE idBC = 1 AND idPA = $idPA");
    if ($ok1 && $ok2) {
        header('Location: bai15.php?ketqua=1');
        exit;
    }
    echo "That bai!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bài 15 - Bình chọn</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
</style>
</head>
<body>
<?php if (!isset($_GET['ketqua'])): ?>

  <p><b>BÌNH CHỌN</b></p>
  <div id="binhchon">
    <form id="form1" name="form1" method="get" action="bai15.php">
      Bạn nghĩ sao về chất lượng của trang web ute.udn.vn
      <p>
      <?php
      $kq = mysqli_query($config, "SELECT * FROM phuongan WHERE idBC = 1");
      $i = 0;
      while ($row = mysqli_fetch_array($kq)) {
      ?>
        <label>
          <input type="radio" value="<?php echo $row['idPA']; ?>" name="idPA" <?php if ($i == 0) { echo "checked='checked'"; $i++; } ?> />
          <?php echo $row['MoTa']; ?>
        </label><br />
      <?php } ?>
      </p>
      <p><input type="submit" value="Xem kết quả" name="Submit" /></p>
    </form>
  </div>

<?php else:
  $mota = "";
  $d = mysqli_fetch_array(mysqli_query($config, "SELECT * FROM binhchon WHERE idBC = 1"));
  if ($d) $mota = $d['MoTa'];
  $d = mysqli_fetch_array(mysqli_query($config, "SELECT SUM(SoLanChon) AS tong FROM phuongan WHERE idBC = 1"));
  $tong = (int)$d['tong'];
?>

  <table width="450" border="1" cellpadding="4" style="border-collapse: collapse;">
    <tr><td colspan="3" bgcolor="#66CCFF" align="center"><?php echo $mota; ?></td></tr>
    <?php
    $kq = mysqli_query($config, "SELECT * FROM phuongan WHERE idBC = 1");
    while ($d = mysqli_fetch_array($kq)) {
        $phantram = $tong > 0 ? ($d['SoLanChon'] / $tong) * 100 : 0;
        $rong = $tong > 0 ? ($d['SoLanChon'] / $tong) * 150 : 0;
    ?>
    <tr>
      <td width="150"><?php echo $d['MoTa']; ?></td>
      <td width="150">
        <table width="150"><tr>
          <td width="<?php echo $rong; ?>" bgcolor="#FF0000"></td>
          <td><?php echo round($phantram, 2); ?>%</td>
        </tr></table>
      </td>
      <td width="150">Số lần chọn: <?php echo $d['SoLanChon']; ?></td>
    </tr>
    <?php } ?>
    <tr><td colspan="3" align="right">Tổng số lần chọn: <?php echo $tong; ?></td></tr>
  </table>
  <p><a href="bai15.php">← Bình chọn lại</a></p>

<?php endif; ?>
</body>
</html>