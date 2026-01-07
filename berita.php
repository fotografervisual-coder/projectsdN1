<?php
// Data berita utama
$berita_utama = [
  "judul" => "Penambahan Referensi Data Buku pada Menu Sarana dan Prasarana",
  "penulis" => "Admin",
  "tanggal" => "29 Oktober 2025",
  "kategori" => "Informasi",
  "isi" => <<<EOD
Yth. Bapak/Ibu

1. Kepala Dinas Pendidikan Provinsi  
2. Kepala Dinas Pendidikan Kabupaten/Kota  
3. Kepala BBPMP dan BPMP  
4. Kepala Satuan Pendidikan PAUD, SD, SMP, SMA, SMK, PKBM, SKB dan SLB  
di seluruh Indonesia

Assalamualaikum warahmatullahi wabarakatuh,  

Salam sejahtera bagi kita semua,  

Dengan hormat kami sampaikan bahwa Direktorat Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar, dan Pendidikan Menengah telah menambahkan referensi data buku pada menu Sarana dan Prasarana. Penambahan referensi buku ini untuk memfasilitasi satuan pendidikan dalam pendataan alat & buku yang belum tersedia sebelumnya. Untuk memperoleh referensi buku terbaru pada aplikasi Dapodik, satuan pendidikan melakukan langkah-langkah di bawah ini:

Untuk satuan pendidikan yang sudah install aplikasi Dapodik versi 2026.a, langkah-langkah sebagai berikut:  
1. Pastikan satuan pendidikan telah memasang Aplikasi terbaru Dapodik versi 2026.a;  
2. Lakukan validasi data pada menu Validasi untuk memastikan masih ada data yang invalid atau tidak;  
3. Jika hasil validasi data masih terdapat data Invalid, silakan lakukan tarik data;  
4. Jika hasil validasi data tidak terdapat data Invalid, silakan lakukan sinkronisasi data;  
5. Tekan ctrl+f5 atau penyegaran peramban (refresh browser);  
6. Anda sudah dapat melakukan penambahan data buku pada menu Alat & Buku.

Untuk satuan pendidikan yang belum install aplikasi Dapodik versi 2026.a, langkah-langkah sebagai berikut:  
1. Unduh dan install aplikasi Dapodik 2026;  
2. Selanjutnya unduh dan install patch dapodik 2026.a;  
3. Lakukan registrasi secara luring (offline);  
4. Refresh browser (ctrl+F5);  
5. Login Aplikasi Dapodik;  
6. Pastikan tampilan aplikasi sudah versi 2026.a;  
7. Lakukan validasi data pada menu Validasi untuk memastikan masih ada data yang invalid atau tidak;  
8. Jika hasil validasi data masih terdapat data Invalid, silakan lakukan tarik data;  
9. Jika hasil validasi data tidak terdapat data Invalid, silakan lakukan sinkronisasi data;  
10. Tekan ctrl+f5 atau penyegaran peramban (refresh browser);  
11. Anda sudah dapat melakukan penambahan data buku pada menu Alat & Buku.

Demikian informasi yang kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.

Salam Satu Data Pendidikan Indonesia,  
Wassalamualaikum warahmatullahi wabarakatuh.

Admin Dapodik.
EOD
];

