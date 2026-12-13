<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/database.php';

$query = "SELECT title, course, deadline, status
          FROM tasks
          ORDER BY deadline ASC";

$stmt = $pdo->query($query);
$tugas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalender - StudyTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="main-content">

        <h1 class="page-title">Kalender Tugas</h1>

        <div class="content-box">

            <div class="section-header">
                Jadwal Deadline Tugas
            </div>

            <div style="padding: 25px;">

                <?php if (count($tugas) > 0): ?>

                    <div class="table-responsive">

                        <table border="1" cellpadding="10"
                               cellspacing="0" width="100%">

                            <tr>
                                <th>Tanggal Deadline</th>
                                <th>Nama Tugas</th>
                                <th>Mata Kuliah</th>
                                <th>Status</th>
                            </tr>

                            <?php foreach ($tugas as $item): ?>

                                <tr>
                                    <td>
                                        <?= htmlspecialchars($item['deadline']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($item['title']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($item['course'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($item['status']) ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </table>

                    </div>

                <?php else: ?>

                    <p>Belum ada jadwal tugas yang tersedia.</p>

                <?php endif; ?>

            </div>
        </div>

        <a href="../index.php">Kembali ke Dashboard</a>

    </div>

</body>
</html>