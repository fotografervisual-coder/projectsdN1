<?php
// Simulasi data sekolah lengkap
$sekolah = [
    "nama" => "SDN 1 TANAH ABANG",
    "sinkronisasi_terakhir" => "08 Desember 2025 pkl 08:19:23:020",
    "identitas" => [
        "NPSN" => "10645384",
        "Status" => "Negeri",
        "Bentuk Pendidikan" => "SD",
        "Status Kepemilikan" => "Pemerintah Daerah",
        "SK Pendirian Sekolah" => "07/08/1989",
        "Tanggal SK Pendirian" => "1989-08-07",
        "SK Izin Operasional" => "420/142/Disdik-1/2017",
        "Tanggal SK Izin Operasional" => "2017-01-09"
    ],
    "data_pelengkap" => [
        "Kebutuhan Khusus Dilayani" => "Tidak ada",
        "Nama Bank" => "Bank Sumsel",
        "Cabang KCP/Unit" => "Pendopo",
        "Rekening Atas Nama" => "SDN 1 Tanah Abang"
    ],
    "data_rinci" => [
        "Status BOS" => "-",
        "Waku Penyelenggaraan" => "-",
        "Sertifikasi ISO" => "-",
        "Sumber Listrik" => "-",
        "Daya Listrik" => "",
        "Kecepatan Internet" => ""
    ],
    "kepsek" => "Atika",
    "operator" => "Angga Apriansa Putra, SE",
    "akreditasi" => "B",
    "kurikulum" => "Kurikulum Merdeka",
    "waktu" => "-",
    "gambar" => "school-image.jpg" // Path gambar sekolah Anda, ganti sesuai nama/file Anda
];

// Contoh data peserta didik (dummy)
$data_peserta_didik = [
    ["nama" => "Budi Santoso", "nis" => "12345", "kelas" => "1A", "jenis_kelamin" => "Laki-laki"],
    ["nama" => "Siti Aminah", "nis" => "12346", "kelas" => "1B", "jenis_kelamin" => "Perempuan"],
    ["nama" => "Agus Salim", "nis" => "12347", "kelas" => "2A", "jenis_kelamin" => "Laki-laki"],
];

// Contoh data rombel (dummy)
$data_rombel = [
    ["nama_rombel" => "1A", "wali_kelas" => "Ibu Sari", "jumlah_siswa" => 30],
    ["nama_rombel" => "1B", "wali_kelas" => "Pak Joko", "jumlah_siswa" => 28],
];

// Contoh data guru (dummy)
$data_guru = [
    ["nama" => "Ibu Sari", "nip" => "198506122010011001", "mapel" => "Matematika"],
    ["nama" => "Pak Joko", "nip" => "198001152009011002", "mapel" => "Bahasa Indonesia"],
];

// Contoh data pegawai (dummy)
$data_pegawai = [
    ["nama" => "Bapak Suryo", "nip" => "197811102005031003", "jabatan" => "Kepala TU"],
];

// Contoh data sarpras (dummy)
$data_sarpras = [
    ["nama_sarana" => "Laboratorium Komputer", "jumlah" => 20],
    ["nama_sarana" => "Perpustakaan", "jumlah" => 1],
];

// Contoh hasil pencarian sekolah (dummy)
$hasil_pencarian = [
    [
        "npsn" => "10645384",
        "nama" => "SDN 1 TANAH ABANG",
        "status" => "Negeri",
        "kabupaten" => "Penukal Abab Lematang Ilir",
        "kecamatan" => "Tanah Abang"
    ],
    [
        "npsn" => "10645385",
        "nama" => "SDN 2 TANAH ABANG",
        "status" => "Swasta",
        "kabupaten" => "Penukal Abab Lematang Ilir",
        "kecamatan" => "Tanah Abang"
    ]
];

// Tangkap menu aktif dan submenu
$menu = isset($_GET['menu']) ? $_GET['menu'] : "beranda";
$submenu = isset($_GET['submenu']) ? $_GET['submenu'] : "data_sekolah";

