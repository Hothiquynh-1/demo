
<?php
session_start();

// Khởi tạo danh sách sản phẩm
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = array();
}

// Thêm sản phẩm
if (isset($_POST['add'])) {
    $name = $_POST['productName'];
    $price = $_POST['productPrice'];

    $_SESSION['products'][] = array(
        "name" => $name,
        "price" => $price
    );
}

// Sửa sản phẩm
if (isset($_POST['edit'])) {
    $id = $_POST['id'];

    $_SESSION['products'][$id]['name'] = $_POST['productName'];
    $_SESSION['products'][$id]['price'] = $_POST['productPrice'];
}

// Xóa sản phẩm
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    unset($_SESSION['products'][$id]);

    $_SESSION['products'] = array_values($_SESSION['products']);
}

// Lấy thông tin sản phẩm cần sửa
$editProduct = null;

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editProduct = $_SESSION['products'][$id];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
</head>

<body>

    <h1>Quản lý sản phẩm</h1>

    <h2><?php echo $editProduct ? "Sửa sản phẩm" : "Thêm sản phẩm mới"; ?></h2>

    <form method="post">

        <label>Tên sản phẩm:</label>

        <input type="text" name="productName"
        value="<?php echo $editProduct ? $editProduct['name'] : ''; ?>" required>

        <br><br>

        <label>Giá sản phẩm:</label>

        <input type="number" name="productPrice"
        value="<?php echo $editProduct ? $editProduct['price'] : ''; ?>" required>

        <br><br>

        <?php if ($editProduct) { ?>

            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <button type="submit" name="edit">Cập nhật</button>

            <a href="index.php">Hủy</a>

        <?php } else { ?>

            <button type="submit" name="add">Thêm sản phẩm</button>

        <?php } ?>

    </form>

    <h2>Danh sách sản phẩm</h2>

    <ul>

        <?php
        if (count($_SESSION['products']) > 0) {

            foreach ($_SESSION['products'] as $key => $product) {

                echo "<li>";
                echo $product['name'] . " - " . $product['price'] . " VND ";

                echo "<a href='?edit=$key'>Sửa</a> | ";

                echo "<a href='?delete=$key'
                onclick=\"return confirm('Bạn có muốn xóa không?')\">Xóa</a>";

                echo "</li>";
            }

        } else {
            echo "<li>Chưa có sản phẩm nào.</li>";
        }
        ?>

    </ul>

</body>
</html>
