
<?php
    $host = "localhost";
    $user = "root";
    $password = ""; // Nếu MySQL không có mật khẩu
    $database = "fashion_mylishop";

    // Create connection
    $conn = mysqli_connect($host, $user, $password, $database);

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Set charset
    mysqli_set_charset($conn, "utf8");

    echo "Connected successfully";
?>
