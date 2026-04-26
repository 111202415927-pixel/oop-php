<?php
include "Mahasiswa.php";

class MahasiswaTransfer extends Mahasiswa {
    public $nilai;

    function __construct($nilai){
        $this->nilai = $nilai;
        $this->status = "Tidak Aktif";
    }

    function getData(){
        return "NIM: $this->nim, Status: $this->status, Nilai: "
            . implode(",", $this->nilai) . "<br>";
    }
}
?>