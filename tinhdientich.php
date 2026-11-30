

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dien tich hinh chu nhat</title>
    <?php include 'xuly.php'; ?>
</head>

<body>

    <h2>DIEN TICH HINH CHU NHAT</h2>

    <form action="" method="post">

        <label for="dai">Chieu dai:</label>
        <input type="number" name="dai" id="dai"
               value="<?php echo $dai; ?>"
               placeholder="Nhap chieu dai"
               min="0" step="any" required>
        <br><br>

        <label for="rong">Chieu rong:</label>
        <input type="number" name="rong" id="rong"
               value="<?php echo $rong; ?>"
               placeholder="Nhap chieu rong"
               min="0" step="any" required>
        <br><br>

        <label for="dientich">Dien tich:</label>
        <input type="text" name="dientich" id="dientich"
               value="<?php echo $dientich; ?>"
               readonly>
        <br><br>

        <label for="nhanxet">Nhan xet:</label>
        <input type="text" name="nhanxet" id="nhanxet"
               value="<?php echo $nhanxet; ?>"
               readonly>
        <br><br>

        <input type="submit" name="tinh" value="Tinh">
        <input type="reset" value="Lam moi">

    </form>

</body>
</html>
