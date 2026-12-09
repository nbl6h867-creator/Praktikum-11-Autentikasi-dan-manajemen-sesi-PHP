<?php
if (Auth::check()) {
    header("Location: /Lab10Web_php_oop/dashboard/index");
    exit;
}

$pesan = "";
$tipePesan = "gagal";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    $pesan = "Registrasi berhasil. Silakan login.";
                    $tipePesan = "sukses";
                } else {
                    $pesan = "Registrasi gagal.";
                }
            }
            $db->close();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>

<h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ""): ?>
    <div class="alert alert-<?= $tipePesan ?>">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </div>
<?php endif; ?>

<form method="post" class="form-auth">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password (minimal 8 karakter)</label>
    <input type="password" name="password" minlength="8" required>

    <label>Konfirmasi Password</label>
    <input type="password" name="konfirmasi" minlength="8" required>

    <button type="submit">Daftar</button>
</form>
<p><a href="/Lab10Web_php_oop/auth/login">Sudah punya akun? Login</a></p>