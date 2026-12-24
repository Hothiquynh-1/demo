
<?php
session_start();

// Danh sách sản phẩm
if (!isset($_SESSION["product"])) {
    $_SESSION["product"] = array(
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
}

$product = $_SESSION["product"];

// Lấy dữ liệu từ form
$object = array(
    "id" => $_POST["id"] ?? "",
    "name" => $_POST["name"] ?? "",
    "price" => $_POST["price"] ?? ""
);

// Thêm sản phẩm
if (isset($_POST["them"])) {
    $id = $object["id"];

    if ($id != "" && !isset($product[$id])) {
        $product[$id] = array(
            "ten" => $object["name"],
            "gia" => $object["price"],
            "hinh" => "Y-nghia-cua-ta-ao-dai-truyen-thong-trong-tung-hoan-canh-1.png"
        );
    }
}

// Sửa sản phẩm
if (isset($_POST["sua"])) {
    $id = $object["id"];

    if (isset($product[$id])) {
        $product[$id]["ten"] = $object["name"];
        $product[$id]["gia"] = $object["price"];
    }
}

// Xóa sản phẩm
if (isset($_GET["xoa"])) {
    $id = $_GET["xoa"];
    unset($product[$id]);
}

// Lưu lại danh sách
$_SESSION["product"] = $product;

// Lấy sản phẩm cần sửa
if (isset($_GET["sua"])) {
    $id = $_GET["sua"];

    $object["id"] = $id;
    $object["name"] = $product[$id]["ten"];
    $object["price"] = $product[$id]["gia"];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
</head>
<body>

<h2>Quản lý sản phẩm</h2>

<form method="POST">

    ID:
    <input type="text" name="id"
           value="<?php echo $object["id"]; ?>"
           <?php if (isset($_GET["sua"])) echo "readonly"; ?>>
    <br><br>

    Tên sản phẩm:
    <input type="text" name="name"
           value="<?php echo $object["name"]; ?>">
    <br><br>

    Giá:
    <input type="number" name="price"
           value="<?php echo $object["price"]; ?>">
    <br><br>

    <?php if (isset($_GET["sua"])) { ?>
        <button type="submit" name="sua">Cập nhật</button>
    <?php } else { ?>
        <button type="submit" name="them">Thêm</button>
    <?php } ?>

</form>

<h2>Danh sách sản phẩm</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Tên sản phẩm</th>
        <th>Giá</th>
        <th>Hình ảnh</th>
        <th>Thao tác</th>
    </tr>

    <?php foreach ($product as $id => $sp) { ?>
    <tr>
        <td><?php echo $id; ?></td>
        <td><?php echo $sp["ten"]; ?></td>
        <td><?php echo $sp["gia"]; ?></td>
        <td>
            <img src="<?php echo $sp["hinh"]; ?>" width="80">
        </td>
        <td>
            <a href="?sua=<?php echo $id; ?>">Sửa</a>

            |

            <a href="?xoa=<?php echo $id; ?>"
               onclick="return confirm('Bạn có muốn xóa không?')">
               Xóa
            </a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
