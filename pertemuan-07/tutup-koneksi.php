<?php

require_once __DIR__ . "/koneksi.php";

$conn = getConnection();
echo "Koneksi berhasil dibuat!".PHP_EOL;

$conn = null; // Menutup koneksi
echo "Koneksi berhasil ditutup!";




