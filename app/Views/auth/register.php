<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registrasi - DKKOPI</title>

    <!-- Font Google -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Raleway:wght@500;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

    <style>
    body {
        margin: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Poppins', sans-serif;
        background:
            linear-gradient(rgba(0, 0, 0, 0.35), rgba(0, 0, 0, 0.35)),
            url('https://i.pinimg.com/1200x/01/a7/cb/01a7cbb4b7d16a5ecb203b2255359c73.jpg') center center / cover no-repeat fixed;
    }

    /* Container utama */
    .container {
        display: flex;
        width: 720px;
        height: 580px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.4);
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(8px);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .container:hover {
        transform: scale(1.01);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
    }

    /* Panel kiri (form register) */
    .form-container {
        flex: 1;
        padding: 40px 35px;
        background-color: #ffffff;
        color: #3a3a3a;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .form-container h1 {
        font-weight: 700;
        font-family: 'Raleway', sans-serif;
        margin-bottom: 25px;
        font-size: 1.6rem;
        color: #2a1c00;
        text-align: center;
    }

    /* Tombol sosial */
    .social-icons {
        margin-bottom: 20px;
        text-align: center;
    }

    .social-icons button {
        background: #f5f5f5;
        border: 1px solid #ddd;
        font-weight: 700;
        font-size: 1.2rem;
        width: 40px;
        height: 40px;
        margin-right: 10px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        justify-content: center;
        align-items: center;
    }

    .social-icons button:hover {
        background-color: #3B5313;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 4px 10px rgba(84, 49, 1, 0.4);
    }

    .form-container span {
        font-size: 12px;
        color: #777;
        margin-bottom: 20px;
        text-align: center;
        display: block;
    }

    /* Input */
    .form-container input {
        width: 100%;
        padding: 13px 10px;
        margin-bottom: 16px;
        font-size: 15px;
        border-radius: 12px;
        border: 1px solid #ccc;
        background-color: #f9f9f9;
        transition: all 0.25s ease;
        color: #2a1c00;
    }

    .form-container input::placeholder {
        color: #999;
    }

    .form-container input:hover {
        border-color: #8a6b45;
        background-color: #fffdf7;
    }

    .form-container input:focus {
        outline: none;
        border-color: #3B5313;
        background-color: #fffef8;
        box-shadow: 0 0 6px rgba(84, 49, 1, 0.4);
    }

    /* Tombol Daftar */
    .submit-btn {
        background-color: #3B5313;
        color: white;
        font-weight: 700;
        padding: 13px;
        width: 100%;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }

    .submit-btn:hover {
        background-color: #283b0aff;
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(75, 110, 35, 0.45);
    }


    /* Link login */
    .login-link {
        margin-top: 15px;
        font-size: 13px;
        color: #3B5313;
        text-align: center;
        display: block;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .login-link:hover {
        color: #3B5313;
        text-decoration: underline;
        transform: scale(1.05);
    }

    /* Panel kanan (gambar) */
    .toggle-container {
        flex: 1;
        background: url('https://i.pinimg.com/736x/ed/05/d3/ed05d3fb97bd0772d20df84efba50763.jpg') center center/cover no-repeat;
        position: relative;
        color: white;
        padding: 40px 30px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        border-top-right-radius: 20px;
        border-bottom-right-radius: 20px;
    }

    .toggle-container::before {
        content: '';
        position: absolute;
        inset: 0;
        background-color: rgba(84, 49, 1, 0.6);
        border-top-right-radius: 20px;
        border-bottom-right-radius: 20px;
        z-index: 0;
    }

    .toggle-content {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .toggle-content h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 15px;
        line-height: 1.2;
        font-family: 'Raleway', sans-serif;
    }

    .toggle-content p {
        font-size: 14px;
        line-height: 1.4;
        margin-bottom: 25px;
        max-width: 240px;
        margin-left: auto;
        margin-right: auto;
    }

    .login-btn {
        background: transparent;
        border: 1.8px solid white;
        color: white;
        padding: 10px 40px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        font-size: 14px;
        text-transform: uppercase;
        transition: all 0.3s ease;
    }

    .login-btn:hover {
        background-color: white;
        color: #543101;
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.3);
    }

    @media (max-width: 768px) {
        .container {
            flex-direction: column;
            width: 90%;
            height: auto;
        }

        .toggle-container {
            border-radius: 0 0 20px 20px;
        }
    }
    </style>
</head>

<body>
    <div class="container">

        <div class="form-container">
            <h1>REGIST DKKOPI</h1>

            <div class="social-icons">
                <button aria-label="Login with Google"><i class="fab fa-google"></i></button>
                <button aria-label="Login with Facebook"><i class="fab fa-facebook-f"></i></button>
            </div>

            <span>atau gunakan email Anda untuk pendaftaran</span>

            <form method="POST" action="<?= base_url('/register') ?>">
                <input type="text" name="username" placeholder="Nama Lengkap" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="password_confirm" placeholder="Konfirmasi Password" required>

                <button type="submit" class="submit-btn">Daftar</button>
            </form>

            <a href="<?= base_url('login') ?>" class="login-link">Sudah punya akun? Masuk di sini</a>
        </div>

        <div class="toggle-container">
            <div class="toggle-content">
                <h1>Halo, Teman!</h1>
                <p>Login dengan akun Anda dan nikmati fitur lengkap DKKOPI</p>
                <a href="<?= base_url('login') ?>">
                    <button class="login-btn" type="button">Masuk</button>
                </a>
            </div>
        </div>

    </div>
</body>

</html>