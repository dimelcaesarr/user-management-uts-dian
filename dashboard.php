<?php
require 'functions.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$count_query = "SELECT COUNT(*) as total FROM products WHERE user_id = $user_id";
$count_result = mysqli_query($conn, $count_query);
$total_products = mysqli_fetch_assoc($count_result)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Dian User Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="dashboard-sidebar">
            <div class="sidebar-header">
                <h3>Admin Gudang</h3>
                <span class="user-badge">Premium</span>
            </div>
            
            <ul class="sidebar-nav">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="products.php">Produk</a></li>
                <li><a href="profile.php">Profil</a></li>
                <li><a href="change-password.php">Password</a></li>
                <li><a href="logout.php" class="logout">Logout</a></li>
            </ul>
        </aside>

        <main class="dashboard-main">
            <div class="page-title">
                <h2>📊 Dashboard</h2>
                <p class="welcome-text center"><strong>KELOLA ADMIN DASHBOARD</strong>! 👋</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card-icon primary">📦</div>
                    <h3 class="stat-card-value"><?php echo $total_products; ?></h3>
                    <p class="stat-card-label">Total Produk</p>
                </div>
                
                <div class="stat-card">
                    <div class="stat-card-icon success">✅</div>
                    <h3 class="stat-card-value"><?php echo $_SESSION['status']; ?></h3>
                    <p class="stat-card-label">Status Akun</p>
                </div>
                
                <div class="stat-card">
                    <div class="stat-card-icon warning">📧</div>
                    <h3 class="stat-card-value" style="font-size: 18px;"><?php echo $_SESSION['email']; ?></h3>
                    <p class="stat-card-label">Email Terdaftar</p>
                </div>
            </div>

            <div class="quick-actions">
                <h3>⚡ Menu Cepat</h3>
                <div class="action-buttons">
                    <a href="product-create.php" class="action-btn primary">
                        <span>➕</span> Tambah Produk
                    </a>
                    <a href="products.php" class="action-btn secondary">
                        <span>📋</span> Lihat Produk
                    </a>
                    <a href="profile.php" class="action-btn secondary">
                        <span>👤</span> Edit Profil
                    </a>
                </div>
            </div>

            <div class="content-section">
                <div class="section-header">
                    <h3>🆕 Produk Terbaru</h3>
                    <a href="products.php" class="view-all">Lihat Semua →</a>
                </div>
                
                <?php
                $recent_query = "SELECT * FROM products WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5";
                $recent_result = mysqli_query($conn, $recent_query);
                
                if (mysqli_num_rows($recent_result) > 0):
                ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($product = mysqli_fetch_assoc($recent_result)): ?>
                            <tr>
                                <td><strong><?php echo $product['kode_produk']; ?></strong></td>
                                <td><?php echo $product['nama_produk']; ?></td>
                                <td><span class="badge success"><?php echo $product['kategori']; ?></span></td>
                                <td><strong>Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></strong></td>
                                <td>
                                    <?php if($product['stok'] > 10): ?>
                                        <span class="badge success"><?php echo $product['stok']; ?> unit</span>
                                    <?php elseif($product['stok'] > 0): ?>
                                        <span class="badge warning"><?php echo $product['stok']; ?> unit</span>
                                    <?php else: ?>
                                        <span class="badge danger">Habis</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📦</div>
                        <p>Belum ada produk yang ditambahkan.</p>
                        <a href="product-create.php" class="btn btn-primary">➕ Tambah Produk Pertama</a>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>