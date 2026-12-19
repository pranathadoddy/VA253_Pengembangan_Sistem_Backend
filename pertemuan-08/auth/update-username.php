<?php
session_start();
require_once __DIR__ . '/csrf.php';

if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST') {

        if (!checkToken($_POST['csrf_token'] ?? null)) {
           http_response_code(403);
            exit('Invalid CSRF token');
        }

        $_SESSION['username'] = $_POST['username'];
        echo "Username updated successfully!";
        exit();
    }
?>



<h1>Update Username</h1>
<form method="post" action="update-username.php">
    <input type="hidden" name="csrf_token" value="<?php echo buatToken(); ?>">
    <label for="username">New Username:</label>
    <input type="text" id="username" name="username" required>
    <br><br>
    <input type="submit" value="Update">
</form>
