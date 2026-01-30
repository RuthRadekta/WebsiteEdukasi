<?php
session_start();
include '../config/koneksi.php';

// 1. Cek Login
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin/login.php");
    exit;
}

// 2. Logika Logout & Hapus
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ../admin/login.php");
    exit;
}
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']); // Amankan input
    mysqli_query($conn, "DELETE FROM vocabulary WHERE id = $id");
    header("Location: ../admin/admin.php?msg=deleted");
    exit;
}

// 3. Logika Sorting (Pengurutan)
$sort_col = isset($_GET['col']) ? $_GET['col'] : 'id'; // Kolom default
$sort_dir = isset($_GET['dir']) ? $_GET['dir'] : 'DESC'; // Arah default
$new_dir  = ($sort_dir == 'ASC') ? 'DESC' : 'ASC'; // Toggle untuk klik selanjutnya

// Daftar kolom yang diizinkan untuk disortir (Security)
$allowed_cols = ['id', 'kanji', 'hiragana', 'romaji','arti', 'level'];
if (!in_array($sort_col, $allowed_cols)) $sort_col = 'id';

// 4. Logika Searching (Pencarian)
$keyword = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$where_clause = "";

if (!empty($keyword)) {
    $where_clause = "WHERE kanji LIKE '%$keyword%' 
                     OR hiragana LIKE '%$keyword%' 
                     OR hiragana LIKE '%$keyword%' 
                     OR arti LIKE '%$keyword%' 
                     OR level LIKE '%$keyword%'";
}

// 5. Eksekusi Query Gabungan
$query = "SELECT * FROM vocabulary $where_clause ORDER BY $sort_col $sort_dir";
$result = mysqli_query($conn, $query);

// 6. Ambil Statistik Sederhana
$total_kata = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM vocabulary"));
$total_n5   = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM vocabulary WHERE level='N5'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    </head>
<body class="bg-gray">
    
    <nav class="navbar-admin">
        <div class="nav-brand">
            <h1>⚙️ Admin Panel</h1>
        </div>
        <div class="nav-links">
            <a href="../index.php" target="_blank" class="btn-outline">👁️ Lihat Web</a>
            <a href="../admin/admin.php?logout=true" class="btn-logout">Keluar</a>
        </div>
    </nav>

    <div class="container main-content">
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Kosakata</h3>
                <p class="number"><?= $total_kata ?></p>
            </div>
            <div class="stat-card">
                <h3>Level N5</h3>
                <p class="number"><?= $total_n5 ?></p>
            </div>
            <div class="stat-card add-card">
                <h3>Aksi Cepat</h3>
                <a href="../admin/tambah.php" class="btn-add-big">+ Tambah Baru</a>
            </div>
        </div>

        <div class="toolbar">
            <form action="" method="GET" class="search-box">
                <input type="text" name="q" placeholder="Cari kata, arti, atau level..." value="<?= htmlspecialchars($keyword) ?>">
                <?php if($keyword): ?>
                    <a href="../admin/admin.php" class="clear-search">❌</a>
                <?php endif; ?>
                <button type="submit">🔍 Cari</button>
            </form>
        </div>

        <div class="table-container">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th><a href="?col=id&dir=<?= $new_dir ?>&q=<?= $keyword ?>">No <?= $sort_col=='id' ? ($sort_dir=='ASC'?'▲':'▼') : '' ?></a></th>
                        <th><a href="?col=kanji&dir=<?= $new_dir ?>&q=<?= $keyword ?>">Kanji <?= $sort_col=='kanji' ? ($sort_dir=='ASC'?'▲':'▼') : '' ?></a></th>
                        <th><a href="?col=hiragana&dir=<?= $new_dir ?>&q=<?= $keyword ?>">Hiragana <?= $sort_col=='hiragana' ? ($sort_dir=='ASC'?'▲':'▼') : '' ?></a></th>
                        <th><a href="?col=romaji&dir=<?= $new_dir ?>&q=<?= $keyword ?>">Romaji <?= $sort_col=='romaji' ? ($sort_dir=='ASC'?'▲':'▼') : '' ?></a></th>
                        <th><a href="?col=arti&dir=<?= $new_dir ?>&q=<?= $keyword ?>">Arti <?= $sort_col=='arti' ? ($sort_dir=='ASC'?'▲':'▼') : '' ?></a></th>
                        <th><a href="?col=level&dir=<?= $new_dir ?>&q=<?= $keyword ?>">Level <?= $sort_col=='level' ? ($sort_dir=='ASC'?'▲':'▼') : '' ?></a></th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($result) > 0) :
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) :
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td class="jp-font"><?= $row['kanji']; ?></td>
                        <td class="jp-font"><?= $row['hiragana']; ?></td>
                        <td><?= $row['romaji']; ?></td>
                        <td><?= $row['arti']; ?></td>
                        <td><span class="badge badge-<?= strtolower($row['level']) ?>"><?= $row['level']; ?></span></td>
                        <td>
                            <div class="action-buttons">
                                <a href="../admin/edit.php?id=<?= $row['id']; ?>" class="btn-icon edit" title="Edit">✏️</a>
                                <a href="../admin/admin.php?hapus=<?= $row['id']; ?>" class="btn-icon delete" title="Hapus" onclick="return confirm('Yakin hapus data <?= $row['hiragana'] ?>?')">🗑️</a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    else :
                    ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding: 20px;">
                            Data tidak ditemukan untuk kata kunci "<b><?= htmlspecialchars($keyword) ?></b>"
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>