<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<div class="alert-success">
    <p style="margin:0 0 8px 0;">Selamat datang, <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>.</p>
    <p style="margin:0 0 4px 0;">Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
    <p style="margin:0;">Role: <strong><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></strong></p>
</div>
<p>
    <a href="/lab10_php_oop/profil/index" class="btn">Lihat Profil</a>
    <a href="/lab10_php_oop/auth/logout" class="btn btn-danger">Logout</a>
</p>
