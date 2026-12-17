
<?php
class Student {
    public $name;
    public $age;

    // Ham khoi tao: chay ngay khi new doi tuong
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    // Phuong thuc hien thi thong tin
    public function showInfo(): void {
        echo "<div class='card p-3 shadow-sm'>";
        echo "<h5 class='text-primary'>Thong tin sinh vien</h5>";
        echo "<p><b>Ten:</b> {$this->name}</p>";
        echo "<p><b>Tuoi:</b> {$this->age}</p>";
        echo "</div>";
    }
}
?>
