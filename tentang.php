<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Tentang Kami - Rumah Kue Rita Ocik</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Quicksand:wght@400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f5f5f5;
      --text: #333;
      --accent: #c0784a;
      --font: 'Poppins', 'Quicksand', sans-serif;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: var(--font);
      background: var(--bg);
      color: var(--text);
      padding: 40px 20px;
      line-height: 1.6;
      text-align: center;
    }
    .container {
      max-width: 600px;
      margin: 0 auto;
    }

    /* Header */
    .site-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 0;
      border-bottom: 1px solid #eee;
      margin-bottom: 24px;
    }
    .brand h1 {
      font-size: 18px;
      font-weight: 600;
    }
    .nav-list {
      list-style: none;
      display: flex;
      gap: 20px;
    }
    .nav-list a {
      text-decoration: none;
      color: var(--text);
      font-weight: 500;
    }
    .nav-list a:hover,
    .nav-list a.active {
      color: var(--accent);
    }

    /* Logo */
    .logo {
      width: 120px;
      height: 120px;
      object-fit: contain;
      margin: 0 auto 24px;
      display: block;
    }

    /* Welcome Text */
    .welcome-text {
      font-size: 16px;
      margin-bottom: 24px;
      line-height: 1.5;
    }

    /* Divider */
    .divider {
      width: 80px;
      height: 2px;
      background: #ccc;
      margin: 24px auto;
    }

    /* Address */
    .address {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      font-size: 16px;
      margin: 20px 0;
    }

    /* Social Icons */
    .social-icons {
      display: flex;
      justify-content: center;
      gap: 28px;
      margin-top: 24px;
    }
    .social-icon {
      width: 48px;
      height: 48px;
      transition: transform 0.2s ease;
    }
    .social-icon:hover {
      transform: scale(1.15);
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Header -->
    <header class="site-header">
      <div class="brand">
        <h1>Rumah Kue <span style="color:var(--accent)">Rita Ocik</span></h1>
      </div>
      <nav>
        <ul class="nav-list">
          <li><a href="index.php">Home</a></li>
          <li><a href="produk.php">Produk</a></li>
          <li><a href="tentang.php" class="active">Tentang</a></li>
        </ul>
      </nav>
    </header>

    <!-- Logo -->
    <img src="../images/logo.png" alt="Logo Rumah Kue Rita Ocik" class="logo">

    <!-- Welcome Text -->
    <div class="welcome-text">
      <strong>Selamat datang di Rumah Kue Rita Ocik!</strong><br>
      Kami menghadirkan berbagai olahan manis yang dibuat dengan sepenuh hati dan bahan-bahan berkualitas. Setiap sajian kami diracik tanpa pengawet, menghadirkan cita rasa alami yang lembut, lezat, dan selalu membuat Anda ingin menikmatinya kembali.
    </div>

    <!-- Divider -->
    <div class="divider"></div>

    <!-- Address -->
    <div class="address">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z" fill="#888"/>
      </svg>
      Jln. Mesjid Kelapapati Tengah
    </div>

    <!-- Social Icons -->
<div class="social-icons">
  <!-- WhatsApp -->
  <a href="https://wa.me/6282275002984" target="_blank" title="WhatsApp">
    <img src="../images/whatsapp.jpg" alt="WhatsApp" class="social-icon">
  </a>

  <!-- Facebook -->
  <a href="https://www.facebook.com/share/1ANBzaH1sB/" target="_blank" title="Facebook">
    <svg class="social-icon" viewBox="0 0 24 24" fill="#1877F2">
      <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.314 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
    </svg>
  </a>

  <!-- Google Maps -->
  <a href="https://maps.app.goo.gl/CfkVz8H8xHCQgof68" target="_blank" title="Google Maps">
    <svg class="social-icon" viewBox="0 0 24 24" fill="#EA4335">
      <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"/>
    </svg>
  </a>
</div>