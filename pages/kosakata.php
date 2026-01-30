<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kamus API Client</title>
    <link rel="stylesheet" href="../assets/css/style.css"> 
</head>
<body>
    <nav>
        <h1>📚 Kamus</h1>
        <div>
            <a href="../index.php">Home</a>
        </div>
    </nav>

    <div class="container">
        <div class="filter-bar">
            <span>Filter: </span>
            <button onclick="loadData('')">Semua</button>
            <button onclick="loadData('N5')">N5</button>
            <button onclick="loadData('N4')">N4</button>
            <button onclick="loadData('N3')">N3</button>
            <button onclick="loadData('N2')">N2</button>
            <button onclick="loadData('N1')">N1</button>
        </div>

        <div class="card-grid" id="data-container">
            <p>Sedang memuat data...</p>
        </div>
    </div>

    <script>
        // Fungsi untuk mengambil data dari API
        function loadData(level) {
            const container = document.getElementById('data-container');
            container.innerHTML = "<p>Sedang mengambil data...</p>"; // Loading state

            // Tentukan URL API (Bisa semua atau filter level)
            let url = '../api/vocabulary.php';
            if (level) {
                url += '?level=' + level;
            }

            // 1. Panggil API menggunakan FETCH
            fetch(url)
                .then(response => response.json()) // 2. Ubah respon jadi JSON
                .then(result => {
                    // 3. Render HTML berdasarkan data JSON
                    container.innerHTML = ""; // Bersihkan loading text

                    if (result.data.length === 0) {
                        container.innerHTML = "<p>Data tidak ditemukan.</p>";
                        return;
                    }

                    result.data.forEach(item => {
                        // Membuat kartu HTML untuk setiap data
                        const card = `
                            <div class='card'>
                                <span class='level-tag badge-${item.level.toLowerCase()}'>${item.level}</span>
                                <div class='kanji'>${item.kanji}</div>
                                <div class='reading'>${item.hiragana}</div>
                                <div class='romaji'>${item.romaji}</div>
                                <div class='meaning'>${item.arti}</div>
                            </div>
                        `;
                        container.innerHTML += card;
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    container.innerHTML = "<p style='color:red'>Gagal memuat data API.</p>";
                });
        }

        // Panggil fungsi saat halaman pertama kali dibuka
        loadData('');
    </script>
</body>
</html>