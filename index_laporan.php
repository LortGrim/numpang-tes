<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Ambil semua data laporan
$query = "SELECT l.*, u.nama as nama_pelapor FROM laporan l 
          JOIN user u ON l.id_user = u.id_user 
          ORDER BY l.tanggal DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Laporan - Barang Hilang dan Ditemukan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Barang Hilang & Ditemukan</h1>
            <p>Kelola Semua Laporan Barang Hilang</p>
        </div>
    </header>

    <nav>
        <div class="container">
            <ul>
                <li><a href="beranda.php">Beranda</a></li>
                <li><a href="user.php">Laporan Saya</a></li>
                <li><a href="tambah_laporan.php">Laporkan Barang Hilang</a></li>
                <li><a href="index_laporan.php" class="active">Kelola Laporan</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="admin-laporan">
            <h2>Kelola Semua Laporan</h2>
            
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            
            <?php if(mysqli_num_rows($result) > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Deskripsi</th>
                                <th>Lokasi</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Pelapor</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($row['deskripsi']); ?></td>
                                    <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($row['tanggal'])); ?></td>
                                    <td><span class="status <?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                    <td><?php echo htmlspecialchars($row['nama_pelapor']); ?></td>
                                    <td>
                                        <a href="edit_laporan.php?id=<?php echo $row['id_laporan']; ?>" class="btn btn-edit">Edit</a>
                                        <a href="hapus_laporan.php?id=<?php echo $row['id_laporan']; ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus laporan ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="no-data">Belum ada laporan barang hilang.</p>
            <?php endif; ?>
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