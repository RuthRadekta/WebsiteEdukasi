<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['admin'])) { header("Location: ../admin/login.php"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kanji = $_POST['kanji'];
    $hiragana = $_POST['hiragana'];
    $romaji = $_POST['romaji'];
    $arti = $_POST['arti'];
    $level = $_POST['level'];

    $sql = "INSERT INTO vocabulary (kanji, hiragana, romaji, arti, level) 
            VALUES ('$kanji', '$hiragana', '$romaji', '$arti', '$level')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: ../admin/admin.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Data</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 500px;">
        <h2>Tambah Kosakata</h2>
        <form method="POST" class="form-group">
            <label>Kanji (Opsional)</label>
            <input type="text" name="kanji">
            
            <label>Hiragana (Wajib)</label>
            <input type="text" name="hiragana" required>
            
            <label>Romaji</label>
            <input type="text" name="romaji" required>
            
            <label>Arti (Indonesia)</label>
            <input type="text" name="arti" required>
            
            <label>Level JLPT</label>
            <select name="level">
                <option value="N5">N5</option>
                <option value="N4">N4</option>
                <option value="N3">N3</option>
            </select>
            
            <br><br>
            <button type="submit">Simpan Data</button>
            <a href="../admin/admin.php" class="skip" style="display:inline-block; margin-left:10px;">Batal</a>
        </form>
    </div>
</body>
</html>