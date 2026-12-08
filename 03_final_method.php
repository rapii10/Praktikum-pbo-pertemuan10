<?php
class Mahasiswa {
    final public function peraturan() {
        echo "Mahasiswa wajib mengikuti ujian.<br>";
    }

    public function kegiatan() {
        echo "Mahasiswa mengikuti perkuliahan.<br>";
    }
}

class MahasiswaAktif extends Mahasiswa {
    public function kegiatan() {
        echo "Mahasiswa mengikuti organisasi.<br>";
    }
}

$objek = new MahasiswaAktif();
$objek->peraturan();
$objek->kegiatan();

// Eksperimen overriding Final Method:
// Tambahkan method peraturan() pada MahasiswaAktif untuk melihat fatal error.
// Hapus kembali method tersebut setelah pengamatan.
