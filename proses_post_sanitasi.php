<?php

// FUNGSI SANITASI
function bersihkan($data)
{
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

$nim = bersihkan($_POST['nim']);
$nama = bersihkan($_POST['nama']);
$umur = bersihkan($_POST['umur']);
$tempat_lahir = bersihkan($_POST['tempat_lahir']);
$tanggal_lahir = bersihkan($_POST['tanggal_lahir']);
$nomor_hp = bersihkan($_POST['nomor_hp']);
$tinggi_badan = bersihkan($_POST['tinggi_badan']);
$berat_badan = bersihkan($_POST['berat_badan']);
$alamat = bersihkan($_POST['alamat']);
$email = bersihkan($_POST['email']);

// SANITASI KOTA
$kota = bersihkan($_POST['kota']);

// SANITASI JENIS KELAMIN (RADIO)
$jk = isset($_POST['jk']) ? bersihkan($_POST['jk']) : "";

// SANITASI STATUS KAWIN   
$status = isset($_POST['status']) ? bersihkan($_POST['status']) : "";

// SANITASI CHECKBOX HOBI
$hobi_list = [];
if (!empty($_POST['hobi'])) {
    foreach ($_POST['hobi'] as $h) {
        $hobi_list[] = bersihkan($h);
    }
}
$hobi_output = implode(", ", $hobi_list);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Document</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Lexend:wght@100..900&family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&family=Outfit:wght@100..900&family=Rubik:ital,wght@0,300..900;1,300..900&family=Saira:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    
        <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="card">
        <h2>Hasil Input Data Mahasiswa (Metode POST)</h2>
        <p>Ini Hasil Inputan Data Anda.</p>

        <label class="item"><b>NIM:</b> <?= $nim ?></label>
        <label class="item"><b>Nama:</b> <?= $nama ?></label>
        <label class="item"><b>Umur:</b> <?= $umur ?></label>
        <label class="item"><b>Tempat Lahir:</b> <?= $tempat_lahir ?></label>
        <label class="item"><b>Tanggal Lahir:</b> <?= $tanggal_lahir ?></label>
        <label class="item"><b>Nomor HP:</b> <?= $nomor_hp ?></label>
        <label class="item"><b>Tinggi Badan:</b> <?= $tinggi_badan ?></label>
        <label class="item"><b>Berat Badan:</b> <?= $berat_badan ?></label>
        <label class="item"><b>Alamat:</b> <?= $alamat ?></label>

        <label class="item"><b>Kota:</b>
            <?php
            if ($kota == "Semarang")
                echo "Semarang";
            elseif ($kota == "Solo")
                echo "Solo";
            elseif ($kota == "Salatiga")
                echo "Salatiga";
            elseif ($kota == "Kudus")
                echo "Kudus";
            else
                echo "Pekalongan";
            ?>
        </label>

        <label class="item"><b>Jenis Kelamin:</b> <?= $jk ?></label>
        <label class="item"><b>Status:</b> <?= $status ?></label>
        <label class="item"><b>Hobi:</b> <?= $hobi_output ?></label>
        <label class="item"><b>Email:</b> <?= $email ?></label>
    </div>
</body>
</html>