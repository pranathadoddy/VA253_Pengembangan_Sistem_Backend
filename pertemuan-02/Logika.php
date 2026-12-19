<?php

$a = true;
$b = false;

$dan = $a && $b; // ketika salah satu dari $a atau $b adalah false, maka hasilnya false
var_dump($dan); // Output: false

$atau = $a || $b; // ketika salah satu dari $a atau $b adalah true, maka hasilnya true
var_dump($atau); // Output: true

$not = !$a; // negasi dari $a, jika $a true maka hasilnya false
var_dump($not); // Output: false