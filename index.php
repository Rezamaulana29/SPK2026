<!DOCTYPE html>
<html>
<head>
    <title>Sistem Pendukung Keputusan Pemilihan Smartphone</title>

    <meta property="og:image" content="assets/image/laptop.jpg" />
    <meta name="description" content="Sistem Pendukung Keputusan Pemilihan Smartphone berbasis metode TOPSIS">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link type="text/css" rel="stylesheet" href="assets/css/materialize.css"/>
    <link rel="stylesheet" href="assets/css/table.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="stylesheet" href="assets/css/custom.css">

    <link rel="icon" href="assets/image/favicon.png">

    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="assets/js/materialize.js"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            transition: background-color 0.3s, color 0.3s; /* Efek transisi halus */
        }

        /* =========================================
           STYLE DARK MODE 
        ========================================= */
        body.dark-mode {
            background-color: #121212 !important;
            color: #e0e0e0 !important;
        }

        body.dark-mode nav {
            background-color: #1e1e1e !important;
        }

        body.dark-mode .info-section {
            background-color: #1e1e1e !important;
        }

        body.dark-mode .info-section h5, 
        body.dark-mode .info-section p, 
        body.dark-mode .info-section i {
            color: #e0e0e0 !important;
        }

        body.dark-mode .modal {
            background-color: #1e1e1e !important;
            color: #e0e0e0 !important;
        }

        body.dark-mode .modal h4 {
            color: #90caf9 !important; /* Biru yang lebih terang untuk dark mode */
        }

        body.dark-mode .modal-footer {
            background-color: #121212 !important;
        }

        body.dark-mode .modal-footer a {
            color: #90caf9 !important;
        }

        body.dark-mode .footer-copyright {
            background-color: #121212 !important;
            color: #888 !important;
        }
        
        /* =========================================
           TOMBOL DARK MODE PROFESIONAL
        ========================================= */
        .btn-tema {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            margin-top: 10px; /* Menyesuaikan posisi vertikal di navbar */
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        /* Efek Hover Lingkaran Transparan */
        .btn-tema:hover {
            background-color: rgba(0, 0, 0, 0.05); 
        }

        body.dark-mode .btn-tema:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Transisi Ikon Memutar */
        #theme-icon {
            transition: transform 0.5s ease; 
        }

        /* Class bantuan untuk memicu rotasi dari JavaScript */
        .putar-ikon {
            transform: rotate(360deg);
        }
    </style>
</head>

<body>

<div class="navbar-fixed">
<nav>
    <div class="container">
        <div class="nav-wrapper">
            <ul class="left">
                <li><a class="active" href="index.php">HOME</a></li>
                <li><a href="rekomendasi.php">REKOMENDASI</a></li>
                <li><a href="daftar_hp.php">DAFTAR SMARTPHONE</a></li>
                <li><a href="#about">TENTANG</a></li>
            </ul>
            <ul class="right">
                <li>
                    <a id="theme-toggle" class="btn-tema" title="Ubah Tema">
                        <i class="material-icons" id="theme-icon">dark_mode</i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
</div>

<div id="index-banner" class="parallax-container">
    <div class="section no-pad-bot">
        <div class="container center">

            <h4 class="white-text" style="font-weight:600;">
                Sistem Pendukung Keputusan
            </h4>

            <h5 class="white-text" style="margin-top:10px;">
                Pemilihan Smartphone Menggunakan Metode TOPSIS
            </h5>

            <p class="white-text" style="margin-top:20px; max-width:600px; margin:auto;">
                Aplikasi berbasis web yang membantu pengguna dalam menentukan pilihan smartphone terbaik 
                secara objektif, sistematis, dan terukur berdasarkan kriteria yang telah ditentukan.
            </p>

            <br>

            <a href="rekomendasi.php" class="waves-effect waves-light btn-large">
                Mulai Rekomendasi
            </a>

        </div>
    </div>

    <div class="parallax">
        <img src="assets/image/pixel.jpg">
    </div>
</div>

