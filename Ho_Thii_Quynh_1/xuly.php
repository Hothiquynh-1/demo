
<?php

require_once 'kqua.php';

// Nhan du lieu tu form
$amount = $_POST['amount'] ?? 0;
$payment = $_POST['payment'] ?? '';

// Kiem tra so tien
if (!is_numeric($amount) || $amount <= 0) {
    die("So tien khong hop le!");
}

// Tao doi tuong thanh toan
switch ($payment) {

    case 'visa':
        $pay = new VisaPayment();
        break;

    case 'momo':
        $pay = new MomoPayment();
        break;

    case 'paypal':
        $pay = new PaypalPayment();
        break;

    default:
        die("Phuong thuc thanh toan khong hop le!");
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Ket qua thanh toan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <h2 class="text-center text-info mb-4">
            Ket qua thanh toan
        </h2>

        <div class="card p-4 shadow-lg">

            <h5 class="text-primary">Thong tin thanh toan</h5>

            <p>
                <b>So tien:</b>
                <?= number_format($amount) ?> VND
            </p>

            <p>
                <b>Ket qua:</b>
                <?php $pay->pay($amount); ?>
            </p>

        </div>

        <a href="UI.php" class="btn btn-secondary mt-3">
            Nhap lai
        </a>

    </div>

</body>
</html>
