<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];
            header("Location: /lab10_php_oop/dashboard/index");
            exit;
        } else {
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<h2>Login</h2>
<?php if ($pesan !== ""): ?>
    <div class="alert-error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>
<form method="post" class="oop-form">
    <table>
        <tr>
            <td><label>Email</label></td>
            <td><input type="text" name="email" required></td>
        </tr>
        <tr>
            <td><label>Password</label></td>
            <td><input type="password" name="password" style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:4px;" required></td>
        </tr>
        <tr>
            <td colspan="2"><button type="submit" class="btn-submit">Login</button></td>
        </tr>
    </table>
</form>
<p><a href="/lab10_php_oop/auth/register">Belum punya akun? Registrasi</a></p>
