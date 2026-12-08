<?php
class Pegawai {
    private $nip;
    private $nama;

    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    final public function getNip() {
        return $this->nip;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function hitungGaji() {
        return 0;
    }
}

class PegawaiTetap extends Pegawai {
    public function hitungGaji() {
        return 6000000;
    }
}

class PegawaiKontrak extends Pegawai {
    public function hitungGaji() {
        return 4000000;
    }
}

final class LaporanPegawai {
    public function tampilkan(Pegawai $pegawai, $jenis) {
        echo "NIP : " . $pegawai->getNip() . "<br>";
        echo "Nama : " . $pegawai->getNama() . "<br>";
        echo "Jenis : " . $jenis . "<br>";
        echo "Gaji : Rp " . number_format($pegawai->hitungGaji(), 0, ',', '.');
        echo "<hr>";
    }
}

$dataPegawai = [
    ["objek" => new PegawaiTetap("P001", "Andi"), "jenis" => "Tetap"],
    ["objek" => new PegawaiKontrak("P002", "Siti"), "jenis" => "Kontrak"],
    ["objek" => new PegawaiTetap("P003", "Budi"), "jenis" => "Tetap"]
];

$laporan = new LaporanPegawai();

foreach ($dataPegawai as $data) {
    $laporan->tampilkan($data["objek"], $data["jenis"]);
}
