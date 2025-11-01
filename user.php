<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// Ambil data laporan user
$query = "SELECT * FROM laporan WHERE id_user = $id_user ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);

// Handle success message
$success = '';
if(isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

// Handle error message
$error = '';
if(isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya - Barang Hilang dan Ditemukan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Barang Hilang & Ditemukan</h1>
            <p>Laporan Barang Hilang yang Saya Laporkan</p>
        </div>
    </header>

    <nav>
        <div class="container">
            <ul>
                <li><a href="beranda.php">Beranda</a></li>
                <li><a href="user.php" class="active">Laporan Saya</a></li>
                <li><a href="tambah_laporan.php">Laporkan Barang Hilang</a></li>
                <li><a href="logout.php">Logout</a></li>
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <li><a href="index_laporan.php">Kelola Laporan</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="user-laporan">
            <h2>Laporan Barang Hilang Saya</h2>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="actions">
                <a href="tambah_laporan.php" class="btn btn-primary">+ Tambah Laporan Baru</a>
            </div>
            
            <?php if(mysqli_num_rows($result) > 0): ?>
                <div class="laporan-container">
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <div class="laporan-item">
                            <div class="laporan-header">
                                <div class="laporan-info">
                                    <h3><?php echo htmlspecialchars($row['nama']); ?></h3>
                                    <div class="laporan-meta">
                                        <span class="tanggal"><?php echo date('d M Y', strtotime($row['tanggal'])); ?></span>
                                        <span class="status <?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span>
                                    </div>
                                    <p class="lokasi"><strong>Lokasi:</strong> <?php echo htmlspecialchars($row['lokasi']); ?></p>
                                </div>
                                <?php if(!empty($row['foto'])): ?>
                                    <img src="uploads/laporan/<?php echo $row['foto']; ?>" alt="Foto Barang" class="laporan-foto">
                                <?php else: ?>
                                    <div class="no-foto">Tidak ada foto</div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="laporan-deskripsi">
                                <p><strong>Deskripsi:</strong> <?php echo htmlspecialchars($row['deskripsi']); ?></p>
                            </div>

                            <!-- Info Tanggapan -->
                            <div class="tanggapan-info">
                                <?php 
                                $id_laporan = $row['id_laporan'];
                                $count_query = "SELECT COUNT(*) as total FROM tanggapan WHERE id_laporan = $id_laporan";
                                $count_result = mysqli_query($conn, $count_query);
                                $count_data = mysqli_fetch_assoc($count_result);
                                $jumlah_tanggapan = $count_data['total'];
                                ?>
                                <p class="jumlah-tanggapan">
                                    <i class="icon-tanggapan">💬</i> 
                                    <?php echo $jumlah_tanggapan; ?> Tanggapan
                                </p>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="laporan-actions">
                                <a href="edit_laporan.php?id=<?php echo $row['id_laporan']; ?>" class="btn btn-edit">✏️ Edit Laporan</a>
                                <?php if($jumlah_tanggapan > 0): ?>
                                    <a href="beranda.php" class="btn btn-secondary">👀 Lihat Tanggapan di Beranda</a>
                                <?php endif; ?>
                            </div>

                            <!-- Tampilkan Tanggapan Terbaru -->
                            <?php 
                            $tanggapan_query = "SELECT * FROM tanggapan WHERE id_laporan = $id_laporan ORDER BY id_tanggapan DESC LIMIT 2";
                            $tanggapan_result = mysqli_query($conn, $tanggapan_query);
                            
                            if(mysqli_num_rows($tanggapan_result) > 0): ?>
                                <div class="tanggapan-preview">
                                    <h4>Tanggapan Terbaru:</h4>
                                    <?php while($tanggapan = mysqli_fetch_assoc($tanggapan_result)): ?>
                                        <div class="tanggapan-item-preview">
                                            <div class="tanggapan-header-preview">
                                                <strong><?php echo htmlspecialchars($tanggapan['nama']); ?></strong>
                                                <span class="tanggapan-time">Baru</span>
                                            </div>
                                            <p class="tanggapan-isi"><?php 
                                                $tanggapan_text = htmlspecialchars($tanggapan['tanggapan']);
                                                if(strlen($tanggapan_text) > 100) {
                                                    echo substr($tanggapan_text, 0, 100) . '...';
                                                } else {
                                                    echo $tanggapan_text;
                                                }
                                            ?></p>
                                            <?php if(!empty($tanggapan['foto'])): ?>
                                                <div class="foto-indicator">
                                                    <small>📷 Ada foto terlampir</small>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endwhile; ?>
                                    
                                    <?php if($jumlah_tanggapan > 2): ?>
                                        <div class="lihat-semua">
                                            <a href="beranda.php" class="btn-link">
                                                Lihat semua <?php echo $jumlah_tanggapan; ?> tanggapan di Beranda →
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-data-container">
                    <div class="no-data">
                        <h3>Belum Ada Laporan</h3>
                        <p>Anda belum melaporkan barang hilang. Mulai laporkan barang hilang Anda sekarang.</p>
                        <a href="tambah_laporan.php" class="btn btn-primary">📝 Laporkan Barang Hilang Pertama Saya</a>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <!-- Statistik Laporan -->
        <section class="statistik">
            <h3>Statistik Laporan Saya</h3>
            <div class="stats-grid">
                <?php
                // Hitung total laporan
                $total_query = "SELECT COUNT(*) as total FROM laporan WHERE id_user = $id_user";
                $total_result = mysqli_query($conn, $total_query);
                $total_data = mysqli_fetch_assoc($total_result);
                
                // Hitung laporan per status
                $status_query = "SELECT status, COUNT(*) as jumlah FROM laporan WHERE id_user = $id_user GROUP BY status";
                $status_result = mysqli_query($conn, $status_query);
                $status_stats = [];
                while($stat = mysqli_fetch_assoc($status_result)) {
                    $status_stats[$stat['status']] = $stat['jumlah'];
                }
                ?>
                
                <div class="stat-item">
                    <div class="stat-number"><?php echo $total_data['total']; ?></div>
                    <div class="stat-label">Total Laporan</div>
                </div>
                
                <div class="stat-item stat-hilang">
                    <div class="stat-number"><?php echo isset($status_stats['hilang']) ? $status_stats['hilang'] : 0; ?></div>
                    <div class="stat-label">Masih Hilang</div>
                </div>
                
                <div class="stat-item stat-ditemukan">
                    <div class="stat-number"><?php echo isset($status_stats['ditemukan']) ? $status_stats['ditemukan'] : 0; ?></div>
                    <div class="stat-label">Ditemukan</div>
                </div>
                
                <div class="stat-item stat-selesai">
                    <div class="stat-number"><?php echo isset($status_stats['selesai']) ? $status_stats['selesai'] : 0; ?></div>
                    <div class="stat-label">Selesai</div>
                </div>
            </div>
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