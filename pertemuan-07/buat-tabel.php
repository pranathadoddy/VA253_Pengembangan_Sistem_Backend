<?php

require_once __DIR__ . "/koneksi.php";

$conn = getConnection();

// Kode untuk membuat tabel di sini
$sql = <<<'SQL'
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
);
SQL;

$conn->exec($sql);
echo "Tabel 'users' berhasil dibuat!".PHP_EOL;


$conn = null; // Menutup koneksi