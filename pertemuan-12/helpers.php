<?php

function view($nama, $data = [])
{
    extract($data); // Mengubah array menjadi variabel ['daftar' => $data] -> $daftar = $data['daftar']

    ob_start(); // Menyimpan output buffer sementara

    require_once __DIR__ . "/Views/$nama.php"; // /Views/Mahasiswa/Index.php

    $content = ob_get_clean(); // Mengambil konten dari output buffer dan membersihkan buffer

    require_once __DIR__ . "/Views/Layout.php"; // /Views/Layout.php
}

function redirect($url)
{
    header("Location: $url");
    exit;
}