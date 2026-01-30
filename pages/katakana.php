<?php
// Hubungkan ke database
include '../config/koneksi.php'; // Sesuaikan path jika file koneksi ada di folder lain (misal: ../config/koneksi.php)

// Ambil semua data dari tabel master_kana
$query = "SELECT * FROM master_kana ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Katakana</title>
    <link rel="stylesheet" href="../assets/css/style.css"> 
</head>
<body>
    <nav>
        <h1>あ Katakana Chart</h1>
        <a href="../index.php">Kembali ke Home</a>
    </nav>

    <div class="container">
        <div class="kana-grid">
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    // Logic Khusus: Agar baris 'Ya' dan 'Wa' tetap rapih
                    // Kita bisa menambahkan placeholder kosong via CSS atau PHP logic nanti
                    // Untuk sekarang kita tampilkan apa adanya dari database.
                    ?>
                    
                    <div class="kana-card katakana-style">
                        <div class="char"><?= $row['katakana'] ?></div>
                        <div class="romaji"><?= $row['romaji'] ?></div>
                    </div>

                    <?php
                }
            } else {
                echo "<p>Data huruf belum tersedia di database.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>