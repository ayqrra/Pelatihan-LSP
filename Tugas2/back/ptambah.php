<?php
session_start();
include('koneksi.php');

if(!isset($_SESSION['id_admin'])) {
  header('location:../login.php');
  exit;
}

$nis         = $_POST['nis'];
$nama        = $_POST['nama'];
$jurusan     = $_POST['jurusan'];
$jabatan     = $_POST['jabatan'];
$alamat      = $_POST['alamat'];

if (empty($nis) || empty($nama) || empty($jurusan) || empty($jabatan) || empty($alamat)) {
  header("Location: ../admin/tambah.php?error=Semua field wajib diisi!");
  exit;
}

$cek = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis'");
if (mysqli_num_rows($cek) > 0) {
  header("Location: ../admin/tambah.php?error=NIS sudah terdaftar!");
  exit;
}

$sql = "INSERT INTO siswa (
          id_siswa,
          nis,
          nama,
          jurusan,
          jabatan,
          alamat
        ) VALUES (
          '$_SESSION[id_siswa]',
          '$nis',
          '$nama',
          '$jurusan',
          '$jabatan',
          '$alamat'
        )";

$aksi = $conn->query($sql);

if ($aksi) {
  header("Location: ../admin/tambah.php?sukses=Data pengurus baru telah disimpan!");
  exit;
} else {
  header("Location: ../admin/tambah.php?error=Gagal menyimpan data!");
  exit;
}
?>
