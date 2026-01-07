<?php
// index.php - Website Dapodik Satu File Lengkap dengan Bantuan Submenu

$page = isset($_GET['page']) ? $_GET['page'] : 'beranda';
$sub = isset($_GET['sub']) ? $_GET['sub'] : '';

function navActive($p) {
    global $page;
    return ($page == $p) ? 'class="active"' : '';
}

function navSubActive($s) {
    global $sub;
    return ($sub == $s) ? 'class="active-sub"' : '';
}

function breadcrumb() {
    global $page, $sub;
    $bc = '<nav class="breadcrumb"><a href="?page=beranda">Beranda</a>';
    if ($page != 'beranda') {
        $bc .= ' / <a href="?page=' . $page . '">' . ucwords(str_replace('_', ' ', $page)) . '</a>';
    }
    if ($page == 'bantuan' && $sub != '') {
        $bc .= ' / <span>' . ucwords($sub) . '</span>';
    }
    $bc .= '</nav>';
    return $bc;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Data Pokok Pendidikan (DAPODIK)</title>
<style>
/* ----------- Reset & base ----------- */
body, html, ul, ol, li, p, h1, h2, h3, h4, h5, h6, nav, footer, header, main {
    margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif;
}
a {
    color: #008080; text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
img {
    max-width: 100%; height: auto;
    display: block;
}
ul {
    list-style: none;
}
body {
    background: #f8f9fa;
    color: #222;
    line-height: 1.6;
}
/* ----------- Header & nav ----------- */
header {
    background: linear-gradient(90deg,#00b4b1,#00d4cc);
    color: #fff;
    padding: 10px 20px;
    display: flex; align-items: center; gap: 15px;
}
header img.logo {
    width: 70px; height: 70px;
}
header .header-text h1 {
    font-size: 24px; font-weight: bold; margin-bottom: 3px;
}
header .header-text p {
    font-size: 13px; line-height: 1.2;
}

nav.menu {
    background: #008080;
    display: flex;
    justify-content: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.15);
}
nav.menu ul {
    display: flex;
}
nav.menu ul li {
    position: relative;
}
nav.menu > ul > li > a {
    padding: 15px 20px;
    color: #fff;
    font-weight: 600;
    display: block;
}
nav.menu > ul > li > a.active,
nav.menu > ul > li:hover > a {
    background: #00b4b1;
}
nav.menu ul li ul.dropdown {
    display: none;
    position: absolute;
    background: #00b4b1;
    min-width: 180px;
    top: 100%;
    left: 0;
    border-radius: 0 0 5px 5px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    z-index: 100;
}
nav.menu ul li:hover > ul.dropdown {
    display: block;
}
nav.menu ul li ul.dropdown li a {
    padding: 10px 15px;
    font-weight: 400;
    color: #fff;
}
nav.menu ul li ul.dropdown li a:hover,
nav.menu ul li ul.dropdown li a.active-sub {
    background: #009d98;
}
nav.menu ul li:last-child {
    margin-left: auto;
}

/* ----------- Breadcrumb ---------- */
nav.breadcrumb {
    background: #e9ecef;
    padding: 10px 20px;
    font-size: 13px;
}
nav.breadcrumb a {
    color: #008080;
}
nav.breadcrumb span {
    color: #555;
}

/* ----------- Main content ----------- */
main.content {
    max-width: 960px;
    margin: 20px auto 40px;
    background: #fff;
    padding: 20px 30px;
    border-radius: 6px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
}

/* Headings */
h2 {
    border-bottom: 3px solid #00b4b1;
    padding-bottom: 8px;
    margin-bottom: 20px;
    color: #00615e;
}

/* Footer */
footer {
    background: #222;
    color: #ccc;
    padding: 30px 20px 15px;
    font-size: 14px;
}
.footer-container {
    max-width: 1100px;
    margin: auto;
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: space-between;
}
.footer-column {
    flex: 1 1 200px;
}
.footer-column h4 {
    color: #fff;
    margin-bottom: 10px;
    border-bottom: 2px solid #00b4b1;
    padding-bottom: 5px;
    font-weight: bold;
    font-size: 16px;
}
.footer-column ul {
    list-style: none;
}
.footer-column ul li {
    margin-bottom: 8px;
}
.footer-column ul li a {
    color: #bbb;
    text-decoration: none;
    transition: color 0.3s;
}
.footer-column ul li a:hover {
    color: #00b4b1;
}
.footer-bottom {
    margin-top: 15px;
    text-align: center;
    font-size: 13px;
    color: #666;
    border-top: 1px solid #444;
    padding-top: 10px;
}

/* Section content styles */
section.text-content p {
    margin-bottom: 1em;
    font-size: 14px;
}

section.text-content h3 {
    margin-top: 1.5em;
    font-weight: bold;
}

/* Troubleshoot item */
.troubleshoot-item {
    display: flex;
    gap: 20px;
    background: #f9fafb;
    border: 1px solid #d1d7dc;
    padding: 20px;
    border-radius: 6px;
    align-items: center;
}
.troubleshoot-item img {
    width: 90px;
    flex-shrink: 0;
}
.troubleshoot-item .text {
    flex-grow: 1;
}
.troubleshoot-item h3 {
    margin-top: 0; color: #007a6b;
}
.btn-readmore {
    font-weight: 600;
    color: #008080;
    text-decoration: none;
}
.btn-readmore:hover {
    text-decoration: underline;
}

/* Sambutan image */
.sambutan img {
    max-width: 220px;
    margin-bottom: 15px;
    border-radius: 6px;
    display: block;
}

/* List FAQ */
ul.faq-list {
    list-style: disc inside;
    padding-left: 0;
    font-size: 14px;
}

/* Responsive */
@media(max-width: 620px) {
    nav.menu ul {
        flex-wrap: wrap;
    }
    .troubleshoot-item {
        flex-direction: column;
        align-items: flex-start;
    }
    .troubleshoot-item img {
        width: 100%;
        max-width: 160px;
    }
}
</style>
</head>
<body>

<header>
    <img src="kemendikbud.png" alt="Logo DAPODIK" class="logo" />
    <div class="header-text">
        <h1>Data Pokok Pendidikan (DAPODIK)</h1>
        <p>Direktorat Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar dan Pendidikan Menengah</p>
        <p>Kementerian Pendidikan Dasar dan Menengah</p>
    </div>
</header>

<nav class="menu" aria-label="Primary navigation">
    <ul>
        <li><a href="?page=beranda" <?= navActive('beranda');?>>Beranda</a></li>
        <li><a href="?page=unduhan" <?= navActive('unduhan');?>>Unduhan</a></li>
        <li><a href="?page=berita" <?= navActive('berita');?>>Berita</a></li>
        <li>
            <a href="?page=data_pokok" <?= navActive('data_pokok');?>>Data Pokok ▼</a>
            <ul class="dropdown" aria-label="submenu Data Pokok">
                <li><a href="?page=data_pokok" class="active-sub">Selengkapnya</a></li>
            </ul>
        </li>
        <li>
            <a href="?page=progres_data" <?= navActive('progres_data');?>>Progres Data ▼</a>
            <ul class="dropdown" aria-label="submenu Progres Data">
                <li><a href="?page=progres_data" class="active-sub">Selengkapnya</a></li>
            </ul>
        </li>
        <li>
            <a href="?page=bantuan" <?= navActive('bantuan');?> >Bantuan ▼</a>
            <ul class="dropdown" aria-label="submenu Bantuan">
                <li><a href="?page=bantuan&sub=troubleshoot" <?= navSubActive('troubleshoot');?>>Troubleshoot</a></li>
                <li><a href="?page=bantuan&sub=faq" <?= navSubActive('faq');?>>FAQ</a></li>
                <li><a href="?page=bantuan&sub=sambutan" <?= navSubActive('sambutan');?>>Sambutan</a></li>
                <li><a href="?page=bantuan&sub=tentang" <?= navSubActive('tentang');?>>Tentang</a></li>
            </ul>
        </li>
        <li style="margin-left:auto;">
            <a href="?page=login" <?= navActive('login');?>>Login ▼</a>
            <ul class="dropdown" aria-label="submenu Login">
                <li><a href="?page=login" class="active-sub">Login</a></li>
            </ul>
        </li>
    </ul>
</nav>

<main class="content">
    <?= breadcrumb(); ?>

    <?php
    if ($page === 'beranda') {
        ?>
        <section class="text-content">
            <h2>Selamat Datang di Data Pokok Pendidikan (DAPODIK)</h2>
            <p>Website ini berisi informasi utama dan data pendidikan yang dikelola oleh Kementerian Pendidikan Dasar dan Menengah.</p>
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9f/School_building_icon.svg/512px-School_building_icon.svg.png" alt="Gambar Sekolah" style="max-width:400px; margin: 15px 0;" />
            <p>Silakan gunakan menu di atas untuk menjelajahi informasi secara lengkap.</p>
        </section>
    <?php
    }
    elseif ($page === 'unduhan'){
        ?>
        <section class="text-content">
            <h2>Unduhan</h2>
            <ul>
                <li><a href="https://dapo.kemdikbud.go.id" target="_blank" rel="noopener noreferrer">Download Installer Dapodik Terbaru</a></li>
                <li><a href="https://dapo.kemdikbud.go.id/manual/manual-pengguna-dapodik.pdf" target="_blank" rel="noopener noreferrer">Download Manual Pengguna Dapodik</a></li>
            </ul>
        </section>
        <?php
    }
    elseif ($page === 'berita'){
        ?>
        <section class="text-content">
            <h2>Berita Terbaru Dapodik</h2>
            <article>
                <h3>Update Sistem Dapodik 2025</h3>
                <p>Versi terbaru Dapodik rilis dengan perbaikan dan fitur baru untuk mendukung pelaporan data pendidikan.</p>
            </article>
            <article>
                <h3>Jadwal Pemutakhiran Data Semester 2</h3>
                <p>Pemutakhiran data wajib dilakukan mulai semester genap tahun ajaran sekarang...</p>
            </article>
        </section>
        <?php
    }
    elseif ($page === 'data_pokok'){
        ?>
        <section class="text-content">
            <h2>Data Pokok Pendidikan</h2>
            <p>Berisi informasi data pokok satuan pendidikan, peserta didik, guru, dan tenaga kependidikan.</p>
            <p>Data yang dikelola secara terpadu dan dapat diakses oleh berbagai stakeholder pendidikan.</p>
        </section>
        <?php
    }
    elseif ($page === 'progres_data'){
        ?>
        <section class="text-content">
            <h2>Progres Data Pendidikan</h2>
            <p>Laporan kemajuan pendataan pendidikan di tingkat pusat maupun daerah.</p>
            <p>Progres ini memudahkan monitoring dan evaluasi penyelenggaraan pendidikan di Indonesia.</p>
        </section>
        <?php
    }
    elseif ($page === 'bantuan'){
        if ($sub === 'troubleshoot') {
            ?>
            <section class="text-content">
                <h2>Daftar Semua Troubleshoot</h2>
                <div class="troubleshoot-item">
                    <img src="shoot.png" alt="Troubleshoot Icon" />
                    <div class="text">
                        <h3>Langkah Perbaikan Data Siswa Peserta Didik Ganda</h3>
                        <p><strong>Ketentuan perbaikan:</strong> Data siswa berganda adalah siswa yang terdaftar lebih dari 1 kali dalam 1 sekolah yang sama atau sekolah berbeda. Penyebab siswa berganda tersebut akibat dari penggunaan prefill lama yang sudah pernah dipakai.</p>
                        <a href="#" class="btn-readmore">Baca Selengkapnya</a>
                    </div>
                </div>
            </section>
            <?php
        }
        elseif ($sub === 'faq') {
            ?>
            <section class="text-content">
                <h2>FAQ - Pertanyaan yang Sering Diajukan</h2>
                <ul class="faq-list">
                    <li>Bagaimana cara registrasi akun?</li>
                    <li>Bagaimana melakukan instalasi aplikasi Dapodik?</li>
                    <li>Apa persyaratan data yang diperlukan saat entri?</li>
                    <li>Bagaimana mengatasi masalah koneksi database?</li>
                    <li>Bagaimana melakukan sinkronisasi data?</li>
                </ul>
            </section>
            <?php
        }
        elseif ($sub === 'sambutan') {
            ?>
            <section class="text-content">
                <h2>Sambutan</h2>
                <div class="sambutan">
                    <img src="foto_GogotSuharwoto.jpg" alt="Foto Sambutan Gogot Suharwoto" />
                    <p>Assalamualaikum wr wb,</p>
                    <p>
                        Peningkatan mutu pendidikan merupakan salah satu pilar pokok pembangunan pendidikan di Indonesia.
                        Pendidikan yang bermutu akan menghasilkan sumber daya manusia yang cerdas, kreatif dan kompetitif sesuai dengan visi
                        Kementerian Pendidikan Dasar dan Menengah dalam hal peningkatan tersebut tentu ditunjang dengan penyediaan data pokok Pendidikan yang telah diatur
                        Berdasarkan Permendikbud No. 31 Tahun 2022 Tentang Satu Data Pendidikan, Kebudayaan, Riset dan Teknologi serta Kemdikbudko No 303/M/2022
                        tentang Juknis Data Pendidikan pada Pendidikan Anak Usia Dini, Pendidikan Dasar, Pendidikan Menengah, serta Khusus dan Pelatihan
                        mengamanatkan bahwa Aplikasi Data Pokok Pendidikan, yang selanjutnya disingkat Aplikasi Dapodik adalah suatu aplikasi pendataan yang dikelola oleh Kementerian Pendidikan Dasar dan Menengah
                        melalui Direktorat Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar, dan Pendidikan Menengah yang berisikan entitas data satuan pendidikan,
                        peserta didik, pendidik dan tenaga kependidikan, sumber daya pendidikan, substansi pendidikan, dan capaian pendidikan yang diperbaharui secara daring setiap semester.
                    </p>
                    <p>
                        Pendataan Dapodik adalah salah satu upaya strategis dalam membangun sistem pendidikan yang berbasis data yang akurat, mutakhir, dan terpercaya. Data yang kita kumpulkan ini akan menjadi dasar
                        perencanaan, kebijakan, dan pengambilan keputusan di bidang pendidikan, baik di tingkat satuan pendidikan, daerah, maupun nasional. Dapodik merupakan sistem yang sangat vital dalam pengelolaan data pendidikan di Indonesia.
                        Dalam proses pendataan tentu diperlukan keterlibatan dan kolaborasi dari semua pihak sehingga setiap data yang kita kumpulkan akan berkontribusi pada perbaikan kualitas pendidikan di daerah kita.
                        Oleh karena itu, mari kita tingkatkan kesadaran dan komitmen kita untuk melakukan pendataan dengan sebaik-baiknya.
                    </p>
                    <p>Jakarta, Januari 2025<br>
                        Direktur Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar dan Pendidikan Menengah<br>
                        Kementerian Pendidikan Dasar dan Menengah
                    </p>
                    <p><strong>Gogot Suharwoto, S.Pd., M.Ed., Ph.D.</strong></p>
                </div>
            </section>
            <?php
        }
        elseif ($sub === 'tentang') {
            ?>
            <section class="text-content">
                <h2>Aplikasi Dapodik</h2>
                <p>
                    Aplikasi Data Pokok Pendidikan, yang selanjutnya disingkat Aplikasi Dapodik adalah suatu aplikasi
                    pendataan yang dikelola oleh Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi yang digunakan
                    untuk mengumpulkan dan memeriksa data satuan pendidikan, peserta didik, pendidik dan tenaga kependidikan,
                    sumber daya pendidikan, substansi pendidikan, dan capaian pendidikan yang diperbaharui secara daring.
                </p>
                <h3>Dapodik Distribution License</h3>
                <p><strong>LISENSI DISTRIBUSI DAPODIK</strong><br>
                    Version 1, Juli 2022.<br>
                    Hak cipta (C) 2012 Kemdikbud, RI
                </p>
                <p>
                    Semua orang diperbolehkan untuk menyalin dan mendistribusikan salinan sama persis dari dokumen lisensi ini,
                    tetapi mengubahnya tidak diperbolehkan.
                </p>
                <h4>MUKADIMAH</h4>
                <p>
                    Lisensi Distribusi Dapodik (Dapodik Distribution License) dikembangkan untuk kebutuhan di lingkungan Kemdikbud,
                    utamanya Direktorat Jenderal PAUD Dikdas Dikmen. Bertujuan untuk mengatur akses terhadap source code program,
                    distribusi dan instalasinya. Akses ke source code program diasumsikan hanya untuk kepentingan audit dan
                    pemeriksaan, tidak untuk selain itu.
                </p>
                <p>
                    Dapodik Distribution License ini dapat diberlakukan terhadap hampir semua program lain apa pun yang penciptanya mau menggunakan Lisensi ini.
                </p>
                <p>
                    Lisensi ini berlaku untuk program apa pun atau karya lain yang memuat pemberitahuan yang ditempatkan oleh pemegang hak cipta memberitahukan
                    bahwa program atau karya tersebut boleh didistribusikan di bawah persyaratan dari Dapodik Distribution License ini.
                </p>
                <h4>KETENTUAN DAN PERSYARATAN</h4>
                <ol>
                    <li>Semua aktivitas terhadap program, seperti: menyalin, mendistribusikan, memodifikasi, melakukan instalasi, menjalankan, tidak boleh dilakukan dengan pengecualian, ketentuan, dan persyaratan berikut ini.</li>
                    <li>Anda boleh menyalin program dari repositori resmi dalam media apapun dengan mendapat persetujuan dan menandatangani MOU terlebih dahulu.</li>
                    <li>Jika program sudah terinstall pada suatu komputer, anda tidak diperkenankan melakukan modifikasi, menyalin program keluar dari environment yang ada.</li>
                    <li>Anda tidak boleh memodifikasi keseluruhan atau sebagian salinan program.</li>
                    <li>Anda tidak boleh mendistribusikan keseluruhan atau sebagian salinan program.</li>
                    <li>Anda tidak boleh melakukan instalasi dan/atau menjalankan program tanpa mendapat ijin dari pemegang lisensi.</li>
                    <li>Anda tidak boleh mengubah dan mensublisensikan program dalam bentuk apapun.</li>
                </ol>
            </section>
            <?php
        }
        else {
            // Default halaman Bantuan jika sub tidak dipilih
            ?>
            <section class="text-content">
                <h2>Halaman Bantuan</h2>
                <p>Pilih topik bantuan dari menu di atas.</p>
            </section>
            <?php
        }
    }
    elseif ($page === 'login'){
        ?>
        <section class="text-content">
            <h2>Login</h2>
            <form method="post" action="#" class="login-form" style="max-width:320px;margin:auto;">
                <label for="username">Username:</label>
                <input id="username" name="username" type="text" required autofocus style="width:100%;padding:10px;margin-bottom:15px;"/>
                <label for="password">Password:</label>
                <input id="password" name="password" type="password" required style="width:100%;padding:10px;margin-bottom:20px;"/>
                <button type="submit" style="width:100%;background:#00b4b1;border:none;padding:12px;color:#fff;font-weight:700;cursor:pointer;">Login</button>
            </form>
        </section>
        <?php
    }
    else {
        ?>
        <section class="text-content">
            <h2>Halaman Tidak Ditemukan</h2>
            <p>Maaf, halaman yang Anda minta tidak tersedia.</p>
        </section>
        <?php
    }
    ?>
</main>

<footer>
    <div class="footer-container">
        <div class="footer-column">
            <h4>Layanan</h4>
            <ul>
                <li><a href="#">Data Referensi Pusdatin</a></li>
                <li><a href="#">Akreditasi Sekolah</a></li>
                <li><a href="#">Perpustakaan</a></li>
                <li><a href="#">Rumah Belajar</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h4>Unit Utama</h4>
            <ul>
                <li><a href="#">Kemdikbud</a></li>
                <li><a href="#">Sekretariat Jenderal</a></li>
                <li><a href="#">Ditjen Vokasi</a></li>
                <li><a href="#">Ditjen Kebudayaan</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h4>Direktorat</h4>
            <ul>
                <li><a href="#">Direktorat SD</a></li>
                <li><a href="#">Direktorat SMP</a></li>
                <li><a href="#">Direktorat SMA</a></li>
                <li><a href="#">Direktorat SMK</a></li>
                <li><a href="#">Direktorat PMPK</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h4>Hubungi Kami</h4>
            <p>Direktorat Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar dan Pendidikan Menengah</p>
            <strong>Kompleks Kemendikdasmen Gedung E Lantai 5</strong><br />
            Jl. Jenderal Sudirman Senayan Jakarta, 10270<br />
            No Telp: 021-5725610<br />
            Fax: 021-5725610<br />
            Email: <a href="mailto:dapo@kemdikbud.go.id" style="color:#bbb;">dapo@kemdikbud.go.id</a><br />
            Instagram: dapodik_official
        </div>
    </div>
    <div class="footer-bottom" style="text-align:center; margin-top:15px; padding-top:10px; border-top:1px solid #444; color:#666; font-size:12px;">
        Hak Cipta &copy; Kementerian Pendidikan Dasar dan Menengah 2025
    </div>
</footer>
</body>
</html>
