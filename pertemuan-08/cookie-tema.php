<?php
if (isset($_GET['tema'])) {
    setcookie('tema', $_GET['tema'], [
        'expires' => time() + 7 * 24 * 60 * 60, // 7 hari
        'path' => '/',
        'httpOnly' => true,
        'sameSite' => 'Strict'
    ]);

    header('Location: cookie-tema.php');
    exit;
}
    $tema = $_COOKIE['tema'] ?? 'light';
    $style = $tema === 'dark' ? 'background-color: black; color: white;' 
    : 'background-color: white; color: black;';
?>

<body style="<?php echo $style; ?>">
    <h1>Cookie Tema</h1>
    <p>Silahkan pilih tema yang anda inginkan</p>
    <a href="cookie-tema.php?tema=dark">Dark</a> |
    <a href="cookie-tema.php?tema=light">Light</a>
    <br><br>