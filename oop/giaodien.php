
<?php
class Student {
    public $name;
    public $age;

    // Ham khoi tao
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;

        echo "Doi tuong sinh vien '" . $this->name . "' da duoc tao thanh cong!<br>";
    }

    // Phuong thuc
    public function showInfo(): void {
        echo "Ten: " . $this->name . "<br>";
        echo "Tuoi: " . $this->age . "<br>";
    }
}

// Tao doi tuong sinh vien -> tu dong chay __construct()
$sv1 = new Student("Nguyen Van A", 20);
$sv1->showInfo();
?>
