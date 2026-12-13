<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - StudyTrack</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #FFFFF0;
            color: #0B1A30;
            line-height: 1.7;
        }

        header {
            background: #0B1A30;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: #FFFFF0;
            font-size: 27px;
            font-weight: bold;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 22px;
        }

        nav a {
            color: #FFFFF0;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            color: #E089A5;
        }

        .hero {
            background: linear-gradient(135deg, #FFFFF0, #E089A5);
            text-align: center;
            padding: 65px 7%;
        }

        .hero h1 {
            font-size: 38px;
            margin-bottom: 10px;
        }

        .content {
            max-width: 1000px;
            margin: auto;
            padding: 55px 25px;
        }

        .content h2 {
            margin-bottom: 12px;
            color: #0B1A30;
        }

        .content p {
            margin-bottom: 30px;
            color: #444;
        }

        .feature-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .feature-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #E089A5;
            box-shadow: 0 4px 12px rgba(11, 26, 48, 0.08);
        }

        .feature-card h3 {
            margin-bottom: 8px;
        }

        .feature-card p {
            margin-bottom: 0;
        }

        footer {
            background: #E089A5;
            color: #0B1A30;
            text-align: center;
            padding: 20px;
        }

        @media (max-width: 768px) {
            header {
                justify-content: center;
                text-align: center;
            }

            nav {
                justify-content: center;
                gap: 15px;
            }

            .feature-list {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">StudyTrack</div>

        <nav>
            <a href="index.php">Beranda</a>
            <a href="tentang.php">Tentang</a>
            <a href="panduan.php">Panduan</a>
            <a href="../login.php">Login Admin</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Tentang StudyTrack</h1>
        <p>Mengenal lebih dekat Study Task Manager.</p>
    </section>

    <main class="content">

        <h2>Apa Itu StudyTrack?</h2>
        <p>
            StudyTrack merupakan aplikasi berbasis web yang dirancang
            untuk membantu mahasiswa mengelola tugas kuliah secara
            lebih teratur dan terencana.
        </p>

        <h2>Tujuan StudyTrack</h2>
        <p>
            StudyTrack bertujuan membantu mahasiswa mencatat tugas,
            mengatur deadline, serta memantau perkembangan pengerjaan
            tugas dalam satu platform.
        </p>

        <h2>Fitur Utama StudyTrack</h2>

        <div class="feature-list">

            <div class="feature-card">
                <h3>Manajemen Tugas</h3>
                <p>Mencatat dan mengelola tugas kuliah.</p>
            </div>

            <div class="feature-card">
                <h3>Kalender Deadline</h3>
                <p>Melihat jadwal deadline tugas.</p>
            </div>

            <div class="feature-card">
                <h3>Progres Tugas</h3>
                <p>Memantau perkembangan pengerjaan tugas.</p>
            </div>

            <div class="feature-card">
                <h3>Pengaturan Admin</h3>
                <p>Mengelola pengaturan akun Admin.</p>
            </div>

        </div>

    </main>

    <footer>
        <p>&copy; 2026 StudyTrack. All Rights Reserved.</p>
    </footer>

</body>
</html>