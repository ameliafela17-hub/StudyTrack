<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/database.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $passwordLama = $_POST['password_lama'] ?? '';
    $passwordBaru = $_POST['password_baru'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if (empty($passwordLama) || empty($passwordBaru) || empty($konfirmasi)) {
        $pesan = "Semua kolom wajib diisi.";
    } elseif (strlen($passwordBaru) < 8) {
        $pesan = "Password baru minimal 8 karakter.";
    } elseif ($passwordBaru !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok.";
    } else {

        $query = "SELECT password FROM admins WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->execute([':id' => $_SESSION['admin_id']]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($passwordLama, $admin['password'])) {

            $passwordHash = password_hash($passwordBaru, PASSWORD_DEFAULT);

            $update = $pdo->prepare(
                "UPDATE admins SET password = :password WHERE id = :id"
            );

            $update->execute([
                ':password' => $passwordHash,
                ':id' => $_SESSION['admin_id']
            ]);

            $pesan = "Password berhasil diubah.";

        } else {
            $pesan = "Password lama yang kamu masukkan salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - StudyTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="main-content">

        <h1 class="page-title">Pengaturan</h1>

        <div class="content-box">

            <div class="section-header">
                Ganti Password Admin
            </div>

            <div style="padding: 25px;">

                <?php if (!empty($pesan)): ?>
                    <p><?= htmlspecialchars($pesan) ?></p>
                <?php endif; ?>

                <form method="POST">

                    <label>Password Lama</label><br>
                    <input type="password" name="password_lama" required>
                    <br><br>

                    <label>Password Baru</label><br>
                    <input type="password" name="password_baru"
                           minlength="8" required>
                    <br><br>

                    <label>Konfirmasi Password Baru</label><br>
                    <input type="password" name="konfirmasi_password"
                           minlength="8" required>
                    <br><br>

                    <button type="submit">Simpan Password</button>

                </form>

            </div>
        </div>

        <a href="../index.php">Kembali ke Dashboard</a>

    </div>

</body>
</html>