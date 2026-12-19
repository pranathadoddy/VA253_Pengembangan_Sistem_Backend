<?php

require_once __DIR__ . "/koneksi.php";

$conn = getConnection();

// Kode untuk mengambil data dari tabel di sini

$sql = "SELECT * FROM users";

$stmt = $conn->query($sql); // PDOStatement object

foreach ($stmt as $row) {
    echo "ID: " . $row['id'] . PHP_EOL;
    echo "Username: " . $row['username'] . PHP_EOL;
    echo "Email: " . $row['email'] . PHP_EOL;
    echo "Created At: " . $row['created_at'] . PHP_EOL;
    echo str_repeat("-", 20) . PHP_EOL; // Pemisah antar data   
}

$conn = null; // Menutup koneksi