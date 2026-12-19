<?php

class MahasiswaController {

    private $mahasiswa;

    public function __construct($pdo) {
        $this->mahasiswa = new Mahasiswa($pdo);
    }

    public function index(){
        $data = $this->mahasiswa->getAll();
       
        view("Mahasiswa/Index", ['daftar' => $data]);
    }

    public function create(){
        view("Mahasiswa/Create");
    }

    public function store(){
        // Logic for storing mahasiswa data

        $data = $this->inputForm();

        $this->mahasiswa->create($data);

        redirect("/mahasiswa");
    }

    private function inputForm(){

        //$_POST['nama'] = "Doddy";

        return [
            'nama' => $_POST['nama'],
            'nim' => $_POST['nim'],
            'prodi' => $_POST['prodi']
        ];
    }
}