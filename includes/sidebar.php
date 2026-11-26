
<aside class="sidebar">
    <h3>Kategori</h3>
    <ul>
        <li>Teknologi</li>
        <li>Pendidikan</li>
        <li>Novel</li>
        <li>Komputer</li>
    </ul>

    <hr>

    <h3>Tambah Buku</h3>

    <form method="POST" action="index.php" class="form-buku">
        <label>Judul Buku</label>
        <input type="text" name="judul" placeholder="Masukkan judul buku" required>

        <label>Penulis</label>
        <input type="text" name="penulis" placeholder="Masukkan nama penulis" required>

        <label>Kategori</label>
        <select name="kategori">
            <option value="Teknologi">Teknologi</option>
            <option value="Pendidikan">Pendidikan</option>
            <option value="Novel">Novel</option>
            <option value="Komputer">Komputer</option>
        </select>

        <label>Tahun</label>
        <input type="number" name="tahun" placeholder="Tahun terbit" required>

        <label>Stok</label>
        <input type="number" name="stok" placeholder="Jumlah stok" required>

        <button type="submit">Tambah Buku</button>
    </form>
</aside>
