<?php

$host = "localhost";
$user = "root";
$password = "";
$port = "3306";
$database = "api_kampus";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$database", $user, $password);