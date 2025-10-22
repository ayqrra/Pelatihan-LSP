<?php
include('koneksi.php');

if (isset($_POST['update'])) {
    $id = $_POST['id_siswa'];
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $jabatan = $_POST['jabatan'];
    $alamat = $_POST['alamat'];

    $sql = "UPDATE siswa 
            SET 
                nis='$nis', 
                nama='$nama', 
                jurusan='$jurusan',
                jabatan='$jabatan', 
                alamat='$alamat' 
            WHERE id_siswa='$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../admin/admin.php?id_siswa=$id&sukses=" . urlencode("Data berhasil disimpan!"));
        exit;
    } else {
        header("Location: ../admin/admin.php?id_siswa=$id&error=" . urlencode("Gagal update data: " . $conn->error));
        exit;
    }
} 
?>
