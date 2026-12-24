<?php
session_start();

// Tạo 3 sản phẩm
$_SESSION['products'] = [
    [
        'name' => 'Áo thun',
        'price' => 89000,
        'image' => 'Y-nghia-cua-ta-ao-dai-truyen-thong-trong-tung-hoan-canh-1.png'
    ],
    [
        'name' => 'Quần jean',
        'price' => 150000,
        'image' => ''
    ],
    [
        'name' => 'Giày thể thao',
        'price' => 350000,
        'image' => 'Y-nghia-cua-ta-ao-dai-truyen-thong-trong-tung-hoan-canh-1.png'
    ]
];

// Kiểm tra xem mảng có tồn tại không
if (isset($_SESSION['products'])) {
    // Mảng tồn tại, có thể hiển thị
}

// Duyệt mảng bằng foreach
foreach ($_SESSION['products'] as $index => $item) {
    echo "Sản phẩm " . ($index + 1) . ":<br>";
    echo "Tên: " . $item['name'] . "<br>";
    echo "Giá: " . number_format($item['price']) . " VNĐ<br>";
    echo "<img src='" . $item['image'] . "' width='100'><br><br>";
}
?>