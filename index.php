
<?php
require __DIR__ . '/includes/fungsi.php';

$buku = [
    ["judul" => "Clean Code", "penulis" => "Robert C. Martin", "kategori" => "Teknologi", "tahun" => 2008, "stok" => 5],
    ["judul" => "Atomic Habits", "penulis" => "James Clear", "kategori" => "Pendidikan", "tahun" => 2018, "stok" => 0],
    ["judul" => "Laskar Pelangi", "penulis" => "Andrea Hirata", "kategori" => "Novel", "tahun" => 2005, "stok" => 3],
    ["judul" => "Bumi", "penulis" => "Tere Liye", "kategori" => "Novel", "tahun" => 2014, "stok" => 2],
    ["judul" => "Negeri 5 Menara", "penulis" => "Ahmad Fuadi", "kategori" => "Pendidikan", "tahun" => 2009, "stok" => 0]
];

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $kategori = $_POST["kategori"] ?? "";
    $tahun = (int) ($_POST["tahun"] ?? 0);
    $stok = (int) ($_POST["stok"] ?? 0);

    if ($judul != "" && $penulis != "" && $tahun > 0 && $stok >= 0) {
        $buku[] = [
            "judul" => $judul,
            "penulis" => $penulis,
            "kategori" => $kategori,
            "tahun" => $tahun,
            "stok" => $stok
        ];

        $pesan = "Buku berhasil ditambahkan!";
    } else {
        $pesan = "Semua data harus diisi dengan benar!";
    }
}

$kataKunci = $_GET["cari"] ?? "";
$hasilBuku = cariBuku($buku, $kataKunci);
$jumlahBuku = count($hasilBuku);

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/sidebar.php';
?>

<h2>Daftar Buku</h2>

<?php if ($pesan != "") : ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<form method="GET" action="">
    <input type="text" name="cari"
           placeholder="Cari judul atau penulis..."
           value="<?= htmlspecialchars($kataKunci) ?>">
    <button type="submit">Cari</button>
    <a href="index.php">Reset</a>
</form>

<br>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Judul Buku</th>
        <th>Penulis</th>
        <th>Kategori</th>
        <th>Tahun</th>
        <th>Stok</th>
        <th>Status</th>
    </tr>

    <?php foreach ($hasilBuku as $index => $data) : ?>
    <tr>
        <td><?= $index + 1 ?></td>
        <td><?= htmlspecialchars($data["judul"]) ?></td>
        <td><?= htmlspecialchars($data["penulis"]) ?></td>
        <td><?= htmlspecialchars($data["kategori"] ?? "-") ?></td>
        <td><?= labelTahun($data["tahun"]) ?></td>
        <td><?= $data["stok"] ?></td>
        <td><?= labelStok($data["stok"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<p>Tanggal: <?= tanggalServer() ?></p>

<?php require __DIR__ . '/includes/footer.php'; ?>
