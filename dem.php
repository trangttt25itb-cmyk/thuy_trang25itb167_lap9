<?php
session_start();
if (!isset($_SESSION['count'])) $_SESSION['count'] = 1;
else $_SESSION['count']++;
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Đếm</title></head>
<body>
<h3>Số lần truy cập: <?php echo $_SESSION['count']; ?></h3>
<a href="tang.php">Next</a>
</body></html>