<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_laporan = $_GET['id'];
$id_user = $_SESSION['id_user'];

// Cek apakah laporan milik user atau user adalah admin
$query_check = "SELECT * FROM laporan WHERE id_laporan = $id_laporan";
$result_check = mysqli_query($conn, $query_check);

if(mysqli_num_rows($result_check) == 0) {
    header("Location: user.php");
    exit();
}

$laporan = mysqli_fetch_assoc($result_check);

// Jika bukan admin dan bukan pemilik laporan, redirect
if($_SESSION['role'] != 'admin' && $laporan['id_user'] != $id_user) {
    header("Location: user.php");
    exit();
}

if(isset($_POST['edit'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status']; // SEMUA USER bisa edit status
    
    // Upload foto baru jika ada
    $foto = $laporan['foto'];
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "uploads/laporan/";
        if(!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        // Hapus foto lama jika ada
        if(!empty($foto) && file_exists($target_dir . $foto)) {
            unlink($target_dir . $foto);
        }
        
        $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $foto;
        
        move_uploaded_file($_FILES['foto']['tmp_name'], $target_file);
    }
    
    $query = "UPDATE laporan SET 
              nama = '$nama', 
              deskripsi = '$deskripsi', 
              lokasi = '$lokasi', 
              tanggal = '$tanggal', 
              status = '$status', 
              foto = '$foto' 
              WHERE id_laporan = $id_laporan";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Laporan berhasil diupdate!";
        if($_SESSION['role'] == 'admin') {
            header("Location: index_laporan.php");
        } else {
            header("Location: user.php");
        }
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
    <title>Edit Laporan - Barang Hilang dan Ditemukan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Barang Hilang & Ditemukan</h1>
            <p>Edit Laporan Barang Hilang</p>
        </div>
    </header>

    <nav>
        <div class="container">
            <ul>
                <li><a href="beranda.php">Beranda</a></li>
                <li><a href="user.php">Laporan Saya</a></li>
                <li><a href="tambah_laporan.php">Laporkan Barang Hilang</a></li>
                <li><a href="logout.php">Logout</a></li>
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <li><a href="index_laporan.php">Kelola Laporan</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="form-laporan">
            <h2>Edit Laporan Barang Hilang</h2>
            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama">Nama Barang:</label>
                    <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($laporan['nama']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi Barang:</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" required><?php echo htmlspecialchars($laporan['deskripsi']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="lokasi">Lokasi Kehilangan:</label>
                    <input type="text" id="lokasi" name="lokasi" value="<?php echo htmlspecialchars($laporan['lokasi']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="tanggal">Tanggal Kehilangan:</label>
                    <input type="date" id="tanggal" name="tanggal" value="<?php echo $laporan['tanggal']; ?>" required>
                </div>
                
                <!-- SEMUA USER bisa edit status -->
                <div class="form-group">
                    <label for="status">Status:</label>
                    <select id="status" name="status">
                        <option value="hilang" <?php echo $laporan['status'] == 'hilang' ? 'selected' : ''; ?>>Hilang</option>
                        <option value="ditemukan" <?php echo $laporan['status'] == 'ditemukan' ? 'selected' : ''; ?>>Ditemukan</option>
                        <option value="selesai" <?php echo $laporan['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="foto">Foto Barang:</label>
                    <input type="file" id="foto" name="foto" accept="image/*">
                    <?php if(!empty($laporan['foto'])): ?>
                        <p>Foto saat ini: <a href="uploads/laporan/<?php echo $laporan['foto']; ?>" target="_blank">Lihat</a></p>
                    <?php endif; ?>
                </div>
                <button type="submit" name="edit" class="btn btn-primary">Update Laporan</button>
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