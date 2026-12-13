<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan - StudyTrack</title>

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

        .content > p {
            margin-bottom: 30px;
            color: #444;
        }

        .guide-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .guide-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #E089A5;
            box-shadow: 0 4px 12px rgba(11, 26, 48, 0.08);
        }

        .guide-card h2 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .guide-card p {
            color: #444;
        }

        .login-info {
            margin-top: 30px;
            padding: 25px;
            background: #0B1A30;
            color: #FFFFF0;
            border-radius: 12px;
            text-align: center;
        }

        .login-info a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 22px;
            background: #E089A5;
            color: #0B1A30;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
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

            .guide-list {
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
        <h1>Panduan Penggunaan</h1>
        <p>Pelajari cara menggunakan fitur-fitur StudyTrack.</p>
    </section>

    <main class="content">

        <p>
            Berikut adalah panduan menggunakan fitur-fitur
            yang tersedia di StudyTrack.
        </p>

        <div class="guide-list">

            <div class="guide-card">
                <h2>1. Login Admin</h2>
                <p>
                    Admin dapat masuk melalui menu Login Admin
                    menggunakan username dan password yang
                    telah terdaftar.
                </p>
            </div>

            <div class="guide-card">
                <h2>2. Mengelola Tugas</h2>
                <p>
                    Admin dapat menambahkan tugas baru, melihat
                    daftar tugas, mengubah informasi tugas,
                    dan menghapus tugas.
                </p>
            </div>

            <div class="guide-card">
                <h2>3. Melihat Kalender</h2>
                <p>
                    Menu Kalender digunakan untuk melihat
                    daftar tugas berdasarkan tanggal deadline.
                </p>
            </div>

            <div class="guide-card">
                <h2>4. Memantau Progres Tugas</h2>
                <p>
                    Menu Progres Tugas menampilkan jumlah tugas
                    yang belum dikerjakan, sedang dikerjakan,
                    dan sudah selesai.
                </p>
            </div>

            <div class="guide-card">
                <h2>5. Mengatur Password</h2>
                <p>
                    Admin dapat mengganti password melalui
                    menu Pengaturan dengan memasukkan password
                    lama dan password baru.
                </p>
            </div>

        </div>

        <div class="login-info">
            <h2>Mulai Gunakan StudyTrack</h2>
            <p>Masuk sebagai Admin untuk mengelola tugas kuliah.</p>
            <a href="../login.php">Login Admin</a>
        </div>

    </main>

    <footer>
        <p>&copy; 2026 StudyTrack. All Rights Reserved.</p>
    </footer>

</body>
</html>