<?php
$conn = mysqli_connect("localhost", "root", "", "phantrang") or die("Không thể kết nối CSDL");
mysqli_set_charset($conn, "utf8mb4");

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10; // 10 tin moi trang
$start = ($page - 1) * $limit;

$total_title = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM tintuc"));
$total_page = ceil($total_title / $limit);

$result = mysqli_query($conn, "SELECT * FROM tintuc LIMIT $start, $limit");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Bài 11 - Phân trang</title>
<style>
body { background: #ecf0f1; font-family: Arial, sans-serif; }
a:link, a:visited { text-decoration: none; }
a:hover { color: #f00; }
.title, .pagination { width: 600px; margin: 0 auto 20px; }
.title { background: #3498db; padding: 20px; line-height: 1.5; }
.title a { color: #fff; }
.title a:hover { color: #e67e22; }
.pagination a { padding: 4px 8px; }
.pagination .current { font-weight: bold; color: #e74c3c; padding: 4px 8px; }
</style>
</head>
<body>
<div class="title">
<?php
while ($row = mysqli_fetch_array($result)) {
    echo '<a href="#">' . $row['id'] . '. ' . $row['title'] . '</a><br />';
}
?>
</div>
<div class="pagination">
<?php
for ($i = 1; $i <= $total_page; $i++) {
    if ($i == $page) echo '<span class="current">' . $i . '</span> | ';
    else echo '<a href="bai11.php?page=' . $i . '">' . $i . '</a> | ';
}
?>
</div>
</body>
</html>