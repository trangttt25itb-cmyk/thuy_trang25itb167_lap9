<?php
session_start();
unset($_SESSION['name']); // chi huy session 'name'
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Hủy session</title></head>
<body>
<?php
echo "Chào bạn " . ($_SESSION['name'] ?? '(đã bị hủy)') . " có tuổi là: " . ($_SESSION['age'] ?? '');
?>
</body></html>