// Data daftar berita lain (sidebar)
$berita_lainnya = [
  ["judul"=>"Penyesuaian Fitur Perbaikan NIP pada Aplikasi Dapodik", "tanggal"=>"07 Oktober 2025", "gambar"=>"images/icon-berita1.png", "link"=>"#"],
  ["judul"=>"Penyesuaian Fitur Perbaikan NIP pada Aplikasi Dapodik", "tanggal"=>"07 Oktober 2025", "gambar"=>"images/icon-berita2.png", "link"=>"#"],
  ["judul"=>"Rilis Pembaruan Aplikasi Dapodik Daring", "tanggal"=>"27 Agustus 2025", "gambar"=>"images/icon-berita3.png", "link"=>"#"],
  ["judul"=>"Rilis Aplikasi Dapodik versi 2026.a", "tanggal"=>"12 Agustus 2025", "gambar"=>"images/icon-berita4.png", "link"=>"#"],
  ["judul"=>"Rilis Aplikasi Dapodik Versi 2026", "tanggal"=>"21 Juli 2025", "gambar"=>"images/icon-berita5.png", "link"=>"#"],
  ["judul"=>"Penerapan Otentifikasi Ganda pada Single Sign-On (SSO) Dapodik", "tanggal"=>"20 Juni 2025", "gambar"=>"images/icon-berita6.png", "link"=>"#"],
  ["judul"=>"Pengelolaan Ijazah Jenjang Pendidikan Dasar dan Pendidikan Menengah", "tanggal"=>"30 April 2025", "gambar"=>"images/icon-berita7.png", "link"=>"#"],
];

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Berita - Data Pokok Pendidikan (DAPODIK)</title>
  <link rel="stylesheet" href="css/style.css" />
  <style>
    /* -- Base styling -- */
    body {
      margin: 0; font-family: Arial, sans-serif; background: #f8f9fa; color: #222;
    }
    a {
      color: #009688; text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
    .container {
      max-width: 1140px; margin: 20px auto; background: #fff; padding: 25px 30px; border-radius: 5px; box-shadow: 0 2px 10px rgb(0 0 0 / 0.1);
    }

    /* Header */
    header {
      background: #008080;
      color: #fff;
      padding: 25px 40px;
      display: flex;
      align-items: center;
      gap: 25px;
    }
    header img {
      width: 80px; height: 80px; object-fit: contain;
    }
    header .header-text h1 {
      margin: 0 0 5px 0;
      font-size: 20px;
      font-weight: 700;
    }
    header .header-text p {
      margin: 2px 0;
      font-size: 13px;
    }

    /* Navigation Menu */
    nav {
      background-color: #00796B;
      box-shadow: inset 0 -2px 0 rgba(0,0,0,0.1);
    }
    nav ul {
      max-width: 1140px;
      margin: 0 auto;
      padding: 0;
      list-style: none;
      display: flex;
      gap: 0;
    }
    nav ul li {
      position: relative;
    }
    nav ul li a {
      padding: 15px 22px;
      display: block;
      color: #fff;
      font-weight: 600;
      font-size: 15px;
      text-transform: capitalize;
      transition: background 0.3s ease;
    }
    nav ul li:hover > a,
    nav ul li.active > a {
      background-color: #00a089;
    }
    /* Dropdown */
    nav ul li ul.dropdown {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background-color: #00796B;
      min-width: 180px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.15);
      border-radius: 0 0 5px 5px;
      z-index: 99;
    }
    nav ul li:hover > ul.dropdown {
      display: block;
    }
    nav ul li ul.dropdown li a {
      padding: 10px 15px;
      font-weight: 400;
      font-size: 14px;
    }
    nav ul li ul.dropdown li a:hover {
      background-color: #00a089;
    }

    /* Breadcrumb */
    .breadcrumb {
      max-width: 1140px;
      margin: 15px auto 0;
      background: #ebf4f4;
      border-radius: 5px;
      padding: 10px 20px;
      font-size: 13px;
      color: #4a4a4a;
      font-weight: 600;
      box-shadow: inset 0 1px 0 rgb(255 255 255 / 0.7);
    }
    .breadcrumb a {
      color: #008080;
      font-weight: 700;
    }
    .breadcrumb span.separator {
      color: #777;
      margin: 0 8px;
    }

    /* Main layout */
    main.content-area {
      max-width: 1140px;
      margin: 20px auto 80px;
      display: flex;
      gap: 25px;
    }

    /* Article content */
    article.news-content {
      flex: 3;
      background: #fff;
      padding: 25px 30px;
      border-radius: 5px;
      box-shadow: 0 0 14px rgb(0 0 0 / 0.05);
    }
    article.news-content h2.title {
      margin-top: 0;
      font-size: 24px;
      font-weight: 800;
      color: #004d40;
      margin-bottom: 12px;
    }
    article.news-content .meta-info {
      font-size: 13px;
      color: #555;
      margin-bottom: 15px;
      display: flex;
      gap: 18px;
      flex-wrap: wrap;
    }
    article.news-content .meta-info span {
      display: flex;
      gap: 6px;
      align-items: center;
    }
    article.news-content .share-buttons {
      margin-bottom: 25px;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    article.news-content .share-buttons a {
      color: white;
      font-weight: 700;
      padding: 9px 18px;
      border-radius: 3px;
      font-size: 13px;
      text-transform: uppercase;
      transition: background 0.3s ease;
      display: inline-block;
      cursor: pointer;
      user-select: none;
      text-align: center;
    }
    .share-facebook { background: #3b5998; }
    .share-whatsapp { background: #25d366; }
    .share-twitter { background: #1da1f2; }
    .share-google { background: #db4437; }
    .share-linkedin { background: #0077b5; }
    .share-pinterest { background: #bd081c; }
    article.news-content p {
      font-size: 15px;
      line-height: 1.6;
      margin-bottom: 13px;
      white-space: pre-line;
    }

    /* Sidebar */
    aside.sidebar {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 25px;
    }
    aside.sidebar section {
      background: #fff;
      border-radius: 5px;
      padding: 18px 20px;
      box-shadow: 0 2px 6px rgb(0 0 0 / 0.05);
    }
    aside.sidebar h3 {
      font-size: 18px;
      font-weight: 700;
      color: #008080;
      margin-bottom: 15px;
      border-bottom: 3px solid #00a089;
      padding-bottom: 6px;
    }
    /* Daftar Berita Lain */
    ul.news-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }
    ul.news-list li {
      display: flex;
      gap: 12px;
      align-items: center;
    }
    ul.news-list img {
      width: 56px;
      height: 56px;
      object-fit: contain;
      border-radius: 3px;
      flex-shrink: 0;
      background: #f1f9f9;
      padding: 6px;
    }
    ul.news-list a {
      font-size: 14px;
      font-weight: 600;
      color: #00796b;
      display: block;
      flex-grow: 1;
    }
    ul.news-list a:hover {
      color: #004d40;
      text-decoration: underline;
    }
    .news-date {
      font-size: 12px;
      font-weight: 500;
      color: #666;
      text-align: right;
      flex-shrink: 0;
      white-space: nowrap;
      width: 80px;
    }

    /* Kalender */
    .calendar {
      font-size: 13px;
      color: #444;
      user-select: none;
    }
    .calendar table {
      border-collapse: collapse;
      width: 100%;
      margin-bottom: 10px;
      line-height: 1.25;
    }
    .calendar th, .calendar td {
      border: 1px solid #ccc;
      text-align: center;
      padding: 6px 0;
      width: 14.28%;
    }
    .calendar th {
      background-color: #008080;
      color: white;
      font-weight: 700;
    }
    .calendar td.today {
      background-color: #00a089;
      color: white;
      font-weight: 700;
      border-color: #008080;
    }
    .calendar td.empty {
      background-color: #f0f0f0;
      border: none;
    }
    .calendar-note {
      background-color: #e2efef;
      padding: 12px 15px;
      font-weight: 700;
      color: #00796b;
      border-radius: 6px;
      text-align: center;
    }

    /* Foto gallery */
    .foto-gallery img {
      max-width: 100%;
      cursor: pointer;
      border-radius: 5px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.2);
      margin-bottom: 5px;
    }
    .foto-gallery p {
      font-size: 12px;
      font-weight: 600;
      color: #008080;
      text-align: center;
      margin: 0;
    }

    /* Footer */
    footer {
      background-color: #222;
      color: #bbb;
      font-size: 13px;
      line-height: 1.7;
      padding: 30px 0 20px;
    }
    footer .foot-container {
      max-width: 1140px;
      margin: 0 auto;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 25px;
    }
    footer .col {
      flex: 1 1 180px;
      min-width: 180px;
    }
    footer .col h4 {
      color: #fff;
      font-weight: 700;
      margin-bottom: 10px;
      letter-spacing: 0.04em;
    }
    footer ul {
      padding-left: 0;
      list-style: none;
      margin: 0;
    }
    footer ul li {
      margin-bottom: 8px;
    }
    footer ul li a {
      color: #bbb;
      text-decoration: none;
    }
    footer ul li a:hover {
      color: white;
      text-decoration: underline;
    }
    footer .contact p, footer .contact strong {
      font-weight: 600;
      margin-bottom: 7px;
    }
    footer .copyright {
      text-align: center;
      padding-top: 18px;
      color: #666;
      border-top: 1px solid #444;
      margin-top: 15px;
    }
  </style>
</head>

<body>
 <header>
  <img src="kemendikbud.png" alt="Logo" style="height:70px; margin-right:15px;" />
  <div class="header-text">
    <h1>Data Pokok Pendidikan (DAPODIK)</h1>
    <p>Direktorat Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar dan Pendidikan Menengah</p>
    <p>Kementerian Pendidikan Dasar dan Menengah</p>
  </div>
</header>

  <!-- Navigation -->
  <nav>
    <ul>
      <li><a href="index.php">Beranda</a></li>
      <li><a href="#">Unduhan</a></li>
      <li class="active"><a href="berita.php">Berita</a></li>
      <li>
        <a href="#">Data Pokok</a>
        <ul class="dropdown">
          <li><a href="#">Data Sekolah</a></li>
          <li><a href="#">Data Guru</a></li>
          <li><a href="#">Data Sarana</a></li>
        </ul>
      </li>
      <li>
        <a href="#">Progres Data</a>
        <ul class="dropdown">
          <li><a href="#">Laporan Harian</a></li>
          <li><a href="#">Laporan Bulanan</a></li>
        </ul>
      </li>
      <li>
        <a href="#">Bantuan</a>
        <ul class="dropdown">
          <li><a href="#">Panduan</a></li>
          <li><a href="#">FAQ</a></li>
        </ul>
      </li>
      <li>
        <a href="#">Login</a>
        <ul class="dropdown">
          <li><a href="#">Admin</a></li>
          <li><a href="#">Guru</a></li>
        </ul>
      </li>
    </ul>
  </nav>

  <!-- Breadcrumb -->
  <div class="breadcrumb" aria-label="breadcrumb">
    <a href="index.php">Beranda</a> <span class="separator">/</span> 
    <a href="berita.php">Berita</a> <span class="separator">/</span> 
    <span><?= htmlspecialchars($berita_utama["judul"]) ?></span>
  </div>

  <!-- Main Content Area -->
  <main class="content-area">
    <!-- Article -->
    <article class="news-content" role="main">
      <h2 class="title"><?= htmlspecialchars($berita_utama["judul"]) ?></h2>
      <div class="meta-info" aria-label="Metadata berita">
        <span><strong>Dipostkan Oleh :</strong> <?= htmlspecialchars($berita_utama["penulis"]) ?></span>
        <span><strong>Tanggal :</strong> <?= htmlspecialchars($berita_utama["tanggal"]) ?></span>
        <span><strong>Kategori :</strong> <?= htmlspecialchars($berita_utama["kategori"]) ?></span>
      </div>
      <div class="share-buttons" role="region" aria-label="Bagikan berita">
        <a href="#" class="share-facebook" title="Share ke Facebook">Facebook</a>
        <a href="#" class="share-whatsapp" title="Share ke Whatsapp">Whatsapp</a>
        <a href="#" class="share-twitter" title="Share ke Twitter">Twitter</a>
        <a href="#" class="share-google" title="Share ke Google+">Google+</a>
        <a href="#" class="share-linkedin" title="Share ke Linkedin">Linkedin</a>
        <a href="#" class="share-pinterest" title="Share ke Pinterest">Pinterest</a>
      </div>

      <?php
      // Tampilkan isi berita dengan mempertahankan line break
      echo '<div>';
      $paragraphs = explode("\n\n", trim($berita_utama["isi"]));
      foreach ($paragraphs as $p) {
        echo '<p>' . nl2br(htmlspecialchars(trim($p))) . '</p>';
      }
      echo '</div>';
      ?>
    </article>

    <!-- Sidebar -->
    <aside class="sidebar" aria-label="Sidebar berisi berita dan info lainnya">
      <section>
        <h3>Berita Lainnya</h3>
        <ul class="news-list">
          <?php foreach ($berita_lainnya as $b): ?>
            <li>
              <img src="email.png" alt="Icon berita" />
              <a href="<?= htmlspecialchars($b["link"]) ?>"><?= htmlspecialchars($b["judul"]) ?></a>
              <div class="news-date"><?= htmlspecialchars($b["tanggal"]) ?></div>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section>
        <h3>Kalender Pendataan</h3>
        <div class="calendar" role="grid" aria-label="Kalender bulan Desember 2025">
          <table>
            <thead>
              <tr>
                <th scope="col">Sen</th>
                <th scope="col">Sel</th>
                <th scope="col">Rab</th>
                <th scope="col">Kam</th>
                <th scope="col">Jum</th>
                <th scope="col">Sab</th>
                <th scope="col">Min</th>
              </tr>
            </thead>
            <tbody>
              <tr><td class="empty"></td><td class="empty"></td><td class="empty"></td><td>1</td><td>2</td><td>3</td><td>4</td></tr>
              <tr><td>5</td><td>6</td><td class="today">7</td><td>8</td><td>9</td><td>10</td><td>11</td></tr>
              <tr><td>12</td><td>13</td><td>14</td><td>15</td><td>16</td><td>17</td><td>18</td></tr>
              <tr><td>19</td><td>20</td><td>21</td><td>22</td><td>23</td><td>24</td><td>25</td></tr>
              <tr><td>26</td><td>27</td><td>28</td><td>29</td><td>30</td><td>31</td><td class="empty"></td></tr>
            </tbody>
          </table>
          <div class="calendar-note">
            5 kegiatan terdekat:<br />
            <strong>Tidak ada kegiatan pada periode ini</strong>
          </div>
        </div>
      </section>

      <section class="foto-gallery">
        <h3>Foto Gallery</h3>
        <img src="foto.jpg" alt="Foto kegiatan DAPODIK" />
        <p>Tweet oleh @Kemdikbud_RI</p>
      </section>
    </aside>
  </main>

  <!-- Footer -->
  <footer>
    <div class="foot-container">
      <div class="col layanan">
        <h4>Layanan</h4>
        <ul>
          <li><a href="#">Data Referensi Pusdatin</a></li>
          <li><a href="#">Akreditasi Sekolah</a></li>
          <li><a href="#">Perpustakaan</a></li>
          <li><a href="#">Rumah Belajar</a></li>
        </ul>
      </div>
      <div class="col unit-utama">
        <h4>Unit Utama</h4>
        <ul>
          <li><a href="#">Kemdikbud</a></li>
          <li><a href="#">Sekretariat Jenderal</a></li>
          <li><a href="#">Ditjen Vokasi</a></li>
          <li><a href="#">Ditjen Kebudayaan</a></li>
        </ul>
      </div>
      <div class="col direktorat">
        <h4>Direktorat</h4>
        <ul>
          <li><a href="#">Direktorat SD</a></li>
          <li><a href="#">Direktorat SMP</a></li>
          <li><a href="#">Direktorat SMA</a></li>
          <li><a href="#">Direktorat SMK</a></li>
          <li><a href="#">Direktorat PMPK</a></li>
        </ul>
      </div>
      <div class="col kontak">
        <h4>Hubungi Kami</h4>
        <p>Direktorat Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar dan Pendidikan Menengah</p>
        <p><strong>Kompleks Kemendikdasmen Gedung E Lantai 5<br />
        Jl. Jenderal Sudirman Senayan Jakarta, 10270</strong></p>
        <p>No Telp: 021-5725610<br />
        Fax: 021-5725610<br />
        Email: <a href="mailto:dapo@kemdikbud.go.id" style="color:#bbb;">dapo@kemdikbud.go.id</a><br />
        Instagram: dapodik_official</p>
      </div>
    </div>
    <div class="copyright">
      Hak Cipta &copy; Kementerian Pendidikan Dasar dan Menengah 2025
    </div>
  </footer>
</body>
</html>
