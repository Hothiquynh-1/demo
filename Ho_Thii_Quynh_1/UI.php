
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>OOP Payment System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <h2 class="text-center text-success mb-4">
         Hệ thống thanh toán
        </h2>

        <div class="card p-4 shadow-lg">

            <form action="xuly.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Số tiền thanh toán:</label>
                    <input type="number" name="amount" class="form-control" min="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Chọn phương thức thanh toán:</label>

                    <select name="payment" class="form-select" required>
                        <option value="visa">Visa</option>
                        <option value="momo">Momo</option>
                        <option value="paypal">Paypal</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    ok
                </button>

            </form>

        </div>

    </div>

</body>
</html>
