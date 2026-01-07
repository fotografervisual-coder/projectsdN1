<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Data Pokok Pendidikan (DAPODIK)</title>
<style>
  /* Reset */
  * {
    margin: 0; padding: 0; box-sizing: border-box;
  }
  body {
    font-family: Arial, sans-serif;
    background:#f6f8fa;
    color: #444;
    font-size: 14px;
    line-height: 1.5;
  }
  a {
    text-decoration: none;
    color: #009688;
  }
  a:hover {
    text-decoration: underline;
  }
  .container {
    max-width: 1140px;
    margin: 0 auto;
    padding: 0 15px;
  }

  /* Header */
  header {
    background: linear-gradient(90deg, #00aba7 0%, #00ccb8 100%);
    color: white;
    display: flex;
    align-items: center;
    padding: 15px 20px;
  }
  header img.logo {
    height: 80px;
    margin-right: 15px;
  }
  header .text {
    line-height: 1.15;
  }
  header .text h1 {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 3px;
  }
  header .text .line1 {
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 3px;
  }
  header .text .line2 {
    font-weight: 300;
    font-size: 12px;
  }

  /* Navigation */
  nav {
    background:#00aca7;
    font-weight: 600;
    font-size: 13px;
  }
  nav ul {
    list-style: none;
    display: flex;
    max-width: 1140px;
    margin: auto;
    padding: 0 15px;
  }
  nav ul li {
    position: relative;
  }
  nav ul li a {
    color: white;
    display: block;
    padding: 13px 20px;
    border-left: 1px solid #009784;
  }
  nav ul > li:first-child a {
    border-left: none;
  }
  nav ul li a.active, nav ul li a:hover {
    background: #fde715;
    color: #007a69;
    font-weight: 700;
  }
  nav ul li ul.submenu {
    display: none;
    position: absolute;
    background: #00a59b;
    top: 100%;
    left: 0;
    min-width: 150px;
    border-radius: 0 0 6px 6px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    z-index: 10;
  }
  nav ul li:hover ul.submenu {
    display: block;
  }
  nav ul li ul.submenu li a {
    border: none;
    padding: 10px 15px;
  }
  nav ul li ul.submenu li a:hover {
    background: #18cebd;
    color: #004d48;
  }
  nav ul li:last-child {
    margin-left: auto;
  }

  /* Top icon buttons */
  .top-buttons {
    max-width: 1140px;
    margin: 20px auto;
    display: flex;
    gap: 12px;
    padding: 0 15px;
  }
  .top-buttons > div {
    flex: 1;
    height: 75px;
    border-radius: 5px;
    color: white;
    font-weight: 700;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: transform 0.2s;
  }
  .top-buttons > div:hover {
    transform: scale(1.05);
  }
  .top-buttons .manajemen-dapodik  { background: #7fb907; }
  .top-buttons .manajemen-sekolah { background: #3aaaee; }
  .top-buttons .info-bosp          { background: #f0432f; }
  .top-buttons .arkas-sekolah     { background: #f39120; }
  .top-buttons .pip-dikdasmen     { background: #2e485f; }
  .top-buttons .pusdatin           { background: #007e22; }

  /* Rekap section */
  .rekap-section {
    max-width:1140px;
    background: white;
    margin: 20px auto;
    border-radius: 5px;
    padding: 20px 20px 30px 20px;
    box-shadow: 0 0 5px rgb(0 0 0 / 0.1);
    font-size: 13px;
  }
  .rekap-section .header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
  }
  .rekap-section .header h2 {
    font-weight: 700;
    font-size: 15px;
  }
  .rekap-section .header select {
    font-size: 13px;
    padding: 4px 8px;
  }
  .rekap-section table {
    width: 100%;
    border-collapse: collapse;
    color: #444;
  }
  .rekap-section th,
  .rekap-section td {
    border: 1px solid #ddd;
    padding: 8px 12px;
    text-align: right;
  }
  .rekap-section th:first-child,
  .rekap-section td:first-child {
    text-align: left;
    font-weight: 600;
  }
  .rekap-section thead {
    background:#dde8e7;
  }
  .rekap-section tbody tr:nth-child(even) {
    background:#f9f9f9;
  }
  .rekap-section .note {
    font-size: 11px;
    color: #666;
    margin-top: 10px;
    font-style: italic;
  }

  /* Main flex for content and sidebar */
  .main-content {
    max-width: 1140px;
    display: flex;
    gap: 25px;
    margin: 0 auto 40px;
    padding: 0 15px;
  }
  .content-left {
    flex: 3;
  }
  .content-right {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 25px;
  }

  /* Sambutan */
  .sambutan {
    background: white;
    box-shadow: 0 0 5px rgb(0 0 0 / 0.07);
    border-radius: 5px;
    padding: 20px 15px;
    font-size: 13px;
  }
  .sambutan h3 {
    color: #00796b;
    font-weight: 700;
    font-size: 15px;
    margin-bottom: 15px;
  }
  .sambutan img {
    width: 100%;
    max-width: 200px;
    border-radius: 5px;
    margin: 0 auto 15px;
    display: block;
  }
  .sambutan p {
    text-align: justify;
  }
  .sambutan a {
    font-weight: 700;
    color: #009688;
  }

  /* Berita */
  .berita {
    background: white;
    border-radius:5px;
    box-shadow: 0 0 5px rgb(0 0 0 / 0.07);
    padding: 20px 20px 15px 20px;
    font-size: 13px;
  }
  .berita h3 {
    font-weight: 700;
    font-size: 16px;
    margin-bottom: 20px;
    color: #00796b;
  }
  .berita-list {
    display: flex;
    flex-direction: column;
    gap: 18px;
  }
  .berita-item {
    display: flex;
    gap: 14px;
  }
  .berita-icon {
    min-width: 70px;
    min-height: 70px;
    border-radius: 8px;
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .berita-icon img {
    max-width: 45px;
    filter: invert(100%) sepia(0%) saturate(0%) hue-rotate(93deg) brightness(120%) contrast(120%);
  }
  .berita-item.logo .berita-icon {
    background: #00575c;
  }
  .berita-item:not(.logo) .berita-icon {
    background: #7db9e8;
  }
  .berita-text {
    flex: 1;
  }
  .berita-text h4 {
    font-weight: 700;
    color: #00796b;
    font-size: 14px;
    margin-bottom: 6px;
  }
  .berita-meta {
    font-size: 11px;
    color: #444;
    margin-bottom: 6px;
  }
  .berita-meta strong {
    font-weight: 700;
  }
  .berita-text p {
    font-size: 12px;
    color: #444;
    text-align: justify;
    line-height: 1.3;
  }
  .berita-readmore {
    font-weight: 700;
    font-size: 12px;
    margin-left: 5px;
  }

  /* Buttons beneath beritas */
  .berita-buttons {
    margin-top: 20px;
    display: flex;
    gap: 12px;
  }
  .berita-buttons button {
    flex: 1;
    padding: 10px 0;
    font-weight: 700;
    font-size: 14px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    color: white;
  }
  .btn-berita-selengkapnya {
    background:#009688;
  }
  .btn-berita-selengkapnya:hover {
    background:#00bfa5;
  }
  .btn-arsip-berita {
    background:#f16538;
  }
  .btn-arsip-berita:hover {
    background:#f27a59;
  }

  /* Kalender */
  .kalender {
    background: white;
    border-radius: 5px;
    box-shadow: 0 0 5px rgb(0 0 0 / 0.07);
    padding: 15px 15px 12px 15px;
  }
  .kalender h3 {
    font-weight: 700;
    font-size: 14px;
    color: #00796b;
    margin-bottom: 14px;
  }
  .kalender-nav {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
  }
  .kalender-nav button {
    background: #009688;
    border: none;
    height: 28px;
    width: 28px;
    color: white;
    font-weight: 700;
    font-size: 18px;
    border-radius: 3px;
    cursor: pointer;
  }
  .kalender-nav button:hover {
    background: #00bfa5;
  }
  .kalender-nav span {
    color: #00796b;
    font-weight: 700;
    line-height: 28px;
  }
  table.kalender-table {
    border-collapse: collapse;
    width: 100%;
    font-size: 12px;
  }
  table.kalender-table th,
  table.kalender-table td {
    border: 1px solid #c8ddd9;
    text-align: center;
    padding: 5px;
    font-weight: 600;
    color: #009688;
  }
  table.kalender-table th {
    background: #d9eee8;
  }
  table.kalender-table td {
    font-weight: 400;
    color: #666;
  }
  .kalender-empty {
    margin-top: 10px;
    font-size: 12px;
    color: #999;
    text-align: center;
  }

  /* Foto Gallery */
  .foto-gallery {
    background: white;
    border-radius: 5px;
    box-shadow: 0 0 5px rgb(0 0 0 / 0.07);
    padding: 15px 10px;
  }
  .foto-gallery h3 {
    color: #00796b;
    font-weight: 700;
    font-size: 14px;
    margin-bottom: 10px;
  }

  /* Jumlah Sinkronisasi */
  .sync-table {
    background: white;
    border-radius: 5px;
    box-shadow: 0 0 5px rgb(0 0 0 / 0.07);
    font-size: 12px;
    padding: 15px 15px 10px 15px;
  }
  .sync-table h3 {
    color: #00796b;
    font-weight: 700;
    font-size: 14px;
    margin-bottom: 15px;
  }
  .sync-table table {
    width: 100%;
    border-collapse: collapse;
    text-align: right;
  }
  .sync-table th,
  .sync-table td {
    border: 1px solid #d4e1e0;
    padding: 6px 10px;
  }
  .sync-table th {
    background: #d9eee8;
  }
  .sync-table td:first-child,
  .sync-table th:first-child {
    text-align: center;
    font-weight: 600;
  }
  .sync-table td:nth-child(2),
  .sync-table th:nth-child(2) {
    text-align: center;
  }

  /* Grafik */
  .grafik-container {
    max-width: 1140px;
    margin: 0 auto 40px;
    padding: 0 15px;
  }
  .grafik-container h3 {
    font-weight: 700;
    color: #00796b;
    font-size: 15px;
    margin-bottom: 18px;
  }
  .grafik-container img {
    width: 100%;
    max-height: 280px;
    object-fit: contain;
  }

  /* Peringkat */
  .peringkat-container {
    max-width: 1140px;
    margin: 0 auto 60px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    padding: 0 15px;
  }
  .peringkat-card {
    background: white;
    border-radius: 5px;
    box-shadow: 0 0 5px rgb(0 0 0 / 0.1);
    padding: 15px 12px;
    font-size: 13px;
  }
  .peringkat-card h4 {
    font-weight: 700;
    color: #00796b;
    margin-bottom: 10px;
    font-size: 15px;
  }
  .peringkat-card small {
    display: block;
    margin-bottom: 15px;
    color: #777;
    font-weight: 400;
  }
  .peringkat-card table {
    border-collapse: collapse;
    width: 100%;
  }
  .peringkat-card th,
  .peringkat-card td {
    border: 1px solid #d2dfea;
    padding: 6px 8px;
    text-align: left;
  }
  .peringkat-card th {
    background: #bde6de;
    color: #00695c;
    font-weight: 700;
  }
  .peringkat-card td:nth-child(3) {
    text-align: center;
  }
  .peringkat-card .btn-more {
    display: block;
    margin-top: 14px;
    font-weight: 700;
    background: #009688;
    color: white;
    padding: 8px 0;
    border-radius: 5px;
    text-align: center;
  }
  .peringkat-card .btn-more:hover {
    background: #00bfa5;
  }

  /* Footer */
  footer {
    background: #222;
    color: #bbb;
    font-size: 12px;
    max-width: 1140px;
    margin: 0 auto;
    display: flex;
    flex-wrap: wrap;
    gap: 50px;
    padding: 40px 15px 30px;
  }
  footer > div {
    flex: 1 1 180px;
  }
  footer h5 {
    font-weight: 700;
    margin-bottom: 15px;
    color: #fff;
  }
  footer ul {
    list-style: none;
  }
  footer li {
    margin-bottom: 8px;
  }
  footer a {
    color: #bbb;
  }
  footer a:hover {
    color: white;
    text-decoration: underline;
  }
  footer p {
    margin-bottom: 8px;
    line-height: 1.3;
  }

  /* Copyright */
  .copyright {
    text-align:center;
    font-size: 12px;
    color:#999;
    padding: 20px 0 40px;
    border-top: 1px solid #ddd;
    max-width: 1140px;
    margin: 0 auto;
  }

  /* Responsive for smaller screens */
  @media (max-width: 960px) {
    nav ul {
      flex-wrap: wrap;
    }
    .main-content {
      flex-direction: column;
    }
    .content-left, .content-right {
      width: 100%;
    }
    .peringkat-container {
      grid-template-columns: repeat(2, 1fr);
    }
    .top-buttons {
      flex-wrap: wrap;
    }
  }
  @media (max-width: 600px) {
    nav ul {
      flex-direction: column;
    }
    nav ul li a {
      border-left: none !important;
      border-bottom: 1px solid #009784;
    }
    nav ul li:last-child a {
      border-bottom: none;
    }
    nav ul li ul.submenu {
      position: static;
      box-shadow: none;
      background: #00aca7;
    }
    nav ul li ul.submenu li a:hover {
      background: #00bfa5;
      color: #004d48;
    }
    .peringkat-container {
      grid-template-columns: 1fr;
    }
    .top-buttons > div {
      flex: 1 1 48%;
      margin-bottom: 12px;
      font-size: 13px;
    }
  }

  /* Styling for Manajemen Dapodik Login page */
  #login-page {
    max-width: 400px;
    margin: 60px auto 80px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 0 15px rgb(0 0 0 / 0.2);
    padding: 30px 30px 40px 30px;
    font-family: Arial, sans-serif;
    color: #333;
  }
  #login-page img.logo-login {
    max-width: 180px;
    display: block;
    margin: 0 auto 25px;
    cursor: pointer;
  }
  #login-page .info-box {
    background: #d9edf7;
    color: #31708f;
    padding: 10px 15px;
    border-radius: 3px;
    margin-bottom: 20px;
    font-size: 14px;
    text-align:center;
  }
  #login-page label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
  }
  #login-page input[type="email"],
  #login-page input[type="password"] {
    width: 100%;
    padding: 8px 10px 8px 34px;
    margin-bottom: 15px;
    border: 1px solid #bbb;
    border-radius: 4px;
    font-size: 14px;
  }
  #login-page .input-icon {
    position: relative;
  }
  #login-page .input-icon img {
    position: absolute;
    top: 10px;
    left: 9px;
    width: 18px;
    height: 18px;
    opacity: 0.5;
  }
  #login-page .checkbox-label {
    font-weight: normal;
    font-size: 13px;
    color: #555;
    margin-bottom: 20px;
  }
  #login-page button.login-btn {
    background: #007bff;
    border: none;
    color: white;
    font-weight: 700;
    font-size: 15px;
    padding: 10px;
    border-radius: 4px;
    cursor: pointer;
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
  }
  #login-page button.login-btn:hover {
    background: #0056b3;
  }
  #login-page button.login-btn i {
    margin-left: 10px;
  }

  /* Hide login page by default */
  #login-page {
    display: none;
  }

  /* Styling for Manajemen Sekolah Login page */
  #login-manajemen-sekolah {
    max-width: 400px;
    margin: 60px auto 80px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 0 15px rgb(0 0 0 / 0.2);
    padding: 30px 30px 40px 30px;
    font-family: Arial, sans-serif;
    color: #333;
    display: none;
  }
  #login-manajemen-sekolah img {
    max-width: 180px;
    display: block;
    margin: 0 auto 25px;
    cursor: pointer;
  }
  #login-manajemen-sekolah .info-box {
    background: #d9edf7;
    color: #31708f;
    padding: 10px 15px;
    border-radius: 3px;
    margin-bottom: 20px;
    font-size: 14px;
    text-align:center;
  }
  #login-manajemen-sekolah label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
  }
  #login-manajemen-sekolah input[type="email"],
  #login-manajemen-sekolah input[type="password"] {
    width: 100%;
    padding: 8px 10px 8px 34px;
    margin-bottom: 15px;
    border: 1px solid #bbb;
    border-radius: 4px;
    font-size: 14px;
  }
  #login-manajemen-sekolah .input-icon {
    position: relative;
  }
  #login-manajemen-sekolah .input-icon img {
    position: absolute;
    top: 10px;
    left: 9px;
    width: 18px;
    height: 18px;
    opacity: 0.5;
  }
  #login-manajemen-sekolah .checkbox-label {
    font-weight: normal;
    font-size: 13px;
    color: #555;
    margin-bottom: 20px;
  }
  #login-manajemen-sekolah button.login-btn {
    background: #3aaaee;
    border: none;
    color: white;
    font-weight: 700;
    font-size: 15px;
    padding: 10px;
    border-radius: 4px;
    cursor: pointer;
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
  }
  #login-manajemen-sekolah button.login-btn:hover {
    background: #0079d3;
  }
  #login-manajemen-sekolah button.login-btn i {
    margin-left: 10px;
  }
