<?php
$db = new Database();
$artikelList = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<a href="/lab10_php_oop/artikel/tambah" class="btn">+ Tambah Artikel</a>
<table class="data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tag</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($artikelList)): ?>
            <tr><td colspan="6">Belum ada data artikel.</td></tr>
        <?php else: ?>
            <?php $no = 1; foreach ($artikelList as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['judul']) ?></td>
                <td><?= htmlspecialchars($row['nama_kategori'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= htmlspecialchars($row['tag'] ?? '-') ?></td>
                <td>
                    <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$row['id'] ?>" class="btn btn-warn">Ubah</a>
                    <a href="/lab10_php_oop/artikel/hapus?id=<?= (int)$row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus artikel ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
