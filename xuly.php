

<?php
$dai = "";
$rong = "";
$dientich = "";
$nhanxet = "";

if (isset($_POST['tinh'])) {

    $dai = $_POST['dai'];
    $rong = $_POST['rong'];

    $dientich = $dai * $rong;

    if ($dientich > 90) {
        $nhanxet = "Xuat sac";
    } elseif ($dientich >= 80) {
        $nhanxet = "Gioi";
    } elseif ($dientich >= 70) {
        $nhanxet = "Kha";
    } elseif ($dientich >= 50) {
        $nhanxet = "Trung binh";
    } else {
        $nhanxet = "Yeu";
    }
}
?>
