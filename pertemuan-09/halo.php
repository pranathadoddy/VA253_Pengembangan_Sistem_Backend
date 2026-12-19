<?php
// text/html secara default jika tidak di set headernya
header("Content-Type: application/json; charset=UTF-8");

echo json_encode(
    [
        "pesan" => "Halo dari API",
        "status" => "OK"
    ]
    );