<?php $user = Auth::user(); ?>
<h2>Profil Pengguna</h2>
<table class="data-table" style="max-width: 550px;">
    <tr>
        <th width="35%">ID Pengguna</th>
        <td><?= htmlspecialchars((string) $user["id"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Nama Lengkap</th>
        <td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Role Hak Akses</th>
        <td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
</table>
