<?php
require 'functions.php';
requireLogin();

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM products WHERE user_id = $user_id ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Dian User Management System</title>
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
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="products.php" class="active">Produk</a></li>
                <li><a href="profile.php">Profil</a></li>
                <li><a href="change-password.php">Password</a></li>
                <li><a href="logout.php" class="logout">Logout</a></li>
            </ul>
        </aside>

        <main class="dashboard-main">
            <div class="page-title">
                <h2>📦 Kelola Produk</h2>
                <p class="welcome-text">Daftar semua produk yang Anda kelola</p>
            </div>

            <div class="quick-actions">
                <div class="action-buttons">
                    <a href="product-create.php" class="action-btn primary">
                        <span>➕</span> Tambah Produk Baru
                    </a>
                </div>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php 
                    if ($_GET['success'] == 'create') echo '✅ Produk berhasil ditambahkan!';
                    if ($_GET['success'] == 'update') echo '✅ Produk berhasil diupdate!';
                    if ($_GET['success'] == 'delete') echo '✅ Produk berhasil dihapus!';
                    ?>
                </div>
            <?php endif; ?>

            <div class="content-section">
                <div class="section-header">
                    <h3>📋 Daftar Produk</h3>
                    <span style="color: var(--text-light); font-size: 14px;">Total: <strong><?php echo mysqli_num_rows($result); ?></strong> produk</span>
                </div>
                
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Produk</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while($product = mysqli_fetch_assoc($result)): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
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
                                <td>
                                    <a href="product-edit.php?id=<?php echo $product['id']; ?>" class="btn btn-edit" style="padding: 8px 12px; margin: 2px;">✏️ Edit</a>
                                    <a href="product-delete.php?id=<?php echo $product['id']; ?>" class="btn btn-delete" style="padding: 8px 12px; margin: 2px;" onclick="return confirm('Yakin ingin menghapus produk ini?')">🗑️ Hapus</a>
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