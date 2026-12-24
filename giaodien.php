
<?php
$product = array(
    "sp1" => array(
        "ten" => "Áo dài thêu họa tiết vtc",
        "gia" => 1220000,
        "hinh" => "Y-nghia-cua-ta-ao-dai-truyen-thong-trong-tung-hoan-canh-1.png"
    ),

    "sp2" => array(
        "ten" => "Áo dài truyền thống",
        "gia" => 400000,
        "hinh" => "Y-nghia-cua-ta-ao-dai-truyen-thong-trong-tung-hoan-canh-1.png"
    ),

    "sp3" => array(
        "ten" => "Áo dài",
        "gia" => 350000,
        "hinh" => "Y-nghia-cua-ta-ao-dai-truyen-thong-trong-tung-hoan-canh-1.png"
    ),

    "sp4" => array(
        "ten" => "Áo dài hiện đại",
        "gia" => 564000,
        "hinh" => "Y-nghia-cua-ta-ao-dai-truyen-thong-trong-tung-hoan-canh-1.png"
    )
);

// Lấy dữ liệu từ form
$object = array(
    "id" => $_POST["id"] ?? "",
    "name" => $_POST["name"] ?? "",
    "price" => $_POST["price"] ?? ""
);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhập sản phẩm</title>
</head>
<body>

<h2>Nhập thông tin sản phẩm</h2>

<form method="POST">

    ID:
    <input type="text" name="id"
           value="<?php echo $object["id"]; ?>">
    <br><br>

    Tên sản phẩm:
    <input type="text" name="name"
           value="<?php echo $object["name"]; ?>">
    <br><br>

    Giá:
    <input type="number" name="price"
           value="<?php echo $object["price"]; ?>">
    <br><br>

    <button type="submit">Nhập</button>

</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h3>Thông tin vừa nhập</h3>";
    echo "ID: " . $object["id"] . "<br>";
    echo "Tên: " . $object["name"] . "<br>";
    echo "Giá: " . $object["price"] . "đ";
}
?>

</body>
</html>
