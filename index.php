<?php
// index.php
// Data produk (ubah nama file gambar sesuai file di folder img/products/)
$produk = [
  ["nama" => "Tapai Ubi Kuning", "gambar" => "produk1.jpg"],
  ["nama" => "Bolu Dam", "gambar" => "produk2.jpg"],
  ["nama" => "Bolu Marmer", "gambar" => "produk3.jpg"],
  ["nama" => "Bolu Nanas", "gambar" => "produk4.jpg"]
];

// Path dasar untuk gambar
$prod_path = "../images//";
$banner_path = "../images/banner.png";
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Rumah Kue Rita Ocik</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Quicksand:wght@300;400;600&display=swap" rel="stylesheet">

  <!-- CSS -->
  <link rel="stylesheet" href="../css/style.css">

  <!-- Optional: favicon -->
  <link rel="icon" href="img/favicon.png" />
</head>
<body>
  <!-- Header / Navbar -->
  <header class="site-header">
    <div class="container header-inner">
      <div class="brand">
        <img src="img/logo.png" alt="Logo" class="logo" onerror="this.style.display='none'">
        <div class="brand-text">
          <h1>Rumah Kue <span>Rita Ocik</span></h1>
          <small class="sr-only">Toko Kue</small>
        </div>
      </div>

     <nav class="navbar">
  <ul class="nav-list">
    <li><a href="index.php">Home</a></li>
    <li><a href="produk.php">Produk</a></li>
    <li><a href="tentang.php">Tentang</a></li>
  </ul>
</nav>
  </header>

 <!-- Hero / Banner -->
<section class="hero">
  <div class="container">
    <div class="hero-inner">
      <!-- Gunakan elemen img langsung -->
      <img src="<?php echo $banner_path; ?>" alt="Rumah Kue Rita Ocik" class="hero-img">
    </div>
  </div>
</section>

  <!-- Produk Terlaris -->
<section class="produk-section">
  <div class="container">
    <h3 class="section-title">Produk Terlaris</h3>

    <div class="produk-grid">
      <?php foreach($produk as $p): ?>
        <div class="card">
          <div class="card-img">
            <img src="<?php echo $prod_path . $p['gambar']; ?>" alt="<?php echo htmlspecialchars($p['nama']); ?>" onerror="this.src='../images/placeholder.png'">
          </div>
          <div class="card-body">
            <p class="product-name"><?php echo htmlspecialchars($p['nama']); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

  <!-- Footer simple -->
  <footer class="site-footer">
    <div class="container">
      <p>© <?php echo date("Y"); ?> Rumah Kue Rita Ocik — Semua hak cipta.</p>
    </div>
  </footer>

  <!-- Minimal JS for mobile menu / dropdown if needed -->
  <script>
    // Klik di luar dropdown tutup (jika kamu implement dropdown toggle)
    document.addEventListener('click', function(e){
      // basic: nothing special for now; dropdown handled by CSS :hover on desktop
    });
  </script>
</body>
</html>
