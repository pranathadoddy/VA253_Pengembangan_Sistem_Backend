<?php
require_once __DIR__ . "/koneksi.php";

$conn = getConnection();

// Kode untuk menghapus data di sini
$sql = "DELETE FROM users WHERE id = 2";
$jumlah_baris = $conn->exec($sql);

echo "Data berhasil dihapus!".PHP_EOL;
echo "Jumlah baris yang terpengaruh: " . $jumlah_baris . PHP_EOL;

$conn = null; // Menutup koneksi