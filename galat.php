<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include "includes/baseurl.php" ?>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="bootstrap-icons/bootstrap-icons.min.css">

    <title>Document</title>
</head>

<body>
    <div class="bg-primary">
        <!-- isset digunakan unyuk mengecek apakah sebuah variable ada datanya atau tidak -->
        <?php
        if (!isset($_GET['pesan'])) {
            $judul = "Kesalahan Sistem";
            $isi = "Mohon maaf saat ini sistem tidak bisa memperoses, silahkan coba lagi nanti";
            $link = base_url;
            $ikon = "";
            $tombol = "kembali ke halaman utama";
            $wtom = "btn-danger";
        } else {
            if ($_GET['pesan'] === "login_gagal") { 
                $judul = "Gagal Login";
                $isi = "akun yang kamu masukan tidak valid, silahkan coba lagi";
                $link = base_url . "login";
                $ikon = "";
                $tombol = "login kembali";
                $wtom = "btn-danger";
            }
        }
        ?>

        <h2>
            <?= $judul; ?>
        </h2>
        <p>
            <?= $isi; ?>
        </p>
        <a href="<?= $link; ?>" class="btn <?= $wtom; ?>">
            <?= $ikon; ?> <?= $tombol; ?>
        </a>

    </div
        </body>

</html>