</style>
</head>
<body>

<!-- Original header and navigation -->
<header id="main-header">
  <img src="kemendikbud.png" alt="Logo Tut Wuri Handayani" class="logo" />
  <div class="text">
    <h1>Data Pokok Pendidikan (DAPODIK)</h1>
    <div class="line1">Direktorat Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar dan Pendidikan Menengah</div>
    <div class="line2">Kementerian Pendidikan Dasar dan Menengah</div>
  </div>
</header>

<nav id="main-nav">
  <ul>
    <li><a href="#" class="active">Beranda</a></li>
    <li><a href="#">Unduhan</a></li>
    <li><a href="#">Berita</a></li>
    <li><a href="#">Data Pokok</a></li>
    <li><a href="#">Progres Data</a></li>
    <li>
      <a href="#">Bantuan ▾</a>
      <ul class="submenu">
        <li><a href="#">Bantuan 1</a></li>
        <li><a href="#">Bantuan 2</a></li>
      </ul>
    </li>
    <li>
      <a href="#">Login ▾</a>
      <ul class="submenu">
        <li><a href="#">Login 1</a></li>
        <li><a href="#">Login 2</a></li>
      </ul>
    </li>
  </ul>
</nav>

<!-- Buttons container -->
<div class="top-buttons container">
  <div class="manajemen-dapodik" id="btn-manajemen-dapodik">Manajemen Dapodik</div>
  <div class="manajemen-sekolah">Manajemen Sekolah</div>
  <div class="info-bosp">Info BOSP</div>
  <div class="arkas-sekolah">ARKAS Sekolah</div>
  <div class="pip-dikdasmen">PIP Dikdasmen</div>
  <div class="pusdatin">Situs Pusdatin</div>
