<?php session_start(); ?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Trang quản trị</title></head>
<body>
<h2>Trang Quản Trị</h2>
<?php
if (isset($_COOKIE['username'], $_COOKIE['password'])) {
    echo "Xin chào: " . $_COOKIE['username'];
} elseif (isset($_SESSION['username'], $_SESSION['password'])) {
    echo "Xin chào: " . $_SESSION['username'];
} else {
    echo "<script>alert('Bạn chưa đăng nhập'); location.href='dangnhap.php';</script>";
    exit;
}
?>
<br><a href="logout.php">Logout</a>
</body></html>