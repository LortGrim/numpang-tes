<?php
session_start();
include 'koneksi.php';

if(isset($_POST['tambah_tanggapan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $id_laporan = $_POST['id_laporan'];
    $tanggapan = mysqli_real_escape_string($conn, $_POST['tanggapan']);
    
    // Upload foto jika ada
    $foto = '';
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "uploads/tanggapan/";
        if(!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $foto;
        
        move_uploaded_file($_FILES['foto']['tmp_name'], $target_file);
    }
    
    $query = "INSERT INTO tanggapan (nama, id_laporan, tanggapan, foto) 
              VALUES ('$nama', '$id_laporan', '$tanggapan', '$foto')";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Tanggapan berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Terjadi kesalahan: " . mysqli_error($conn);
    }
    
    header("Location: beranda.php");
    exit();
}
?>