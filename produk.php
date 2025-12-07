<?php
// Data produk
$produk = [
  ["nama" => "Tapai Ubi Kuning", "gambar" => "produk1.jpg", "berat" => "500 ML", "harga" => 10000],
  ["nama" => "Bolu Dam", "gambar" => "produk2.jpg", "berat" => "", "harga" => 100000],
  ["nama" => "Bolu Marmer", "gambar" => "produk3.jpg", "berat" => "", "harga" => 100000],
  ["nama" => "Bolu Nanas", "gambar" => "produk4.jpg", "berat" => "", "harga" => 120000],
  ["nama" => "Bolu Cermai", "gambar" => "produk5.jpg", "berat" => "1/2 kg", "harga" => 80000],
  ["nama" => "Bolu Mentega", "gambar" => "produk6.jpg", "berat" => "", "harga" => 80000],
  ["nama" => "Manisan Kolang Kaling Merah", "gambar" => "produk7.jpg", "berat" => "1 Kg", "harga" => 80000],
  ["nama" => "Manisan Kolang Kaling Hijau", "gambar" => "produk8.jpg", "berat" => "1 Kg", "harga" => 80000],
  ["nama" => "Manisan Pepaya", "gambar" => "produk9.jpg", "berat" => "1 kg", "harga" => 180000],
  ["nama" => "Kerupuk Népo", "gambar" => "produk10.jpg", "berat" => "1/2 Kg", "harga" => 80000]
];

// Path gambar
$prod_path = "../images/";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Produk - Rumah Kue Rita Ocik</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Quicksand:wght@400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #fff;
      --text: #5b4b46;
      --price: #d9534f;
      --border: #f6e8d6;
      --shadow: 0 4px 12px rgba(0,0,0,0.05);
      --radius: 8px;
      --font: 'Poppins', 'Quicksand', sans-serif;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: var(--font);
      background: var(--bg);
      color: var(--text);
      padding: 20px;
      line-height: 1.5;
    }
    .container { max-width: 1200px; margin: 0 auto; }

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
      gap: 24px;
    }
    .nav-list a {
      text-decoration: none;
      color: var(--text);
      font-weight: 500;
    }
    .nav-list a:hover {
      color: #c0784a;
    }

    /* Section Title */
    .section-title {
      font-size: 20px;
      font-weight: 600;
      margin-bottom: 20px;
      color: var(--text);
      text-align: center;
    }

    /* Produk Grid */
    .produk-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 20px;
    }
    .product-card {
      border: 1px solid var(--border);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
      transition: transform 0.2s ease;
    }
    .product-card:hover {
      transform: translateY(-2px);
    }
    .product-img {
      width: 100%;
      height: 160px;
      object-fit: cover;
    }
    .product-info {
      padding: 12px;
      text-align: center;
    }
    .product-name {
      font-weight: 600;
      font-size: 14px;
      margin: 6px 0;
    }
    .product-weight {
      font-size: 12px;
      color: #888;
      margin-bottom: 4px;
    }
    .product-price {
      font-weight: 600;
      color: var(--price);
      font-size: 15px;
    }

    /* Responsive */
    @media (max-width: 900px) {
      .produk-grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 600px) {
      .produk-grid { grid-template-columns: repeat(2, 1fr); }
      .product-img { height: 140px; }
      .site-header { flex-direction: column; align-items: flex-start; gap: 12px; }
      .nav-list { gap: 16px; }
    }
    @media (max-width: 400px) {
      .produk-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Header -->
    <header class="site-header">
      <div class="brand">
        <h1>Rumah Kue <span style="color:#c0784a">Rita Ocik</span></h1>
      </div>
      <nav>
        <ul class="nav-list">
          <li><a href="index.php">Home</a></li>
          <li><a href="produk.php">Produk</a></li>
          <li><a href="tentang.php">Tentang</a></li>
        </ul>
      </nav>
    </header>

    <!-- Section Title -->
    <h2 class="section-title">Produk</h2>

    <!-- Produk Grid -->
    <div class="produk-grid">
      <?php foreach($produk as $p): ?>
        <div class="product-card">
          <img src="<?php echo $prod_path . $p['gambar']; ?>" 
               alt="<?php echo htmlspecialchars($p['nama']); ?>" 
               class="product-img"
               onerror="this.src='../images/placeholder.png'">
          <div class="product-info">
            <div class="product-name"><?php echo htmlspecialchars($p['nama']); ?></div>
            <?php if (!empty($p['berat'])): ?>
              <div class="product-weight"><?php echo htmlspecialchars($p['berat']); ?></div>
            <?php endif; ?>
            <div class="product-price">Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>