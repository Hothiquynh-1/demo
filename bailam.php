
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm học sinh</title>
</head>
<body>

    <h2>BẢNG ĐIỂM CỦA EM</h2>

    <form method="POST">

        <label>Semester:</label>

        <select name="hocky">
            <option value="">-- Chọn học kỳ --</option>
            <option value="HK1">Học kỳ 1</option>
            <option value="HK2">Học kỳ 2</option>
        </select>

        <br><br>

        <button type="submit" name="ok">OK</button>
        <button type="reset">Cancel</button>

    </form>

    <?php

    if (isset($_POST['ok'])) {

        $hocky = $_POST['hocky'];

        if ($hocky == "HK1") {
            echo "Bạn đã chọn học kỳ 1";
        }
        elseif ($hocky == "HK2") {
            echo "Bạn đã chọn học kỳ 2";
        }
        else {
            echo "Vui lòng chọn học kỳ!";
        }

    }

    ?>

</body>
</html>
