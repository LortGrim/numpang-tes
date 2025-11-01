<?php
session_start();
include 'koneksi.php';

// Ambil data laporan untuk ditampilkan di beranda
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
    <title>Barang Hilang dan Ditemukan - Sekolah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Barang Hilang & Ditemukan</h1>
            <p>Sistem Pelaporan Barang Hilang dan Ditemukan di Sekolah</p>
        </div>
    </header>

    <nav>
        <div class="container">
            <ul>
                <li><a href="beranda.php" class="active">Beranda</a></li>
                <?php if(isset($_SESSION['id_user'])): ?>
                    <li><a href="user.php">Laporan Saya</a></li>
                    <li><a href="tambah_laporan.php">Laporkan Barang Hilang</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Daftar</a></li>
                <?php endif; ?>
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <li><a href="index_laporan.php">Kelola Laporan</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="hero">
            <h2>Temukan Barang Hilang Anda</h2>
            <p>Platform untuk melaporkan dan menemukan barang hilang di lingkungan sekolah</p>
            <div class="actions">
                <?php if(isset($_SESSION['id_user'])): ?>
                    <a href="tambah_laporan.php" class="btn btn-primary">Laporkan Barang Hilang</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary">Login untuk Melapor</a>
                <?php endif; ?>
                <a href="#tanggapan-form" class="btn btn-secondary">Menemukan Barang</a>
            </div>
        </section>

        <section class="laporan-list">
            <h2>Laporan Terbaru</h2>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <div class="laporan-container">
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <div class="laporan-item">
                            <div class="laporan-header">
                                <div class="laporan-info">
                                    <h3><?php echo htmlspecialchars($row['nama']); ?></h3>
                                    <p class="pelapor">Dilaporkan oleh: <?php echo htmlspecialchars($row['nama_pelapor']); ?></p>
                                    <p class="tanggal">Tanggal: <?php echo date('d M Y', strtotime($row['tanggal'])); ?></p>
                                    <p class="lokasi">Lokasi: <?php echo htmlspecialchars($row['lokasi']); ?></p>
                                    <p class="status <?php echo $row['status']; ?>">Status: <?php echo ucfirst($row['status']); ?></p>
                                </div>
                                <?php if(!empty($row['foto'])): ?>
                                    <img src="uploads/laporan/<?php echo $row['foto']; ?>" alt="Foto Barang" class="laporan-foto">
                                <?php endif; ?>
                            </div>
                            
                            <div class="laporan-deskripsi">
                                <p><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                            </div>

                            <!-- Tombol untuk melihat/menambah tanggapan -->
                            <div class="tanggapan-toggle">
                                <button class="btn-tanggapan" onclick="toggleTanggapan(<?php echo $row['id_laporan']; ?>)">
                                    Lihat Tanggapan (<span id="count-<?php echo $row['id_laporan']; ?>">
                                    <?php 
                                    $id_laporan = $row['id_laporan'];
                                    $count_query = "SELECT COUNT(*) as total FROM tanggapan WHERE id_laporan = $id_laporan";
                                    $count_result = mysqli_query($conn, $count_query);
                                    $count_data = mysqli_fetch_assoc($count_result);
                                    echo $count_data['total'];
                                    ?>
                                    </span>)
                                </button>
                            </div>

                            <!-- Area Tanggapan (Awalnya tersembunyi) -->
                            <div id="tanggapan-<?php echo $row['id_laporan']; ?>" class="tanggapan-area" style="display: none;">
                                <!-- Daftar Tanggapan -->
                                <div class="tanggapan-list">
                                    <?php 
                                    $query_tanggapan = "SELECT * FROM tanggapan WHERE id_laporan = $id_laporan ORDER BY id_tanggapan ASC";
                                    $result_tanggapan = mysqli_query($conn, $query_tanggapan);
                                    
                                    if(mysqli_num_rows($result_tanggapan) > 0): ?>
                                        <h4>Tanggapan:</h4>
                                        <?php while($tanggapan = mysqli_fetch_assoc($result_tanggapan)): ?>
                                            <div class="tanggapan-item">
                                                <div class="tanggapan-header">
                                                    <strong><?php echo htmlspecialchars($tanggapan['nama']); ?></strong>
                                                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                                        <a href="edit_tanggapan.php?id=<?php echo $tanggapan['id_tanggapan']; ?>" class="btn-edit-small">Edit</a>
                                                    <?php endif; ?>
                                                </div>
                                                <p class="tanggapan-isi"><?php echo htmlspecialchars($tanggapan['tanggapan']); ?></p>
                                                <?php if(!empty($tanggapan['foto'])): ?>
                                                    <img src="uploads/tanggapan/<?php echo $tanggapan['foto']; ?>" alt="Foto Tanggapan" class="foto-tanggapan">
                                                <?php endif; ?>
                                            </div>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <p class="no-tanggapan">Belum ada tanggapan.</p>
                                    <?php endif; ?>
                                </div>

                                <!-- Form Tambah Tanggapan -->
                                <div class="tambah-tanggapan-form">
                                    <h4>Tambahkan Tanggapan:</h4>
                                    <form action="tambah_tanggapan.php" method="POST" enctype="multipart/form-data" class="form-tanggapan">
                                        <input type="hidden" name="id_laporan" value="<?php echo $row['id_laporan']; ?>">
                                        <div class="form-group">
                                            <label for="nama_<?php echo $row['id_laporan']; ?>">Nama Anda:</label>
                                            <input type="text" id="nama_<?php echo $row['id_laporan']; ?>" name="nama" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="tanggapan_<?php echo $row['id_laporan']; ?>">Tanggapan/Informasi:</label>
                                            <textarea id="tanggapan_<?php echo $row['id_laporan']; ?>" name="tanggapan" rows="3" required placeholder="Berikan informasi tentang barang ini..."></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="foto_<?php echo $row['id_laporan']; ?>">Foto Barang (Opsional):</label>
                                            <input type="file" id="foto_<?php echo $row['id_laporan']; ?>" name="foto" accept="image/*">
                                        </div>
                                        <button type="submit" name="tambah_tanggapan" class="btn btn-primary btn-small">Kirim Tanggapan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="no-data">Belum ada laporan barang hilang.</p>
            <?php endif; ?>
        </section>

        <!-- Form Tanggapan untuk yang belum login (tetap ada di bawah) -->
        <section id="tanggapan-form" class="tanggapan-form-simple">
            <h2>Menemukan Barang?</h2>
            <p>Jika Anda menemukan barang yang hilang, silakan pilih laporan yang sesuai dan isi form berikut:</p>
            <form action="tambah_tanggapan.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama_simple">Nama Anda:</label>
                    <input type="text" id="nama_simple" name="nama" required>
                </div>
                <div class="form-group">
                    <label for="id_laporan_simple">Pilih Laporan yang Sesuai:</label>
                    <select id="id_laporan_simple" name="id_laporan" required>
                        <option value="">-- Pilih Laporan --</option>
                        <?php 
                        mysqli_data_seek($result, 0); // Reset pointer result
                        while($row = mysqli_fetch_assoc($result)): ?>
                            <option value="<?php echo $row['id_laporan']; ?>">
                                <?php echo htmlspecialchars($row['nama']); ?> - <?php echo htmlspecialchars($row['lokasi']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tanggapan_simple">Tanggapan/Informasi:</label>
                    <textarea id="tanggapan_simple" name="tanggapan" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label for="foto_simple">Foto Barang (Opsional):</label>
                    <input type="file" id="foto_simple" name="foto" accept="image/*">
                </div>
                <button type="submit" name="tambah_tanggapan" class="btn btn-primary">Kirim Tanggapan</button>
            </form>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2023 Sistem Barang Hilang dan Ditemukan Sekolah. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function toggleTanggapan(idLaporan) {
            const tanggapanArea = document.getElementById('tanggapan-' + idLaporan);
            const btn = event.target;
            
            if (tanggapanArea.style.display === 'none') {
                tanggapanArea.style.display = 'block';
                btn.textContent = 'Sembunyikan Tanggapan';
            } else {
                tanggapanArea.style.display = 'none';
                btn.textContent = 'Lihat Tanggapan (' + document.getElementById('count-' + idLaporan).textContent + ')';
            }
        }

        // Auto close other tanggapan when opening new one
        let currentOpenTanggapan = null;
        
        function toggleTanggapan(idLaporan) {
            const tanggapanArea = document.getElementById('tanggapan-' + idLaporan);
            const btn = event.target;
            
            // Close previously opened tanggapan
            if (currentOpenTanggapan && currentOpenTanggapan !== idLaporan) {
                const prevArea = document.getElementById('tanggapan-' + currentOpenTanggapan);
                const prevBtn = document.querySelector(`[onclick="toggleTanggapan(${currentOpenTanggapan})"]`);
                if (prevArea) {
                    prevArea.style.display = 'none';
                    prevBtn.textContent = 'Lihat Tanggapan (' + document.getElementById('count-' + currentOpenTanggapan).textContent + ')';
                }
            }
            
            if (tanggapanArea.style.display === 'none') {
                tanggapanArea.style.display = 'block';
                btn.textContent = 'Sembunyikan Tanggapan';
                currentOpenTanggapan = idLaporan;
            } else {
                tanggapanArea.style.display = 'none';
                btn.textContent = 'Lihat Tanggapan (' + document.getElementById('count-' + idLaporan).textContent + ')';
                currentOpenTanggapan = null;
            }
        }
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>