</div>

<!-- Main content wrapper to toggle -->
<div id="main-content-wrapper">
  <section class="rekap-section container">
    <div class="header">
      <h2>Rekapitulasi Data Pokok Pendidikan Nasional</h2>
      <select>
        <option>2025/2026 Ganjil</option>
      </select>
    </div>
    <div>
      <strong>Rekap Nasional Semester 2025/2026 Ganjil</strong><br />
      Per 8 Desember 2025 00:00:00
    </div>
    <table>
      <thead>
        <tr>
          <th>#</th><th>Sekolah</th><th>Peserta Didik</th><th>Rombel</th><th>Guru</th><th>Tendik</th><th>Jumlah Kirim</th><th>% Kirim</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>PAUD</td><td>200.478</td><td>6.034.739</td><td>528.919</td><td>509.577</td><td>236.019</td><td>199.069</td><td>97%</td></tr>
        <tr><td>PKBM & SKB</td><td>11.408</td><td>1.919.817</td><td>99.487</td><td>51.847</td><td>17.039</td><td>10.416</td><td>91%</td></tr>
        <tr><td>SD</td><td>149.793</td><td>23.901.049</td><td>1.105.400</td><td>1.523.450</td><td>344.409</td><td>149.256</td><td>98%</td></tr>
        <tr><td>SMP</td><td>44.229</td><td>10.148.473</td><td>359.985</td><td>686.868</td><td>180.345</td><td>43.685</td><td>99%</td></tr>
        <tr><td>SMA</td><td>15.185</td><td>5.416.804</td><td>169.233</td><td>350.044</td><td>95.326</td><td>14.970</td><td>99%</td></tr>
        <tr><td>SMK</td><td>14.417</td><td>5.046.288</td><td>189.490</td><td>330.957</td><td>90.823</td><td>14.195</td><td>98%</td></tr>
        <tr><td>SLB</td><td>2.423</td><td>105.422</td><td>42.160</td><td>28.579</td><td>9.094</td><td>2.398</td><td>99%</td></tr>
        <tr style="font-weight:700; background:#e6f2f1;">
          <td>Total</td><td>443.935</td><td>53.292.652</td><td>2.554.766</td><td>3.481.328</td><td>973.115</td><td>434.618</td><td>98%</td>
        </tr>
      </tbody>
    </table>
    <div class="note">
      * Guru dan Tendik yang masuk dalam penghitungan rekap adalah Guru dan Tendik yang sudah mendapat pengenapan, berstatus aktif dan terdaftar di sekolah induk
    </div>
  </section>

  <div class="main-content container">
    <div class="content-left">
      <!-- Berita Section -->
      <section class="berita">
        <h3>Berita Seputar Dapodik</h3>
        <div class="berita-list">
          <div class="berita-item">
            <div class="berita-icon">
              <img src="email.png" alt="Email Icon" />
            </div>
            <div class="berita-text">
              <h4>Penambahan Referensi Data Buku pada Menu Sarana dan Prasarana</h4>
              <div class="berita-meta"><strong>Admin</strong> | 29 Oktober 2025 | Informasi</div>
              <p>Yth. Bapak/Ibu... Kepala Dinas Pendidikan Provinsi, Kepala Dinas Kabupaten/Kota..<a href="#"> (Baca Selengkapnya)</a></p>
            </div>
          </div>
          <div class="berita-item">
            <div class="berita-icon">
              <img src="email.png" alt="Email Icon" />
            </div>
            <div class="berita-text">
              <h4>Penyesuaian Fitur Perbaikan NIP pada Aplikasi Dapodik</h4>
              <div class="berita-meta"><strong>Admin</strong> | 07 Oktober 2025 | Aplikasi Dapodik</div>
              <p>Yth. Bapak/Ibu Kepala BPPMP dan BPMP, Kepala Dinas...<a href="#"> (Baca Selengkapnya)</a></p>
            </div>
          </div>
          <div class="berita-item logo">
            <div class="berita-icon">
              <img src="dapodik.png" alt="Dapodik Logo" />
            </div>
            <div class="berita-text">
              <h4>Penyesuaian Fitur Perbaikan NIP pada Aplikasi Dapodik</h4>
              <div class="berita-meta"><strong>Admin</strong> | 07 Oktober 2025 | Aplikasi Dapodik</div>
              <p>Yth. Bapak/Ibu Kepala BPPMP dan BPMP, Kepala Dinas...<a href="#"> (Baca Selengkapnya)</a></p>
            </div>
          </div>
          <div class="berita-item">
            <div class="berita-icon">
              <img src="email.png" alt="Email Icon" />
            </div>
            <div class="berita-text">
              <h4>Rilis Pembaruan Aplikasi Dapodik Daring</h4>
              <div class="berita-meta"><strong>Admin</strong> | 27 Agustus 2025 | Informasi</div>
              <p>Yth. Bapak/Ibu Kepala Dinas...<a href="#"> (Baca Selengkapnya)</a></p>
            </div>
          </div>
          <div class="berita-item">
            <div class="berita-icon">
              <img src="email.png" alt="Email Icon" />
            </div>
            <div class="berita-text">
              <h4>Rilis Aplikasi Dapodik versi 2026.a</h4>
              <div class="berita-meta"><strong>Admin</strong> | 12 Agustus 2025 | Aplikasi Dapodik</div>
              <p>Yth. Bapak/Ibu Kepala BPPMP dan BPMP...<a href="#"> (Baca Selengkapnya)</a></p>
            </div>
          </div>
        </div>
        <div class="berita-buttons">
          <button class="btn-berita-selengkapnya">BERITA SELENGKAPNYA</button>
          <button class="btn-arsip-berita">ARSIP BERITA</button>
        </div>
      </section>
    </div>

    <aside class="content-right">
      <!-- Sambutan -->
      <section class="sambutan">
        <h3>Sambutan Dirjen PAUD, Dikdas, dan Dikmen</h3>
        <img src="foto_GogotSuharwoto.jpg" alt="Foto Dirjen" />
        <p>Assalamualaikum wr wb,<br/>
        Peningkatan mutu pendidikan merupakan salah satu pilar pokok pembangunan pendidikan di Indonesia. Pendidikan yang bermutu akan menghasilkan sumber daya manusia yang cerdas, kreatif dan kompetitif sesuai dengan visi  Kementerian Pendidikan Dasar dan Menengah dalam hal peningkatan tersebut tentu ditunjang dengan penyedian data pokok Pendidikan yang telah diatur Berdasarkan Permendikbud No. 31 Tahun 2022 Tentang Satu Data Pendidikan, Kebudayaan, Riset dan Teknologi seta Kepmendikbud No 303/M/2022 tentang Juknis Data Pendidikan pada Pendidikan Anak Usia Dini, Pendidikan Dasar, Pendidikan Menengah, serta Khusus dan Pelatihan mengamanatkan bahwa Aplikasi Data Pokok Pendidikan, yang selanjutnya disingkat aplikasi Dapodik adalah suatu aplikasi pendataan yang dikelola oleh Kementerian Pendidikan Dasar dan Menengah melaluai Direktorat Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar, dan Pendidikan Menengah yang berisikan entitas data satuan pendidikan, peserta didik, pendidik dan tenaga kependidikan, sumber daya pendidikan, substansi pendidikan, dan capaian pendidikan yang diperbaharui secara daring setiap semester. <a href="#">(Baca selengkapnya)</a></p>
      </section>

      <!-- Kalender -->
      <section class="kalender">
        <h3>Kalender Pendataan</h3>
        <div class="kalender-nav">
          <button>&lt;</button>
          <span>Desember 2025</span>
          <button>&gt;</button>
        </div>
        <table class="kalender-table">
          <thead>
            <tr>
              <th>Min</th><th>Sen</th><th>Sel</th><th>Rab</th><th>Kam</th><th>Jum</th><th>Sab</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td></td><td></td><td>1</td><td>2</td><td>3</td><td>4</td><td>5</td>
            </tr>
            <tr>
              <td>6</td><td>7</td><td>8</td><td>9</td><td>10</td><td>11</td><td>12</td>
            </tr>
            <tr>
              <td>13</td><td>14</td><td>15</td><td>16</td><td>17</td><td>18</td><td>19</td>
            </tr>
            <tr>
              <td>20</td><td>21</td><td>22</td><td>23</td><td>24</td><td>25</td><td>26</td>
            </tr>
            <tr>
              <td>27</td><td>28</td><td>29</td><td>30</td><td>31</td><td></td><td></td>
            </tr>
          </tbody>
        </table>
        <div class="kalender-empty">5 kegiatan terdekat:<br />Tidak ada kegiatan pada periode ini</div>
      </section>

      <!-- Foto Gallery -->
      <section class="foto-gallery">
        <h3>Foto Gallery</h3>
        <img src="gallery-5.jpg" alt="Foto Gallery" />
      </section>

      <!-- Jumlah Sinkronisasi -->
      <section class="sync-table">
        <h3>Jumlah Sinkronisasi 10 Hari Terakhir</h3>
        <table>
          <thead>
            <tr><th>No</th><th>Tanggal</th><th>Jumlah</th></tr>
          </thead>
          <tbody>
            <tr><td>1</td><td>07 Desember 2025</td><td>5.321</td></tr>
            <tr><td>2</td><td>06 Desember 2025</td><td>13.937</td></tr>
            <tr><td>3</td><td>05 Desember 2025</td><td>19.148</td></tr>
            <tr><td>4</td><td>04 Desember 2025</td><td>19.945</td></tr>
            <tr><td>5</td><td>03 Desember 2025</td><td>18.323</td></tr>
            <tr><td>6</td><td>02 Desember 2025</td><td>17.605</td></tr>
            <tr><td>7</td><td>01 Desember 2025</td><td>11.567</td></tr>
            <tr><td>8</td><td>30 November 2025</td><td>4.659</td></tr>
            <tr><td>9</td><td>29 November 2025</td><td>6.820</td></tr>
            <tr><td>10</td><td>28 November 2025</td><td>9.199</td></tr>
          </tbody>
        </table>
      </section>
    </aside>
  </div>

  <!-- Grafik Sinkronisasi -->
  <div class="grafik-container container">
    <h2>Grafik Jumlah Sinkronisasi 30 Hari Terakhir</h2>
    <img src="grafik.jpg" alt="Grafik Sinkronisasi" />
  </div>

  <!-- Peringkat -->
  <div class="peringkat-container container">
    <div class="peringkat-card">
      <h4>10 Teratas Sinkronisasi Propinsi<br /><small>Semester 2025/2026 Ganjil</small></h4>
      <table>
        <thead><tr><th>No</th><th>Wilayah</th><th>%</th></tr></thead>
        <tbody>
          <tr><td>1</td><td>Prov. Kepulauan Bangka Belitung</td><td>99</td></tr>
          <tr><td>2</td><td>Prov. DI Yogyakarta</td><td>99</td></tr>
          <tr><td>3</td><td>Prov. Kalimantan Selatan</td><td>99</td></tr>
          <tr><td>4</td><td>Prov. Jawa Tengah</td><td>99</td></tr>
          <tr><td>5</td><td>Prov. Gorontalo</td><td>98</td></tr>
          <tr><td>6</td><td>Prov. Jawa Timur</td><td>98</td></tr>
          <tr><td>7</td><td>Prov. Sumatera Barat</td><td>98</td></tr>
          <tr><td>8</td><td>Prov. Sulawesi Utara</td><td>98</td></tr>
          <tr><td>9</td><td>Prov. Bali</td><td>98</td></tr>
          <tr><td>10</td><td>Prov. Jawa Barat</td><td>98</td></tr>
        </tbody>
      </table>
      <a class="btn-more" href="#">PERINGKAT SELENGKAPNYA</a>
    </div>
    <div class="peringkat-card">
      <h4>10 Teratas Sinkronisasi Kabupaten<br /><small>Semester 2025/2026 Ganjil</small></h4>
      <table>
        <thead><tr><th>No</th><th>Wilayah</th><th>%</th></tr></thead>
        <tbody>
          <tr><td>1</td><td>Kab. Tanah Bumbu</td><td>100</td></tr>
          <tr><td>2</td><td>Kab. Adm. Kpp. Seribu</td><td>100</td></tr>
          <tr><td>3</td><td>Kab. Tana Tidung</td><td>100</td></tr>
          <tr><td>4</td><td>Kab. Balangan</td><td>100</td></tr>
          <tr><td>5</td><td>Kab. Belitung</td><td>100</td></tr>
          <tr><td>6</td><td>Kota Singkawang</td><td>100</td></tr>
          <tr><td>7</td><td>Kab. Lumajang</td><td>100</td></tr>
          <tr><td>8</td><td>Kab. Bangka Selatan</td><td>100</td></tr>
          <tr><td>9</td><td>Kab. Gorontalo Utara</td><td>100</td></tr>
          <tr><td>10</td><td>Kab. Bolaang Mongondow Selatan</td><td>100</td></tr>
        </tbody>
      </table>
      <a class="btn-more" href="#">PERINGKAT SELENGKAPNYA</a>
    </div>
    <div class="peringkat-card">
      <h4>10 Terbawah Sinkronisasi Propinsi<br /><small>Semester 2025/2026 Ganjil</small></h4>
      <table>
        <thead><tr><th>No</th><th>Wilayah</th><th>%</th></tr></thead>
        <tbody>
          <tr><td>1</td><td>Prov. Papua Pegunungan</td><td>90</td></tr>
          <tr><td>2</td><td>Prov. Papua Tengah</td><td>91</td></tr>
          <tr><td>3</td><td>Prov. Papua Barat Daya</td><td>94</td></tr>
          <tr><td>4</td><td>Prov. Papua Barat</td><td>94</td></tr>
          <tr><td>5</td><td>Prov. Papua</td><td>94</td></tr>
          <tr><td>6</td><td>Prov. Papua Selatan</td><td>94</td></tr>
          <tr><td>7</td><td>Prov. Sumatera Utara</td><td>95</td></tr>
          <tr><td>8</td><td>Prov. Nusa Tenggara Timur</td><td>95</td></tr>
          <tr><td>9</td><td>Prov. Maluku</td><td>95</td></tr>
          <tr><td>10</td><td>Prov. Maluku Utara</td><td>96</td></tr>
        </tbody>
      </table>
      <a class="btn-more" href="#">PERINGKAT SELENGKAPNYA</a>
    </div>
    <div class="peringkat-card">
      <h4>10 Terbawah Sinkronisasi Kabupaten<br /><small>Semester 2025/2026 Ganjil</small></h4>
      <table>
        <thead><tr><th>No</th><th>Wilayah</th><th>%</th></tr></thead>
        <tbody>
          <tr><td>1</td><td>Kab. Puncak</td><td>65</td></tr>
          <tr><td>2</td><td>Kab. Nias Utara</td><td>83</td></tr>
          <tr><td>3</td><td>Kab. Lanny Jaya</td><td>84</td></tr>
          <tr><td>4</td><td>Kab. Jayawijaya</td><td>85</td></tr>
          <tr><td>5</td><td>Kab. Supiori</td><td>85</td></tr>
          <tr><td>6</td><td>Kab. Nabire</td><td>86</td></tr>
          <tr><td>7</td><td>Kab. Puncak Jaya</td><td>87</td></tr>
          <tr><td>8</td><td>Kab. Tambrauw</td><td>87</td></tr>
          <tr><td>9</td><td>Kab. Nias</td><td>88</td></tr>
          <tr><td>10</td><td>Kab. Maluku Tenggara</td><td>89</td></tr>
        </tbody>
      </table>
      <a class="btn-more" href="#">PERINGKAT SELENGKAPNYA</a>
    </div>
  </div>

  <footer>
    <div>
      <h5>LAYANAN</h5>
      <ul>
        <li><a href="#">Data Referensi Pusdatin</a></li>
        <li><a href="#">Akreditasi Sekolah</a></li>
        <li><a href="#">Perpustakaan</a></li>
        <li><a href="#">Rumah Belajar</a></li>
      </ul>
    </div>
    <div>
      <h5>UNIT UTAMA</h5>
      <ul>
        <li><a href="#">Kemdikbud</a></li>
        <li><a href="#">Sekretariat Jenderal</a></li>
        <li><a href="#">Ditjen Vokasi</a></li>
        <li><a href="#">Ditjen Kebudayaan</a></li>
      </ul>
    </div>
    <div>
      <h5>DIREKTORAT</h5>
      <ul>
        <li><a href="#">Direktorat SD</a></li>
        <li><a href="#">Direktorat SMP</a></li>
        <li><a href="#">Direktorat SMA</a></li>
        <li><a href="#">Direktorat SMK</a></li>
        <li><a href="#">Direktorat PMPK</a></li>
      </ul>
    </div>
    <div>
      <h5>HUBUNGI KAMI</h5>
      <p>Direktorat Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar dan Pendidikan Menengah</p>
      <p>Kompleks Kemendikdasmen Gedung E Lantai 5<br/>
         Jl. Jenderal Sudirman Senayan Jakarta, 10270</p>
      <p>No Telp: 021-5725610<br/>
         Fax: 021-5725610<br/>
         Email: dap@kemdikbud.go.id<br/>
         Instagram: dapodik_official
      </p>
    </div>
  </footer>

  <div class="copyright">
    Hak Cipta © Kementerian Pendidikan Dasar dan Menengah 2025 (100)
  </div>
