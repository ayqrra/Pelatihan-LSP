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
    <title>Edit Data Siswa</title>
    <link rel="stylesheet" href="style/edit.css">
</head>

<body>
    <?php include('tampilan/nav.php'); ?>

    <div class="container">
        <h3>Edit Informasi</h3>

        <?php 
        include('../back/koneksi.php');
        $id = isset($_GET['id']) ? $_GET['id'] : '';
        $cek = "SELECT * FROM siswa WHERE id_siswa='$id'";
        $aksi = $conn->query($cek);
        $row = $aksi->fetch_assoc();
        ?>

        <form action="../back/pedit.php" method="post">
            <input type="hidden" name="id_siswa" value="<?php echo isset($row['id_siswa']) ? $row['id_siswa'] : ''; ?>">

            <div class="form-row">
                <div class="form-label">NIS</div>
                <div class="form-input">:
                    <input type="text" name="nis" value="<?php echo $row['nis'] ?? ''; ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-label">Nama Lengkap</div>
                <div class="form-input">:
                    <input type="text" name="nama" value="<?php echo $row['nama'] ?? ''; ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-label">Jurusan</div>
                <div class="form-input">:
                    <input type="text" name="jurusan" value="<?php echo $row['jurusan'] ?? ''; ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-label">Jabatan</div>
                <div class="form-input">:
                    <input type="text" name="jabatan" value="<?php echo $row['jabatan'] ?? ''; ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-label">Alamat</div>
                <div class="form-input">:
                    <input type="text" name="alamat" value="<?php echo $row['alamat'] ?? ''; ?>">
                </div>
            </div>

            <div class="btn-container">
                <button type="submit" name="update" class="btn">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>
