<?php
class MataKuliah {
    public $kode;
    public $namaMK;

    function setMK($kode, $namaMK){
        $this->kode = $kode;
        $this->namaMK = $namaMK;
    }

    function getMK(){
        return "Kode: $this->kode, MK: $this->namaMK <br>";
    }
}
?>