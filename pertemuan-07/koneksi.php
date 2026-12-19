<?php

function getConnection() : PDO {
    $host = "localhost";
    $user = "root";
    $password = "";
    $port = "3306";
    $database = "pertemuan-7";

    return new PDO("mysql:host=$host;port=$port;dbname=$database", $user, $password);
}
   


