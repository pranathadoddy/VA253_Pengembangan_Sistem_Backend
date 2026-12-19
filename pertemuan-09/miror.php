<?php

header("Content-Type: application/json; charset=UTF-8");

$body = file_get_contents("php://input");



echo json_encode([
    "method" => $_SERVER["REQUEST_METHOD"],
    "query" => $_GET,
    "body" => $body
]);