<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

if(isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $tanggal = $_POST['tanggal'];
    $status = 'hilang'; // Default status
    
    // Upload foto
    $foto = '';
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "uploads/laporan/";
        if(!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $foto;
        
        if(move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            // File berhasil diupload
        } else {
            $error = "Gagal mengupload foto.";
        }
    }
    
    $query = "INSERT INTO laporan (id_user, nama, deskripsi, lokasi, tanggal, status, foto) 
              VALUES ('$id_user', '$nama', '$deskripsi', '$lokasi', '$tanggal', '$status', '$foto')";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Laporan berhasil ditambahkan!";
        header("Location: user.php");
        exit();
    } else {
        $error = "Terjadi kesalahan: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Laporan - Barang Hilang dan Ditemukan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Barang Hilang & Ditemukan</h1>
            <p>Tambah Laporan Barang Hilang</p>
        </div>
    </header>

    <nav>
        <div class="container">
            <ul>
                <li><a href="beranda.php">Beranda</a></li>
                <li><a href="user.php">Laporan Saya</a></li>
                <li><a href="tambah_laporan.php" class="active">Laporkan Barang Hilang</a></li>
                <li><a href="logout.php">Logout</a></li>
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <li><a href="index_laporan.php">Kelola Laporan</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="form-laporan">
            <h2>Tambah Laporan Barang Hilang</h2>
            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama">Nama Barang:</label>
                    <input type="text" id="nama" name="nama" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi Barang:</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label for="lokasi">Lokasi Kehilangan:</label>
                    <input type="text" id="lokasi" name="lokasi" required>
                </div>
                <div class="form-group">
                    <label for="tanggal">Tanggal Kehilangan:</label>
                    <input type="date" id="tanggal" name="tanggal" required>
                </div>
                <div class="form-group">
                    <label for="foto">Foto Barang (Opsional):</label>
                    <input type="file" id="foto" name="foto" accept="image/*">
                </div>
                <button type="submit" name="tambah" class="btn btn-primary">Tambah Laporan</button>
                <a href="user.php" class="btn btn-secondary">Batal</a>
            </form>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2023 Sistem Barang Hilang dan Ditemukan Sekolah. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php mysqli_close($conn); ?>