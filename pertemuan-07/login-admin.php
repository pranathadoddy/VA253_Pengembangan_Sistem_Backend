<?php

require_once __DIR__ . "/koneksi.php";
$conn = getConnection();

//Anggap username dan pasword input dari form login
$username = "admin";
$password = "admin123";

$sql = "SELECT * FROM admin WHERE username = :username AND password = :password";

// SELECT * FROM admin WHERE username = 'admin' AND password = 'admin123!'
// SELECT * FROM admin WHERE username = 'admin/'#' AND password = 'admin123!'

$stmt = $conn->prepare($sql);
$stmt->bindParam(':username', $username);
$stmt->bindParam(':password', $password);
$stmt->execute();
if ($row = $stmt->fetch()) {
    echo "Login berhasil! dengan username: " . $row['username'] . PHP_EOL;
} else {   
    echo "Login gagal. Username atau password salah.".PHP_EOL;
}
$conn = null; // Menutup koneksi