<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Bài 9 - Upload hình ảnh</title>
</head>
<body>
 
  <form action="" method="post" enctype="multipart/form-data">
    <!-- gioi han file upload: 5MB -->
    <input type="hidden" name="MAX_FILE_SIZE" value="5000000">
    <label>Upload <input type="file" name="ufile"></label>
    <p><input type="submit" name="upload" value="Up load"></p>
  </form>

<?php
$target_dir = "uploads/";
if (!is_dir($target_dir)) mkdir($target_dir, 0777, true); // tu tao thu muc uploads

if (isset($_FILES['ufile'])) {
    $file = $_FILES['ufile'];
    $name = basename($file['name']);
    $target_path = $target_dir . $name;

    if ($file['error'] == 4) {
        echo "Chưa chọn file nào!";
    } elseif ($file['error'] == 1 || $file['error'] == 2) {
        echo "File quá lớn (tối đa 5MB)!";
    } elseif (!preg_match('/\.(jpg|jpeg|png|gif)$/i', $name)) {
        echo "Không phải file ảnh!";
    } elseif (file_exists($target_path)) {
        echo "$name đã tồn tại.";
    } elseif (move_uploaded_file($file['tmp_name'], $target_path)) {
        echo "File $name đã được upload thành công<br>";
        echo "<img src='$target_path' width='300'>";
    } else {
        echo "Có lỗi khi upload, vui lòng thử lại!";
    }
}
?>
</body>
</html>