
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
        $xinchao = $_POST["hi"];
        function HienThi() {
            echo "Xin chào: " . $xinchao;
        }
        HienThi();
    ?>
</body>

</html>
