<?php
require 'functions.php';
requireLogin();

$error = '';
$success = '';
$user_id = $_SESSION['user_id'];

// Ambil data user
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = sanitize($_POST['nama_lengkap']);
    $email = sanitize($_POST['email']);
    
    if (empty($nama_lengkap) || empty($email)) {
        $error = 'Nama lengkap dan email harus diisi!';
    } elseif (!validateEmail($email)) {
        $error = 'Format email tidak valid!';
    } else {
        // Cek apakah email sudah digunakan user lain
        $check_query = "SELECT id FROM users WHERE email = '$email' AND id != $user_id";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = 'Email sudah digunakan oleh user lain!';
        } else {
            $update_query = "UPDATE users SET nama_lengkap = '$nama_lengkap', email = '$email' WHERE id = $user_id";
            
            if (mysqli_query($conn, $update_query)) {
                $_SESSION['nama_lengkap'] = $nama_lengkap;
                $_SESSION['email'] = $email;
                $success = 'Profil berhasil diupdate!';
                $user['nama_lengkap'] = $nama_lengkap;
                $user['email'] = $email;
            } else {
                $error = 'Gagal update profil: ' . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Dian User Management System</title>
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
                <li><a href="products.php">Produk</a></li>
                <li><a href="profile.php" class="active">Profil</a></li>
                <li><a href="change-password.php">Password</a></li>
                <li><a href="logout.php" class="logout">Logout</a></li>
            </ul>
        </aside>

        <main class="dashboard-main">
            <div class="page-title">
                <h2>👤 Profil Saya</h2>
                <p class="welcome-text">Kelola informasi akun Anda</p>
            </div>

            <div class="content-section">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" 
                               value="<?php echo $user['nama_lengkap']; ?>" required placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo $user['email']; ?>" required placeholder="nama@email.com">
                        <span class="help-text">Email digunakan untuk login</span>
                    </div>

                    <div class="form-group">
                        <label>Status Akun</label>
                        <input type="text" value="<?php echo $user['status']; ?>" disabled style="background: #f3f4f6; cursor: not-allowed;">
                    </div>

                    <div class="form-group">
                        <label>Terdaftar Sejak</label>
                        <input type="text" value="<?php echo date('d F Y', strtotime($user['created_at'])); ?>" disabled style="background: #f3f4f6; cursor: not-allowed;">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                        <a href="dashboard.php" class="btn">← Kembali</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>