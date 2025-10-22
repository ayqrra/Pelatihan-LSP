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
  <link rel="stylesheet" href="style/tambah.css">
</head>

<body>
  <?php include('tampilan/nav.php'); ?>

  <div class="container">

    <?php
      if (isset($_GET['error'])) {
        echo "<div id='alert-box' class='alert-error'>" . htmlspecialchars($_GET['error']) . "</div>";
      }

      if (isset($_GET['sukses'])) {
        echo "<div id='alert-box' class='alert-success'>" . htmlspecialchars($_GET['sukses']) . "</div>";
      }
    ?>

    <div class="card">
        <h3>Data Siswa Baru</h3>
        
      <form action="../back/ptambah.php" method="post" enctype="multipart/form-data">
        <div class="form">
          <label>NIS</label>
          <input type="text" name="nis" required>
        </div>

        <div class="form">
          <label>Nama Lengkap</label>
          <input type="text" name="nama" required>
        </div>

        <div class="form">
          <label>Jurusan</label>
          <input type="text" name="jurusan" required>
        </div>

        <div class="form">
          <label>Jabatan</label>
          <input type="text" name="jabatan" required>
        </div>

        <div class="form">
          <label>Alamat</label>
          <textarea name="alamat" cols="30" rows="5" required></textarea>
        </div>

        <div>
          <button type="submit" class="btn">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
