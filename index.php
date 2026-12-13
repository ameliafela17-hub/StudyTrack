<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - StudyTrack</title>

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
            line-height: 1.6;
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
            padding: 100px 7%;
            text-align: center;
            background: linear-gradient(135deg, #FFFFF0, #E089A5);
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 10px;
        }

        .hero h2 {
            color: #0B1A30;
            margin-bottom: 18px;
        }

        .hero p {
            max-width: 650px;
            margin: 0 auto 25px;
            font-size: 17px;
        }

        .btn {
            display: inline-block;
            background: #0B1A30;
            color: #FFFFF0;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn:hover {
            background: #78AAFA;
            color: #0B1A30;
        }

        .features {
            padding: 65px 7%;
            text-align: center;
        }

        .features h2 {
            font-size: 30px;
            margin-bottom: 30px;
        }

        .feature-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            background: white;
            padding: 30px 20px;
            border-radius: 12px;
            border: 1px solid #E089A5;
            box-shadow: 0 4px 12px rgba(11, 26, 48, 0.08);
        }

        .feature-card h3 {
            margin-bottom: 12px;
            color: #0B1A30;
        }

        .feature-card p {
            color: #444;
        }

        .about {
            background: #0B1A30;
            color: #FFFFF0;
            text-align: center;
            padding: 60px 7%;
        }

        .about h2 {
            margin-bottom: 15px;
        }

        .about p {
            max-width: 700px;
            margin: auto;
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

            .hero {
                padding: 70px 7%;
            }

            .hero h1 {
                font-size: 32px;
            }

            .feature-container {
                grid-template-columns: 1fr;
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

    <main>

        <section class="hero">
            <h1>Selamat Datang di StudyTrack!</h1>
            <h2>Study Task Manager</h2>

            <p>
                Kelola tugas kuliah dengan lebih mudah,
                teratur, dan terencana.
                StudyTrack membantu mahasiswa mencatat tugas,
                memantau deadline, dan melihat progres pengerjaan.
            </p>

            <a href="tentang.php" class="btn">Kenali StudyTrack</a>
        </section>

        <section class="features">
            <h2>Fitur StudyTrack</h2>

            <div class="feature-container">

                <div class="feature-card">
                    <h3>Manajemen Tugas</h3>
                    <p>
                        Catat dan kelola tugas kuliah agar
                        lebih terorganisir.
                    </p>
                </div>

                <div class="feature-card">
                    <h3>Kalender Deadline</h3>
                    <p>
                        Pantau jadwal deadline agar tidak
                        melewatkan batas pengumpulan tugas.
                    </p>
                </div>

                <div class="feature-card">
                    <h3>Progres Tugas</h3>
                    <p>
                        Pantau perkembangan pengerjaan tugas
                        dari awal hingga selesai.
                    </p>
                </div>

            </div>
        </section>

        <section class="about">
            <h2>Belajar Lebih Teratur Bersama StudyTrack</h2>
            <p>
                Satu tempat untuk membantu mahasiswa mengatur
                tugas kuliah dan mengelola waktu belajar.
            </p>
        </section>

    </main>

    <footer>
        <p>&copy; 2026 StudyTrack. All Rights Reserved.</p>
    </footer>

</body>
</html>