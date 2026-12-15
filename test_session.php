<?php session_start(); ?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Test session</title></head>
<body>
<?php echo "Chào bạn " . ($_SESSION['name'] ?? '') . " có tuổi là: " . ($_SESSION['age'] ?? ''); ?>
<br><a href="huy_session.php">Hủy session</a>
</body></html>