</div>

<!-- Manajemen Dapodik Login Page (default hidden) -->
<div id="login-page">
  <img src="manajemen.png" alt="Manajemen Data Pokok Pendidikan Logo" class="logo-login" />
  <div class="info-box">
    Akses dapat menggunakan akun operator data pokok pendidikan
  </div>
  <form>
    <label for="email">Email</label>
    <div class="input-icon">
      <img src="gmail.jpg" alt="Email Icon" />
      <input type="email" id="email" name="email" placeholder="Email" />
    </div>

    <label for="password">Password</label>
    <div class="input-icon">
      <img src="password.png" alt="Password Icon" />
      <input type="password" id="password" name="password" placeholder="Password" />
    </div>

    <label class="checkbox-label">
      <input type="checkbox" name="remember" />
      Ingatkan saya dikomputer ini
    </label>

    <button type="submit" class="login-btn">Login <i class="fa fa-sign-in" aria-hidden="true"></i></button>
  </form>
</div>

<!-- Manajemen Sekolah Login Page (default hidden) -->
<div id="login-manajemen-sekolah">
  <img src="manajemen.png" alt="Manajemen Sekolah Logo" />
  <div class="info-box">
    Akses dapat menggunakan akun operator manajemen sekolah
  </div>
  <form>
    <label for="email-sekolah">Email</label>
    <div class="input-icon">
      <img src="gmail.jpg" alt="Email Icon" />
      <input type="email" id="email-sekolah" name="email-sekolah" placeholder="Email" />
    </div>

    <label for="password-sekolah">Password</label>
    <div class="input-icon">
      <img src="password.png" alt="Password Icon" />
      <input type="password" id="password-sekolah" name="password-sekolah" placeholder="Password" />
    </div>

    <label class="checkbox-label">
      <input type="checkbox" name="remember-sekolah" />
      Ingatkan saya dikomputer ini
    </label>

    <button type="submit" class="login-btn">Login <i class="fa fa-sign-in" aria-hidden="true"></i></button>
  </form>
