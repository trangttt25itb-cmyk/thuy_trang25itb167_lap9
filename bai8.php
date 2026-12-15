<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Bài 8 - CKEditor</title>
  <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
</head>
<body>
 
  <form method="post">
    <p>Tóm tắt:</p>
    <textarea name="tomtat"><?php echo $_POST['tomtat'] ?? ''; ?></textarea>
    <p>Nội dung:</p>
    <textarea name="noidung"><?php echo $_POST['noidung'] ?? ''; ?></textarea>
    <p><button type="submit" name="ok">Ok</button></p>
  </form>

  <script>
    CKEDITOR.replace('tomtat',  { versionCheck: false });
    CKEDITOR.replace('noidung', { versionCheck: false });
  </script>

  <?php if (isset($_POST['ok'])): ?>
    <hr>
    <h3>Kết quả</h3>
    <b>Tóm tắt:</b>
    <div><?php echo $_POST['tomtat']; ?></div>
    <b>Nội dung:</b>
    <div><?php echo $_POST['noidung']; ?></div>
  <?php endif; ?>
</body>
</html>