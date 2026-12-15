<?php 
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "zadanie";

    $conn = mysqli_connect($host, $user, $password, $database);

    if (!$conn) {
        die("Błąd połączenia z bazą: " . mysqli_connect_error());
    }

    mysqli_set_charset($conn, "utf8mb4");
?>