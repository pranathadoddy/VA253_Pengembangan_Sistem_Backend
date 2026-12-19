<?php

require_once __DIR__ . "/koneksi.php";

$conn = getConnection();

try {
    $conn->beginTransaction();

    // Kode untuk melakukan beberapa operasi database di sini
    $sql1 = "INSERT INTO users (username, email) VALUES ('jane_doe', 'jane.doe@example.com')";  
    $conn->exec($sql1);

    $sql2 = "UPDATE users SET email = 'jane.updated@example.com' WHERE username = 'jane_doe'";
    $conn->exec($sql2);

    $conn->commit();
    echo "Transaksi berhasil!";
} catch (PDOException $e) {
    $conn->rollback();
    echo "Error: " . $e->getMessage();
}
$conn = null; // Menutup koneksi