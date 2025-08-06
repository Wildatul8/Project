<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remaja Masjid SMKN 6 Jember</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        
        :root {
            --primary: #2c786c;
            --primary-light: #57a895;
            --secondary: #004445;
            --accent: #f8b400;
            --light: #faf5e4;
            --dark: #333;
            --white: #fff;
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        h1, h2, h3, h4 {
            font-weight: 700;
            line-height: 1.2;
        }
        
        a {
            text-decoration: none;
            color: inherit;
        }
        
        img {
            max-width: 100%;
            height: auto;
            display: block;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: var(--accent);
            color: var(--dark);
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(248, 180, 0, 0.3);
        }
        
        .btn:hover {
            background-color: var(--primary);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(44, 120, 108, 0.3);
        }
        
        .section-title {
            text-align: center;
            font-size: 2.2rem;
            margin-bottom: 50px;
            color: var(--primary);
            position: relative;
            padding-bottom: 15px;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s, transform 0.8s;
        }
        
        .section-title.animate {
            opacity: 1;
            transform: translateY(0);
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--accent);
            border-radius: 2px;
        }
        
        
        header {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            padding: 15px 0;
            transition: var(--transition);
            transform: translateY(-100%);
            opacity: 0;
        }
        
        header.visible {
            transform: translateY(0);
            opacity: 1;
        }
        
        header.scrolled {
            padding: 10px 0;
            background-color: rgba(255, 255, 255, 0.98);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo img {
            height: 45px;
            width: auto;
            transition: var(--transition);
        }
        
        .logo:hover img {
            transform: rotate(10deg);
        }
        
        .logo .text .title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        .logo .text .subtitle {
            font-size: 0.8rem;
            color: var(--secondary);
        }
        
        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
        }
        
        nav ul li a {
            font-weight: 600;
            color: var(--dark);
            position: relative;
            padding: 5px 0;
            transition: var(--transition);
        }
        
        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--accent);
            transition: var(--transition);
        }
        
        nav ul li a:hover {
            color: var(--primary);
        }
        
        nav ul li a:hover::after {
            width: 100%;
        }
        
        .login-btn {
            background-color: var(--primary);
            color: var(--white);
            padding: 10px 25px;
            border-radius: 50px;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(44, 120, 108, 0.3);
        }
        
        .login-btn:hover {
            background-color: var(--secondary);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 68, 69, 0.3);
        }
        
        .mobile-menu-btn {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--primary);
            transition: var(--transition);
        }
        
        .mobile-menu-btn:hover {
            color: var(--secondary);
            transform: scale(1.1);
        }
        
        
        .hero {
            height: 100vh;
            min-height: 600px;
            background: linear-gradient(135deg, rgba(2, 116, 116, 0.8), rgba(234, 240, 240, 0.9)), url('img/img/fotoapasaja.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
            text-align: center;
            color: var(--white);
            padding-top: 80px;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, transparent 10%, rgba(0, 0, 0, 0.3) 100%);
            z-index: 0;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 1;
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 1s, transform 1s;
        }
        
        .hero.animate .hero-content {
            opacity: 1;
            transform: translateY(0);
        }
        
        .hero h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            line-height: 1.3;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }
        
        .hero p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            opacity: 0.9;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }
        
        
        .about {
            padding: 80px 0;
            background-color: var(--white);
        }
        
        .about-container {
            display: flex;
            align-items: center;
            gap: 40px;
        }
        
        .about-image {
            flex: 1;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transform: translateX(-50px);
            transition: opacity 0.8s, transform 0.8s;
        }
        
        .about-image.animate {
            opacity: 1;
            transform: translateX(0);
        }
        
        .about-image img {
            transition: transform 0.8s ease;
        }
        
        .about-image:hover img {
            transform: scale(1.05);
        }
        
        .about-text {
            flex: 1;
            opacity: 0;
            transform: translateX(50px);
            transition: opacity 0.8s, transform 0.8s;
        }
        
        .about-text.animate {
            opacity: 1;
            transform: translateX(0);
        }
        
        .about-text p {
            margin-bottom: 20px;
            font-size: 1rem;
        }
        
        
        .kegiatan {
            padding: 80px 0;
            background-color: var(--light);
        }
        
        .kegiatan-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }
        
        .kegiatan-card {
            background-color: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
            opacity: 0;
            transform: translateY(50px);
        }
        
        .kegiatan-card.animate {
            opacity: 1;
            transform: translateY(0);
        }
        
        .kegiatan-card:nth-child(1) { transition-delay: 0.1s; }
        .kegiatan-card:nth-child(2) { transition-delay: 0.2s; }
        .kegiatan-card:nth-child(3) { transition-delay: 0.3s; }
        
        .kegiatan-card:hover {
            transform: translateY(-10px) !important;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .kegiatan-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .kegiatan-card h3 {
            padding: 20px 20px 10px;
            color: var(--primary);
            font-size: 1.3rem;
        }
        
        .kegiatan-card p {
            padding: 0 20px 20px;
            color: #555;
            font-size: 0.95rem;
        }
        
        
        .agenda {
            padding: 80px 0;
            background-color: var(--white);
        }
        
        .agenda-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }
        
        .agenda-item {
            background-color: var(--light);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
            opacity: 0;
            transform: scale(0.9);
        }
        
        .agenda-item.animate {
            opacity: 1;
            transform: scale(1);
        }
        
        .agenda-item:nth-child(1) { transition-delay: 0.1s; }
        .agenda-item:nth-child(2) { transition-delay: 0.2s; }
        .agenda-item:nth-child(3) { transition-delay: 0.3s; }
        
        .agenda-item:hover {
            transform: scale(1.05) !important;
        }
        
        .agenda-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        
        .agenda-item p {
            padding: 15px;
            text-align: center;
            font-size: 0.95rem;
        }
        
        .agenda-item p strong {
            color: var(--primary);
            display: block;
            margin-bottom: 8px;
            font-size: 1.1rem;
        }
        
        
        .gallery-section {
            padding: 80px 0;
            background-color: var(--light);
        }
        
        .gallery-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
        }
        
        .gallery-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            height: 200px;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s, transform 0.6s;
        }
        
        .gallery-item.animate {
            opacity: 1;
            transform: translateY(0);
        }
        
        .gallery-item:nth-child(1) { transition-delay: 0.1s; }
        .gallery-item:nth-child(2) { transition-delay: 0.2s; }
        .gallery-item:nth-child(3) { transition-delay: 0.3s; }
        .gallery-item:nth-child(4) { transition-delay: 0.4s; }
        .gallery-item:nth-child(5) { transition-delay: 0.5s; }
        .gallery-item:nth-child(6) { transition-delay: 0.6s; }
        .gallery-item:nth-child(7) { transition-delay: 0.7s; }
        .gallery-item:nth-child(8) { transition-delay: 0.8s; }
        
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }
        
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        
        .gallery-item .caption {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 12px;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
            color: var(--white);
            font-size: 0.9rem;
            transform: translateY(100%);
            transition: var(--transition);
        }
        
        .gallery-item:hover .caption {
            transform: translateY(0);
        }
        
        
        footer {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            color: var(--white);
            text-align: center;
            padding: 40px 0 20px;
        }
        
        .footer-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .footer-logo {
            margin-bottom: 20px;
        }
        
        .footer-logo img {
            height: 60px;
            margin-bottom: 10px;
        }
        
        .footer-logo .title {
            font-size: 1.3rem;
            margin-bottom: 5px;
        }
        
        .footer-logo .subtitle {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        .footer-info {
            margin-bottom: 20px;
        }
        
        .footer-info p {
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: var(--transition);
        }
        
        .social-links a:hover {
            background-color: var(--accent);
            color: var(--dark);
            transform: translateY(-5px);
        }
        
        .copyright {
            font-size: 0.85rem;
            opacity: 0.7;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            width: 100%;
        }
        
        
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background-color: var(--primary);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            z-index: 999;
            box-shadow: 0 4px 15px rgba(44, 120, 108, 0.3);
        }
        
        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            background-color: var(--accent);
            color: var(--dark);
            transform: translateY(-5px);
        }
        
        /* Loading Animation */
        .loader-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: var(--primary);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s, visibility 0.5s;
        }
        
        .loader-wrapper.hidden {
            opacity: 0;
            visibility: hidden;
        }
        
        .loader {
            width: 60px;
            height: 60px;
            border: 5px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            border-top-color: var(--accent);
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }
        
        .loader-text {
            color: var(--white);
            font-size: 1.2rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .about-container {
                flex-direction: column;
            }
            
            .hero h2 {
                font-size: 2.2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
            
            nav {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 80%;
                max-width: 300px;
                height: calc(100vh - 80px);
                background-color: var(--white);
                box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
                transition: var(--transition);
                z-index: 999;
            }
            
            nav.active {
                left: 0;
            }
            
            nav ul {
                flex-direction: column;
                padding: 30px;
                gap: 20px;
            }
            
            .hero h2 {
                font-size: 1.8rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .section-title {
                font-size: 1.8rem;
                margin-bottom: 40px;
            }
            
            .kegiatan-container, .agenda-container {
                grid-template-columns: 1fr;
            }
            
            .gallery-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 576px) {
            .hero h2 {
                font-size: 1.6rem;
            }
            
            .btn {
                padding: 10px 25px;
                font-size: 0.9rem;
            }
            
            .section-title {
                font-size: 1.6rem;
            }
            
            .logo img {
                height: 40px;
            }
            
            .logo .text .title {
                font-size: 1rem;
            }
            
            .logo .text .subtitle {
                font-size: 0.7rem;
            }
            
            .gallery-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Loading Animation -->
    <div class="loader-wrapper" id="loader">
        <div class="loader"></div>
        <div class="loader-text">Remaja Masjid</div>
    </div>

    <!-- Header -->
    <header id="header">
        <div class="container header-container">
            <div class="logo">
                <img src="img/img/logo remas.png" alt="Logo Remaja Masjid">
                <div class="text">
                    <div class="title">Remaja Masjid</div>
                    <div class="subtitle">SMKN 6 JEMBER</div>
                </div>
            </div>
            
            <div class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </div>
            
            <nav id="navMenu">
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#kegiatan">Kegiatan</a></li>
                    <li><a href="#agenda">Agenda</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                    <li><a href="{{ route('login') }}" class="login-btn">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h2>Selamat Datang di Website Remaja Masjid SMKN 6 JEMBER</h2>
            <p>Temukan inspirasi kegiatan keagamaan, dan komunitas yang positif di sini. Bersama kita bangun generasi muda yang berakhlak mulia, cerdas, dan berwawasan luas. Mari bergabung dan berkontribusi!</p>
            <a href="#about" class="btn">Pelajari Lebih Lanjut</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <h2 class="section-title">Tentang Remaja Masjid</h2>
            <div class="about-container">
                <div class="about-image">
                    <img src="img/img/foto about.jpg" alt="Kegiatan Remaja Masjid">
                </div>
                <div class="about-text">
                    <p>
                        Organisasi Remaja Masjid SMKN 6 Jember adalah sebuah wadah yang dibentuk untuk mengelola kegiatan keagamaan, sosial, 
                        dan pengembangan karakter Islami di kalangan siswa SMKN 6 Jember. 
                    </p>
                    <p>
                        Organisasi ini menjadi sarana bagi siswa untuk belajar, berkontribusi, dan berinteraksi dalam suasana Islami, 
                        sehingga mampu mencetak generasi muda yang berakhlak mulia, berpengetahuan luas, dan berdaya saing tinggi.
                    </p>
                    <p>
                        Kami berkomitmen untuk menciptakan lingkungan yang mendukung pertumbuhan spiritual dan intelektual para remaja, 
                        serta menjadi contoh dalam berperilaku sesuai dengan nilai-nilai Islam.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Kegiatan Section -->
    <section class="kegiatan" id="kegiatan">
        <div class="container">
            <h2 class="section-title">Kegiatan Kami</h2>
            <div class="kegiatan-container">
                <!-- Kegiatan Kajian -->
                <div class="kegiatan-card">
                    <img src="img/img/kajian.jpeg" alt="Kajian Remaja Masjid">
                    <h3>Kajian </h3>
                    <p>
                    Kajian remaja masjid adalah sebuah kegiatan keagamaan yang diselenggarakan oleh komunitas 
                remaja masjid dengan tujuan memperkuat keimanan, meningkatkan pemahaman agama, dan mempererat 
                ukhuwah Islamiyah di kalangan remaja. Kegiatan ini berfokus pada pembelajaran dan diskusi berbagai 
                topik keislaman yang relevan dengan kehidupan remaja, seperti akhlak, ibadah, motivasi, dan tantangan kehidupan.

                    </p>
                </div>

                <!-- Kegiatan Hadrah -->
                <div class="kegiatan-card">
                    <img src="img/img/hadrah.jpeg" alt="Hadrah">
                    <h3> Hadrah</h3>
                    <p>
                        Hadrah adalah salah satu bentuk kesenian Islam yang memadukan lantunan syair, shalawat, dan 
                irama musik yang diiringi oleh alat pukul tradisional seperti rebana atau marawis. Hadrah sering 
                kali menjadi bagian dari kegiatan keagamaan dan kebudayaan di masyarakat, terutama di acara-acara Islami 
                seperti pengajian, peringatan Maulid Nabi, pernikahan, atau kegiatan remaja masjid.

                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Agenda Section -->
    <section class="agenda" id="agenda">
        <div class="container">
            <h2 class="section-title">Agenda Masjid</h2>
            <div class="agenda-container">
                <!-- Pondok Ramadhan -->
                <div class="agenda-item">
                    <img src="img/pondok rmdhn.jpg" alt="Pondok Ramadhan">
                    <p><strong>Pondok Ramadhan</strong> Diperingati setiap tahun pada bulan Ramadhan dengan berbagai kegiatan seperti pesantren kilat, buka bersama, dan tadarus Al-Qur'an.</p>
                </div>

                <!-- Maulid Nabi -->
                <div class="agenda-item">
                    <img src="img/hdrah.jpg" alt="Maulid Nabi">
                    <p><strong>Maulid Nabi</strong> Diperingati setiap tanggal 12 Rabiul Awal dengan berbagai kegiatan seperti pembacaan shalawat, ceramah agama, dan lomba-lomba islami.</p>
                </div>

                <!-- Isra' Mi'raj -->
                <div class="agenda-item">
                    <img src="img/img/foto agenda.jpeg" alt="Isra' Mi'raj">
                    <p><strong>Isra' Mi'raj</strong> Diperingati setiap tanggal 27 Rajab dengan pengajian khusus yang membahas peristiwa Isra' Mi'raj dan hikmahnya bagi umat Islam.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery-section" id="gallery">
        <div class="container">
            <h2 class="section-title">Galeri Kegiatan</h2>
            <div class="gallery-container">
                <div class="gallery-item">
                    <img src="img/foto-1.jpeg" alt="Kegiatan di Masjid">
                    <div class="caption">Kegiatan Kajian</div>
                </div>
                <div class="gallery-item">
                    <img src="img/foto-2.jpeg" alt="Lomba Juara 3">
                    <div class="caption"> Juara 3 Lomba Hadrah Se Kabupaten Jember</div>
                </div>
                <div class="gallery-item">
                    <img src="img/foto-3.jpeg" alt="Pertunjukan Rebana">
                    <div class="caption">Pembukaan Acara Gebyar</div>
                </div>
                <div class="gallery-item">
                    <img src="img/foto-4.jpeg" alt="Wisata Religi">
                    <div class="caption">Wisata Religi</div>
                </div>
                <div class="gallery-item">
                    <img src="img/juara 1.jpg" alt="Foto Bersama">
                    <div class="caption">Juara 1 Lomba Hadrah </div>
                </div>
                <div class="gallery-item">
                    <img src="img/foto-6.jpeg" alt="Kajian Islami">
                    <div class="caption">Khotmil Qur'an</div>
                </div>
                <div class="gallery-item">
                    <img src="img/foto-7.jpg" alt="Lomba Sholawat">
                    <div class="caption">Lomba Sholawat</div>
                </div>
                <div class="gallery-item">
                    <img src="img/isra'  mi'raj.jpg" alt="Isra' Mi'raj">
                    <div class="caption">Isra' Mi'raj</div>
                </div>
                <div class="gallery-item">
                    <img src="img/hdrah.jpg" alt="Maulid">
                    <div class="caption">Maulid Nabi</div>
                </div>
                <div class="gallery-item">
                    <img src="img/pondok rmdhn.jpg" alt="Pondok Ramadhan">
                    <div class="caption">Pondok Ramadhan</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container footer-container">
            
                
                <div class="subtitle">SMKN 6 JEMBER</div>
            </div>
            
            <div class="footer-info">
                <p><i class="fas fa-map-marker-alt"></i> Jl. PB. Sudirman, Tekoan, Tanggul Kulon, Kec.Tanggul, Kabupaten Jember, Jawa Timur.</p>
                
                
            </div>
            
            <div class="social-links">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
            </div>
            
            
        </div>
    </footer>

    <!-- Back to Top Button -->
    <div class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- JavaScript -->
    <script>
        // Loading Animation
        window.addEventListener('load', function() {
            setTimeout(function() {
                const loader = document.getElementById('loader');
                loader.classList.add('hidden');
                
                // Show header after loading
                const header = document.getElementById('header');
                header.classList.add('visible');
                
                // Animate hero section
                const hero = document.querySelector('.hero');
                hero.classList.add('animate');
            }, 1000);
        });
        
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navMenu = document.getElementById('navMenu');
        
        mobileMenuBtn.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            mobileMenuBtn.innerHTML = navMenu.classList.contains('active') 
                ? '<i class="fas fa-times"></i>' 
                : '<i class="fas fa-bars"></i>';
        });
        
        // Close mobile menu when clicking on a link
        document.querySelectorAll('#navMenu a').forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            });
        });
        
        // Header scroll effect
        const header = document.getElementById('header');
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
        
        // Back to top button
        const backToTop = document.getElementById('backToTop');
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTop.classList.add('active');
            } else {
                backToTop.classList.remove('active');
            }
        });
        
        backToTop.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Scroll animation
        function animateOnScroll() {
            const elements = document.querySelectorAll('.section-title, .about-image, .about-text, .kegiatan-card, .agenda-item, .gallery-item');
            
            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.2;
                
                if (elementPosition < screenPosition) {
                    element.classList.add('animate');
                }
            });
        }
        
        // Initial check
        animateOnScroll();
        
        // Check on scroll
        window.addEventListener('scroll', animateOnScroll);
    </script>
</body>
</html>