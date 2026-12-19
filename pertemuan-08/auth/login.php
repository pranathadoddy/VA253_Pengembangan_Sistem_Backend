<?php
session_start();

$pesan = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validasi login (contoh sederhana, sebaiknya gunakan database)
    if($username === 'admin' && $password === 'password') {
        $_SESSION['username'] = $username;
        header('Location: dashboard.php');
        exit;
    } else {
        
        $pesan = "Username atau password salah!";
    }
}

if(isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit;
}

?>


<h1>Login</h1>
<?php if($pesan): ?>
    <p style="color: red;"><?= $pesan ?></p>
<?php endif; ?>
<form method="post" action="login.php">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required><br><br>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required><br><br>
    <input type="submit" value="Login">
</form>