<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Login</title></head>
<body>
<h1>Đăng Nhập</h1>
<form action="dangnhap_xuly.php" method="post">
  <table>
    <tr><td>Username:</td><td><input type="text" name="username"></td></tr>
    <tr><td>Password:</td><td><input type="password" name="password"></td></tr>
    <tr><td colspan="2"><input type="checkbox" name="remember"> Remember</td></tr>
    <tr>
      <td><input type="submit" value="login" name="login"></td>
      <td><input type="submit" value="cancel" name="cancel"></td>
    </tr>
  </table>
</form>
</body></html>