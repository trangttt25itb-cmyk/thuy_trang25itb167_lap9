<?php
$conn = mysqli_connect("localhost", "root", "", "rating") or die("Không thể kết nối tới CSDL");
mysqli_set_charset($conn, "utf8mb4");

// Anh san pham: neu chua co file anh thi ve anh tam
function imgTag($url, $title) {
    if (is_file($url)) return '<img src="' . $url . '" alt="" width="200">';
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="140"><rect width="100%" height="100%" fill="#3498db"/>'
         . '<text x="100" y="75" font-size="16" fill="#fff" text-anchor="middle" font-family="Arial">'
         . htmlspecialchars(mb_substr($title, 0, 18)) . '</text></svg>';
    return '<img src="data:image/svg+xml;base64,' . base64_encode($svg) . '" alt="">';
}

// Lay thong tin danh gia cua 1 san pham
function getRatingInfo($id) {
    global $conn;
    $id = (int)$id;
    $result = mysqli_query($conn, "SELECT * FROM rating_info WHERE product_id=$id");
    $return = 'Đánh giá<br /><ul id="rating-info">';
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        for ($i = 5; $i >= 1; $i--) {
            $return .= "<li><strong>$i</strong>: " . $row['rate_' . $i] . "</li>";
        }
    } else {
        for ($i = 5; $i >= 1; $i--) $return .= "<li><strong>$i</strong>: 0</li>";
    }
    return $return . "</ul>";
}

// Cap nhat danh gia: them 1 nguoi cho diem da chon
function setRatingInfo($id, $rate) {
    global $conn;
    $id = (int)$id;
    $rate = (int)$rate;
    if ($rate < 1 || $rate > 5) return;
    mysqli_query($conn, "UPDATE rating_info SET rate_$rate = rate_$rate + 1 WHERE product_id=$id");
}

// Chi tiet 1 san pham
function getProduct($id) {
    global $conn;
    $id = (int)$id;
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $row = mysqli_fetch_array($result);
    if (!$row) return "Không tìm thấy sản phẩm";
    return '<div id="product-img">' . imgTag($row['img_url'], $row['title']) . '</div>'
         . getRatingInfo($id)
         . '<div class="clear-fx"></div><h2>' . $row['title'] . '</h2>';
}

// Danh sach san pham
function listProduct() {
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM products");
    $return = "";
    while ($row = mysqli_fetch_array($result)) {
        $return .= '<div class="product-info"><div id="product-img">'
                 . imgTag($row['img_url'], $row['title']) . '</div>'
                 . getRatingInfo($row['id'])
                 . '<div class="clear-fx"></div>'
                 . '<h2><a href="bai12.php?id=' . $row['id'] . '">' . $row['title'] . '</a></h2></div>';
    }
    return $return;
}

// Xu ly danh gia roi quay ve trang san pham
if (isset($_GET['id']) && isset($_POST['rate_submit']) && isset($_POST['rate'])) {
    setRatingInfo($_GET['id'], $_POST['rate']);
    header("Location: bai12.php?id=" . (int)$_GET['id']);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Rating</title>
<meta charset="utf-8">
<style>
body { margin: 0; padding: 0; font-family: sans-serif; background: #ecf0f1; }
a:link, a:visited { color: #2980b9; text-decoration: none; }
a:hover, a:active { text-decoration: underline; color: #e74c3c; }
#container { width: 500px; margin: 20px auto; padding: 10px; border-radius: 5px; border: 1px solid #7f8c8d; background: #fff; }
#product-img { float: left; width: 65%; }
#rating-info { float: left; width: 30%; padding: 0; list-style-type: none; }
.clear-fx { clear: both; }
.product-info { border-bottom: 1px solid #bdc3c7; margin-bottom: 10px; }
#submit-button { padding: 5px 20px; margin-top: 10px; }
h1 { background: #3498db; padding: 10px 0; text-align: center; }
h1 a:link, h1 a:visited { color: #fff; }
</style>
</head>
<body>
<div id="container">
  <header><h1><a href="bai12.php">COMPUTER ABC</a></h1></header>
  <div id="main-wrapper">
  <?php if (isset($_GET['id'])): ?>
    <div id="product-info"><?php echo getProduct($_GET['id']); ?></div>
    <div id="rating">
      <form action="" method="POST">
        <h3>Đánh giá</h3>
        <input type="radio" name="rate" value="5" checked> 5
        <input type="radio" name="rate" value="4"> 4
        <input type="radio" name="rate" value="3"> 3
        <input type="radio" name="rate" value="2"> 2
        <input type="radio" name="rate" value="1"> 1<br />
        <input type="submit" name="rate_submit" value="Rate" id="submit-button">
      </form>
    </div>
  <?php else: echo listProduct(); endif; ?>
  </div>
</div>
</body>
</html>