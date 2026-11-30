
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
?>

<h2>Sản phẩm bán chạy</h2>

<?php
foreach ($product as $sp) {
?>

    <div style="display:inline-block; width:160px; text-align:center; border:1px solid #ddd; padding:10px;">

        <img src="<?php echo $sp["hinh"]; ?>"
             width="160" height="200">

        <p><?php echo $sp["ten"]; ?></p>

        <p><?php echo $sp["gia"]; ?>đ</p>

        <button>🛒</button>

    </div>

<?php
}
?>
