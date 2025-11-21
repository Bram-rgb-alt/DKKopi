<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="dashboard-wrapper">
    <div class="hero-section">
        <div class="hero-content">
            <h1>Selamat Datang di DKK Coffee, <?= session()->get('username') ?> ☕</h1>
            <p>Tempat di mana setiap tegukan kopi membawa cerita, kenyamanan, dan kehangatan. Nikmati pengalaman kopi premium di atmosfer yang hangat dan inspiratif.</p>
            <a href="#explore" class="cta-button">Jelajahi Menu Kami<?= session()->get('Products') ?></a>
        </div>
        <div class="hero-image">
            <img src="https://via.placeholder.com/500x400/543101/ffffff?text=Coffee+Shop" alt="DKK Coffee Atmosphere" />
        </div>
    </div>

    <div id="explore" class="features-grid">
        <div class="feature-card">
            <div class="icon">☕</div>
            <h3>Tentang DKK Coffee</h3>
            <p>
                DKK Coffee adalah coffee shop yang mengutamakan kualitas, kenyamanan, dan 
                pelayanan terbaik. Kami menghadirkan kopi berkualitas premium dengan 
                racikan barista profesional untuk menciptakan pengalaman minum kopi 
                yang berkesan dan autentik.
            </p>
        </div>

        <div class="feature-card">
            <div class="icon">🌟</div>
            <h3>Kualitas Rasa</h3>
            <p>
                Setiap biji kopi dipilih secara ketat, disangrai dengan standar tinggi, 
                dan diracik dengan teknik yang tepat untuk menghasilkan rasa yang 
                seimbang, aromatik, dan konsisten.  
                Mulai dari <strong>Signature Coffee Float</strong> hingga varian manual brew — semua dibuat 
                dengan ketelitian.
            </p>
        </div>

        <div class="feature-card">
            <div class="icon">🛋️</div>
            <h3>Pelayanan & Pengalaman</h3>
            <p>
                Kami percaya bahwa kenyamanan adalah bagian dari kenikmatan kopi.  
                DKK Coffee menyediakan suasana hangat, tempat duduk ergonomis, 
                area kerja yang nyaman, serta pelayanan ramah yang membuat 
                pelanggan ingin kembali lagi.
            </p>
        </div>

        <div class="feature-card">
            <div class="icon">🏆</div>
            <h3>Layanan Unggulan</h3>
            <ul>
                <li>✔ Penyajian cepat & rapi</li>
                <li>✔ Rupiah-friendly menu tanpa mengorbankan kualitas</li>
                <li>✔ Tempat nyaman untuk bekerja, belajar, atau bersantai</li>
                <li>✔ Signature drinks unik yang tidak ada di tempat lain</li>
                <li>✔ Barista berpengalaman dan komunikatif</li>
            </ul>
        </div>

        <div class="feature-card">
            <div class="icon">💡</div>
            <h3>Komitmen Kami</h3>
            <p>
                DKK Coffee berdedikasi menjadi ruang yang tidak hanya menjual kopi, 
                tetapi juga menghadirkan pengalaman. Kami terus berinovasi agar setiap 
                kunjungan pelanggan selalu punya kesan tersendiri.
            </p>
        </div>
    </div>
</div>

