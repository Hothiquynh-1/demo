
<?php
class Student {
    public $id;
    public $name;
    public $age;

    function __construct($id, $name, $age) {
        if ($age < 0) {
            throw new Exception("Age cannot be negative.");
        }
    }
}

$student1 = new Student('sv01', 'lan', 20);

echo "ID: " . $student1->id . "<br>";
echo "Name: " . $student1->name . "<br>";
echo "Age: " . $student1->age;
?>
