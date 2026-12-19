<?php

require_once __DIR__ . "/koneksi.php";
$conn = getConnection();


// Kode untuk membuat tabel di sini
$sql = <<<'SQL'
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
SQL;

$conn->exec($sql);

$conn->exec("INSERT INTO admin (username, password) VALUES ('admin', 'admin123')");

echo "Tabel 'admin' berhasil dibuat!".PHP_EOL;
$conn = null; // Menutup koneksi