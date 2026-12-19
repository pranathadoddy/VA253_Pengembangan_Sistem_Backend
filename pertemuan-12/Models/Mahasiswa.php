<?php

class Mahasiswa {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(){
        $stmt = $this->pdo->query("SELECT * FROM mahasiswa");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function create($data){
        $stmt = $this->pdo->prepare("INSERT INTO mahasiswa (nama, nim, prodi) VALUES (:nama, :nim, :prodi)");
        $stmt->bindParam(':nama', $data['nama']);
        $stmt->bindParam(':nim', $data['nim']);
        $stmt->bindParam(':prodi', $data['prodi']);
        return $stmt->execute();
    }
}