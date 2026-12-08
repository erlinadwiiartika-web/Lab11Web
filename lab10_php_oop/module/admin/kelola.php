<?php
Auth::requireRole('admin');
$db = new Database();
$users = $db->query("SELECT id, nama, email, role FROM users ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
?>
<h2>Kelola Pengguna (Khusus Admin)</h2>
<p>Halaman ini dilindungi dengan <code>Auth::requireRole('admin')</code>.</p>
<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= (int) $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
