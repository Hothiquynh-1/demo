
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bảng điểm của em</title>

    <style>
        body {
            font-family: Arial;
        }

        .container {
            width: 850px;
            margin: 20px auto;
            padding: 20px;
            background-color: #aaa;
            border: 3px solid red;
        }

        h1 {
            text-align: center;
            color: blue;
            font-size: 40px;
        }

        label {
            display: inline-block;
            width: 180px;
            font-size: 22px;
        }

        input {
            width: 650px;
            height: 40px;
            font-size: 22px;
            margin-bottom: 20px;
        }

        select {
            font-size: 22px;
            color: red;
        }

        .result {
            color: red;
            font-size: 35px;
            margin-top: 30px;
        }

        button {
            padding: 10px 20px;
            font-size: 20px;
            margin: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>BANG DIEM CUA EM</h1>

    <form method="POST">

        <label>Semester1:</label>
        <input type="number" name="hk1" step="0.1"
               min="0" max="10" required>

        <br>

        <label>Semester2:</label>
        <input type="number" name="hk2" step="0.1"
               min="0" max="10" required>

        <br>

        <label>Year:</label>
        <select name="year">
            <option value="1">1</option>
            <option value="2" selected>2</option>
        </select>

        <br><br>

        <label>Summarise:</label>
        <input type="text" name="dtb" readonly
        value="<?php
        if (isset($_POST['ok'])) {
            $hk1 = $_POST['hk1'];
            $hk2 = $_POST['hk2'];

            $dtb = ($hk1 * 3 + $hk2 * 4) / 7;

            echo $dtb;
        }
        ?>">

        <br>

        <div class="result">
            <?php
            if (isset($_POST['ok'])) {

                if ($dtb >= 9) {
                    echo "Hoc sinh xuat sac";
                }
                elseif ($dtb >= 8) {
                    echo "Hoc sinh gioi";
                }
                elseif ($dtb >= 6.5) {
                    echo "Hoc sinh kha";
                }
                elseif ($dtb >= 5) {
                    echo "Hoc sinh trung binh";
                }
                else {
                    echo "Hoc sinh yeu";
                }
            }
            ?>
        </div>

        <center>
            <button type="submit" name="ok">OK</button>
            <button type="reset">Cancel</button>
        </center>

    </form>

</div>

</body>
</html>