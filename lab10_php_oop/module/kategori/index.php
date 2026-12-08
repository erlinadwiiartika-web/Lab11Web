<?php
$db = new Database();
$list = $db->getAllKategori();
?>
<h2>Daftar Kategori</h2>
<a href="/lab10_php_oop/kategori/tambah" class="btn">+ Tambah Kategori</a>
<table class="data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($list as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
            <td>
                <a href="/lab10_php_oop/kategori/ubah?id=<?= (int)$row['id'] ?>" class="btn btn-warn">Ubah</a>
                <a href="/lab10_php_oop/kategori/hapus?id=<?= (int)$row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
