<?php
$db = new Database();
$id = (int)($_GET['id'] ?? 0);
$data = $db->getArtikelById($id);

if (!$data) {
    echo "<div class='alert-error'>Data artikel tidak ditemukan.</div>";
    return;
}

$kategoriRows = $db->getAllKategori();
$kategoriOpts = [];
foreach ($kategoriRows as $k) {
    $kategoriOpts[$k['id']] = $k['nama_kategori'];
}

$error = "";
$judulVal = $data['judul'];
$katVal = $data['kategori_id'];
$statusVal = $data['status'];
$tagVal = array_map('trim', explode(",", (string)$data['tag']));
$isiVal = $data['isi'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judulVal = trim($_POST['judul'] ?? '');
    $katVal = (int)($_POST['kategori_id'] ?? 0);
    $statusVal = $_POST['status'] ?? 'Publish';
    $tagVal = $_POST['tag'] ?? [];
    $isiVal = trim($_POST['isi'] ?? '');

    if ($judulVal === "" || $isiVal === "") {
        $error = "Judul dan Isi artikel wajib diisi!";
    } else {
        $tagStr = implode(", ", $tagVal);
        if ($db->updateArtikel($id, $judulVal, $katVal ?: null, $statusVal, $tagStr, $isiVal)) {
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        } else {
            $error = "Gagal memperbarui artikel.";
        }
    }
}

$form = new Form("", "Update Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true, $judulVal);
$form->addField("kategori_id", "Kategori", "select", $kategoriOpts, true, $katVal);
$form->addField("status", "Status", "radio", ["Publish" => "Publish", "Draft" => "Draft"], true, $statusVal);
$form->addField("tag", "Tag", "checkbox", ["PHP" => "PHP", "OOP" => "OOP", "MVC" => "MVC", "Web" => "Web"], false, $tagVal);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $isiVal);
?>
<h2>Ubah Artikel</h2>
<?php if ($error): ?><div class="alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
