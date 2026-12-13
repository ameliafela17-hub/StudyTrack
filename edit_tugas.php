<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/database.php';

$error = "";
$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit((string) $id)) {
    die("ID tugas tidak valid!");
}

// Ambil data tugas berdasarkan ID
$query = "SELECT * FROM tasks WHERE id = :id";
$stmt = $pdo->prepare($query);
$stmt->execute([':id' => $id]);
$tugas = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tugas) {
    die("Tugas tidak ditemukan!");
}

// Proses perubahan data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $course = trim($_POST['course']);
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    if ($title == "" || $course == "" || $deadline == "") {
        $error = "Judul, mata kuliah, dan deadline wajib diisi!";
    } else {
        $query = "UPDATE tasks SET
                  title = :title,
                  description = :description,
                  course = :course,
                  deadline = :deadline,
                  status = :status
                  WHERE id = :id";

        $stmt = $pdo->prepare($query);

        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':course' => $course,
            ':deadline' => $deadline,
            ':status' => $status,
            ':id' => $id
        ]);

        header("Location: tugas.php");
        exit();
    }

    // Pertahankan input jika validasi gagal
    $tugas['title'] = $title;
    $tugas['description'] = $description;
    $tugas['course'] = $course;
    $tugas['deadline'] = $deadline;
    $tugas['status'] = $status;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas - StudyTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="main-content">
        <h1 class="page-title">Edit Tugas</h1>

        <div class="content-box">
            <div class="section-header">
                Form Edit Tugas Akademik
            </div>

            <div style="padding: 25px;">

                <?php if ($error != ""): ?>
                    <p class="error-message">
                        <?= htmlspecialchars($error) ?>
                    </p>
                <?php endif; ?>

                <form method="POST" class="task-form">

                    <div class="form-group">
                        <label>Judul Tugas</label>
                        <input type="text" name="title"
                            value="<?= htmlspecialchars($tugas['title']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Tugas</label>
                        <textarea name="description" rows="4"><?= htmlspecialchars($tugas['description'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Mata Kuliah</label>
                        <input type="text" name="course"
                            value="<?= htmlspecialchars($tugas['course'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Deadline</label>
                        <input type="date" name="deadline"
                            value="<?= htmlspecialchars($tugas['deadline'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Status Tugas</label>
                        <select name="status" required>
                            <option value="Belum Dikerjakan"
                                <?= $tugas['status'] == 'Belum Dikerjakan' ? 'selected' : '' ?>>
                                Belum Dikerjakan
                            </option>

                            <option value="Sedang Dikerjakan"
                                <?= $tugas['status'] == 'Sedang Dikerjakan' ? 'selected' : '' ?>>
                                Sedang Dikerjakan
                            </option>

                            <option value="Selesai"
                                <?= $tugas['status'] == 'Selesai' ? 'selected' : '' ?>>
                                Selesai
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn-primary">
                        Simpan Perubahan
                    </button>

                </form>

                <br>
                <a href="tugas.php">Kembali ke Daftar Tugas</a>

            </div>
        </div>
    </div>

</body>
</html>