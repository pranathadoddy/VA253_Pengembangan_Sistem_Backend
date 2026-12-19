<?php

require_once __DIR__ . "/koneksi.php";

$conn = getConnection();

// Kode untuk memperbarui data di sini
$sql = "UPDATE users SET email = 'john.doe@example.com', username = 'john_doe_updated' WHERE id=1";
$jumlah_baris = $conn->exec($sql);

echo "Data berhasil diperbarui!".PHP_EOL;
echo "Jumlah baris yang terpengaruh: " . $jumlah_baris . PHP_EOL;

$conn = null; // Menutup koneksi