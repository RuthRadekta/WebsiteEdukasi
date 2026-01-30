<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['admin'])) { header("Location: ../admin/login.php"); exit; }

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM vocabulary WHERE id = $id"));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kanji = $_POST['kanji'];
    $hiragana = $_POST['hiragana'];
    $romaji = $_POST['romaji'];
    $arti = $_POST['arti'];
    $level = $_POST['level'];

    $sql = "UPDATE vocabulary SET 
            kanji='$kanji', hiragana='$hiragana', romaji='$romaji', arti='$arti', level='$level' 
            WHERE id=$id";
    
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
    <title>Edit Data</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 500px;">
        <h2>Edit Kosakata</h2>
        <form method="POST" class="form-group">
            <label>Kanji</label>
            <input type="text" name="kanji" value="<?= $data['kanji'] ?>">
            
            <label>Hiragana</label>
            <input type="text" name="hiragana" value="<?= $data['hiragana'] ?>" required>
            
            <label>Romaji</label>
            <input type="text" name="romaji" value="<?= $data['romaji'] ?>" required>
            
            <label>Arti</label>
            <input type="text" name="arti" value="<?= $data['arti'] ?>" required>
            
            <label>Level</label>
            <select name="level">
                <option value="N5" <?= ($data['level'] == 'N5') ? 'selected' : '' ?>>N5</option>
                <option value="N4" <?= ($data['level'] == 'N4') ? 'selected' : '' ?>>N4</option>
                <option value="N3" <?= ($data['level'] == 'N3') ? 'selected' : '' ?>>N3</option>
            </select>
            
            <br><br>
            <button type="submit">Update Data</button>
            <a href="../admin/admin.php" class="skip" style="display:inline-block; margin-left:10px;">Batal</a>
        </form>
    </div>
</body>
</html>