</div>

<!-- Konten Info BOSP (default hidden) -->
<div id="info-bosp" style="display:none; max-width: 1140px; margin: 20px auto; background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); font-size: 13px;">
  <h2>Status Pagu BOSP Tahun 2025</h2>
  <p><strong>Tanggal Update:</strong> 15/Aug/2025 07:46</p>
  <table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse;">
    <thead style="background-color: #007bff; color: white;">
      <tr>
        <th>Jenis Salur</th>
        <th>Provinsi</th>
        <th colspan="3">Alokasi Kepmen</th>
        <th colspan="3">Rekom Kemendikdasmen</th>
        <th colspan="3">Data Salur</th>
      </tr>
      <tr style="background-color: #007bff; color: white;">
        <th></th><th></th>
        <th>Siswa</th><th>Satdik</th><th>Pagu</th>
        <th>Siswa</th><th>Satdik</th><th>Nilai Penyaluran</th>
        <th>Siswa</th><th>Satdik</th><th>%</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>BOP_KESETARAAN</td><td>PROV. D.K.I. JAKARTA</td><td>50.879</td><td>560</td><td>91.777.000.000</td><td>50.879</td><td>560</td><td>41.475.480.000</td><td>50.879</td><td>560</td><td>100,00%</td></tr>
      <tr><td>BOP_PAUD</td><td>PROV. D.K.I. JAKARTA</td><td>314.071</td><td>9.440</td><td>218.305.690.000</td><td>313.841</td><td>9.426</td><td>108.569.404.281</td><td>313.841</td><td>9.426</td><td>99,85%</td></tr>
      <!-- Tambahkan data lain sesuai kebutuhan -->
    </tbody>
  </table>
  <button id="close-bosp" style="margin-top: 15px; background-color: #f0432f; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 5px;">Tutup</button>
</div>

