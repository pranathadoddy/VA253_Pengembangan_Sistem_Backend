<h1>Tambah Mahasiswa</h1>

<form action="/mahasiswa/store" method="POST">
    <label for="nama">Nama:</label>
    <input type="text" name="nama" id="nama" required><br>

    <label for="nim">NIM:</label>
    <input type="text" name="nim" id="nim" required><br>

    <label for="prodi">Prodi:</label>
    <input type="text" name="prodi" id="prodi" required><br>

    <button type="submit">Simpan</button>
</form>