function isActiveMenu($menu, $submenu, $currentMenu, $currentSubmenu = null) {
    if ($currentSubmenu === null) return $menu == $currentMenu ? 'active' : '';
    return ($menu == $currentMenu && $submenu == $currentSubmenu) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Data Pokok Pendidikan (DAPODIK)</title>
<style>
    /* CSS Tema Modern */
    body, html {margin:0; padding:0; font-family: Arial, sans-serif; background:#f9f9f9; color:#333}
    a {color:#007bff; text-decoration:none}
    a:hover {text-decoration:underline}
    ul {list-style:none; margin:0; padding:0}
    header .container, nav .container, main .container, footer .container {max-width:1200px; margin:0 auto; padding:0 15px;}
    /* Header */
    header {
        background:#00bdac;
        color:#fff;
        padding:15px 0;
        box-shadow:0 4px 6px rgba(0,0,0,0.1);
    }
    header .container {display:flex; align-items:center; gap:15px;}
    header img {height:70px;}
    header .title {
        font-weight:700;
        font-size:18px;
        line-height:1.2;
    }
    header .subtitle {
        font-size:13px;
        opacity:0.9;
        font-weight:500;
        margin-top:4px;
    }
    /* Navbar */
    nav {
        background:#009882;
    }
    nav .container {
        display: flex;
        align-items: center;
    }
    nav ul {
        display: flex;
        gap:20px;
        font-size:14px;
        font-weight:600;
        width:100%;
    }
    nav ul li {
        position: relative;
    }
    nav ul li a {
        display: block;
        padding: 12px 10px;
        color: #fff;
    }
    nav ul li a.active, nav ul li:hover > a {
        background: #00c6b3;
        border-radius: 3px;
    }
    nav ul li ul.dropdown {
        position: absolute;
        background: #fff;
        color: #444;
        border: 1px solid #ddd;
        box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        top: 100%;
        left: 0;
        min-width: 180px;
        display: none;
        z-index: 99;
    }
    nav ul li:hover ul.dropdown {
        display: block;
    }
    nav ul li ul.dropdown li a {
        color: #333;
        font-weight: 500;
        padding: 10px 12px;
    }
    nav ul li ul.dropdown li a:hover {
        background: #00c6b3;
        color: white;
    }
    /* Breadcrumb */
    .breadcrumb {
        max-width: 1200px;
        margin: 15px auto;
        padding: 5px 15px;
        font-size: 13px;
        background: #e9ecef;
        border-radius: 3px;
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        align-items: center;
    }
    .breadcrumb a {
        color: #007bff;
        text-decoration:none;
    }
    .breadcrumb span.sep {
        color: #6c757d;
        user-select:none;
    }
    /* Banner Sekolah */
    .banner-sekolah {
        max-width: 1200px;
        margin: 15px auto;
        background: linear-gradient(135deg, #ab3246, #88428a);
        border-radius: 8px;
        color: #fff;
        position: relative;
        padding: 35px 150px 30px 30px;
        box-shadow: 0 5px 15px rgba(171,50,70,.8);
        font-weight: 700;
        font-size: 28px;
        text-transform: uppercase;
        letter-spacing: 1.2px;
    }
    .banner-sekolah small {
        position: absolute;
        bottom: 10px;
        left: 30px;
        font-weight: 400;
        text-transform:none;
        font-size: 13px;
        opacity: 0.8;
        font-style: italic;
    }
    .btn-unduh-profil {
        position: absolute;
        top: 30px;
        right: 30px;
        background: #d32f2f;
        padding: 12px 22px;
        border-radius: 4px;
        color: white;
        font-weight: 700;
        text-transform: uppercase;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        font-size: 14px;
        box-shadow: 0 2px 6px rgba(211,47,47,.8);
    }
    .btn-unduh-profil svg {
        fill: white;
        width: 18px;
        height: 18px;
    }
    /* Content Wrapper */
    .content {
        max-width: 1200px;
        margin: 25px auto 50px auto;
        padding: 0 15px;
        display: flex;
        gap: 30px;
        min-height: 540px;
    }
    /* Sidebar */
    aside.sidebar {
        width: 270px;
        background: #fff;
        border-radius: 7px;
        padding: 25px 20px;
        box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 24px;
        user-select:none;
    }
    .icon-school {
        background: #009688;
        width: 90px;
        height: 90px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-size: 36px;
    }
    .sidebar button {
        width: 100%;
        padding: 12px 0;
        font-weight: 700;
        font-size: 14px;
        border-radius: 5px;
        cursor: pointer;
        border: none;
        color: white;
        transition: background-color 0.3s;
        user-select:none;
    }
    .btn-data-sekolah {
        background-color: #009688;
    }
    .btn-data-rapor {
        background-color: #f26322;
    }
    .btn-data-sekolah:hover {
        background-color: #007a73;
    }
    .btn-data-rapor:hover {
        background-color: #c94a03;
    }
    .info {
        width: 100%;
        font-size: 14px;
        color: #444;
    }
    .info-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #eee;
        user-select:none;
    }
    .info-item span.label {
        font-weight: 600;
        color: #666;
    }
    /* Main content */
    main.main-content {
        flex-grow: 1;
        background: white;
        border-radius: 8px;
        padding: 30px 40px;
        box-shadow: 0 2px 12px rgb(0 0 0 / 0.1);
        font-size: 14px;
        color: #333;
        overflow-x: auto;
    }
    /* Tabs */
    .tabs {
        display: flex;
        font-size: 15px;
        margin-bottom: 18px;
        border-bottom: 2px solid #ddd;
        gap: 25px;
        user-select:none;
    }
    .tabs button {
        border: none;
        background: none;
        cursor: pointer;
        padding: 8px 10px;
        color: #666;
        font-weight: 600;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
        user-select:none;
    }
    .tabs button.active {
        color: #009688;
        border-color: #009688;
        cursor: default;
    }
    /* Card group */
    .card-group {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }
    .card {
        background: #e0f7fa;
        border-radius: 6px;
        flex: 1 1 290px;
        padding: 22px 28px;
        box-sizing: border-box;
        box-shadow: 0 2px 10px rgb(0 0 0 / 0.06);
    }
    .card h4 {
        background: #009688;
        color: white;
        font-weight: 700;
        padding: 10px 15px;
        margin-bottom: 15px;
        border-radius: 5px;
        user-select:none;
    }
    .card p {
        line-height: 1.5;
        margin-bottom: 10px;
    }
    .card p b {
        display: inline-block;
        width: 170px;
        color: #00675b;
    }
    /* Table styling */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    table, th, td {
        border: 1px solid #ddd;
    }
    th, td {
        padding: 9px 12px;
        font-size: 14px;
        text-align: left;
    }
    th {
        background: #009688;
        color: #fff;
        font-weight: 700;
    }
    td a {
        color: #007bff;
    }
    /* Footer */
    footer {
        background: #222;
        color: #ccc;
        padding: 40px 15px 25px;
        font-size: 14px;
    }
    footer .footer-columns {
        display: flex;
        justify-content: space-between;
        max-width: 1200px;
        margin: 0 auto 15px;
        flex-wrap: wrap;
        gap: 25px;
    }
    footer .col {
        flex: 1 1 180px;
    }
    footer .col h5 {
        color: white;
        font-weight: 700;
        margin-bottom: 16px;
        font-size: 16px;
    }
    footer .col ul {
        padding-left: 0;
        margin: 0;
    }
    footer .col ul li {
        margin-bottom: 8px;
    }
    footer .col ul li a,
    footer .col ul li {
        color: #ccc;
        font-size: 13px;
    }
    footer .col ul li a:hover {
        color: #fff;
    }
    footer .col p {
        font-size: 13px;
        color: #ccc;
    }
    footer .copy {
        text-align: center;
        font-size: 13px;
        color: #888;
        border-top: 1px solid #444;
        padding-top: 10px;
        user-select:none;
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.tabs button');
    const contents = ['profil','rekapitulasi','kontak'];
    let activeIndex = 0;

    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => {
            tabs[activeIndex].classList.remove('active');
            activeIndex = i;
            tab.classList.add('active');
            window.location.href = `?menu=data_pokok&submenu=data_sekolah#tab-${contents[i]}`;
        });
    });
});
</script>
</head>
<body>