<!-- Konten ARKAS Sekolah (default hidden) -->
<div id="info-arkas" style="display:none; max-width:1140px; margin: 20px auto; background:#fff; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); font-size: 13px;">

  <h2>RENCANA KEGIATAN DAN ANGGARAN SEKOLAH (ARKAS)</h2>
  <h4>DIREKTORAT JENDERAL PENDIDIKAN ANAK USIA DINI,<br/>PENDIDIKAN DASAR DAN PENDIDIKAN MENENGAH</h4>

  <p>Berdasarkan Permendiknas No. 19 Tahun 2007 tentang Standar Pengelolaan, setiap sekolah pada semua jenjang pendidikan, termasuk SMP, harus menyusun Rencana Kerja Sekolah (RKS) dan Rencana Kegiatan dan Anggaran Sekolah (RKAS).</p>
  <p>Aplikasi Rencana Kegiatan dan Anggaran Sekolah, selanjutnya disingkat Aplikasi RKAS merupakan sistem informasi yang memanfaatkan teknologi informasi dan komunikasi untuk mengfasilitasi penganggaran, pelaksanaan dan penatausahaan serta pertanggungjawaban dana bantuan operasional sekolah di satuan pendidikan dasar dan menengah secara nasional.</p>
  <a href="#" style="display:inline-block; margin:10px 0; background-color:#009688; color:white; padding: 10px 15px; border-radius: 4px; font-weight:700;">Baca Selengkapnya</a>

  <section style="margin-top: 25px;">
    <h3>Sambutan Dirjen PAUDDIKDASMEN</h3>
    <img src="foto_GogotSuharwoto.jpg" alt="Foto Dirjen" style="max-width:200px; border-radius:5px; display:block; margin-bottom: 15px;" />
    <p>Puji syukur kita panjatkan ke hadirat Tuhan Yang Maha Kuasa atas penerbitan Peraturan Menteri Pendidikan dan Kebudayaan RI Nomor 79 Tahun 2015 tentang Data Pokok Pendidikan. <a href="#">Baca selengkapnya</a></p>
  </section>

  <section style="margin-top: 25px; display:flex; gap: 20px; flex-wrap: wrap;">

    <article style="flex:1 1 300px; background:#f9f9f9; padding: 10px; border-radius: 5px;">
      <h4>Agenda Kegiatan</h4>
      <ul>
        <li>31 Desember 02-Nov-2018 - Plaza Selatan Senayan</li>
      </ul>
    </article>

    <article style="flex:1 1 300px; background:#f9f9f9; padding: 10px; border-radius: 5px;">
      <h4>Surat Edaran Bersama</h4>
      <img src="suratedaran.png" alt="Surat Edaran" style="max-width:100%; border-radius: 5px;" />
    </article>

  </section>

  <section style="margin-top: 25px;">
    <h4>Berita Terkini</h4>
    <ul style="list-style:none; padding-left:0;">
      <li style="margin-bottom:10px;">
        <strong>APLIKASI</strong> - SEMURNARKAN VERSI TERDAHULU, PLATFORM ARKAS 4 HADIR LEBIH PRAKTIS, AMAN DAN NYAMAN - <a href="#">Selengkapnya</a>
      </li>
      <li style="margin-bottom:10px;">
        <strong>APLIKASI</strong> - RILIS APLIKASI RENCANA KEGIATAN DAN ANGGARAN SEKOLAH (ARKAS) VERSI 3.4.288 - <a href="#">Selengkapnya</a>
      </li>
      <li style="margin-bottom:10px;">
        <strong>APLIKASI</strong> - RILIS RINCIAN ALOKASI DANA DAN CALON PENERIMA BOS, BOP PAUD, DAN BOP KESETARAAN TA 2023 - <a href="#">Selengkapnya</a>
      </li>
      <!-- Tambahkan berita lain jika perlu -->
    </ul>
    <button style="background:#009688; color:#fff; border:none; padding: 8px 16px; font-weight:700; border-radius:5px; cursor:pointer;">Berita Lainnya</button>
  </section>

  <section style="margin-top: 30px;">
    <h2>Grafik Jumlah Data Kirim 30 Hari Terakhir</h2>
    <img src="grafikk.png" alt="Grafik Data Kirim" style="width:100%; max-height:280px; object-fit:contain;"/>
  </section>

  <section style="margin-top: 30px; display:grid; grid-template-columns: repeat(auto-fit,minmax(280px,1fr)); gap:20px;">
    <div style="background:#f9f9f9; padding:15px; border-radius:5px;">
      <h5>5 Teratas Data Kirim Propinsi</h5>
      <table style="width:100%; font-size:12px; border-collapse: collapse;" border="1" cellpadding="5" cellspacing="0">
        <thead style="background:#00796b; color:white;">
          <tr><th>No</th><th>Wilayah</th><th>%</th></tr>
        </thead>
        <tbody>
          <tr><td>1</td><td>Provinsi Bali</td><td>64,98</td></tr>
          <tr><td>2</td><td>Provinsi DI Yogyakarta</td><td>64,29</td></tr>
          <tr><td>3</td><td>Provinsi Bengkulu</td><td>61,32</td></tr>
          <tr><td>4</td><td>Provinsi Gorontalo</td><td>61,03</td></tr>
          <tr><td>5</td><td>Prov. Kalimantan Tengah</td><td>60,54</td></tr>
        </tbody>
      </table>
    </div>

    <div style="background:#f9f9f9; padding:15px; border-radius:5px;">
      <h5>5 Wilayah Data Kirim Kabupaten</h5>
      <table style="width:100%; font-size:12px; border-collapse: collapse;" border="1" cellpadding="5" cellspacing="0">
        <thead style="background:#00796b; color:white;">
          <tr><th>No</th><th>Wilayah</th><th>%</th></tr>
        </thead>
        <tbody>
          <tr><td>1</td><td>Kab. Boalemo</td><td>95,71</td></tr>
          <tr><td>2</td><td>Kab. Wonosobo</td><td>92,28</td></tr>
          <tr><td>3</td><td>Kab. Tulungagung</td><td>92,14</td></tr>
          <tr><td>4</td><td>Kab. Kayong Utara</td><td>91,98</td></tr>
          <tr><td>5</td><td>Kab. Yogyakarta</td><td>91,83</td></tr>
        </tbody>
      </table>
    </div>

    <div style="background:#f9f9f9; padding:15px; border-radius:5px;">
      <h5>5 Terbawah Data Kirim Propinsi</h5>
      <table style="width:100%; font-size:12px; border-collapse: collapse;" border="1" cellpadding="5" cellspacing="0">
        <thead style="background:#00796b; color:white;">
          <tr><th>No</th><th>Wilayah</th><th>%</th></tr>
        </thead>
        <tbody>
          <tr><td>1</td><td>Prov. Sulawesi Utara</td><td>32,80</td></tr>
          <tr><td>2</td><td>Provinsi Papua</td><td>39,59</td></tr>
          <tr><td>3</td><td>Prov. Sumatera Barat</td><td>41,11</td></tr>
          <tr><td>4</td><td>Provinsi Maluku</td><td>43,22</td></tr>
          <tr><td>5</td><td>Prov. Kepulauan Bangka Belitung</td><td>43,64</td></tr>
        </tbody>
      </table>
    </div>

    <div style="background:#f9f9f9; padding:15px; border-radius:5px;">
      <h5>5 Terbawah Data Kirim Kabupaten</h5>
      <table style="width:100%; font-size:12px; border-collapse: collapse;" border="1" cellpadding="5" cellspacing="0">
        <thead style="background:#00796b; color:white;">
          <tr><th>No</th><th>Wilayah</th><th>%</th></tr>
        </thead>
        <tbody>
          <tr><td>1</td><td>Kab. Memberamo Raya</td><td>Jam 4.30</td></tr>
          <tr><td>2</td><td>Kab. Pengunungan Bintang</td><td>11,76</td></tr>
          <tr><td>3</td><td>Kab. Sampang</td><td>12,81</td></tr>
          <tr><td>4</td><td>Kab. Waropen</td><td>14,29</td></tr>
          <tr><td>5</td><td>Kab. Bangka Tengah</td><td>14,81</td></tr>
        </tbody>
      </table>
    </div>

  </section>

  <button id="close-arkas" style="margin-top: 25px; background-color: #f39120; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 5px; font-weight:bold;">Tutup</button>
</div>

