<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengurus</title>
    <link rel="stylesheet" href="style/style-pengurus.css">
</head>
<body>
    <?php include('tampilan/nav.php'); ?>

      <div class="card">
        <h3>Data Pengurus</h3>
        
        <table class="table">

          <thead>
            <tr>
              <th>No.</th>
              <th>NIS</th>
              <th>Nama Lengkap</th>
              <th>Jurusan</th>
              <th>Jabatan</th>
              <th>Informasi</th>
            </tr>
          </thead>
          
          <tbody>
            <?php 
            include('back/koneksi.php');

            $sql = "select * from siswa";

            $sql .= " order by nama asc";

            $aksi = $conn->query($sql);
            $no = 1;
            while($row=$aksi->fetch_assoc()) {
            ?>
              <tr>
                <th scope="row"><?php echo $no ?></th>
                <td><?php echo $row['nis']; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td><?php echo $row['jurusan']; ?></td>
                <td><?php echo $row['jabatan']; ?></td>
                <td><a href="detail.php?id=<?php echo $row['id_siswa']; ?>" class="btn">Detail</a></td>
              </tr>
            <?php 
            $no++;
            }
            ?>
          </tbody>
        </table>
      </div>

  </body>

</html>