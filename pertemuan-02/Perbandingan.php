<?php  

$a = 10;
$b = 5; 

$samaDengan = $a == $b;  //Apakah $a sama dengan $b? Output: false
var_dump($samaDengan); // Output: false

$identikDengan = $a === $b; //Apakah $a identik dengan $b? Output: false
var_dump($identikDengan); // Output: false

$tidakSamaDengan = $a != $b; //Apakah $a tidak sama dengan $b? Output: true
var_dump($tidakSamaDengan); // Output: true

$tidakIdentikDengan = $a !== $b; //Apakah $a tidak identik dengan $b? Output: true
var_dump($tidakIdentikDengan); // Output: true

$lebihBesarDari = $a > $b; //Apakah $a lebih besar dari $b? Output: true
var_dump($lebihBesarDari); // Output: true

$lebihKecilDari = $a < $b; //Apakah $a lebih kecil dari $b? Output: false
var_dump($lebihKecilDari); // Output: false

$lebihBesarAtauSamaDengan = $a >= $b; //Apakah $a lebih besar atau sama dengan $b? Output: true
var_dump($lebihBesarAtauSamaDengan); // Output: true

$lebihKecilAtauSamaDengan = $a <= $b; //Apakah $a lebih kecil atau sama dengan $b? Output: false
var_dump($lebihKecilAtauSamaDengan); // Output: false