<!-- Modern Clean CSS -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #f9f5f0 0%, #e8d5b7 100%);
        color: #333;
        line-height: 1.6;
        overflow-x: hidden;
        scroll-behavior: smooth;
    }

    .dashboard-wrapper {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
        animation: slideIn 1s ease-out;
    }

    .hero-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: linear-gradient(135deg, #543101 0%, #8B4513 50%, #D2691E 100%);
        padding: 80px 50px;
        border-radius: 25px;
        margin-bottom: 60px;
        box-shadow: 0 25px 50px rgba(84, 49, 1, 0.4);
        color: white;
        overflow: hidden;
        position: relative;
        min-height: 400px;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
        opacity: 0.4;
        animation: float 6s ease-in-out infinite;
    }

    .hero-content {
        flex: 1;
        z-index: 2;
        animation: fadeInLeft 1s ease-out;
    }

    .hero-content h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 0 3px 6px rgba(0,0,0,0.5);
        line-height: 1.2;
    }

    .hero-content p {
        font-size: 1.2rem;
        margin-bottom: 30px;
        opacity: 0.95;
        max-width: 500px;
    }

    .cta-button {
        display: inline-block;
        background: linear-gradient(45deg, #D2691E, #CD853F);
        color: white;
        padding: 15px 35px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.4s ease;
        box-shadow: 0 6px 20px rgba(210, 105, 30, 0.5);
        position: relative;
        overflow: hidden;
    }

    .cta-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .cta-button:hover::before {
        left: 100%;
    }

    .cta-button:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 10px 30px rgba(210, 105, 30, 0.7);
    }

    .hero-image {
        flex: 1;
        text-align: center;
        z-index: 2;
        animation: fadeInRight 1s ease-out;
    }

    .hero-image img {
        max-width: 100%;
        height: auto;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(84, 49, 1, 0.4);
        transition: all 0.4s ease;
        filter: brightness(1.1);
    }

    .hero-image img:hover {
        transform: scale(1.08) rotate(1deg);
        filter: brightness(1.2);
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 40px;
        margin-top: 20px;
    }

    .feature-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 35px;
        border-radius: 25px;
        box-shadow: 0 15px 35px rgba(84, 49, 1, 0.15);
        transition: all 0.4s ease;
        text-align: center;
        position: relative;
        overflow: hidden;
        animation: fadeInUp 0.8s ease-out forwards;
        opacity: 0;
        transform: translateY(30px);
        border: 1px solid rgba(84, 49, 1, 0.1);
    }

    .feature-card:nth-child(1) { animation-delay: 0.1s; }
    .feature-card:nth-child(2) { animation-delay: 0.2s; }
    .feature-card:nth-child(3) { animation-delay: 0.3s; }
    .feature-card:nth-child(4) { animation-delay: 0.4s; }
    .feature-card:nth-child(5) { animation-delay: 0.5s; }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #543101, #8B4513, #D2691E);
        border-radius: 25px 25px 0 0;
    }

    .feature-card:hover {
        transform: translateY(-15px) scale(1.03);
        box-shadow: 0 25px 50px rgba(84, 49, 1, 0.25);
        background: rgba(255, 255, 255, 1);
    }

    .icon {
        font-size: 3.5rem;
        margin-bottom: 25px;
        display: block;
        transition: all 0.4s ease;
        filter: drop-shadow(0 2px 4px rgba(84, 49, 1, 0.2));
    }

    .feature-card:hover .icon {
        transform: scale(1.2) rotate(5deg);
        filter: drop-shadow(0 4px 8px rgba(84, 49, 1, 0.3));
    }

    .feature-card h3 {
        font-size: 1.6rem;
        font-weight: 600;
        margin-bottom: 18px;
        color: #543101;
        position: relative;
    }

    .feature-card h3::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 3px;
        background: linear-gradient(90deg, #8B4513, #D2691E);
        border-radius: 2px;
        transition: width 0.3s ease;
    }

    .feature-card:hover h3::after {
        width: 80px;
    }

    .feature-card p, .feature-card li {
        font-size: 1.05rem;
        color: #555;
        line-height: 1.7;
    }

    .feature-card ul {
        list-style: none;
        padding: 0;
        text-align: left;
        margin-top: 15px;
    }

    .feature-card li {
        margin-bottom: 10px;
        padding-left: 25px;
        position: relative;
        transition: color 0.3s ease;
    }

    .feature-card li:hover {
        color: #8B4513;
    }

    .feature-card li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: #8B4513;
        font-weight: bold;
        font-size: 1.2rem;
    }

    @keyframes slideIn {
        0% {
            opacity: 0;
            transform: translateY(50px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInLeft {
        0% {
            opacity: 0;
            transform: translateX(-50px);
        }
        100% {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes fadeInRight {
        0% {
            opacity: 0;
            transform: translateX(50px);
        }
        100% {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    @media (max-width: 768px) {
        .hero-section {
            flex-direction: column;
            text-align: center;
            padding: 50px 25px;
            min-height: auto;
        }

        .hero-content h1 {
            font-size: 2.2rem;
        }

        .hero-content p {
            font-size: 1rem;
        }

        .features-grid {
            grid-template-columns: 1fr;
            gap: 25px;
        }

        .feature-card {
            padding: 25px;
        }

        .dashboard-wrapper {
            padding: 15px;
        }
    }

    @media (max-width: 480px) {
        .hero-content h1 {
            font-size: 1.8rem;
        }

        .cta-button {
            padding: 12px 25px;
            font-size: 1rem;
        }

        .feature-card h3 {
            font-size: 1.4rem;
        }

        .icon {
            font-size: 3rem;
        }
    }
</style>

<?= $this->endSection() ?>
