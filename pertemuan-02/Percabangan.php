<?php

$a = 4; // integer

if($a > 5) {
    echo "Nilai a lebih besar dari 5";
} else {
    echo "Nilai a tidak lebih besar dari 5";
}

echo "\n";
$nilai = 65; // integer

if($nilai >= 90) {
    echo "Nilai A";
} elseif($nilai >= 80) {
    echo "Nilai B";
} elseif($nilai >= 70) {
    echo "Nilai C";
} elseif($nilai >= 60) {
    echo "Nilai D";
} else {
    echo "Nilai E";
}

$nilai_huruf = "B"; // string

switch($nilai_huruf) {
    case "A":
        echo "\nNilai A";
        break;
    case "B":
        echo "\nNilai B";
        break;
    case "C":
        echo "\nNilai C";
        break;
    case "D":
        echo "\nNilai D";
        break;
    default:
        echo "\nNilai E";
}