<header>
    <div class="container">
        <img src="kemendikbud.png" alt="Logo" />
        <div>
            <div class="title">Data Pokok Pendidikan (DAPODIK)</div>
            <div class="subtitle">Direktorat Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar dan Pendidikan Menengah<br>Kementerian Pendidikan Dasar dan Menengah</div>
        </div>
    </div>
</header>

<nav>
    <div class="container">
        <ul>
            <li><a href="?menu=beranda" class="<?= isActiveMenu($menu, $submenu, 'beranda') ?>">Beranda</a></li>
            <li><a href="?menu=unduhan" class="<?= isActiveMenu($menu, $submenu, 'unduhan') ?>">Unduhan</a></li>
            <li><a href="?menu=berita" class="<?= isActiveMenu($menu, $submenu, 'berita') ?>">Berita</a></li>
            <li>
                <a href="#" class="<?= isActiveMenu($menu, $submenu, 'data_pokok') ?>">Data Pokok ▼</a>
                <ul class="dropdown">
                    <li><a href="?menu=data_pokok&submenu=pencarian" class="<?= isActiveMenu($menu, $submenu, 'data_pokok', 'pencarian') ?>">Pencarian</a></li>
                    <li><a href="?menu=data_pokok&submenu=data_sekolah" class="<?= isActiveMenu($menu, $submenu, 'data_pokok', 'data_sekolah') ?>">Data Sekolah</a></li>
                    <li><a href="?menu=data_pokok&submenu=data_siswa" class="<?= isActiveMenu($menu, $submenu, 'data_pokok', 'data_siswa') ?>">Data Peserta Didik</a></li>
                    <li><a href="?menu=data_pokok&submenu=data_rombel" class="<?= isActiveMenu($menu, $submenu, 'data_pokok', 'data_rombel') ?>">Data Rombel</a></li>
                    <li><a href="?menu=data_pokok&submenu=data_guru" class="<?= isActiveMenu($menu, $submenu, 'data_pokok', 'data_guru') ?>">Data Guru</a></li>
                    <li><a href="?menu=data_pokok&submenu=data_pegawai" class="<?= isActiveMenu($menu, $submenu, 'data_pokok', 'data_pegawai') ?>">Data Pegawai</a></li>
                    <li><a href="?menu=data_pokok&submenu=data_sarpras" class="<?= isActiveMenu($menu, $submenu, 'data_pokok', 'data_sarpras') ?>">Data Sarpras</a></li>
                </ul>
            </li>
            <li><a href="?menu=progres_data" class="<?= isActiveMenu($menu, $submenu, 'progres_data') ?>">Progres Data ▼</a></li>
            <li><a href="?menu=bantuan" class="<?= isActiveMenu($menu, $submenu, 'bantuan') ?>">Bantuan ▼</a></li>
            <li><a href="?menu=login" class="<?= isActiveMenu($menu, $submenu, 'login') ?>">Login</a></li>
        </ul>
    </div>
