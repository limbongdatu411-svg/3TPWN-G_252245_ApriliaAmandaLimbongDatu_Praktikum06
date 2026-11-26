<?php
require __DIR__ . '/includes/fungsi.php';

$buku = [
    ["judul" => "Clean Code", "penulis" => "Robert C. Martin", "tahun" => 2008, "stok" => 5],
    ["judul" => "Atomic Habits", "penulis" => "James Clear", "tahun" => 2018, "stok" => 0],
    ["judul" => "Laskar Pelangi", "penulis" => "Andrea Hirata", "tahun" => 2005, "stok" => 3],
    ["judul" => "Bumi", "penulis" => "Tere Liye", "tahun" => 2014, "stok" => 2],
    ["judul" => "Negeri 5 Menara", "penulis" => "Ahmad Fuadi", "tahun" => 2009, "stok" => 0]
];

$kataKunci = $_GET["cari"] ?? "";
$hasilBuku = cariBuku($buku, $kataKunci);
$jumlahBuku = count($hasilBuku);

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/sidebar.php';
?>

<h2>Daftar Buku</h2>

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
        <th>Tahun</th>
        <th>Stok</th>
        <th>Status</th>
    </tr>

    <?php foreach ($hasilBuku as $index => $data) : ?>
    <tr>
        <td><?= $index + 1 ?></td>
        <td><?= htmlspecialchars($data["judul"]) ?></td>
        <td><?= htmlspecialchars($data["penulis"]) ?></td>
        <td><?= labelTahun($data["tahun"]) ?></td>
        <td><?= $data["stok"] ?></td>
        <td><?= labelStok($data["stok"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<p>Tanggal: <?= tanggalServer() ?></p>

<?php require __DIR__ . '/includes/footer.php'; ?>
