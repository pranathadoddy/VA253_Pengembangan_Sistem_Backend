<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "koneksi.php";

$method = $_SERVER["REQUEST_METHOD"];

$body = json_decode(file_get_contents("php://input"), true);

$conn = getConnection();
if($method === "GET"){

    $id = $_GET["id"] ?? null;

    if($id){
        $query = $conn->prepare("SELECT * FROM mahasiswa WHERE id = :id");
        $query->bindParam(":id", $id);
        $query->execute();
        $data = $query->fetch(PDO::FETCH_ASSOC);

        if(!$data){
            http_response_code(404);
            echo json_encode([
               "pesan" => "Data tidak ditemukan"
            ]);
            exit;
        }

        echo json_encode([
            "status" => "OK",
            "data" => $data
        ]);
        exit;
    }

    $query = $conn->query("SELECT * FROM mahasiswa");
    $data = $query->fetchAll(PDO::FETCH_ASSOC);

    /*
        [
            [
                "id" => 1,
                "nama" => "Doddy",
                "nim" => "1234567890",
                "prodi" => "Teknik Informatika"
            ],
            [
                "id" => 2,
                "nama" => "Budi",
                "nim" => "0987654321",
                "prodi" => "Teknik Informatika"
            ]
        ]
    */

    echo json_encode([
        "status" => "OK",
        "data" => $data
    ]);
}
else if($method === "POST"){
    $nama = $body["nama"];
    $nim = $body["nim"];
    $prodi = $body["prodi"];

    $query = $conn->prepare("INSERT INTO mahasiswa (nama, nim, prodi) VALUES (:nama, :nim, :prodi)");
    $query->bindParam(":nama", $nama);
    $query->bindParam(":nim", $nim);
    $query->bindParam(":prodi", $prodi);
    $query->execute();

    echo json_encode([
        "status" => "OK",
        "pesan" => "Data berhasil ditambahkan"
    ]);

}
else if($method === "PUT"){
    $id = $_GET["id"] ?? null;

    if(!$id){
        http_response_code(400);
        echo json_encode([
            "status" => "Bad Request",
            "pesan" => "ID harus disertakan"
        ]);
        exit;
    }

    $nama = $body["nama"];
    $nim = $body["nim"];
    $prodi = $body["prodi"];

    $query = $conn->prepare("UPDATE mahasiswa SET nama = :nama, nim = :nim, prodi = :prodi WHERE id = :id");
    $query->bindParam(":nama", $nama);
    $query->bindParam(":nim", $nim);
    $query->bindParam(":prodi", $prodi);
    $query->bindParam(":id", $id);
    $query->execute();

    echo json_encode([
        "status" => "OK",
        "pesan" => "Data berhasil diubah"
    ]);
}
else if($method === "DELETE"){
    $id = $_GET["id"] ?? null;

    if(!$id){
        http_response_code(400);
        echo json_encode([
            "status" => "Bad Request",
            "pesan" => "ID harus disertakan"
        ]);
        exit;
    }

    $query = $conn->prepare("DELETE FROM mahasiswa WHERE id = :id");
    $query->bindParam(":id", $id);
    $query->execute();

    echo json_encode([
        "status" => "OK",
        "pesan" => "Data berhasil dihapus"
    ]);
}   
else{
    http_response_code(405);
    echo json_encode([
        "status" => "Method Not Allowed"
    ]);

}