</nav>

<div class="breadcrumb" aria-label="breadcrumb">
    <a href="?menu=beranda">Beranda</a>
    <span class="sep">/</span>
    <a href="?menu=data_pokok&submenu=data_sekolah">Data Sekolah</a>
    <span class="sep">/</span>
    <span>Prov. Sumatera Selatan / Kab. Penukal Abab Lematang Ilir / KEC. TANAH ABANG / <?= htmlspecialchars($sekolah['nama']) ?></span>
</div>

<section class="banner-sekolah" role="region" aria-label="Banner Profil Sekolah">
    <?= htmlspecialchars($sekolah['nama']) ?>
    <small>Sinkronisasi terakhir : <?= htmlspecialchars($sekolah['sinkronisasi_terakhir']) ?></small>
    <a href="?menu=data_pokok&submenu=unduh_profil" 
        title="Unduh Profil Sekolah" class="btn-unduh-profil" aria-label="Tombol Unduh Profil Sekolah">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M19 2H8c-1.1 0-2 .9-2 2v4H5c-1.1 0-2 .9-2 2v10c0 .55.45 1 1 
                1h14c.55 0 1-.45 1-1V7l-5-5zM8 9V4l5 5H8z"/>
        </svg>
        UNDUH PROFIL
    </a>
</section>

