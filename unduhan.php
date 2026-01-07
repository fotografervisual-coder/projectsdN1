<?php
// File: unduhan.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Data Pokok Pendidikan (DAPODIK) - Unduhan</title>
<style>
  body {font-family: Arial,sans-serif; background:#f7f7f7; color:#333; margin:0; padding:0;}
  .header {
    background:#009e9d; color:#fff; padding: 15px 30px; display:flex; align-items:center; gap:20px;
  }
  .header img {height:50px;}
  .header-text h1 {margin:0; font-size:20px; font-weight:700;}
  .header-text p.subtitle {font-size:13px; margin:5px 0 0;}
  .header-text p.subsubtitle {font-size:11px; opacity:0.9;}

  nav.navbar {
    background:#009e9d;
  }
  nav ul.menu {
    max-width:1100px; margin:0 auto; padding-left:0;
    list-style:none;
    display:flex;
    color:#fff;
    font-weight:bold;
    font-size:14px;
  }
  nav ul.menu li {
    padding: 15px 25px;
    cursor:pointer;
    position: relative;
  }
  nav ul.menu li.active,
  nav ul.menu li:hover {
    background: #047070;
    border-bottom: 3px solid #ffd400;
  }
  nav ul.menu li a {
    color: inherit;
    text-decoration:none;
  }

  .breadcrumb {
    max-width:1100px;
    background: #f4f6f6;
    padding: 10px 20px;
    margin: 15px auto;
    font-size: 12px;
    border-radius: 3px;
    color: #555;
  }
  .breadcrumb a {
    color: #009e9d;
    text-decoration: none;
  }
  .breadcrumb a:hover {
    text-decoration: underline;
  }
  .breadcrumb span.separator {
    margin: 0 8px;
  }

  .content {
    max-width: 1100px;
    margin: 0 auto 80px;
    background:#fff;
    padding: 35px 40px;
    border-radius: 7px;
    box-shadow: 0 0 10px rgb(0 0 0 / 0.08);
  }
  .tabs {
    display: flex;
    gap: 40px;
    border-bottom: 2px solid #ddd;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 13px;
    margin-bottom: 30px;
    color: #666;
  }
  .tabs div {
    padding-bottom: 10px;
    cursor:pointer;
    user-select:none;
  }
  .tabs div.active {
    color: #009e9d;
    border-bottom: 3px solid #009e9d;
  }

  /* Installer Section */
  .installer-section {
    display: none;
  }
  .installer-header {
    display: flex;
    justify-content: space-between;
    background: linear-gradient(90deg,#d7b66a,#8c7a2e);
    color: #fff;
    border-radius: 8px;
    padding: 20px;
    gap: 25px;
    align-items: center;
  }
  .installer-header .text h2 {
    margin-bottom: 6px;
    font-size: 24px;
  }
  .installer-header .text p {
    font-weight: 600;
    font-size: 14px;
  }
  .buttons a {
    margin-top: 15px;
    display: inline-block;
    background: #4a844b;
    padding: 12px 24px;
    border-radius: 6px;
    color: white;
    font-weight: 700;
    text-decoration: none;
    line-height: 22px;
  }
  .buttons a:hover {
    background: #376436;
  }
  .installer-header img {
    width: 180px;
    border-radius: 6px;
    box-shadow: 0 3px 10px rgb(0 0 0 / 0.15);
  }
  .installer-section ul.changes-list {
    margin-top: 30px;
    max-height: 460px;
    overflow-y: auto;
    border: 1px solid #ddd;
    padding: 23px 27px;
    background: #fafafa;
    border-radius: 7px;
    list-style-position: inside;
    line-height: 1.4;
  }
  .installer-section ul.changes-list li {
    margin-bottom: 10px;
  }
  .installer-section ul.changes-list li strong {
    color: #c03232;
  }

  /* Data Prefill Section */
  .prefill-section {
    display: none;
  }
  .prefill-header {
    display: flex;
    gap: 20px;
    align-items: center;
    margin-bottom: 20px;
  }
  .prefill-header img {
    height: 110px;
    border-radius: 8px;
    box-shadow: 0 1px 6px rgba(0,0,0,0.1);
  }
  .prefill-header .text h2 {
    font-size: 20px;
    margin-bottom: 8px;
  }
  .prefill-header .text p {
    font-style: italic;
    font-size: 14px;
  }
  .prefill-links ul {
    list-style: disc inside;
    margin-bottom: 18px;
  }
  .prefill-links ul li {
    margin-bottom: 7px;
  }
  .prefill-links ul li a {
    color: #008494;
    text-decoration: none;
  }
  .prefill-links ul li a:hover {
    text-decoration: underline;
  }
  .prefill-links strong {
    display: block;
    margin-top: 15px;
    font-weight: 700;
  }

  /* Dokumentasi Section */
  .doc-section {
    display: none;
    font-size: 14px;
  }
  .doc-section h3 {
    margin-bottom: 15px;
    font-weight: 700;
  }
  .doc-section ul {
    list-style: none;
    padding-left: 0;
    margin-bottom: 25px;
  }
  .doc-section ul li {
    margin-bottom: 8px;
  }
  .doc-section ul li a {
    text-decoration: none;
    color: #007072;
  }
  .doc-section ul li a:hover {
    text-decoration: underline;
  }
  .doc-section .video-info {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    margin-bottom: 15px;
  }
  .doc-section .video-info svg {
    width: 18px;
    height: 18px;
    fill: #555;
  }
  .doc-section iframe {
    width: 100%;
    max-width: 720px;
    height: 405px;
    border: none;
    border-radius: 6px;
  }

  /* Footer */
  footer {
    background: #222;
    color: #bbb;
    font-size: 13px;
    padding: 40px 30px 20px;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  }
  footer .sections {
    max-width: 1100px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 25px;
  }
  footer .sections > div {
    min-width: 160px;
  }
  footer h4 {
    color: #f2f2f2;
    margin-bottom: 12px;
    font-weight: 700;
  }
  footer ul {
    list-style: none;
    padding-left: 0;
  }
  footer ul li {
    margin-bottom: 7px;
  }
  footer ul li a {
    color: #bbb;
    text-decoration: none;
  }
  footer ul li a:hover {
    text-decoration: underline;
  }
  footer address {
    font-style: normal;
    line-height: 1.4;
    color: #bbb;
  }
  footer .copyright {
    text-align: center;
    margin-top: 25px;
    color: #7d7d7d;
  }

  /* Responsive */
  @media (max-width: 770px) {
    nav ul.menu {
      flex-wrap: wrap;
      justify-content: center;
    }
    .header, nav ul.menu, footer .sections {
      flex-direction: column;
      align-items: center;
      gap: 18px;
    }
    footer .sections > div {
      min-width: 100%;
    }
  }
</style>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    // Inisialisasi tab Installer pertama yang aktif
    showTab('INSTALLER');
    document.querySelectorAll('.tabs div').forEach(tab => {
      tab.addEventListener('click', () => {
        showTab(tab.textContent.trim());
      });
    });
  });

  function showTab(tabName) {
    // Update tampilan tab aktif CSS
    document.querySelectorAll('.tabs div').forEach(tab => {
      tab.classList.toggle('active', tab.textContent.trim() === tabName);
    });
    // Tampilkan konten sesuai tab
    document.querySelector('.installer-section').style.display = (tabName === 'INSTALLER') ? 'block' : 'none';
    document.querySelector('.prefill-section').style.display = (tabName === 'DATA PREFILL') ? 'block' : 'none';
    document.querySelector('.doc-section').style.display = (tabName === 'DOKUMENTASI') ? 'block' : 'none';

    // Ubah breadcrumb terakhir
    const crumb = document.querySelector('.breadcrumb span:last-child');
    if (crumb) {
      crumb.textContent = tabName === 'INSTALLER' ? 'Unduhan' : tabName;
    }
  }