<!-- Konten PIP Dikdasmen (default hidden) -->
<div id="info-pip" style="display:none; max-width:1140px; margin: 20px auto; background:#003780; color:white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); font-size: 14px; font-family: Arial, sans-serif;">
  
  <h2 style="text-align:center; margin-bottom: 20px;">Program Indonesia Pintar</h2>

  <p style="max-width: 960px; margin: 0 auto 30px; font-size: 16px; line-height: 1.5;">
  Merupakan bantuan berupa uang tunai, perluasan akses, dan kesempatan belajar dari pemerintah yang diberikan kepada peserta didik yang berasal dari keluarga miskin atau rentan miskin untuk membiayai pendidikan.
  </p>

  <div style="display: flex; gap:20px; flex-wrap: wrap; justify-content: center; margin-bottom: 30px;">
    <!-- Tujuan PIP -->
    <div style="background:#29a6b3; padding: 15px; border-radius: 6px; flex: 1 1 280px; min-width:280px;">
      <h3 style="color: white; margin-bottom:15px;">Tujuan PIP</h3>
      <img src="KIP.jpg" alt="Kartu Indonesia Pintar" style="max-width: 100%; border-radius:5px; margin-bottom:10px;">
      <p>PIP dirancang untuk membantu anak usia sekolah dari keluarga miskin/rentan miskin/prioritas tetap mendapatkan layanan pendidikan sampai pendidikan menengah, baik melalui jalur formal SD sampai SMA/SMK dan jalur non formal paket A SMA paket C dan pendidikan khusus. Melalui program ini pemerintah berupaya mencegah peserta didik dari kemungkinan putus sekolah, dan diharapkan dapat menarik siswa putus sekolah agar kembali melanjutkan pendidikannya. PIP juga diharapkan dapat meringankan biaya pendidikan pribadi peserta didik, baik biaya langsung maupun tidak langsung.</p>
    </div>

    <!-- Penerima PIP -->
    <div style="background:#f2b701; padding: 15px; border-radius: 6px; flex: 1 1 280px; min-width:280px; color: #222;">
      <h3 style="margin-bottom:15px;">Penerima PIP</h3>
      <ul style="list-style: disc; padding-left: 20px; font-size: 14px;">
        <li>Peserta Didik pemegang KIP</li>
        <li>Peserta Didik dari keluarga miskin/rentan miskin dan/atau dengan pertimbangan khusus seperti:
          <ul style="padding-left: 20px;">
            <li>Peserta Didik dari keluarga miskin/rentan miskin dan/atau dengan pertimbangan khusus seperti:</li>
            <li>Peserta Didik dari keluarga peserta Program Keluarga Harapan</li>
            <li>Peserta Didik dari keluarga pemegang KartuKeluarga Sejahtera</li>
            <li>Peserta Didik yang berstatus yatimpiatu/yatim/piatu dari sekolah/panti sosial/panti asuhan</li>
            <li>Peserta Didik yang terkena dampak bencana alam</li>
            <li>Peserta Didik yang tidak bersekolah (drop out) yang diharapkan kembali bersekolah</li>
            <li>Peserta Didik yang mengalami gangguan fisik, korban misalnya di daerah konflik, keluarga terpidana, dan lembaga pemasyarakatan</li>
            <li>Peserta di lembaga kursus atau pendidikan nonformal lainnya</li>
          </ul>
        </li>
      </ul>
    </div>

    <!-- Cari Penerima PIP -->
    <div style="background:#5a5c5d; padding: 15px; border-radius: 6px; flex: 1 1 280px; min-width:280px; color: white;">
      <h3 style="margin-bottom:15px;">Cari Penerima PIP</h3>
      <form action="https://pip.kemdikbud.go.id/cari-penerima" method="get" target="_blank" style="font-size: 14px;">
        <input type="text" placeholder="Kode NISN" name="nisn" style="width: 100%; margin-bottom: 10px; padding: 8px; border-radius: 4px; border: none;" />
        <input type="text" placeholder="Kode NIK" name="nik" style="width: 100%; margin-bottom: 10px; padding: 8px; border-radius: 4px; border: none;" />
        <label for="captcha" style="display:block; margin-bottom:5px;">16 + 23 = ?</label>
        <input type="text" id="captcha" name="captcha" placeholder="Kode Hasil perhitungan di atas" style="width: 100%; margin-bottom: 10px; padding: 8px; border-radius: 4px; border: none;" />
        <button type="submit" style="width: 100%; padding: 10px; background:#007bff; border:none; color:white; font-weight:700; border-radius: 5px; cursor:pointer;">Cek Penerima PIP</button>
      </form>
      <div style="margin-top: 20px; font-size: 12px; line-height: 1.3;">
        <p>Nama ada di SK Pemberian, tapi belum pernah terima dana dan buku tunjangan? Segera tanyakan sekolah kami dan kirim menyampaikan penolakan di nomor WhatsApp Halo PIP 08124124325.</p>
        <p>
          Pertanyaan belum terjawab di Halo PIP? Ikuti akun Instagram @sobatpip, simak biasa, tonton siaran langsungnya tiap hari tentang PIP berikutnya.
        </p>
      </div>
      <div style="display:flex; gap:10px; margin-top: 10px;">
        <img src="qrwa.png" alt="QR WhatsApp" style="width:80px;"/>
        <img src="qrig.png" alt="QR Instagram" style="width:80px;"/>
      </div>
    </div>
  </div>

  <button id="close-pip" style="margin:30px auto 0 auto; display: block; background-color: #2e485f; color: white; border: none; padding: 12px 25px; cursor: pointer; border-radius: 5px; font-weight: 700; width: 200px;">Tutup</button>

</div>

<!-- Konten Situs Pusdatin (default hidden) -->
<div id="info-pusdatin" style="display:none; max-width:1140px; margin: 20px auto; padding: 20px; background: #e9f0f7; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); font-family: Arial, sans-serif;">

  <section style="max-width: 900px; margin: 0 auto; text-align: center; padding-bottom: 30px;">
    <h1 style="color:#062d70; font-weight:700; font-size:28px; margin-bottom: 12px;">
      Mari bersama membangun ekosistem pendidikan yang <br/><strong>RAMAH</strong> (Responsif, Akuntabel, Melayani, Adaptif, Harmonis)
    </h1>
    <img src="siswadanteknologi.jpg" alt="Siswa dan Teknologi" style="max-width: 100%; height: auto; border-radius: 10px; margin-bottom: 30px;">
  </section>

  <section style="max-width: 900px; margin: 0 auto; background:#d6e4f7; padding: 20px; border-radius: 8px; color:#0b3d91; font-size: 16px; line-height: 1.5; margin-bottom: 30px;">
    <p>
      Pusat Data dan Teknologi Informasi mempunyai tugas melaksanakan penyiapan perumusan kebijakan teknis dan pelaksanaan pengelolaan data dan statistik serta pengelolaan dan pendayagunaan teknologi informasi.
    </p>
    <a href="https://pusdatin.kemdikbud.go.id" target="_blank" style="color:#0b3d91; font-weight: 700; text-decoration: underline;">Lihat profil Pusdatin</a>
  </section>

  <section style="max-width: 900px; margin: 0 auto 40px;">
    <h2 style="color:#062d70; font-weight:700; margin-bottom: 20px;">Telusuri Layanan Kemendikdasmen</h2>
    <div style="display:flex; flex-wrap: wrap; gap: 15px; justify-content: center;">
      <a href="#" style="flex: 1 1 140px; background:#1f73b7; color:white; padding: 15px; border-radius: 8px; text-align: center; font-weight: 700; text-decoration: none;">Jabatan Fungsional PTP</a>
      <a href="#" style="flex: 1 1 140px; background:#888de5; color:white; padding: 15px; border-radius: 8px; text-align: center; font-weight: 700; text-decoration: none;">SPBE</a>
      <a href="#" style="flex: 1 1 140px; background:#2495e7; color:white; padding: 15px; border-radius: 8px; text-align: center; font-weight: 700; text-decoration: none;">EduCSIRT</a>
      <a href="#" style="flex: 1 1 140px; background:#4a9bd8; color:white; padding: 15px; border-radius: 8px; text-align: center; font-weight: 700; text-decoration: none;">Akun Pembelajaran</a>
      <a href="#" style="flex: 1 1 140px; background:#1861a1; color:white; padding: 15px; border-radius: 8px; text-align: center; font-weight: 700; text-decoration: none;">Dapodik</a>
      <a href="#" style="flex: 1 1 140px; background:#6a96c9; color:white; padding: 15px; border-radius: 8px; text-align: center; font-weight: 700; text-decoration: none;">SELI</a>
    </div>
  </section>

  <section style="max-width: 900px; margin: 0 auto 40px;">
    <h2 style="color:#062d70; font-weight:700; margin-bottom: 20px;">Telusuri Data Kemendikdasmen</h2>
    <div style="overflow-x:auto; scrollbar-width: thin; scrollbar-color: #aaa #eee;">
      <div style="display:flex; gap: 10px; cursor:pointer;">
        <div style="min-width: 200px; background:#62a2f2; color:white; padding: 15px; border-radius: 8px; flex-shrink: 0; font-weight:700; text-align: center;">Layanan Portal Data</div>
        <div style="min-width: 200px; background:#3f7ccb; color:white; padding: 15px; border-radius: 8px; flex-shrink: 0; font-weight:700; text-align: center;">Dasbor Pendidikan</div>
        <div style="min-width: 200px; background:#2566a5; color:white; padding: 15px; border-radius: 8px; flex-shrink: 0; font-weight:700; text-align: center;">Referensi Data Pendidikan</div>
        <div style="min-width: 200px; background:#1a4a74; color:white; padding: 15px; border-radius: 8px; flex-shrink: 0; font-weight:700; text-align: center;">Sekolah Kita</div>
      </div>
    </div>
  </section>

  <section style="max-width: 900px; margin: 0 auto 40px;">
    <h2 style="color:#062d70; font-weight:700; margin-bottom: 20px;">Berita Terbaru</h2>
    <div style="display:grid; gap: 20px; grid-template-columns: repeat(auto-fit,minmax(200px, 1fr));">
      <!-- Example berita item -->
      <article style="background:white; border-radius: 8px; padding: 15px; box-shadow: 0 0 5px rgba(0,0,0,0.1); text-align: left;">
        <h3 style="font-size: 16px; color:#03468f;">Pusdatin Kemendikdasmen Tak Henti Raih Prestasi, Kali Ini Great Top Digital</h3>
        <p style="font-size: 14px; color:#444;">10 Desember 2025</p>
      </article>
      <!-- Add more items or link to archive -->
    </div>
    <div style="text-align: center; margin-top: 12px;">
      <button style="padding: 10px 20px; background:#009688; color:white; border:none; border-radius:5px; cursor:pointer; font-weight: 700;">Selengkapnya</button>
    </div>
  </section>

  <section style="max-width: 900px; margin: 0 auto 40px; display: flex; gap: 20px; align-items: center;">
    <img src="belajarbersama.jpg" alt="Visi Pendidikan" style="width: 120px; border-radius: 8px;">
    <div>
      <h2 style="color:#004080; font-weight:700;">Mewujudkan Visi Pendidikan Indonesia</h2>
      <p style="color:#222; font-size: 16px; line-height:1.4;">
        Kami yakin bahwa melalui penguatan data dan informasi sebagai pilar dasar inovasi, pembangunan, dan pembelajaran, ekosistem pendidikan akan lebih sehat, adaptif, dan maju.
      </p>
      <a href="#" style="color:#007bff; font-weight:700; text-decoration: underline;">Baca lebih lanjut</a>
    </div>
  </section>

  <section style="max-width: 900px; margin: 0 auto; margin-bottom: 40px;">
    <h2 style="color:#062d70; font-weight:700; margin-bottom: 20px;">Media Sosial</h2>
    <div style="display:flex; gap:20px; flex-wrap: wrap; justify-content: center;">
      <iframe src="https://twitframe.com/show?url=https://twitter.com/pusdatin" style="border:none; width:320px; height:400px; border-radius: 8px;"></iframe>
      <iframe width="320" height="400" src="https://www.youtube.com/embed/videoseries?list=PLp3rIxXrA4g7gS95648mhQX2lgB8hlyAj" title="YouTube video player" frameborder="0" allowfullscreen style="border-radius: 8px;"></iframe>
    </div>
  </section>

  <button id="close-pusdatin" style="display: block; margin: 0 auto 30px auto; background-color: #007e22; color: white; border: none; padding: 12px 25px; cursor: pointer; border-radius: 5px; font-weight: 700; width: 200px;">Tutup</button>

