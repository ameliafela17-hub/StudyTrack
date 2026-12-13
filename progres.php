<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/database.php';

// Menghitung jumlah seluruh tugas
$totalQuery = $pdo->query("SELECT COUNT(*) FROM tasks");
$totalTugas = $totalQuery->fetchColumn();

// Menghitung tugas yang belum dikerjakan
$belumQuery = $pdo->query(
    "SELECT COUNT(*) FROM tasks WHERE status = 'Belum Dikerjakan'"
);
$belumDikerjakan = $belumQuery->fetchColumn();

// Menghitung tugas yang sedang dikerjakan
$prosesQuery = $pdo->query(
    "SELECT COUNT(*) FROM tasks WHERE status = 'Sedang Dikerjakan'"
);
$sedangDikerjakan = $prosesQuery->fetchColumn();

// Menghitung tugas yang sudah selesai
$selesaiQuery = $pdo->query(
    "SELECT COUNT(*) FROM tasks WHERE status = 'Selesai'"
);
$selesai = $selesaiQuery->fetchColumn();

// Menghitung persentase penyelesaian
$persentase = $totalTugas > 0
    ? round(($selesai / $totalTugas) * 100)
    : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progres Tugas - StudyTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="main-content">

        <h1 class="page-title">Progres Tugas</h1>

        <div class="content-box">

            <div class="section-header">
                Ringkasan Progres Belajar
            </div>

            <div class="progress-content">

                <div class="progress-total">
                    <h2>Total Tugas</h2>
                    <p><?= $totalTugas ?></p>
                </div>

                <div class="progress-cards">

                    <div class="progress-card">
                        <h3>Belum Dikerjakan</h3>
                        <p><?= $belumDikerjakan ?></p>
                    </div>

                    <div class="progress-card">
                        <h3>Sedang Dikerjakan</h3>
                        <p><?= $sedangDikerjakan ?></p>
                    </div>

                    <div class="progress-card">
                        <h3>Selesai</h3>
                        <p><?= $selesai ?></p>
                    </div>

                </div>

                <div class="progress-percentage">
                    <h3>Persentase Penyelesaian</h3>
                    <p><?= $persentase ?>%</p>
                </div>

                <div class="progress-bar">
                    <div class="progress-fill"
                         style="width: <?= $persentase ?>%;">
                    </div>
                </div>

            </div>

        </div>

        <a href="../index.php">Kembali ke Dashboard</a>

    </div>

</body>
</html>