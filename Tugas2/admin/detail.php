<?php
session_start();
if(!isset($_SESSION['id_admin'])) {
  header('location:../login.php');
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <link rel="stylesheet" href="style/detail.css">
</head>

<body class="bg-C">
    <?php include('tampilan/nav.php'); ?>

    <div class="container">
        <h3>Informasi Detail</h3>

        <div class="card">
            <?php 
            include('../back/koneksi.php');
            $id = $_GET['id'];
            $cek = "SELECT * FROM siswa WHERE id_siswa='$id'";
            $aksi = $conn->query($cek);
            $row = $aksi->fetch_assoc();
            ?>

            <div class="info-row">
                <div class="info-label">NIS</div>
                <div class="info-value">: <?php echo $row['nis']; ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">Nama Lengkap</div>
                <div class="info-value">: <?php echo $row['nama']; ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">Jurusan</div>
                <div class="info-value">: <?php echo $row['jurusan']; ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">Jabatan</div>
                <div class="info-value">: <?php echo $row['jabatan']; ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">Alamat</div>
                <div class="info-value">: <?php echo $row['alamat']; ?></div>
            </div>

        </div>
    </div>
</body>
</html>
