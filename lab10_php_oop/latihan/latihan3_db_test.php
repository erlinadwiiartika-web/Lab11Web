<?php
require_once __DIR__ . '/../class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.<br>";

    // Uji Insert dengan Prepared Statement
    $db->insertUser("Erlina Dwi Artika", "erlina@example.com");
    echo "Data user berhasil ditambahkan.<br>";

    // Uji Read
    $users = $db->getAllUsers();
    echo "<pre>";
    print_r($users);
    echo "</pre>";
} catch (RuntimeException $e) {
    echo "Error: " . htmlspecialchars($e->getMessage());
}
?>
