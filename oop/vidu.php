
<?php
class Xe {
    public $mau;
    public $tocdo;

    function chay() {
        echo "Xe dang chay " . $this->tocdo;
    }
}

// Tao xe thu nhat
$xe1 = new Xe();
$xe1->mau = "do";
$xe1->tocdo = 70;

$xe1->chay();

echo "<br>";

// Tao xe thu hai
$xe2 = new Xe();
$xe2->mau = "xanh";
$xe2->tocdo = 90;

$xe2->chay();

echo "<br>";

echo "Xe co mau la " . $xe2->mau;
?>
