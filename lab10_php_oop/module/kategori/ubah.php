<?php
$db = new Database();
$id = (int)($_GET['id'] ?? 0);
$data = $db->getKategoriById($id);
if (!$data) {
    echo "<div class='alert-error'>Kategori tidak ditemukan.</div>";
    return;
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST['nama_kategori'] ?? '');
    if ($nama !== "") {
        $db->updateKategori($id, $nama);
        header("Location: /lab10_php_oop/kategori/index");
        exit;
    }
}
$form = new Form("", "Update Kategori");
$form->addField("nama_kategori", "Nama Kategori", "text", [], true, $data['nama_kategori']);
?>
<h2>Ubah Kategori</h2>
<?php $form->displayForm(); ?>
