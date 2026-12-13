<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/database.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $course = trim($_POST['course']);
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    if ($title == "" || $course == "" || $deadline == "") {
        $error = "Judul, mata kuliah, dan deadline wajib diisi!";
    } else {
        $query = "INSERT INTO tasks
                  (title, description, course, deadline, status)
                  VALUES
                  (:title, :description, :course, :deadline, :status)";

        $stmt = $pdo->prepare($query);

        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':course' => $course,
            ':deadline' => $deadline,
            ':status' => $status
        ]);

        header("Location: tugas.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tugas - StudyTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="main-content">
        <h1 class="page-title">Tambah Tugas</h1>

        <div class="content-box">
            <div class="section-header">
                Form Tambah Tugas Akademik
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
                        <input type="text" name="title" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Tugas</label>
                        <textarea name="description" rows="4"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Mata Kuliah</label>
                        <input type="text" name="course" required>
                    </div>

                    <div class="form-group">
                        <label>Deadline</label>
                        <input type="date" name="deadline" required>
                    </div>

                    <div class="form-group">
                        <label>Status Tugas</label>
                        <select name="status" required>
                            <option value="Belum Dikerjakan">Belum Dikerjakan</option>
                            <option value="Sedang Dikerjakan">Sedang Dikerjakan</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-primary">
                        Simpan Tugas
                    </button>

                </form>

                <br>
                <a href="tugas.php">Kembali ke Daftar Tugas</a>

            </div>
        </div>
    </div>

</body>
</html>
