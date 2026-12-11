<?php

class Mahasiswa {
    public $nama = "Daffa";

    public function tampilkan_nama() {
        echo "Nama :".$this->nama;
        echo "<br>";
    }

    public function tampilkan_Alamat() {
        echo "alamat : Cikupa";
    }
}

$mhs = new mahasiswa();
$mhs->tampilkan_nama();
$mhs->tampilkan_Alamat();
?>