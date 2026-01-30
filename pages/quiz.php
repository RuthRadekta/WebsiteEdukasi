<?php 
session_start();
// Pastikan path ini sesuai dengan lokasi file Anda. 
// Jika quiz.php ada di dalam folder 'pages', gunakan '../config/'. 
// Jika di root, gunakan 'config/'.
include '../config/koneksi.php'; 

// --- 1. CONFIG LEVEL (Full Database) ---

$levels = [
    // Level 1: Hiragana (Ambil dari tabel master_kana, kolom hiragana)
    1 => ['name' => 'Hiragana', 'mode' => 'kana',  'col' => 'hiragana', 'target' => 5],
    
    // Level 2: Katakana (Ambil dari tabel master_kana, kolom katakana)
    2 => ['name' => 'Katakana', 'mode' => 'kana',  'col' => 'katakana', 'target' => 5],
    
    // Level 3-5: Kosakata (Ambil dari tabel vocabulary, filter level N5-N3)
    3 => ['name' => 'JLPT N5',  'mode' => 'vocab', 'code' => 'N5',      'target' => 5],
    4 => ['name' => 'JLPT N4',  'mode' => 'vocab', 'code' => 'N4',      'target' => 5],
    5 => ['name' => 'JLPT N3',  'mode' => 'vocab', 'code' => 'N3',      'target' => 5],
];

// Cek Progress User (Cookie)
$current_user_level = isset($_COOKIE['user_level']) ? intval($_COOKIE['user_level']) : 1;

// Reset Score Sesi
if (!isset($_SESSION['score'])) $_SESSION['score'] = 0;
$score = $_SESSION['score'];

// --- 2. LOGIKA PERMAINAN ---

$is_playing = isset($_GET['play_level']) && isset($levels[$_GET['play_level']]);
$level_id = $is_playing ? intval($_GET['play_level']) : 0;
$level_data = $is_playing ? $levels[$level_id] : null;

// Security: Tendang user jika main level yang belum terbuka
if ($is_playing && $level_id > $current_user_level) {
    header("Location: ../pages/quiz.php");
    exit;
}

$message = "";

// A. LOGIKA CEK JAWABAN (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_answer = strtolower(trim($_POST['jawaban']));
    $correct_answer = strtolower(trim($_POST['kunci_jawaban']));
    
    if ($user_answer == $correct_answer) {
        $_SESSION['score']++;
        $score = $_SESSION['score'];
        
        // Cek Level Up
        if ($score >= $level_data['target'] && $level_id == $current_user_level) {
            $next_level = $level_id + 1;
            setcookie('user_level', $next_level, time() + (86400 * 30), "/"); 
            $current_user_level = $next_level;
            $message = "<div class='alert success'>🎉 Level Selesai! <a href='../pages/quiz.php'>Lanjut Level Berikutnya</a></div>";
        } else {
            $message = "<div class='alert success'>✅ Benar! ($score/{$level_data['target']})</div>";
        }
    } else {
        $message = "<div class='alert error'>❌ Salah! Jawabannya: <b>$correct_answer</b></div>";
    }
}

// B. LOGIKA GENERATE SOAL (DYNAMIC SQL)
$soal = [];
if ($is_playing) {
    
    // --- SKENARIO 1: MODE HURUF (KANA) ---
    if ($level_data['mode'] == 'kana') {
        // Ambil kolom dinamis (hiragana atau katakana)
        $kolom_soal = $level_data['col']; 
        
        // Query ke tabel master_kana
        $query = "SELECT $kolom_soal as pertanyaan, romaji as jawaban FROM master_kana ORDER BY RAND() LIMIT 1";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_assoc($result);

        if ($data) {
            $soal = [
                'tanya' => $data['pertanyaan'], // Huruf Jepang
                'sub'   => 'Huruf apa ini?',    // Instruksi
                'kunci' => $data['jawaban']     // Romaji
            ];
        }
    } 
    
    // --- SKENARIO 2: MODE KOSAKATA (VOCAB) ---
    elseif ($level_data['mode'] == 'vocab') {
        $lvl_code = $level_data['code'];
        
        // Query ke tabel vocabulary
        $query = "SELECT * FROM vocabulary WHERE level = '$lvl_code' ORDER BY RAND() LIMIT 1";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_assoc($result);

        if ($data) {
            $soal = [
                'tanya' => $data['kanji'] ? $data['kanji'] : $data['hiragana'], // Tampilkan Kanji (kalau ada)
                'sub'   => $data['hiragana'], // Cara baca
                'kunci' => $data['arti']      // Arti Indonesia
            ];
        }
    }

    // Jika database kosong
    if (empty($soal)) {
        $message = "<div class='alert error'>Database kosong! Tambahkan data dulu.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Bahasa Jepang</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav>
        <h1>🇯🇵 Nihongo Quiz</h1>
        <a href="../index.php">Kembali ke Menu</a>
    </nav>

    <div class="container quiz-container">
        
        <?php if (!$is_playing): ?>
            <div class="text-center">
                <h2>Pilih Tantangan</h2>
                <p>Jawab <?= $levels[1]['target'] ?> soal benar untuk membuka level selanjutnya.</p>
            </div>
            <br>
            <div class="level-grid">
                <?php foreach ($levels as $id => $lvl): 
                    $locked = $id > $current_user_level;
                    $status_class = $locked ? 'locked' : 'unlocked';
                    $icon = $locked ? '🔒' : '🔓';
                    $link = $locked ? '#' : "?play_level=$id";
                ?>
                    <a href="<?= $link ?>" class="level-card <?= $status_class ?>">
                        <span class="status-icon"><?= $icon ?></span>
                        <h3><?= $lvl['name'] ?></h3>
                        <?php if($locked): ?>
                            <small>Terkunci</small>
                        <?php else: ?>
                            <small>Mulai &rarr;</small>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div style="text-align:center; margin-top:50px; opacity:0.5;">
                <a href="../pages/quiz.php?reset=1" style="font-size:0.8rem; color:#333;">[Dev] Reset Progress</a>
                <?php if(isset($_GET['reset'])) { setcookie('user_level', 1, time()-3600, "/"); header("Location: ../pages/quiz.php"); } ?>
            </div>

        <?php else: ?>
            
            <div class="score-board">
                Level: <b><?= $level_data['name'] ?></b> | Skor: <b><?= $score ?> / <?= $level_data['target'] ?></b>
            </div>

            <?= $message ?>

            <?php if (!empty($soal)): ?>
            <div class="quiz-card">
                <h3>Jawab pertanyaan ini:</h3>
                
                <div class="soal-besar">
                    <?= $soal['tanya'] ?>
                    <span>(<?= $soal['sub'] ?>)</span>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="kunci_jawaban" value="<?= $soal['kunci'] ?>">
                    <input type="text" name="jawaban" placeholder="Jawab disini..." required autocomplete="off" autofocus>
                    <button type="submit">Jawab</button>
                </form>
                
                <div style="margin-top: 20px; display:flex; justify-content:space-between;">
                    <a href="../pages/quiz.php" style="color:#e74c3c; text-decoration:none;">&larr; Menyerah</a>
                    <a href="../pages/quiz.php?play_level=<?= $level_id ?>" class="skip">Soal Lain &rarr;</a>
                </div>
            </div>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</body>
</html>