<h2>Daftar Mahasiswa</h2>

<a href="/mahasiswa/create">Tambah Mahasiswa</a>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Prodi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($daftar as $mahasiswa): ?>
            <tr>
                <td><?php echo $mahasiswa['id']; ?></td>
                <td><?php echo $mahasiswa['nama']; ?></td>
                <td><?php echo $mahasiswa['nim']; ?></td>
                <td><?php echo $mahasiswa['prodi']; ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>