</script>
</head>
<body>

<div class="header">
  <img src="Kemendikbud.png" alt="Logo" />
  <div class="header-text">
    <h1>Data Pokok Pendidikan (DAPODIK)</h1>
    <p class="subtitle">Direktorat Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar dan Pendidikan Menengah</p>
    <p class="subsubtitle">Kementerian Pendidikan Dasar dan Menengah</p>
  </div>
</div>

<nav class="navbar">
  <ul class="menu">
    <li>Beranda</li>
    <li class="active">Unduhan</li>
    <li>Berita</li>
    <li>Data Pokok</li>
    <li>Progres Data</li>
    <li>Bantuan</li>
  </ul>
</nav>

<div class="breadcrumb">
  <a href="#">Beranda</a><span class="separator">/</span><span>Unduhan</span>
</div>

<div class="content">

  <div class="tabs">
    <div class="active">INSTALLER</div>
    <div>DATA PREFILL</div>
    <div>DOKUMENTASI</div>
  </div>

  <!-- Tab Installer -->
  <div class="installer-section">
    <div class="installer-header">
      <div class="text">
        <h2>Installer Aplikasi Dapodik</h2>
        <p>Versi Aplikasi : 2026<br>Dirilis pada tanggal 21 Juli 2025</p>
        <div class="buttons">
          <a href="#">&#x2B07; DAPODIK (PAUD, SD, SMP, SMA, SLB, PKBM/SKB)</a><br>
          <a href="#">&#x2B07; DAPODIK (SMK)</a>
        </div>
      </div>
      <div class="image">
        <img src="laptopinstal.jpg" alt="Gambar Laptop" />
      </div>
    </div>

    <h3>Daftar Perubahan Aplikasi Dapodik</h3>
    <p>Berikut ini merupakan daftar perubahan pada Aplikasi Dapodik 2026:</p>
    <ul class="changes-list">
      <li><strong>[Perbaikan]</strong> Perbaikan validasi langsung pada pengisian nilai rapor.</li>
      <li><strong>[Perbaikan]</strong> Penambahan validasi batasan usia maksimal untuk peserta didik baru di jenjang SMP dan SMA.</li>
      <li><strong>[Perbaikan]</strong> Penambahan validasi batasan usia maksimal untuk peserta didik penyandang disabilitas.</li>
      <li><strong>[Perbaikan]</strong> Penambahan validasi guru yang tidak memiliki jabatan GTK.</li>
      <li><strong>[Perbaikan]</strong> Penambahan validasi tugas tambahan berdasarkan Permendiknas nomor 11 Tahun 2025.</li>
      <li><strong>[Perbaikan]</strong> Penambahan validasi kurikulum di jenjang SMK.</li>
      <li><strong>[Perbaikan]</strong> Penambahan validasi pengisian dan penyajian informasi di Indikator PAUD HI.</li>
      <li><strong>[Perbaikan]</strong> Penambahan referensi Orang Asli Papua (OAP) di tabel kesejahteraan GTK.</li>
      <li><strong>[Perbaikan]</strong> Penonaktifan menu jadwal dan isianya.</li>
      <li><strong>[Perbaikan]</strong> Penonaktifan tombol hapus pada tabel peserta didik.</li>
      <li><strong>[Perbaikan]</strong> Penonaktifan menu rombongan belajar administrasi peserta didik.</li>
      <li><strong>[Perbaikan]</strong> Penonaktifan isian tracer study di jenjang SMK.</li>
      <li><strong>[Perbaikan]</strong> Penyocokan jam pelajaran dan anggaran rombel untuk tingkatan 8 dan 11 berdasarkan data kampus Tahun Ajaran 2024/2025.</li>
      <li><strong>[Perbaikan]</strong> Penyesuaian referensi mata pelajaran berdasarkan Permendiknas No. 13 Tahun 2025.</li>
      <li><strong>[Perbaikan]</strong> Penyesuaian menu rombongan belajar daring di jenjang kesetaraan.</li>
      <li><strong>[Perbaikan]</strong> Penambahan informasi daya tampung di menu beranda untuk jenjang SD, SMP, SMA Negeri.</li>
      <li><strong>[Perbaikan]</strong> Penyusunan proses kelulusan tingkat akhir dengan data Induk (isian).</li>
      <li><strong>[Perbaikan]</strong> Penyalin file hasil pengisian nilai rapor bagi peserta didik dengan status mutasi.</li>
      <li><strong>[Perbaikan]</strong> Penyusunan validasi warning untuk Nomor Induk Kependudukan Ayah.</li>
      <li><strong>[Perbaikan]</strong> Penyusunan pengisian alasan sekolah swasta di menu beranda.</li>
      <li><strong>[Perbaikan]</strong> Penyusunan isian data rinci PAUD menjadi data periodik per semester.</li>
    </ul>
  </div>

  <!-- Tab Data Prefill -->
  <div class="prefill-section">
    <div class="prefill-header">
      <img src="dapodik.png" alt="Logo Data Prefill">
      <div class="text">
        <h2>Data Prefill Aplikasi Dapodik versi 2026</h2>
        <p>Jika kesulitan mendapatkan prefill melalui link ini, gunakan link alternatif berikut:</p>
      </div>
    </div>
    <div class="prefill-links">
      <ul>
        <li><a href="https://prefill1.kemendikdasmen.go.id" target="_blank">https://prefill1.kemendikdasmen.go.id</a></li>
        <li><a href="https://prefill2.kemendikdasmen.go.id" target="_blank">https://prefill2.kemendikdasmen.go.id</a></li>
        <li><a href="https://prefill3.kemendikdasmen.go.id" target="_blank">https://prefill3.kemendikdasmen.go.id</a></li>
        <li><a href="https://prefill4.kemendikdasmen.go.id" target="_blank">https://prefill4.kemendikdasmen.go.id</a></li>
        <li><a href="https://prefill5.kemendikdasmen.go.id" target="_blank">https://prefill5.kemendikdasmen.go.id</a></li>
      </ul>
      <strong>Prefill Rapor:</strong>
      <ul>
        <li><a href="https://prefill-rapor1.kemendikdasmen.go.id" target="_blank">https://prefill-rapor1.kemendikdasmen.go.id</a></li>
        <li><a href="https://prefill-rapor2.kemendikdasmen.go.id" target="_blank">https://prefill-rapor2.kemendikdasmen.go.id</a></li>
        <li><a href="https://prefill-rapor3.kemendikdasmen.go.id" target="_blank">https://prefill-rapor3.kemendikdasmen.go.id</a></li>
        <li><a href="https://prefill-rapor4.kemendikdasmen.go.id" target="_blank">https://prefill-rapor4.kemendikdasmen.go.id</a></li>
        <li><a href="https://prefill-rapor5.kemendikdasmen.go.id" target="_blank">https://prefill-rapor5.kemendikdasmen.go.id</a></li>
      </ul>
    </div>
  </div>

  <!-- Tab Dokumentasi -->
  <div class="doc-section">
    <h3>Panduan Penggunaan Aplikasi Dapodik</h3>
    <ul>
      <li><a href="#">📄 Panduan Aplikasi Dapodik versi 2026</a></li>
      <li><a href="#">📄 Panduan Pemutakhiran Data Tugas Tambahan Kepala Sekolah</a></li>
      <li><a href="#">📄 Panduan Pemutakhiran Dapodik untuk PPG Daljab Tahun 2022</a></li>
      <li><a href="#">📄 Panduan Pengisian Nilai UPK (Kesetaraan)</a></li>
      <li><a href="#">📄 Panduan Pemutakhiran Dapodik untuk Program Sekolah Penggerak</a></li>
      <li><a href="#">📄 Panduan Penilaian Kerusakan Sarana dan Prasarana</a></li>
      <li><a href="#">📄 Panduan Implementasi Kurikulum Merdeka di Dapodik</a></li>
    </ul>

    <h3>Panduan Pengisian Sanitasi Sekolah</h3>
    <p><a href="#">📄 Unduh disini</a></p>

    <h3>Formulir Dapodik</h3>
    <p><a href="#">📄 Unduh disini</a></p>

    <h3>Video Infografis Pengenalan Aplikasi Dapodik</h3>
    <div class="video-info">
      <svg viewBox="0 0 20 20"><path d="M17 5v10l-7-5z"/></svg>
      Video Infografis Pengenalan Aplikasi Dapodik dapat dilihat <a href="#">disini</a>
    </div>
    <iframe src="https://www.youtube.com/watch?v=phKuFc2FHtQ" title="Video Infografis Pengenalan Aplikasi Dapodik" allowfullscreen></iframe>
  </div>

