<?php
header("Content-type: text/xml; charset=utf-8");

$conn = mysqli_connect("localhost", "root", "", "rss") or die("Không thể kết nối CSDL");
mysqli_set_charset($conn, "utf8mb4");

$result = mysqli_query($conn, "SELECT * FROM news");
$item = "";
while ($row = mysqli_fetch_array($result)) {
    $item .= '<item>';
    $item .= '<title>' . htmlspecialchars($row['title']) . '</title>';
    $item .= '<link>' . htmlspecialchars($row['link']) . '</link>';
    $item .= '<description>' . htmlspecialchars($row['description']) . '</description>';
    $item .= '</item>';
}

echo '<?xml version="1.0" encoding="utf-8"?>';
echo '<rss version="2.0">';
echo '<channel>';
echo '<title>Học Web | Học làm web pro</title>';
echo '<link>http://hocweb.com.vn</link>';
echo '<description>Website học tập thực tế gắn với nhu cầu doanh nghiệp</description>';
echo $item;
echo '</channel>';
echo '</rss>';
?>