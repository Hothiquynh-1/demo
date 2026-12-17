
<?php
require_once 'Student.php';

// Nhan du lieu tu form
$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? 0;

// Tao doi tuong sinh vien (constructor chay tu dong)
$student = new Student(name: $name, age: $age);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Ket qua - Sinh vien OOP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">


    <div class="container mt-5">

        <h2 class="text-center text-info mb-4">
            Ket qua sau khi khoi tao doi tuong
        </h2>

        <?php $student->showInfo(); ?>

        <a href="index.php" class="btn btn-secondary mt-3">
            Nhap lai
        </a>

    </div>

</body>

</html>
