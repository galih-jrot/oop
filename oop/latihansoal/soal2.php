<?php
class Siswa {
    public $nama;
    public $umur;
    public $kelas;
    public $rumah;

    public function __construct($nama, $umur, $kelas,$rumah) {
        $this->nama = $nama;
        $this->umur = $umur;
        $this->kelas = $kelas;
        $this->rumah = $rumah;
    }

    public function perkenalan() {
        echo "Halo, saya {$this->nama}, umur {$this->umur} tahun, dari kelas {$this->kelas} , rumah di {$this->rumah} .<br>";
    }
}

$budi = new Siswa("Budi", 20, "10","cibogo",);
$rehan = new Siswa("Rehan", 27, "10","rancamanyar");
$dadan = new Siswa("Dadan", 17, "10","badung");
$maryana = new Siswa("Maryana", 15, "10","cibaduyut");

$budi->perkenalan();
$rehan->perkenalan();
$dadan->perkenalan();
$maryana->perkenalan();
?>
