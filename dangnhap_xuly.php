<?php
session_start();
if (isset($_POST['login'])) {
    include('connect.php');
    $name = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = mysqli_prepare($connect, "SELECT * FROM users WHERE Username = ? AND Password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $name, $pass);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['username'] = $name;
        $_SESSION['password'] = $pass;
        if (isset($_POST['remember'])) {
            setcookie("username", $name, time() + 60);
            setcookie("password", $pass, time() + 60);
        }
        echo "<script>alert('Login Successfull.'); location.href='trangquantriadmin.php';</script>";
    } else {
        echo "<script>alert('Login Failed.'); location.href='dangnhap.php';</script>";
    }
}
if (isset($_POST['cancel'])) {
    echo "<script>location.href='dangnhap.php';</script>";
}
?>