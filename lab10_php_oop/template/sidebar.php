<nav>
    <strong style="font-size:12px; text-transform:uppercase; color:#94a3b8;">Menu Utama</strong>
    <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
    <?php if (Auth::check()): ?>
        <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
    <?php endif; ?>

    <hr style="border-color:#334155; margin:15px 0;">
    <strong style="font-size:12px; text-transform:uppercase; color:#94a3b8;">Master Data</strong>
    <a href="/lab10_php_oop/kategori/index">Daftar Kategori</a>
    <?php if (Auth::check()): ?>
        <a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a>
    <?php endif; ?>

    <hr style="border-color:#334155; margin:15px 0;">
    <strong style="font-size:12px; text-transform:uppercase; color:#94a3b8;">Akun & Sesi</strong>
    <?php if (Auth::check()): ?>
        <a href="/lab10_php_oop/dashboard/index">Dashboard</a>
        <a href="/lab10_php_oop/profil/index">Profil Saya</a>
        <?php if ((Auth::user()['role'] ?? '') === 'admin'): ?>
            <a href="/lab10_php_oop/admin/kelola">Kelola Admin</a>
        <?php endif; ?>
        <a href="/lab10_php_oop/auth/logout" style="color:#fca5a5;">Logout</a>
    <?php else: ?>
        <a href="/lab10_php_oop/auth/login">Login</a>
        <a href="/lab10_php_oop/auth/register">Registrasi</a>
    <?php endif; ?>
</nav>
