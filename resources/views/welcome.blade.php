<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peduli Sekitar - XI PPLG 4 (Kelompok 3) | #SMKN4TSK</title>
    <style>
        /* Pengaturan Dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background-color: #f4f9f6;
            color: #333;
            line-height: 1.6;
        }

        /* Navigasi */
        nav {
            background-color: #1b6b50;
            color: white;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        nav .logo {
            font-size: 1.3rem;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        nav .logo span {
            background-color: #2ecc71;
            color: #0e3d2d;
            font-size: 0.8rem;
            padding: 3px 8px;
            border-radius: 6px;
            margin-left: 6px;
            vertical-align: middle;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        nav ul li a:hover {
            color: #a3e4d7;
        }

        /* Bagian Utama (Hero) */
        .hero {
            background: linear-gradient(135deg, #1b6b50, #2ecc71);
            color: white;
            text-align: center;
            padding: 80px 20px;
        }

        .hero .badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 1.1rem;
            max-width: 720px;
            margin: 0 auto 25px auto;
            opacity: 0.95;
        }

        .btn {
            background-color: white;
            color: #1b6b50;
            padding: 12px 28px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* Container Umum */
        .container {
            max-width: 1050px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        h2.section-title {
            text-align: center;
            color: #1b6b50;
            font-size: 2rem;
            margin-bottom: 10px;
        }

        p.section-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 40px;
        }

        /* Bagian Video */
        .video-wrapper {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            text-align: center;
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%; /* Rasio 16:9 */
            height: 0;
            overflow: hidden;
            border-radius: 10px;
            background: #000;
        }

        .video-container video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .caption-box {
            margin-top: 20px;
            background-color: #eef8f3;
            border-left: 4px solid #1b6b50;
            padding: 15px 20px;
            text-align: left;
            border-radius: 0 8px 8px 0;
            font-size: 0.95rem;
            color: #2c3e50;
        }

        .hashtags {
            margin-top: 10px;
            font-weight: bold;
            color: #1b6b50;
        }

        /* Bagian Gagasan & Rencana Aksi */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-top: 4px solid #2ecc71;
        }

        .card h3 {
            color: #1b6b50;
            margin-bottom: 10px;
            font-size: 1.15rem;
        }

        /* Bagian Anggota Kelompok (8 Orang) */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 20px;
        }

        .member {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }

        .member:hover {
            transform: translateY(-4px);
        }

        .avatar {
            width: 65px;
            height: 65px;
            background-color: #d1f2eb;
            color: #1b6b50;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            font-weight: bold;
            margin: 0 auto 12px auto;
        }

        .member h4 {
            color: #222;
            margin-bottom: 5px;
            font-size: 1.1rem;
        }

        .member span {
            font-size: 0.88rem;
            color: #1b6b50;
            background-color: #e8f8f5;
            padding: 4px 10px;
            border-radius: 12px;
            display: inline-block;
            font-weight: 600;
        }

        /* Footer */
        footer {
            background-color: #1b6b50;
            color: white;
            text-align: center;
            padding: 25px 20px;
            margin-top: 40px;
        }

        /* Responsif untuk HP */
        @media (max-width: 600px) {
            nav ul {
                display: none;
            }
            .hero h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>

    <!-- Menu Navigasi -->
    <nav>
        <div class="logo">🌱 Peduli Sekitar <span>#SMKN4TSK</span></div>
        <ul>
            <li><a href="#video">Video Aksi</a></li>
            <li><a href="#foto-tim">Foto Tim</a></li>
            <li><a href="#cerita">Gagasan & Rencana</a></li>
            <li><a href="#kelompok">Anggota (7)</a></li>
        </ul>
    </nav>

    <!-- Header Utama -->
    <header class="hero">
        <div class="badge">KINDNESS PROJECT • SMALL ACTS, REAL IMPACT</div>
        <h1>Peduli Sekitar</h1>
        <p>"Dengan bekerja sama menjaga kebersihan, kita dapat menciptakan sekolah yang sehat, nyaman, dan menyenangkan. Peduli sekitar dimulai dari hal kecil."</p>
        <a href="#video" class="btn">▶ Tonton Video Dokumentasi (1–3 Menit)</a>
    </header>

    <!-- Bagian Video Hasil Kelompok -->
    <section id="video" class="container">
        <h2 class="section-title">Video Dokumentasi Aksi</h2>
        <p class="section-subtitle">XI PPLG 4 • Kelompok 3 • SMK Negeri 4 Tasikmalaya</p>
        
        <div class="video-wrapper">
            <div class="video-container">
                <video controls>
                    <source src="{{ asset('images/vidio (1).mp4') }}" type="video/mp4">
                    Browser Anda tidak mendukung pemutar video.
                </video>
            </div>

            <div class="caption-box">
                <p>"Kami belajar bahwa kebaikan tidak harus besar. Melalui aksi <strong>Peduli Sekitar</strong>, kami mencoba menjawab kebutuhan kebersihan dan kenyamanan lingkungan <strong>SMK Negeri 4 Tasikmalaya</strong>. Kami belajar untuk lebih peka, bekerja sama, dan menghargai orang lain. Semoga langkah kecil ini menginspirasi kebaikan berikutnya."</p>
                <div class="hashtags">#KindnessProject #SmallActsRealImpact #SMKN4TSK #AksiKebaikan #PeduliSekitar</div>
            </div>
        </div>
    </section>

    <!-- Bagian Foto Tim Penyusun -->
    <section id="foto-tim" class="container" style="padding-top: 20px;">
        <h2 class="section-title">Tim Penyusun Proyek</h2>
        <p class="section-subtitle">Kelompok 3 • Kelas XI PPLG 4 • SMK Negeri 4 Tasikmalaya</p>

        <div style="max-width: 720px; margin: 0 auto; background: white; padding: 18px; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.08); text-align: center;">
            <img src="{{ asset('images/foto bersama.jpeg') }}" alt="Foto Bersama Kelompok 3 XI PPLG 4" style="width: 100%; max-height: 450px; object-fit: cover; border-radius: 10px;">
            <p style="margin-top: 14px; font-size: 0.95rem; color: #2c3e50;">
                <strong>Anggota Kelompok 3 (#PeduliSekitar)</strong> — Bersama menciptakan lingkungan sekolah yang bersih, sehat, dan nyaman.
            </p>
        </div>
    </section>

    <!-- Bagian Gagasan & Rencana Aksi (6 Kartu Rapi) -->
    <section id="cerita" class="container" style="padding-top: 20px;">
        <h2 class="section-title">Gagasan & Rencana Aksi</h2>
        <p class="section-subtitle">Dokumentasi proses perencanaan hingga pelaksanaan di lingkungan sekolah.</p>

        <div class="cards">
            <div class="card">
                <h3>🔍 1. Kebutuhan yang Ditemukan</h3>
                <p>Kami melihat area sekolah sering dipenuhi sampah, daun kering, debu, dan kotoran. Lantai kelas dan koridor kotor, papan tulis penuh tulisan, kaca dan meja berdebu, serta tanaman kurang terawat, sehingga suasana belajar jadi kurang nyaman.</p>
            </div>
            <div class="card">
                <h3>❤️ 2. Mengapa Perlu Diperhatikan?</h3>
                <p>Sekolah adalah tempat kita belajar setiap hari. Jika kotor, suasana menjadi tidak nyaman, tidak sehat, dan berisiko menjadi sarang kuman. Lingkungan yang bersih membuat kegiatan belajar lebih fokus dan menyenangkan.</p>
            </div>
            <div class="card">
                <h3>🧹 3. Aksi Kebaikan Nyata</h3>
                <p>Menyapu kelas, menghapus papan tulis, menyapu halaman, mengepel lantai, mengelap kaca, membersihkan meja, membuang sampah pada tempatnya, serta menanam dan merawat tanaman di sekitar sekolah.</p>
            </div>
            <div class="card">
                <h3>🏫 4. Penerima Manfaat</h3>
                <p>Lingkungan sekolah, teman-teman sekelas, guru, serta seluruh warga SMK Negeri 4 Tasikmalaya dapat merasakan suasana belajar yang lebih bersih, asri, dan nyaman.</p>
            </div>
            <div class="card">
                <h3>📍 5. Waktu & Lokasi</h3>
                <p>Dilaksanakan di lingkungan SMK Negeri 4 Tasikmalaya (area kelas, koridor, halaman, dan taman sekolah) pada waktu jam istirahat dan setelah jam pelajaran selesai.</p>
            </div>
            <div class="card">
                <h3>🛠️ 6. Alat & Perizinan</h3>
                <p>Menggunakan sapu, pel, lap kain, penghapus papan tulis, tempat sampah, ember, dan alat berkebun sederhana. Kegiatan ini telah mendapatkan izin dari guru pendamping dan piket sekolah.</p>
            </div>
        </div>
    </section>

    <!-- Bagian Anggota Kelompok 3 (8 Orang) -->
    <section id="kelompok" class="container" style="padding-top: 20px;">
        <h2 class="section-title">Anggota Kelompok 3</h2>
        <p class="section-subtitle">Kelas XI PPLG 4 • SMK Negeri 4 Tasikmalaya</p>

        <div class="team-grid">
            <div class="member">
                <div class="avatar">1</div>
                <h4>April</h4>
                <span>Menyapu halaman</span>
            </div>
            <div class="member">
                <div class="avatar">2</div>
                <h4>Aini</h4>
                <span>Mengelap kaca</span>
            </div>
            <div class="member">
                <div class="avatar">3</div>
                <h4>Anggraeni</h4>
                <span>Menanam & merawat tanaman</span>
            </div>
            <div class="member">
                <div class="avatar">4</div>
                <h4>Auliya</h4>
                <span>Membersihkan meja</span>
            </div>
            <div class="member">
                <div class="avatar">5</div>
                <h4>Putri</h4>
                <span>Menghapus papan tulis</span>
            </div>
            <div class="member">
                <div class="avatar">6</div>
                <h4>Rizka</h4>
                <span>Mengepel lantai</span>
            </div>
            <div class="member">
                <div class="avatar">7</div>
                <h4>Zahra</h4>
                <span>Menyapu kelas</span>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p><strong>KINDNESS PROJECT: SMALL ACTS, REAL IMPACT</strong> • XI PPLG 4 (Kelompok 3) • #SMKN4TSK &copy; 2026</p>
        <p style="font-size: 0.85rem; opacity: 0.85; margin-top: 5px;">Bukti Dokumentasi Aman: Foto Hasil Kegiatan, Foto Proses & Rekaman Narasi (Sudah Direncanakan)</p>
    </footer>

</body>
</html>
