-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Jan 2026 pada 06.32
-- Versi server: 10.4.24-MariaDB
-- Versi PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_jepang`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_kana`
--

CREATE TABLE `master_kana` (
  `id` int(11) NOT NULL,
  `romaji` varchar(10) DEFAULT NULL,
  `hiragana` varchar(10) DEFAULT NULL,
  `katakana` varchar(10) DEFAULT NULL,
  `type` varchar(20) DEFAULT 'seion'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `master_kana`
--

INSERT INTO `master_kana` (`id`, `romaji`, `hiragana`, `katakana`, `type`) VALUES
(1, 'a', 'あ', 'ア', 'seion'),
(2, 'i', 'い', 'イ', 'seion'),
(3, 'u', 'う', 'ウ', 'seion'),
(4, 'e', 'え', 'エ', 'seion'),
(5, 'o', 'お', 'オ', 'seion'),
(6, 'ka', 'か', 'カ', 'seion'),
(7, 'ki', 'き', 'キ', 'seion'),
(8, 'ku', 'く', 'ク', 'seion'),
(9, 'ke', 'け', 'ケ', 'seion'),
(10, 'ko', 'こ', 'コ', 'seion'),
(11, 'sa', 'さ', 'サ', 'seion'),
(12, 'shi', 'し', 'シ', 'seion'),
(13, 'su', 'す', 'ス', 'seion'),
(14, 'se', 'せ', 'セ', 'seion'),
(15, 'so', 'そ', 'ソ', 'seion'),
(16, 'ta', 'た', 'タ', 'seion'),
(17, 'chi', 'ち', 'チ', 'seion'),
(18, 'tsu', 'つ', 'ツ', 'seion'),
(19, 'te', 'て', 'テ', 'seion'),
(20, 'to', 'と', 'ト', 'seion'),
(21, 'na', 'な', 'ナ', 'seion'),
(22, 'ni', 'に', 'ニ', 'seion'),
(23, 'nu', 'ぬ', 'ヌ', 'seion'),
(24, 'ne', 'ね', 'ネ', 'seion'),
(25, 'no', 'の', 'ノ', 'seion'),
(26, 'ha', 'は', 'ハ', 'seion'),
(27, 'hi', 'ひ', 'ヒ', 'seion'),
(28, 'fu', 'ふ', 'フ', 'seion'),
(29, 'he', 'へ', 'ヘ', 'seion'),
(30, 'ho', 'ほ', 'ホ', 'seion'),
(31, 'ma', 'ま', 'マ', 'seion'),
(32, 'mi', 'み', 'ミ', 'seion'),
(33, 'mu', 'む', 'ム', 'seion'),
(34, 'me', 'め', 'メ', 'seion'),
(35, 'mo', 'も', 'モ', 'seion'),
(36, 'ya', 'や', 'ヤ', 'seion'),
(37, 'yu', 'ゆ', 'ユ', 'seion'),
(38, 'yo', 'よ', 'ヨ', 'seion'),
(39, 'ra', 'ら', 'ラ', 'seion'),
(40, 'ri', 'り', 'リ', 'seion'),
(41, 'ru', 'る', 'ル', 'seion'),
(42, 're', 'れ', 'レ', 'seion'),
(43, 'ro', 'ろ', 'ロ', 'seion'),
(44, 'wa', 'わ', 'ワ', 'seion'),
(45, 'wo', 'を', 'ヲ', 'seion'),
(46, 'n', 'ん', 'ン', 'seion');

-- --------------------------------------------------------

--
-- Struktur dari tabel `vocabulary`
--

CREATE TABLE `vocabulary` (
  `id` int(11) NOT NULL,
  `kanji` varchar(50) DEFAULT NULL,
  `hiragana` varchar(50) NOT NULL,
  `romaji` varchar(50) DEFAULT NULL,
  `arti` varchar(100) NOT NULL,
  `level` varchar(10) DEFAULT 'N5'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `vocabulary`
--

INSERT INTO `vocabulary` (`id`, `kanji`, `hiragana`, `romaji`, `arti`, `level`) VALUES
(1, '猫', 'ねこ', 'neko', 'Kucing', 'N5'),
(2, '犬', 'いぬ', 'inu', 'Anjing', 'N5'),
(3, '水', 'みず', 'mizu', 'Air', 'N5'),
(4, '学生', 'がくせい', 'gakusei', 'Murid', 'N5'),
(5, '食べる', 'たべる', 'taberu', 'Makan', 'N5'),
(6, '赤', 'あか', 'Aka', 'Merah', 'N5'),
(7, '青', 'あお', 'Ao', 'Biru', 'N4'),
(8, '車', 'くるま', 'kuruma', 'Mobil', 'N5'),
(9, '明日', 'あした', 'ashita', 'Besok', 'N5'),
(10, '家族', 'かぞく', 'kazoku', 'Keluarga', 'N4'),
(11, '世界', 'せかい', 'sekai', 'Dunia', 'N4'),
(12, '自由', 'じゆう', 'jiyuu', 'Kebebasan', 'N3'),
(13, '約束', 'やくそく', 'yakusoku', 'Janji', 'N3'),
(14, '経済', 'けいざい', 'keizai', 'Ekonomi', 'N2'),
(15, '憲法', 'けんぽう', 'kenpou', 'Konstitusi', 'N1'),
(16, '私', 'わたし', 'watashi', 'saya, aku', 'N5'),
(17, 'あなた', 'あなた', 'anata', 'kamu, Anda', 'N5'),
(18, 'ある', 'ある', 'aru', 'ada (tidak hidup)', 'N5'),
(19, 'いる', 'いる', 'iru', 'ada (hidup)', 'N5'),
(20, '行く', 'いく', 'iku', 'pergi', 'N5'),
(21, '来る', 'くる', 'kuru', 'datang', 'N5'),
(22, '食べる', 'たべる', 'taberu', 'makan', 'N5'),
(23, '飲む', 'のむ', 'nomu', 'minum', 'N5'),
(24, '分かる', 'わかる', 'wakaru', 'mengerti', 'N5'),
(25, '話す', 'はなす', 'hanasu', 'berbicara', 'N5'),
(26, '学生', 'がくせい', 'gakusei', 'pelajar', 'N5'),
(27, '学校', 'がっこう', 'gakkou', 'sekolah', 'N5'),
(28, '買い物', 'かいもの', 'kaimono', 'belanja', 'N5'),
(29, '家族', 'かぞく', 'kazoku', 'keluarga', 'N5'),
(30, '傘', 'かさ', 'kasa', 'payung', 'N5'),
(31, '風', 'かぜ', 'kaze', 'angin', 'N5'),
(32, '家', 'いえ', 'ie', 'rumah', 'N5'),
(33, 'うち', 'うち', 'uchi', 'rumah (informal)', 'N5'),
(34, '大きい', 'おおきい', 'ookii', 'besar', 'N5'),
(35, '小さい', 'ちいさい', 'chiisai', 'kecil', 'N5'),
(36, '赤字', 'あかじ', 'akaji', 'defisit', 'N1'),
(37, '悪事', 'あくじ', 'akuji', 'perbuatan jahat', 'N1'),
(38, '圧倒', 'あっとう', 'attou', 'mengalahkan, membanjiri', 'N1'),
(39, '扱い', 'あつかい', 'atsukai', 'perlakuan', 'N1'),
(40, '圧力', 'あつりょく', 'atsuryoku', 'tekanan', 'N1'),
(41, '過ち', 'あやまち', 'ayamachi', 'kesalahan', 'N1'),
(42, '買収', 'ばいしゅう', 'baishuu', 'akuisisi', 'N1'),
(43, '爆丹', 'ばくだん', 'bakudan', 'bom', 'N1'),
(44, '弁護', 'べんご', 'bengo', 'pembelaan', 'N1'),
(45, '弁解', 'べんかい', 'benkai', 'penjelasan (pembelaan)', 'N1'),
(46, '貧乏', 'びんぼう', 'binbou', 'kemiskinan', 'N1'),
(47, '敏感', 'びんかん', 'binkan', 'sensitif', 'N1'),
(48, '微笑', 'びしょう', 'bishou', 'senyuman', 'N1'),
(49, '膨張', 'ぼうちょう', 'bouchou', 'pembesaran', 'N1'),
(50, '防衛', 'ぼうえい', 'bouei', 'pertahanan', 'N1'),
(51, '暴力', 'ぼうりょく', 'bouryoku', 'kekerasan', 'N1'),
(52, '侮辱', 'ぶじょく', 'bujoku', 'penghinaan', 'N1'),
(53, '部下', 'ぶか', 'buka', 'bawahan (orang di bawah)', 'N1'),
(54, '分配', 'ぶんぱい', 'bunpai', 'pembagian', 'N1'),
(55, '分散', 'ぶんさん', 'bunsan', 'penyebaran', 'N1'),
(56, '明け方', 'あけがた', 'akegata', 'fajar / awal pagi', 'N2'),
(57, '青白い', 'あおじろい', 'aojiroi', 'pucat, agak putih kebiruan', 'N2'),
(58, '足跡', 'あしあと', 'ashiato', 'jejak kaki', 'N2'),
(59, '売買', 'ばいばい', 'baibai', 'jual beli', 'N2'),
(60, '売店', 'ばいてん', 'baiten', 'kios / stan', 'N2'),
(61, '募集', 'ぼしゅう', 'boshuu', 'perekrutan / pengumuman penerimaan', 'N2'),
(62, '長男', 'ちょうなん', 'chounan', 'anak sulung laki-laki', 'N2'),
(63, '楕円', 'だえん', 'daen', 'bentuk ellips', 'N2'),
(64, '大学院', 'だいがくいん', 'daigakuin', 'sekolah pascasarjana', 'N2'),
(65, '出入口', 'でいりぐち', 'deiriguchi', 'pintu masuk & keluar', 'N2'),
(66, '宴会', 'えんかい', 'enkai', 'pesta / jamuan', 'N2'),
(67, '円周', 'えんしゅう', 'enshuu', 'keliling lingkaran', 'N2'),
(68, '遠足', 'えんそく', 'ensoku', 'piknik / jalan-jalan sekolah', 'N2'),
(69, '学科', 'がっか', 'gakka', 'mata pelajaran / jurusan', 'N2'),
(70, '学会', 'がっかい', 'gakkai', 'pertemuan ilmiah / konferensi', 'N2'),
(71, '学力', 'がくりょく', 'gakuryoku', 'kemampuan akademik', 'N2'),
(72, '外科', 'げか', 'geka', 'departemen bedah / bedah', 'N2'),
(73, '売り切れ', 'うりきれ', 'urikire', 'habis terjual', 'N2'),
(74, '売り切れる', 'うりきれる', 'urikireru', 'menjadi habis / terjual habis', 'N2'),
(75, '売上', 'うりあげ', 'uriage', 'hasil penjualan', 'N2'),
(76, '愛', 'あい', 'ai', 'cinta', 'N3'),
(77, '愛情', 'あいじょう', 'aijou', 'kasih sayang', 'N3'),
(78, '合図', 'あいず', 'aizu', 'tanda / sinyal', 'N3'),
(79, '相手', 'あいて', 'aite', 'lawan / partner', 'N3'),
(80, '明かり', 'あかり', 'akari', 'cahaya / penerangan', 'N3'),
(81, '空き', 'あき', 'aki', 'kosong / lompong', 'N3'),
(82, '明らか', 'あきらか', 'akiraka', 'jelas / nyata', 'N3'),
(83, '諦める', 'あきらめる', 'akirameru', 'menyerah', 'N3'),
(84, '悪魔', 'あくま', 'akuma', 'setan / iblis', 'N3'),
(85, '握手', 'あくしゅ', 'akushu', 'jabat tangan', 'N3'),
(86, '困難', 'こんなん', 'konnan', 'kesulitan / susah', 'N3'),
(87, '婚約', 'こんやく', 'kon’yaku', 'pertunangan', 'N3'),
(88, '混乱', 'こんらん', 'konran', 'kekacauan / kebingungan', 'N3'),
(89, '差', 'さ', 'sa', 'perbedaan / variasi', 'N3'),
(90, '最終', 'さいしゅう', 'saishuu', 'yang terakhir / final', 'N3'),
(91, '財産', 'ざいさん', 'zaisan', 'harta / aset', 'N3'),
(92, '才能', 'さいのう', 'sainou', 'bakat / kemampuan', 'N3'),
(93, '作業', 'さぎょう', 'sagyou', 'pekerjaan / tugas', 'N3'),
(94, '桜', 'さくら', 'sakura', 'bunga sakura', 'N3'),
(95, '酒', 'さけ', 'sake', 'minuman alkohol / sake', 'N3'),
(96, '挨拶', 'あいさつ', 'aisatsu', 'salam / sapaan', 'N4'),
(97, '間', 'あいだ', 'aida', 'di antara', 'N4'),
(98, '青い', 'あおi', 'aoi', 'biru', 'N4'),
(99, '赤い', 'あかい', 'akai', 'merah', 'N4'),
(100, '赤ちゃん', 'あかちゃん', 'akachan', 'bayi', 'N4'),
(101, '上がる', 'あがる', 'agaru', 'naik', 'N4'),
(102, '安心', 'あんしん', 'anshin', 'tenang / lega', 'N4'),
(103, '安全', 'あんぜん', 'anzen', 'aman', 'N4'),
(104, '医者', 'いしゃ', 'isha', 'dokter', 'N4'),
(105, '以上', 'いじょう', 'ijou', 'lebih dari / di atas', 'N4'),
(106, '意見', 'いけん', 'iken', 'pendapat', 'N4'),
(107, '行く', 'いく', 'iku', 'pergi', 'N4'),
(108, '家族', 'かぞく', 'kazoku', 'keluarga', 'N4'),
(109, '買う', 'かう', 'kau', 'membeli', 'N4'),
(110, '学生', 'がくせい', 'gakusei', 'pelajar / siswa', 'N4'),
(111, '返す', 'かえす', 'kaesu', 'mengembalikan', 'N4'),
(112, '帰る', 'かえる', 'kaeru', 'pulang / kembali', 'N4'),
(113, '走る', 'はしる', 'hashiru', 'berlari', 'N4'),
(114, '手伝う', 'てつだう', 'tetsudau', 'membantu', 'N4'),
(115, '天気予報', 'てんきよほう', 'tenki yohou', 'prakiraan cuaca', 'N4'),
(116, '山', 'やま', 'yama', 'gunung', 'N5');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `master_kana`
--
ALTER TABLE `master_kana`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `vocabulary`
--
ALTER TABLE `vocabulary`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `master_kana`
--
ALTER TABLE `master_kana`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT untuk tabel `vocabulary`
--
ALTER TABLE `vocabulary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