<div class="info-section" style="padding-bottom: 20px;">
    <div class="container">
        <div class="section-card">

            <div class="row">

                <div class="col s12 m6">
                    <h5><i class="material-icons">info</i> Informasi Sistem</h5>
                    <p style="text-align: justify;">
                        Sistem Pendukung Keputusan (SPK) ini dikembangkan sebagai bagian dari tugas 
                        Ujian Akhir Semester (UAS) pada mata kuliah Sistem Pendukung Keputusan. 
                        Aplikasi ini bertujuan untuk membantu pengguna dalam memilih smartphone 
                        terbaik berdasarkan berbagai kriteria yang relevan.
                    </p>
                </div>

                <div class="col s12 m6">
                    <h5><i class="material-icons">insights</i> Metode TOPSIS</h5>
                    <p style="text-align: justify;">
                        Metode TOPSIS (Technique for Order Preference by Similarity to Ideal Solution) 
                        merupakan metode pengambilan keputusan multikriteria yang digunakan untuk 
                        menentukan alternatif terbaik berdasarkan kedekatannya terhadap solusi ideal positif 
                        dan jaraknya dari solusi ideal negatif.
                    </p>
                </div>

            </div>

        </div>
    </div>
</div>

<div id="about" class="modal">
    <div class="modal-content">
        <h4 style="color:#4e73df; font-weight:600;">Tentang Aplikasi</h4>

        <p>
        Aplikasi Sistem Pendukung Keputusan Pemilihan Smartphone ini dikembangkan sebagai bagian dari 
        tugas Ujian Akhir Semester (UAS) pada mata kuliah Sistem Pendukung Keputusan.

        <br><br>

        Sistem ini dirancang untuk membantu pengguna dalam menentukan pilihan smartphone terbaik 
        berdasarkan beberapa kriteria penting menggunakan metode <b>TOPSIS</b>, sehingga hasil keputusan 
        yang diperoleh bersifat objektif, terukur, dan dapat dipertanggungjawabkan secara akademik.

        <br><br>

        Pengembang aplikasi:
        <br>
        1. Reza Maulana<br>
        2. Muhammad Faisal Akbar

        <br><br>

        Diharapkan aplikasi ini dapat menjadi solusi sederhana namun efektif dalam mendukung 
        proses pengambilan keputusan berbasis teknologi informasi.
        </p>
    </div>

    <div class="modal-footer">
        <a href="#!" class="modal-close waves-effect waves-green btn-flat">Tutup</a>
    </div>
</div>

<div class="footer-copyright" style="padding: 15px 0;">
    <div class="container center">
        © 2026 Sistem Pendukung Keputusan Pemilihan Smartphone
    </div>
</div>

<script>
$(document).ready(function(){
    $('.parallax').parallax();
    $('.modal').modal();

    /* =========================================
       LOGIKA DARK MODE DENGAN LOCAL STORAGE & ANIMASI
    ========================================= */
    const body = document.body;
    const themeIcon = document.getElementById('theme-icon');
    const themeToggleBtn = document.getElementById('theme-toggle');

    // 1. Cek memori browser saat halaman dimuat
    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-mode');
        themeIcon.innerText = 'light_mode'; // Tampilkan ikon Matahari karena sedang gelap
    } else {
        themeIcon.innerText = 'dark_mode'; // Tampilkan ikon Bulan karena sedang terang
    }

    // 2. Fungsi saat tombol diklik
    themeToggleBtn.addEventListener('click', function() {
        // Tambahkan animasi putar
        themeIcon.classList.add('putar-ikon');
        
        // Hapus class putar setelah animasi selesai (0.5 detik)
        setTimeout(() => {
            themeIcon.classList.remove('putar-ikon');
        }, 500);

        // Ganti Tema
        body.classList.toggle('dark-mode');

        // Simpan ke memori dan ganti icon
        if (body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            // Jeda sangat singkat (150ms) agar ikon berganti di tengah putaran
            setTimeout(() => { themeIcon.innerText = 'light_mode'; }, 150);
        } else {
            localStorage.setItem('theme', 'light');
            setTimeout(() => { themeIcon.innerText = 'dark_mode'; }, 150);
        }
    });
});
</script>

</body>
</html>