<?php

$routes = [
    ['GET', '/mahasiswa', 'MahasiswaController', 'index'],
    ['GET', '/mahasiswa/create', 'MahasiswaController', 'create'],
    ['POST', '/mahasiswa/store', 'MahasiswaController', 'store']
];