</div>

<footer>
  <div class="sections">
    <div>
      <h4>Layanan</h4>
      <ul><li><a href="#">Data Referensi Pusdatin</a></li><li><a href="#">Akreditasi Sekolah</a></li><li><a href="#">Perpustakaan</a></li><li><a href="#">Rumah Belajar</a></li></ul>
    </div>
    <div>
      <h4>Unit Utama</h4>
      <ul><li><a href="#">Kemdikbud</a></li><li><a href="#">Sekretariat Jenderal</a></li><li><a href="#">Ditjen Vokasi</a></li><li><a href="#">Ditjen Kebudayaan</a></li></ul>
    </div>
    <div>
      <h4>Direktorat</h4>
      <ul><li><a href="#">Direktorat SD</a></li><li><a href="#">Direktorat SMP</a></li><li><a href="#">Direktorat SMA</a></li><li><a href="#">Direktorat SMK</a></li><li><a href="#">Direktorat PMP</a></li></ul>
    </div>
    <div>
      <h4>Hubungi Kami</h4>
      <address>
        Direktorat Jenderal Pendidikan Anak Usia Dini,<br>
        Pendidikan Dasar dan Pendidikan Menengah<br>
        Kompleks Kemdikbudcultura Gedung E Lantai 5<br>
        Jl. Jenderal Sudirman Senayan Jakarta, 10270<br>
        Telp: 021-5725610<br>
        Fax: 021-5725610<br>
        Email: dapo@kemdikbud.go.id<br>
        Instagram: dapodik_official
      </address>
    </div>
  </div>
  <div class="copyright">
    Hak Cipta © Kementerian Pendidikan Dasar dan Menengah 2025 (100)
  </div>
</footer>

</body>
</html>