</div>

<script>
  // Function to toggle display of main page and Manajemen Dapodik login page
  document.getElementById('btn-manajemen-dapodik').addEventListener('click', function() {
    document.getElementById('main-content-wrapper').style.display = 'none';
    document.getElementById('main-header').style.display = 'none';
    document.getElementById('main-nav').style.display = 'none';
    document.querySelector('.top-buttons').style.display = 'none';
    document.getElementById('login-manajemen-sekolah').style.display = 'none';
    document.getElementById('login-page').style.display = 'block';
  });

  // Back to main page if Manajemen Dapodik login logo clicked
  document.querySelector('#login-page .logo-login').addEventListener('click', function() {
    document.getElementById('main-content-wrapper').style.display = 'block';
    document.getElementById('main-header').style.display = 'flex';
    document.getElementById('main-nav').style.display = 'block';
    document.querySelector('.top-buttons').style.display = 'flex';
    document.getElementById('login-page').style.display = 'none';
  });

  // Function to toggle display of main page and Manajemen Sekolah login page
  document.querySelector('.manajemen-sekolah').addEventListener('click', function() {
    document.getElementById('main-content-wrapper').style.display = 'none';
    document.getElementById('main-header').style.display = 'none';
    document.getElementById('main-nav').style.display = 'none';
    document.querySelector('.top-buttons').style.display = 'none';
    document.getElementById('login-page').style.display = 'none';
    document.getElementById('login-manajemen-sekolah').style.display = 'block';
  });

  // Back to main page if Manajemen Sekolah login logo clicked
  document.querySelector('#login-manajemen-sekolah img').addEventListener('click', function() {
    document.getElementById('main-content-wrapper').style.display = 'block';
    document.getElementById('main-header').style.display = 'flex';
    document.getElementById('main-nav').style.display = 'block';
    document.querySelector('.top-buttons').style.display = 'flex';
    document.getElementById('login-manajemen-sekolah').style.display = 'none';
  });

  // Tombol Info BOSP menampilkan konten BOSP
document.querySelector('.info-bosp').addEventListener('click', function() {
  // Sembunyikan konten utama dan elemen lain
  document.getElementById('main-content-wrapper').style.display = 'none';
  document.getElementById('main-header').style.display = 'none';
  document.getElementById('main-nav').style.display = 'none';
  document.querySelector('.top-buttons').style.display = 'none';
  
  // Sembunyikan halaman login jika ada
  document.getElementById('login-page').style.display = 'none';
  document.getElementById('login-manajemen-sekolah').style.display = 'none';

  // Tampilkan konten Info BOSP
  document.getElementById('info-bosp').style.display = 'block';
});

// Tombol Tutup untuk konten Info BOSP
document.getElementById('close-bosp').addEventListener('click', function() {
  // Sembunyikan konten BOSP
  document.getElementById('info-bosp').style.display = 'none';
  
  // Tampilkan kembali halaman utama dan tombol atas
  document.getElementById('main-content-wrapper').style.display = 'block';
  document.getElementById('main-header').style.display = 'flex';
  document.getElementById('main-nav').style.display = 'block';
  document.querySelector('.top-buttons').style.display = 'flex';
});
// Tombol ARKAS Sekolah menampilkan konten ARKAS
document.querySelector('.arkas-sekolah').addEventListener('click', function() {
  // Sembunyikan halaman utama & element lain
  document.getElementById('main-content-wrapper').style.display = 'none';
  document.getElementById('main-header').style.display = 'none';
  document.getElementById('main-nav').style.display = 'none';
  document.querySelector('.top-buttons').style.display = 'none';

  // Sembunyikan halaman login dan info bosp
  document.getElementById('login-page').style.display = 'none';
  document.getElementById('login-manajemen-sekolah').style.display = 'none';
  document.getElementById('info-bosp').style.display = 'none';

  // Tampilkan konten ARKAS
  document.getElementById('info-arkas').style.display = 'block';
});

// Tombol Tutup untuk konten ARKAS
document.getElementById('close-arkas').addEventListener('click', function() {
  // Sembunyikan konten ARKAS
  document.getElementById('info-arkas').style.display = 'none';

  // Tampilkan kembali halaman utama dan tombol atas
  document.getElementById('main-content-wrapper').style.display = 'block';
  document.getElementById('main-header').style.display = 'flex';
  document.getElementById('main-nav').style.display = 'block';
  document.querySelector('.top-buttons').style.display = 'flex';
});
// Tombol PIP Dikdasmen menampilkan konten PIP
document.querySelector('.pip-dikdasmen').addEventListener('click', function() {
  // Sembunyikan tampilan utama & element lainnya
  document.getElementById('main-content-wrapper').style.display = 'none';
  document.getElementById('main-header').style.display = 'none';
  document.getElementById('main-nav').style.display = 'none';
  document.querySelector('.top-buttons').style.display = 'none';

  // Sembunyikan login dan konten lain yang mungkin aktif
  document.getElementById('login-page').style.display = 'none';
  document.getElementById('login-manajemen-sekolah').style.display = 'none';
  document.getElementById('info-bosp').style.display = 'none';
  document.getElementById('info-arkas').style.display = 'none';

  // Tampilkan konten PIP
  document.getElementById('info-pip').style.display = 'block';
});

// Tombol Tutup konten PIP
document.getElementById('close-pip').addEventListener('click', function() {
  // Sembunyikan konten pip
  document.getElementById('info-pip').style.display = 'none';

  // Tampilkan kembali halaman utama dan tombol atas
  document.getElementById('main-content-wrapper').style.display = 'block';
  document.getElementById('main-header').style.display = 'flex';
  document.getElementById('main-nav').style.display = 'block';
  document.querySelector('.top-buttons').style.display = 'flex';
});
// Tombol Situs Pusdatin menampilkan konten Pusdatin
document.querySelector('.pusdatin').addEventListener('click', function() {
  // Sembunyikan tampilan utama & elemen lain
  document.getElementById('main-content-wrapper').style.display = 'none';
  document.getElementById('main-header').style.display = 'none';
  document.getElementById('main-nav').style.display = 'none';
  document.querySelector('.top-buttons').style.display = 'none';

  // Sembunyikan login dan konten lain jika aktif
  document.getElementById('login-page').style.display = 'none';
  document.getElementById('login-manajemen-sekolah').style.display = 'none';
  document.getElementById('info-bosp').style.display = 'none';
  document.getElementById('info-arkas').style.display = 'none';
  document.getElementById('info-pip').style.display = 'none';

  // Tampilkan konten Pusdatin
  document.getElementById('info-pusdatin').style.display = 'block';
});

// Tombol Tutup konten Pusdatin
document.getElementById('close-pusdatin').addEventListener('click', function() {
  // Sembunyikan konten pusdatin
  document.getElementById('info-pusdatin').style.display = 'none';

  // Tampilkan kembali halaman utama dan tombol atas
  document.getElementById('main-content-wrapper').style.display = 'block';
  document.getElementById('main-header').style.display = 'flex';
  document.getElementById('main-nav').style.display = 'block';
  document.querySelector('.top-buttons').style.display = 'flex';
});
</script>

</body>
</html>