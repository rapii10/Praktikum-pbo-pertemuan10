<?php
final class Kendaraan {
    public function berjalan() {
        echo "Kendaraan sedang berjalan";
    }
}

$objek = new Kendaraan();
$objek->berjalan();

// Eksperimen pewarisan Final Class:
// Hapus tanda komentar pada kode di bawah untuk melihat fatal error.
// class Mobil extends Kendaraan {}
