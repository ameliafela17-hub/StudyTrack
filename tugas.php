<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/database.php';

// Mengambil semua data tugas
$query = "SELECT * FROM tasks ORDER BY created_at DESC";
$stmt = $pdo->query($query);
$tugas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Saya - StudyTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        /* TOMBOL EDIT */
        .btn-edit {
            display: inline-block;
            padding: 8px 14px;
            background-color: #78AAFA;
            color: #0B1A30;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            border: none;
        }

        /* TOMBOL HAPUS */
        .btn-delete {
            display: inline-block;
            padding: 8px 14px;
            background-color: #E089A5;
            color: #0B1A30;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-edit:hover,
        .btn-delete:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>

    <div class="main-content">

        <h1 class="page-title">Tugas Saya</h1>

        <div class="content-box">

            <div class="section-header">
                Daftar Tugas Akademik
            </div>

            <div style="padding: 25px;">

                <!-- TOMBOL TAMBAH TUGAS -->
                <a href="tambah_tugas.php"
                   class="btn-primary"
                   style="text-decoration: none; display: inline-block; margin-bottom: 20px;">
                    + Tambah Tugas
                </a>

                <!-- DAFTAR TUGAS -->
                <?php if (count($tugas) > 0): ?>

                    <div class="table-responsive">

                        <table border="1" cellpadding="10" cellspacing="0" width="100%">

                            <tr>
                                <th>Judul Tugas</th>
                                <th>Mata Kuliah</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>

                            <?php foreach ($tugas as $item): ?>

                                <tr>
                                    <td>
                                        <?= htmlspecialchars($item['title']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($item['course'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($item['deadline'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($item['status']) ?>
                                    </td>

                                    <td>
                                        <a href="edit_tugas.php?id=<?= $item['id'] ?>"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="hapus_tugas.php"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus tugas ini?');"
                                              style="display: inline;">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= $item['id'] ?>">

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>

                                        </form>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </table>

                    </div>

                <?php else: ?>

                    <p>Belum ada tugas yang ditambahkan.</p>

                <?php endif; ?>

            </div>

        </div>

        <!-- KEMBALI KE DASHBOARD -->
        <a href="../index.php">Kembali ke Dashboard</a>

    </div>

</body>
</html>