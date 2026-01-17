<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portofolio | safira azizah</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #fff;
        }

        header {
            padding: 30px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 24px;
            color: #00eaff;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 20px;
            font-weight: 500;
            transition: 0.3s;
        }

        nav a:hover {
            color: #00eaff;
        }

        .hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 80px 60px;
        }

        .hero-text {
            max-width: 600px;
        }

        .hero-text h2 {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .hero-text span {
            color: #00eaff;
        }

        .hero-text p {
            margin-top: 15px;
            line-height: 1.7;
            color: #ddd;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 30px;
            background: #00eaff;
            color: #000;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #00b7cc;
        }

        .hero-img {
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: #fff;
            overflow: hidden;
        }

        .hero-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        section {
            padding: 60px;
        }

        section h3 {
            font-size: 28px;
            margin-bottom: 20px;
            color: #00eaff;
        }

        .card {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 15px;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: rgba(0,0,0,0.4);
            margin-top: 40px;
            font-size: 14px;
            color: #aaa;
        }

        @media (max-width: 768px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero-img {
                margin-top: 30px;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>safira</h1>
    <nav>
        <a href="#about">Tentang</a>
        <a href="#experience">Pengalaman</a>
        <a href="#contact">Kontak</a>
    </nav>
</header>

<div class="hero">
    <div class="hero-text">
        <h2>Halo, Saya <span>safira azizah</span></h2>
        <p>
            Mahasiswa S1 Universitas Djuanda, lulusan pondok pesantren Al-Amien prenduan, sumenep-madura
            Memiliki minat di bidang teknologi, dan pengolahan data, dan pengembangan data
        </p>
        <a href="#contact" class="btn">Hubungi Saya</a>
    </div>

    <div class="hero-img">
        <!-- Ganti foto.jpg dengan foto kamu -->
        <img src="img/vira.jpg.jpeg" alt="Foto vira">
    </div>
</div>

<section id="about">
    <h3>Tentang Saya</h3>
    <div class="card">
        Saya adalah pribadi yang bertanggung jawab, mudah belajar hal baru, 
        dan terbiasa bekerja secara tim mau pun individu, Tentang Saya
Nama saya Safira Azizah. Saya adalah seorang mahasiswa yang sedang menempuh pendidikan di bidang teknologi informasi. Saya memiliki ketertarikan pada dunia komputer, pemrograman, dan pengembangan aplikasi.
Saya senang belajar hal baru, terutama yang berkaitan dengan teknologi dan pengembangan web. Dalam proses belajar, saya terbiasa mengerjakan tugas secara mandiri maupun kelompok dan berusaha menyelesaikannya dengan tanggung jawab.
Saya berharap ilmu yang saya pelajari dapat bermanfaat di masa depan dan membantu saya berkembang menjadi pribadi yang lebih baik, baik secara akademik maupun profesional.

    </div>
</section>

<section id="experience">
    <h3>Pengalaman</h3>
    <div class="card">📌 membuat laravel</div>
    <div class="card">📌 mengelola linux</div>
    <div class="card">📌  membuat web</div>
</section>

<section id="contact">
    <h3>Kontak</h3>
    <div class="card">
        @if(session('success'))
            <div style="background: rgba(0,255,170,0.08); padding:10px; border-radius:8px; color:#bfffdc; margin-bottom:10px;">{{ session('success') }}</div>
        @endif

        <form action="/contact" method="POST">
            @csrf
            <div style="margin-bottom:10px;">
                <label for="name">Nama</label><br>
                <input type="text" name="name" id="name" required placeholder="Nama lengkap" style="width:100%; padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.1); background:transparent; color:#fff;"> 
            </div>

            <div style="margin-bottom:10px;">
                <label for="email">Email</label><br>
                <input type="email" name="email" id="email" required placeholder="email@contoh.com" style="width:100%; padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.1); background:transparent; color:#fff;"> 
            </div>

            <div style="margin-bottom:10px;">
                <label for="message">Pesan</label><br>
                <textarea name="message" id="message" rows="5" required placeholder="Tulis pesan Anda..." style="width:100%; padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.1); background:transparent; color:#fff;"></textarea>
            </div>

            <button type="submit" class="btn">Kirim Pesan</button>
        </form>
    </div>
</section>

<footer>
    © 2025 safira azizah | Web Portofolio
</footer>

</body>
</html>