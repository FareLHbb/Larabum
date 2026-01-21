<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Larabum</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
}

body {
    background-color: #fafafa;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

.container {
    display: flex;
    max-width: 935px;
    width: 100%;
}

/* ================= MOCKUP PHONE ================= */
.phone-image {
    background-image: url('https://www.instagram.com/static/images/homepage/phones/home-phones.png/1dc085cdb87d.png');
    background-size: 468px 634px;
    background-position: center;
    height: 634px;
    width: 454px;
    margin-right: 32px;
    position: relative;
    display: none;
}

@media (min-width: 876px) {
    .phone-image {
        display: block;
    }
}

/* Alternatif posisi jika masih tidak pas */
.phone-screen {
    position: absolute;
    top: 30px; /* sesuaikan sedikit */
    left: 153px; /* sesuaikan sedikit */
    width: 246px; /* kurangi sedikit jika gambar keluar border */
    height: 535px; /* kurangi sedikit jika gambar keluar border */
    overflow: hidden;
    border-radius: 22px;
}

/* SLIDER GAMBAR */
.phone-screen img {
    position: absolute;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0;
    animation: slide 12s infinite;
}

.phone-screen img:nth-child(1) { animation-delay: 0s; }
.phone-screen img:nth-child(2) { animation-delay: 4s; }
.phone-screen img:nth-child(3) { animation-delay: 8s; }

@keyframes slide {
    0% { opacity: 0; }
    10% { opacity: 1; }
    30% { opacity: 1; }
    40% { opacity: 0; }
    100% { opacity: 0; }
}

/* ================= FORM ================= */
.form-container {
    max-width: 350px;
    width: 100%;
    margin: 0 auto;
}

.register-box {
    background-color: #fff;
    border: 1px solid #dbdbdb;
    padding: 40px;
    text-align: center;
    border-radius: 3px;
}

.logo {
    font-family: 'Billabong', cursive;
    font-size: 48px;
    margin-bottom: 15px;
    color: #262626;
}

.tagline {
    color: #8e8e8e;
    font-weight: 600;
    margin-bottom: 20px;
    line-height: 1.4;
}

.input-field {
    width: 100%;
    padding: 9px 12px;
    background-color: #fafafa;
    border: 1px solid #dbdbdb;
    border-radius: 3px;
    margin-bottom: 8px;
    font-size: 12px;
}

.input-field:focus {
    outline: none;
    border-color: #a8a8a8;
}

.register-button {
    width: 100%;
    padding: 8px;
    background-color: #0095f6;
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: 600;
    margin-top: 10px;
    cursor: pointer;
    font-size: 14px;
}

.register-button:hover {
    background-color: #0081d6;
}

.divider {
    display: flex;
    align-items: center;
    margin: 20px 0;
    font-size: 13px;
    color: #8e8e8e;
}

.divider::before,
.divider::after {
    content: "";
    flex: 1;
    border-bottom: 1px solid #dbdbdb;
}

.divider::before { margin-right: 15px; }
.divider::after { margin-left: 15px; }

.facebook-login {
    border: none;
    background: none;
    color: #385185;
    font-weight: 600;
    cursor: pointer;
    font-size: 14px;
    padding: 8px;
}

.facebook-login:hover {
    color: #2d4373;
}

.facebook-login i {
    font-size: 18px;
    margin-right: 8px;
}

/* LOGIN */
.signup-box {
    background-color: #fff;
    border: 1px solid #dbdbdb;
    text-align: center;
    padding: 20px;
    margin-top: 10px;
    border-radius: 3px;
    font-size: 14px;
    color: #262626;
}

.signup-box a {
    color: #0095f6;
    text-decoration: none;
    font-weight: 600;
}

.signup-box a:hover {
    text-decoration: underline;
}

/* ================= APP DOWNLOAD ================= */
.app-download {
    text-align: center;
    margin-top: 20px;
}

.app-download p {
    font-size: 14px;
    margin-bottom: 18px;
    color: #262626;
}

.app-buttons {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.app-buttons a {
    display: inline-block;
    height: 40px;
    transition: transform 0.2s;
}

.app-buttons a:hover {
    transform: scale(1.05);
}

.app-buttons img {
    height: 100%;
    width: auto;
}

/* FONT */
@font-face {
    font-family: 'Billabong';
    src: url('https://fonts.cdnfonts.com/s/13949/Billabong.woff') format('woff');
}

/* Responsif untuk HP */
@media (max-width: 875px) {
    .container {
        justify-content: center;
    }

    .phone-image {
        display: none;
    }
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

<div class="container">

    <!-- MOCKUP PHONE -->
    <div class="phone-image">
        <div class="phone-screen">
            <!-- Gambar-gambar yang sesuai dengan konten Instagram -->
            <img src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Foto Instagram 1">
            <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Foto Instagram 2">
            <img src="https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Foto Instagram 3">
        </div>
    </div>

    <!-- FORM -->
    <div class="form-container">
        <div class="register-box">
            <div class="logo">Larabum</div>
            <p class="tagline">Daftar untuk melihat foto dan video dari teman-teman.</p>

            <form method="POST" action="/register">
                @csrf
                <input class="input-field" name="name" placeholder="Nama lengkap" required>
                <input class="input-field" type="email" name="email" placeholder="Alamat email" required>
                <input class="input-field" type="password" name="password" placeholder="Kata sandi" required>
                <input class="input-field" type="password" name="password_confirmation" placeholder="Konfirmasi kata sandi" required>
                <button class="register-button" type="submit">Daftar</button>
            </form>

            <div class="divider">ATAU</div>

            <button class="facebook-login">
                <i class="fab fa-facebook-square"></i> Masuk dengan Facebook
            </button>
        </div>

        <div class="signup-box">
            Sudah punya akun? <a href="/login">Masuk</a>
        </div>

        <!-- APP DOWNLOAD -->
        <div class="app-download">
            <p>Unduh aplikasi.</p>
            <div class="app-buttons">
                <!-- Gambar tombol app store yang benar -->
                <a href="#" target="_blank">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="Download on App Store">
                </a>
                <a href="#" target="_blank">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Get it on Google Play">
                </a>
            </div>
        </div>
    </div>

</div>

</body>
</html>
