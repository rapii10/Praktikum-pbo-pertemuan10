<?php
class Mahasiswa {
    private $nama = "Andi";
    private $nilai = 85;

    public function getNama() {
        return $this->nama;
    }

    public function getNilai() {
        return $this->nilai;
    }
}

$objek = new Mahasiswa();

echo "Nama : " . $objek->getNama();
echo "<br>";
echo "Nilai : " . $objek->getNilai();

// Eksperimen akses langsung property private:
// echo $objek->nilai;
// Baris di atas akan menghasilkan error jika tanda komentarnya dihapus.
