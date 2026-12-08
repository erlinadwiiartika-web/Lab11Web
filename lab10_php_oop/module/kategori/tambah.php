<?php
$db = new Database();
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST['nama_kategori'] ?? '');
    if ($nama === "") {
        $error = "Nama kategori wajib diisi.";
    } else {
        $db->insertKategori($nama);
        header("Location: /lab10_php_oop/kategori/index");
        exit;
    }
}
$form = new Form("", "Simpan Kategori");
$form->addField("nama_kategori", "Nama Kategori", "text", [], true);
?>
<h2>Tambah Kategori</h2>
<?php if ($error): ?><div class="alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
