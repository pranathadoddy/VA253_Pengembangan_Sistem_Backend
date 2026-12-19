<?php
session_start();

$_SESSION['kunjungan'] = $_SESSION['kunjungan'] ?? 0;

$_SESSION['kunjungan'] = $_SESSION['kunjungan'] + 1;

echo "Kunjungan ke-" . $_SESSION['kunjungan'] . " (disimpan dalam session)<br>";

echo "Session ID: " . session_id() . "<br>";


