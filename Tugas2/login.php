<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SMKN 2 Bandung</title>
    <link rel="stylesheet" href="style/style-login.css">
</head>
<body>

    <div class="login-container">
        <div class="login-box">

            <div class="logo">
                <img src="img/logo_osis.png" alt="Logo Sekolah">
                <h2>SMKN 2 BANDUNG</h2>
            </div>

            <h3>Log-In</h3>

            <form action="back/masuk.php" method="post">

            <?php
                if(isset($_GET['gagal'])){ ?>
               <div class="gagal">
                <?php echo $_GET['gagal']; ?>
               </div> 
            <?php
            } ?>

                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username" required>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn">Login</button>

            </form>

            <p class="text">Kembali ke <a href="index.php">Beranda</a></p>

            <p class="footer-text">© 2025 SMKN 2 Bandung</p>

        </div>
    </div>

</body>
</html>
