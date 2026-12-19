<?php

require_once __DIR__ . "/koneksi.php";

$conn = getConnection();

// Kode untuk menyisipkan data ke dalam tabel di sini
$sql = "INSERT INTO users (username, email) VALUES ('john_doe', 'john@example.com'), ('jane_doe', 'jane@example.com')";

$jumlah_baris = $conn->exec($sql);

echo "Data berhasil disisipkan!".PHP_EOL;
echo "Jumlah baris yang terpengaruh: " . $jumlah_baris . PHP_EOL;

$conn = null; // Menutup koneksi