<div class="content">
    <aside class="sidebar" role="complementary">
        <div class="icon-school" title="Ikon Sekolah">🏫</div>
        <button class="btn-data-sekolah" aria-label="Tombol Data Sekolah Kita">DATA SEKOLAH KITA</button>
        <button class="btn-data-rapor" aria-label="Tombol Data Rapor PMP">DATA RAPOR PMP</button>

        <div class="info" aria-label="Informasi Sekolah">
            <div class="info-item"><span class="label">Kepsek :</span> <span class="value"><?= htmlspecialchars($sekolah['kepsek']) ?></span></div>
            <div class="info-item"><span class="label">Operator :</span> <span class="value"><?= htmlspecialchars($sekolah['operator']) ?></span></div>
            <div class="info-item"><span class="label">Akreditasi :</span> <span class="value"><?= htmlspecialchars($sekolah['akreditasi']) ?></span></div>
            <div class="info-item"><span class="label">Kurikulum :</span> <span class="value"><?= htmlspecialchars($sekolah['kurikulum']) ?></span></div>
            <div class="info-item"><span class="label">Waktu :</span> <span class="value"><?= htmlspecialchars($sekolah['waktu']) ?></span></div>
        </div>
    </aside>

    <main class="main-content" role="main" tabindex="0">
    <?php
    switch($submenu){
        case 'pencarian':
            ?>
            <h2>Pencarian Data Sekolah</h2>
            <form method="GET" action="" style="margin-bottom: 30px;" aria-label="Form Pencarian Data Sekolah">
                <input type="hidden" name="menu" value="data_pokok" />
                <input type="hidden" name="submenu" value="pencarian" />
                
                <label for="npsn">NPSN :</label>
                <input type="text" id="npsn" name="npsn" style="margin-right:20px; padding:5px;" placeholder="Masukkan NPSN..." />

                <label for="nama">Nama Sekolah :</label>
                <input type="text" id="nama" name="nama" style="margin-right:20px; padding:5px;" placeholder="Masukkan Nama Sekolah..." />

                <button type="submit" style="background:#009688; color:white; padding:6px 18px; border:none; border-radius:3px; cursor:pointer;">Cari</button>
            </form>
            <?php
            $npsnFilter = isset($_GET['npsn']) ? trim($_GET['npsn']) : "";
            $namaFilter = isset($_GET['nama']) ? strtolower(trim($_GET['nama'])) : "";

            $filteredSekolah = [];
            foreach($hasil_pencarian as $skl){
                if(($npsnFilter === "" || stripos($skl['npsn'], $npsnFilter) !== false) &&
                ($namaFilter === "" || strpos(strtolower($skl['nama']), $namaFilter) !== false)){
                    $filteredSekolah[] = $skl;
                }
            }
            ?>

            <table aria-label="Tabel Hasil Pencarian Sekolah">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NPSN</th>
                        <th>Nama Sekolah</th>
                        <th>Status</th>
                        <th>Kabupaten</th>
                        <th>Kecamatan</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(count($filteredSekolah) > 0): ?>
                    <?php foreach ($filteredSekolah as $i => $skl): ?>
                    <tr>
                        <td style="text-align:center;"><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($skl['npsn']) ?></td>
                        <td><a href="?menu=data_pokok&submenu=data_sekolah"><?= htmlspecialchars($skl['nama']) ?></a></td>
                        <td><?= htmlspecialchars($skl['status']) ?></td>
                        <td><?= htmlspecialchars($skl['kabupaten']) ?></td>
                        <td><?= htmlspecialchars($skl['kecamatan']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:15px;">Data tidak ditemukan</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
            <?php
            break;

        case 'data_sekolah':
            ?>
            <div class="tabs" role="tablist" aria-label="Tab Menu Data Sekolah">
                <button class="active" type="button" role="tab" aria-selected="true" aria-controls="tab-profil" id="tabProfil">Profil</button>
                <button type="button" role="tab" aria-selected="false" aria-controls="tab-rekapitulasi" id="tabRekapitulasi">Rekapitulasi</button>
                <button type="button" role="tab" aria-selected="false" aria-controls="tab-kontak" id="tabKontak">Kontak</button>
            </div>

            <div id="tab-profil" role="tabpanel" aria-labelledby="tabProfil" tabindex="0">
                <div style="text-align:center; margin-bottom: 20px;">
                    <img src="sdn1.jpg" alt="fotoSDN1TANAHABANG" style="max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);" />
                </div>

                <div class="card-group">
                    <section class="card" role="region" aria-label="Identitas Sekolah">
                        <h4>Identitas Sekolah</h4>
                        <?php foreach ($sekolah['identitas'] as $k => $v): ?>
                            <p><b><?= htmlspecialchars($k) ?> :</b> <?= htmlspecialchars($v) ?></p>
                        <?php endforeach; ?>
                    </section>
                    <section class="card" role="region" aria-label="Data Pelengkap Sekolah">
                        <h4>Data Pelengkap</h4>
                        <?php foreach ($sekolah['data_pelengkap'] as $k => $v): ?>
                            <p><b><?= htmlspecialchars($k) ?> :</b> <?= htmlspecialchars($v) ?></p>
                        <?php endforeach; ?>
                    </section>
                    <section class="card" role="region" aria-label="Data Rinci Sekolah">
                        <h4>Data Rinci</h4>
                        <?php foreach ($sekolah['data_rinci'] as $k => $v): ?>
                            <p><b><?= htmlspecialchars($k) ?> :</b> <?= ($v !== '') ? htmlspecialchars($v) : '-' ?></p>
                        <?php endforeach; ?>
                    </section>
                </div>
            </div>

            <div id="tab-rekapitulasi" role="tabpanel" aria-labelledby="tabRekapitulasi" style="display:none;" tabindex="0">
                <h2>Rekapitulasi Data</h2>
                <p>...konten rekapitulasi di sini...</p>
                <!-- Anda bisa tambahkan konten rekapitulasi sesuai kebutuhan -->
                 <div class="data-header">Data PTK dan PD</div>
    <table>
        <thead>
            <tr>
                <th>Uraian</th>
                <th>Guru</th>
                <th>Tendik</th>
                <th>PTK</th>
                <th>PD</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Laki-laki</td><td class="green-number">11</td><td class="green-number">2</td><td class="green-number">13</td><td class="green-number">171</td></tr>
            <tr><td>Perempuan</td><td class="green-number">11</td><td class="green-number">3</td><td class="green-number">14</td><td class="green-number">135</td></tr>
            <tr style="font-weight:bold;"><td>Total</td><td class="green-number">22</td><td class="green-number">5</td><td class="green-number">27</td><td class="green-number">306</td></tr>
        </tbody>
    </table>

    <p><b>Keterangan :</b></p>
    <ul style="margin-top:-10px; margin-left: 18px;">
        <li>Data Rekap Per Tanggal <strong>11 Desember 2025</strong></li>
        <li>Penghitungan PTK adalah yang sudah mendapat penugasan, berstatus aktif dan terdaftar di sekolah induk.</li>
        <li>Singkatan :
            <ol>
                <li>PTK = Guru ditambah Tendik</li>
                <li>PD = Peserta Didik</li>
            </ol>
        </li>
    </ul>

    <div class="data-header" style="margin-top: 25px;">Data Sarpras</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis Sarpras</th>
                <th>Semester 2023/2024 Genap</th>
                <th>Semester 2024/2025 Ganjil</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>1</td><td>Ruang Kelas</td><td class="green-number">12</td><td class="green-number">12</td></tr>
            <tr><td>2</td><td>Ruang Perpustakaan</td><td class="green-number">1</td><td class="green-number">1</td></tr>
            <tr><td>3</td><td>Ruang Laboratorium</td><td>0</td><td>0</td></tr>
            <tr><td>4</td><td>Ruang Praktik</td><td>0</td><td>0</td></tr>
            <tr><td>5</td><td>Ruang Pimpinan</td><td class="green-number">1</td><td class="green-number">1</td></tr>
            <tr><td>6</td><td>Ruang Guru</td><td class="green-number">1</td><td class="green-number">1</td></tr>
            <tr><td>7</td><td>Ruang Ibadah</td><td class="green-number">1</td><td>0</td></tr>
            <tr><td>8</td><td>Ruang UKS</td><td>0</td><td>0</td></tr>
            <tr><td>9</td><td>Ruang Toilet</td><td class="green-number">6</td><td class="green-number">4</td></tr>
            <tr><td>10</td><td>Ruang Gudang</td><td class="green-number">1</td><td class="green-number">1</td></tr>
            <tr><td>11</td><td>Ruang Sirkulasi</td><td>0</td><td>0</td></tr>
            <tr><td>12</td><td>Tempat Bermain / Olahraga</td><td>0</td><td>0</td></tr>
            <tr><td>13</td><td>Ruang TU</td><td>0</td><td>0</td></tr>
            <tr><td>14</td><td>Ruang Konseling</td><td>0</td><td>0</td></tr>
            <tr><td>15</td><td>Ruang OSIS</td><td>0</td><td>0</td></tr>
            <tr><td>16</td><td>Ruang Bangunan</td><td class="green-number">12</td><td class="green-number">11</td></tr>
            <tr style="font-weight:bold;"><td colspan="2">Total</td><td class="green-number">35</td><td class="green-number">31</td></tr>
        </tbody>
    </table>

    <div class="data-header" style="margin-top: 25px;">Data Sanitasi</div>
    <table>
        <thead>
            <tr><th>No</th><th>Nama Variabel</th><th>Uraian</th></tr>
        </thead>
        <tbody>
            <tr><td>1</td><td>Sumber air</td><td>-</td></tr>
            <tr><td>2</td><td>Sumber air minum</td><td>-</td></tr>
            <tr><td>3</td><td>Kecukupan air bersih</td><td>-</td></tr>
            <tr><td>4</td><td>Sekolah menyediakan jamban yang dilengkapi dengan fasilitas pendukung untuk digunakan oleh siswa berkebutuhan khusus</td><td>-</td></tr>
            <tr><td>5</td><td>Tipe Jamban</td><td>-</td></tr>
            <tr><td>6</td><td>Jumlah hari dalam seminggu siswa mengikuti kegiatan cuci tangan berkelompok</td><td>-</td></tr>
            <tr><td>7</td><td>Jumlah tempat cuci tangan</td><td>-</td></tr>
            <tr><td>8</td><td>Jumlah tempat cuci tangan rusak</td><td>-</td></tr>
            <tr><td>9</td><td>Apakah sabun dan air mengalir pada tempat cuci tangan</td><td>-</td></tr>
            <tr><td>10</td><td>Sekolah memiliki saluran pembungan air limbah dari jamban</td><td>-</td></tr>
            <tr><td>11</td><td>Sekolah pernah menguras tangki septik dalam 3 hingga 5 tahun terakhir dengan truk/motor sedot tinja</td><td>-</td></tr>
        </tbody>
    </table>

    <div class="data-header" style="margin-top: 25px;">Data Rombongan Belajar</div>
    <p><b>SDN 1 TANAH ABANG</b> memiliki <b>jumlah rombel sebanyak 13</b>, dengan uraian sebagai berikut:</p>
    <!-- Bisa tambah detail rombel disini -->
    </section>
            </div>

            <div id="tab-kontak" role="tabpanel" aria-labelledby="tabKontak" style="display:none;" tabindex="0">
                <h2>Kontak Sekolah</h2>
                <p>...kontak dan alamat sekolah...</p>
                <!-- Anda bisa tambahkan detail kontak di sini -->
    <div class="data-header">Kontak Utama</div>
    <p><b>Alamat</b> : Tanah Abang Jaya</p>
    <p><b>RT / RW</b> : 0 / 0</p>
    <p><b>Dusun</b> : Dusun II Tanah Abang Jaya</p>
    <p><b>Desa / Kelurahan</b> : Tanah Abang Utara</p>
    <p><b>Kecamatan</b> : KEC. TANAH ABANG</p>
    <p><b>Kabupaten</b> : Kab. Penukal Abab Lematang Ilir</p>
    <p><b>Provinsi</b> : Prov. Sumatera Selatan</p>
    <p><b>Kode Pos</b> : 31314</p>
    <p><b>Lintang</b> : -3</p>
    <p><b>Bujur</b> : 104</p>

    <div class="data-header" style="margin-top: 25px;">Peta Lokasi</div>
    <div style="width:100%; height:300px; background:#f0f0f0; border:1px solid #ccc; border-radius:4px;"></div>
</section>
            </div>

            <script>
            // Script sederhana pindah tab
            const tabs = document.querySelectorAll(".tabs button");
            const panels = [document.getElementById("tab-profil"), document.getElementById("tab-rekapitulasi"), document.getElementById("tab-kontak")];
            tabs.forEach((tab, i) => {
                tab.addEventListener("click", () => {
                    tabs.forEach(t => {
                        t.classList.remove("active");
                        t.setAttribute("aria-selected", "false");
                    });
                    panels.forEach(p => p.style.display = "none");
                    tabs[i].classList.add("active");
                    tabs[i].setAttribute("aria-selected", "true");
                    panels[i].style.display = "block";
                    panels[i].focus();
                });
            });
            </script>
            <?php
            break;

        case 'data_siswa':
            ?>
            <h2>Data Peserta Didik</h2>
            <table aria-label="Tabel Data Peserta Didik">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jenis Kelamin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_peserta_didik as $i => $siswa): ?>
                    <tr>
                        <td style="text-align:center;"><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($siswa['nis']) ?></td>
                        <td><?= htmlspecialchars($siswa['nama']) ?></td>
                        <td><?= htmlspecialchars($siswa['kelas']) ?></td>
                        <td><?= htmlspecialchars($siswa['jenis_kelamin']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php
            break;

        case 'data_rombel':
            ?>
            <h2>Data Rombel</h2>
            <table aria-label="Tabel Data Rombel">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Rombel</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Siswa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_rombel as $i => $rombel): ?>
                    <tr>
                        <td style="text-align:center;"><?= $i +1 ?></td>
                        <td><?= htmlspecialchars($rombel['nama_rombel']) ?></td>
                        <td><?= htmlspecialchars($rombel['wali_kelas']) ?></td>
                        <td><?= htmlspecialchars($rombel['jumlah_siswa']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php
            break;

        case 'data_guru':
            ?>
            <h2>Data Guru</h2>
            <table aria-label="Tabel Data Guru">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Mata Pelajaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_guru as $i => $guru): ?>
                    <tr>
                        <td style="text-align:center;"><?= $i +1 ?></td>
                        <td><?= htmlspecialchars($guru['nip']) ?></td>
                        <td><?= htmlspecialchars($guru['nama']) ?></td>
                        <td><?= htmlspecialchars($guru['mapel']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php
            break;

        case 'data_pegawai':
            ?>
            <h2>Data Pegawai</h2>
            <table aria-label="Tabel Data Pegawai">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_pegawai as $i => $pgw): ?>
                    <tr>
                        <td style="text-align:center;"><?= $i +1 ?></td>
                        <td><?= htmlspecialchars($pgw['nip']) ?></td>
                        <td><?= htmlspecialchars($pgw['nama']) ?></td>
                        <td><?= htmlspecialchars($pgw['jabatan']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php
            break;
        
        case 'data_sarpras':
            ?>
            <h2>Data Sarana dan Prasarana</h2>
            <table aria-label="Tabel Data Sarpras">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Sarana</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_sarpras as $i => $sarpras): ?>
                    <tr>
                        <td style="text-align:center;"><?= $i +1 ?></td>
                        <td><?= htmlspecialchars($sarpras['nama_sarana']) ?></td>
                        <td><?= htmlspecialchars($sarpras['jumlah']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php
            break;

        case 'unduh_profil':
            ?>
            <h2>Unduh Profil Sekolah</h2>
            <div style="background:#e1f5fe; padding:20px; border-radius:5px; max-width:800px; margin:auto; font-size:14px; line-height:1.5;">
                <p>Silakan klik tombol di bawah ini untuk mengunduh profil sekolah <strong><?= htmlspecialchars($sekolah['nama']) ?></strong> dalam format PDF.</p>
                <a href="files/profil_sdn1_tanah_abang.pdf" download
                   style="display:inline-block; padding:12px 22px; background:#d32f2f; color:white; font-weight: 700; border-radius:4px; text-decoration:none; user-select:none;">
                   📥 Unduh Profil PDF
                </a>
            </div>
            <?php
            break;

        case 'beranda':
        default:
            ?>
            <h2>Selamat Datang di Website Pendidikan</h2>
            <p>Pilih menu Data Pokok untuk melihat detail informasi sekolah.</p>
            <?php
    }
    ?>
    </main>
</div>

<footer role="contentinfo">
    <div class="footer-columns container">
        <div class="col">
            <h5>Layanan</h5>
            <ul>
                <li><a href="#">Data Referensi Pusdatin</a></li>
                <li><a href="#">Akreditasi Sekolah</a></li>
                <li><a href="#">Perpustakaan</a></li>
                <li><a href="#">Rumah Belajar</a></li>
            </ul>
        </div>
        <div class="col">
            <h5>Unit Utama</h5>
            <ul>
                <li><a href="#">Kemdikbud</a></li>
                <li><a href="#">Sekretariat Jenderal</a></li>
                <li><a href="#">Ditjen Vokasi</a></li>
                <li><a href="#">Ditjen Kebudayaan</a></li>
            </ul>
        </div>
        <div class="col">
            <h5>Direktorat</h5>
            <ul>
                <li><a href="#">Direktorat SD</a></li>
                <li><a href="#">Direktorat SMP</a></li>
                <li><a href="#">Direktorat SMA</a></li>
                <li><a href="#">Direktorat SMK</a></li>
                <li><a href="#">Direktorat PMPK</a></li>
            </ul>
        </div>
        <div class="col">
            <h5>Hubungi Kami</h5>
            <p>
                Direktorat Jenderal Pendidikan Anak Usia Dini,<br>
                Pendidikan Dasar dan Pendidikan Menengah<br><br>
                Kompleks Kemendikdasmen Gedung E Lantai 5<br>
                Jl. Jenderal Sudirman Senayan Jakarta, 10270<br><br>
                No Telp: 021-5725610<br>
                Fax: 021-5725610<br>
                Email: dapo@kemdikbud.go.id<br>
                Instagram: dapodik_official
            </p>
        </div>
    </div>
    <div class="copy">Hak Cipta &copy; Kementerian Pendidikan Dasar dan Menengah 2025 (100)</div>
</footer>

</body>
</html>
