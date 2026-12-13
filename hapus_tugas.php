<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {

    $id = $_POST['id'];

    if (ctype_digit((string) $id)) {
        $query = "DELETE FROM tasks WHERE id = :id";
        $stmt = $pdo->prepare($query);

        $stmt->execute([
            ':id' => $id
        ]);
    }
}

header("Location: tugas.php");
exit();