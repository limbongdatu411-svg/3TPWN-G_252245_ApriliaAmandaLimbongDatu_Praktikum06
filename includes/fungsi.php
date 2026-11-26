
<?php

function labelStok($stok) {
    if ($stok > 0) {
        return "Tersedia";
    } else {
        return "Habis";
    }
}

function labelTahun(int $tahun): string {
    return $tahun . "-an";
}

function cariBuku(array $daftarBuku, string $kataKunci): array {
    if ($kataKunci == "") {
        return $daftarBuku;
    }

    return array_filter($daftarBuku, function ($data) use ($kataKunci) {
        $judul = strtolower($data["judul"]);
        $penulis = strtolower($data["penulis"]);
        $cari = strtolower($kataKunci);

        return str_contains($judul, $cari) ||
               str_contains($penulis, $cari);
    });
}

function tanggalServer() {
    return date("d-m-Y");
}

?>
