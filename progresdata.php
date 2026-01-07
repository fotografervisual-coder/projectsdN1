<?php
// Kode PHP dan HTML lengkap dalam satu file (index.php)

// Data progres sinkronisasi SD
$progresData = [
    ['no'=>1, 'nama_sekolah'=>'SD N 17 TANAH ABANG', 'npsn'=>'10645388', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'09 Dec 2025 09:23:35', 'pd'=>123, 'rombel'=>6, 'guru'=>10, 'tendik'=>2, 'r_kelas'=>7, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>2, 'nama_sekolah'=>'SD Negeri 14 Tanah Abang', 'npsn'=>'10645403', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'28 Nov 2025 10:22:59', 'pd'=>191, 'rombel'=>12, 'guru'=>20, 'tendik'=>3, 'r_kelas'=>15, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>3, 'nama_sekolah'=>'SDN 1 TANAH ABANG', 'npsn'=>'10645384', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'08 Dec 2025 08:19:23', 'pd'=>306, 'rombel'=>13, 'guru'=>22, 'tendik'=>5, 'r_kelas'=>12, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>4, 'nama_sekolah'=>'SDN 10 TANAH ABANG', 'npsn'=>'10645395', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'14 Nov 2025 09:42:42', 'pd'=>143, 'rombel'=>7, 'guru'=>11, 'tendik'=>6, 'r_kelas'=>7, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>5, 'nama_sekolah'=>'SDN 11 TANAH ABANG', 'npsn'=>'10645404', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'05 Dec 2025 11:37:33', 'pd'=>90, 'rombel'=>6, 'guru'=>8, 'tendik'=>4, 'r_kelas'=>7, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>6, 'nama_sekolah'=>'SDN 12 TANAH ABANG', 'npsn'=>'10645391', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'11 Nov 2025 15:03:23', 'pd'=>115, 'rombel'=>6, 'guru'=>11, 'tendik'=>3, 'r_kelas'=>8, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>7, 'nama_sekolah'=>'SDN 13 TANAH ABANG', 'npsn'=>'10645405', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'18 Oct 2025 10:50:13', 'pd'=>127, 'rombel'=>6, 'guru'=>10, 'tendik'=>4, 'r_kelas'=>6, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>8, 'nama_sekolah'=>'SDN 15 TANAH ABANG', 'npsn'=>'10645401', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'30 Nov 2025 23:28:26', 'pd'=>255, 'rombel'=>11, 'guru'=>16, 'tendik'=>5, 'r_kelas'=>6, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>9, 'nama_sekolah'=>'SDN 16 TANAH ABANG', 'npsn'=>'10646101', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'08 Dec 2025 10:51:47', 'pd'=>128, 'rombel'=>6, 'guru'=>11, 'tendik'=>5, 'r_kelas'=>6, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>10,'nama_sekolah'=>'SDN 18 TANAH ABANG', 'npsn'=>'10645402', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'13 Nov 2025 19:54:58', 'pd'=>91, 'rombel'=>6, 'guru'=>11, 'tendik'=>1, 'r_kelas'=>6, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>11,'nama_sekolah'=>'SDN 19 TANAH ABANG', 'npsn'=>'69964341', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'28 Nov 2025 08:49:58', 'pd'=>144, 'rombel'=>7, 'guru'=>14, 'tendik'=>3, 'r_kelas'=>7, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>12,'nama_sekolah'=>'SDN 2 TANAH ABANG', 'npsn'=>'10646231', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'10 Dec 2025 08:38:23', 'pd'=>340, 'rombel'=>13, 'guru'=>19, 'tendik'=>6, 'r_kelas'=>8, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>13,'nama_sekolah'=>'SDN 22 TANAH ABANG','npsn'=>'69965006', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'03 Dec 2025 09:29:00', 'pd'=>61, 'rombel'=>6, 'guru'=>9, 'tendik'=>4, 'r_kelas'=>3, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>14,'nama_sekolah'=>'SDN 3 TANAH ABANG', 'npsn'=>'10645385', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'02 Dec 2025 10:17:25', 'pd'=>275, 'rombel'=>12, 'guru'=>17, 'tendik'=>6, 'r_kelas'=>12,'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>15,'nama_sekolah'=>'SDN 4 TANAH ABANG', 'npsn'=>'10645386', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'18 Oct 2025 08:59:54', 'pd'=>257, 'rombel'=>13, 'guru'=>20, 'tendik'=>4, 'r_kelas'=>9, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>16,'nama_sekolah'=>'SDN 5 TANAH ABANG', 'npsn'=>'10645392', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'04 Nov 2025 15:27:18', 'pd'=>204, 'rombel'=>12, 'guru'=>18, 'tendik'=>6, 'r_kelas'=>12,'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>17,'nama_sekolah'=>'SDN 6 TANAH ABANG', 'npsn'=>'10645393', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'04 Dec 2025 21:00:32', 'pd'=>207, 'rombel'=>12, 'guru'=>18, 'tendik'=>8, 'r_kelas'=>12,'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>18,'nama_sekolah'=>'SDN 7 TANAH ABANG', 'npsn'=>'10645387', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'06 Dec 2025 09:39:42', 'pd'=>219, 'rombel'=>10, 'guru'=>14, 'tendik'=>9, 'r_kelas'=>9, 'r_lab'=>0, 'perpustakaan'=>1],
    ['no'=>19,'nama_sekolah'=>'SDN 8 TANAH ABANG', 'npsn'=>'10645396', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'06 Dec 2025 17:23:08', 'pd'=>194, 'rombel'=>11, 'guru'=>17, 'tendik'=>5, 'r_kelas'=>6, 'r_lab'=>0, 'perpustakaan'=>0],
    ['no'=>20,'nama_sekolah'=>'SDN 9 TANAH ABANG', 'npsn'=>'10645394', 'bp'=>'SD', 'status'=>'Negeri', 'last_sync'=>'09 Dec 2025 08:40:54', 'pd'=>176, 'rombel'=>10, 'guru'=>15, 'tendik'=>3, 'r_kelas'=>7, 'r_lab'=>0, 'perpustakaan'=>1],
    ['no'=>21,'nama_sekolah'=>'SD IT AL-FURQON', 'npsn'=>'69991476', 'bp'=>'SD', 'status'=>'Swasta', 'last_sync'=>'29 Oct 2025 12:37:20', 'pd'=>150, 'rombel'=>7, 'guru'=>18, 'tendik'=>4, 'r_kelas'=>7, 'r_lab'=>0, 'perpustakaan'=>0],
];

// Fungsi format angka dengan titik ribuan
function formatNumber($num){
    return number_format($num,0,',','.');
}

// Hitung total nilai numerik
$total = ['pd'=>0,'rombel'=>0,'guru'=>0,'tendik'=>0,'r_kelas'=>0,'r_lab'=>0,'perpustakaan'=>0];
foreach($progresData as $row){
    $total['pd'] += $row['pd'];
    $total['rombel'] += $row['rombel'];
    $total['guru'] += $row['guru'];
    $total['tendik'] += $row['tendik'];
    $total['r_kelas'] += $row['r_kelas'];
    $total['r_lab'] += $row['r_lab'];
    $total['perpustakaan'] += $row['perpustakaan'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Data Pokok Pendidikan (DAPODIK)</title>
    <style>
    /* CSS langsung di sini agar satu file */
    *{margin:0;padding:0;box-sizing:border-box;}
    body{font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f5f9fa; color:#333; line-height:1.6;}
    a {text-decoration:none; color:#00a99d;}
    a:hover {text-decoration:underline;}
    header{background:#00a99d; padding:15px 30px; display:flex; align-items:center; color:#fff;}
    header img.logo {width:80px;margin-right:15px;}
    header .header-text h1{font-size:1.5rem; font-weight:700; margin-bottom:5px;}
    header .header-text .subtitle{font-size:0.9rem; font-weight:600; line-height:1.2;}
    nav{background:#008c7b; box-shadow:0 2px 5px rgb(0 0 0 / 0.1);}
    nav ul{list-style:none; display:flex; padding:0 30px;}
    nav ul li {position:relative;}
    nav ul li a{display:block; padding:14px 20px; color:#fff; font-weight:600;}
    nav ul li a:hover, nav ul li:hover > a {background:#006754;}
    nav ul li ul.dropdown {display:none; position:absolute; background:#008c7b; top:100%; left:0; min-width:180px; box-shadow:0 2px 6px rgba(0,0,0,0.2); z-index:100; border-radius:0 0 4px 4px;}
    nav ul li:hover > ul.dropdown{display:block;}
    nav ul li ul.dropdown li a{padding:10px 15px; font-weight:normal;}
    nav ul li ul.dropdown li a:hover{background:#006754;}
    .breadcrumb{
        max-width:1200px; margin:15px auto; padding:8px 30px; background:#e9f3f1; font-size:0.9rem; border-radius:4px; color:#333; user-select:none;
    }
    .breadcrumb a{color:#00a99d;}
    .breadcrumb span.separator{margin:0 8px; color:#444;}
    .container {
        max-width:1200px; margin:20px auto 50px; background:#fff; padding:30px; border-radius:5px; box-shadow:0 0 15px rgb(0 0 0 / 0.07);
        overflow-x:auto;
    }
    h2 {margin-bottom:20px; color:#008066;}
    .search-box {
        margin-bottom:15px;
        float:left;
    }
    .search-box label {
        font-weight:600; margin-right:5px;
    }
    .search-box input[type=search] {
        width:250px; padding:7px 12px; font-size:1rem; border:1px solid #ccc; border-radius:4px;
        transition: border-color 0.3s;
    }
    .search-box input[type=search]:focus {
        outline:none; border-color:#00a99d;
    }
    .action-buttons {
        float:right; margin-bottom:15px;
    }
    .action-buttons button {
        background:#00a99d; border:none; color:#fff; padding:7px 12px; margin-left:6px; border-radius:4px; cursor:pointer; font-weight:600; font-size:0.9rem;
        transition: background-color 0.3s;
    }
    .action-buttons button:hover {
        background:#00785b;
    }
    table {
        border-collapse: collapse; width:100%; font-size:0.9rem; min-width:1100px; 
    }
    thead {
        background:#e6f7f4; color:#00785b; font-weight:700; border-bottom:2px solid #00a99d;
    }
    thead th, tbody td {
        padding:8px 10px; border:1px solid #d4d4d4; text-align:center; white-space:nowrap;
    }
    tbody tr:nth-child(even){background:#fdfdfd;}
    tbody tr:hover {background:#c1edec;}
    tbody a {color:#008069; font-weight:600;}
    .status-label {
        display:inline-block; background:#4caf50; color:#fff; padding:3px 8px; border-radius:3px; font-size:0.85rem; white-space:nowrap;
    }
    tfoot tr {font-weight:700;}
    tfoot td {text-align:right; border-top:2px solid #00a99d;}
    tfoot td:first-child {
        text-align:center; border-top:2px solid #00a99d; font-weight:700; padding:8px 10px;
    }
    /* Footer */
    footer {
        background:#222; color:#ccc; padding:40px 20px; font-size:0.9rem; user-select:none;
    }
    footer .footer-container {
        max-width:1200px; margin:0 auto; display:flex; justify-content:space-between; flex-wrap:wrap;
    }
    footer .footer-column {
        min-width:160px; margin:10px 15px;
    }
    footer .footer-column h3 {
        color:#fff; margin-bottom:14px; font-weight:700; border-bottom:2px solid #00a99d; padding-bottom:5px;
    }
    footer .footer-column ul {
        list-style:none;
    }
    footer .footer-column ul li {
        margin-bottom:7px;
    }
    footer .footer-column ul li a {
        color:#ccc; text-decoration:none;
    }
    footer .footer-column ul li a:hover {
        text-decoration:underline;
    }
    footer .footer-column p {
        margin-top:10px; line-height:1.4;
        color:#ccc;
    }
    footer .footer-column b {color:#fff;}
    footer .copyright {
        text-align:center; margin-top:25px; color:#888; font-size:0.8rem;
    }
    /* Clear floats */
    .clearfix::after {
        content:""; clear:both; display:table;
    }
    @media (max-width:768px) {
        nav ul {flex-wrap:wrap;}
        header, nav, .breadcrumb, .container {padding-left:15px; padding-right:15px;}
        header .header-text h1 {font-size:1.3rem;}
        .search-box {float:none; margin-bottom:10px;}
        .action-buttons {float:none; text-align:right;}
        table {min-width:unset; font-size:0.85rem;}
    }
    </style>
</head>
<body>

<header>
    <img src="kemendikbud.png" alt="Logo Dapodik" class="logo" />
    <div class="header-text">
        <h1>Data Pokok Pendidikan (DAPODIK)</h1>
        <div class="subtitle">
            Direktoral Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar dan Pendidikan Menengah<br />
            Kementerian Pendidikan Dasar dan Menengah
        </div>
    </div>
</header>

<nav>
    <ul>
        <li><a href="#">Beranda</a></li>
        <li><a href="#">Unduhan</a></li>
        <li><a href="#">Berita</a></li>
        <li>
            <a href="#">Data Pokok &#x25BC;</a>
            <ul class="dropdown">
                <li><a href="#">Data Pokok</a></li>
                <li><a href="#">Data Pokok Lain</a></li>
            </ul>
        </li>
        <li><a href="#" style="background:#00785b;">Progres Data &#x25BC;</a></li>
        <li>
            <a href="#">Bantuan &#x25BC;</a>
            <ul class="dropdown">
                <li><a href="#">Bantuan</a></li>
                <li><a href="#">Kontak</a></li>
            </ul>
        </li>
        <li>
            <a href="#">Login &#x25BC;</a>
            <ul class="dropdown">
                <li><a href="#">Login</a></li>
                <li><a href="#">Register</a></li>
            </ul>
        </li>
    </ul>
</nav>

<div class="breadcrumb" aria-label="Breadcrumb">
    <a href="#"><span style="margin-right:6px;">&#8962;</span>Beranda</a> <span class="separator">/</span>
    <a href="#">Progres Pengiriman SD</a> <span class="separator">/</span>
    <a href="#">Prov. Sumatera Selatan</a> <span class="separator">/</span>
    <a href="#">Kab. Penukal Abab Lematang Ilir</a> <span class="separator">/</span>
    KEC. TANAH ABANG
</div>

<div class="container clearfix" role="main" aria-label="Progres Sinkronisasi SD">
    <h2>Progres Sinkronisasi SD</h2>

    <div>
        <form onsubmit="return false;" style="margin-bottom: 10px; float:left;">
            <label for="search">Pencarian :</label>
            <input type="search" id="search" placeholder="Masukan kata kunci..." onkeyup="filterTable()" aria-label="Pencarian data sekolah" />
        </form>
        <div class="action-buttons" style="float:right;">
            <button title="Export Excel" onclick="alert('Fitur export Excel belum tersedia')">&#x1F4C3;</button>
            <button title="Export CSV" onclick="alert('Fitur export CSV belum tersedia')">&#x1F4C5;</button>
            <button title="Print" onclick="window.print()" aria-label="Print halaman">&#128438;</button>
        </div>
    </div>

    <table id="progresTable" cellpadding="6" cellspacing="0" role="table" aria-describedby="table-desc" style="margin-top:50px;">
        <caption id="table-desc" style="text-align:left; padding-bottom:10px; font-weight:600;">Tabel progres sinkronisasi data sekolah dasar</caption>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Sekolah</th>
                <th>NPSN</th>
                <th>BP</th>
                <th>Status</th>
                <th>Last Sync</th>
                <th>PD</th>
                <th>Rombel</th>
                <th>Guru</th>
                <th>Tendik</th>
                <th>R. Kelas</th>
                <th>R. Lab</th>
                <th>Perpustakaan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($progresData as $row): ?>
            <tr>
                <td><?php echo $row['no']; ?></td>
                <td><a href="#" tabindex="0"><?php echo htmlspecialchars($row['nama_sekolah']); ?></a></td>
                <td><?php echo $row['npsn']; ?></td>
                <td><?php echo $row['bp']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><span class="status-label"><?php echo $row['last_sync']; ?></span></td>
                <td style="text-align:right;"><?php echo formatNumber($row['pd']); ?></td>
                <td style="text-align:right;"><?php echo formatNumber($row['rombel']); ?></td>
                <td style="text-align:right;"><?php echo formatNumber($row['guru']); ?></td>
                <td style="text-align:right;"><?php echo formatNumber($row['tendik']); ?></td>
                <td style="text-align:right;"><?php echo formatNumber($row['r_kelas']); ?></td>
                <td style="text-align:right;"><?php echo formatNumber($row['r_lab']); ?></td>
                <td style="text-align:right;"><?php echo formatNumber($row['perpustakaan']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" style="text-align:center;">Total</td>
                <td style="text-align:right;"><?php echo formatNumber($total['pd']); ?></td>
                <td style="text-align:right;"><?php echo formatNumber($total['rombel']); ?></td>
                <td style="text-align:right;"><?php echo formatNumber($total['guru']); ?></td>
                <td style="text-align:right;"><?php echo formatNumber($total['tendik']); ?></td>
                <td style="text-align:right;"><?php echo formatNumber($total['r_kelas']); ?></td>
                <td style="text-align:right;"><?php echo formatNumber($total['r_lab']); ?></td>
                <td style="text-align:right;"><?php echo formatNumber($total['perpustakaan']); ?></td>
            </tr>
        </tfoot>
    </table>
</div>

<footer role="contentinfo" aria-label="Footer website">
    <div class="footer-container">
        <div class="footer-column" aria-labelledby="layanan-title">
            <h3 id="layanan-title">LAYANAN</h3>
            <ul>
                <li><a href="#">Data Referensi Pusdatin</a></li>
                <li><a href="#">Akreditasi Sekolah</a></li>
                <li><a href="#">Perpustakaan</a></li>
                <li><a href="#">Rumah Belajar</a></li>
            </ul>
        </div>
        <div class="footer-column" aria-labelledby="unit-title">
            <h3 id="unit-title">UNIT UTAMA</h3>
            <ul>
                <li><a href="#">Kemdikbud</a></li>
                <li><a href="#">Sekretariat Jenderal</a></li>
                <li><a href="#">Ditjen Vokasi</a></li>
                <li><a href="#">Ditjen Kebudayaan</a></li>
            </ul>
        </div>
        <div class="footer-column" aria-labelledby="direktorat-title">
            <h3 id="direktorat-title">DIREKTORAT</h3>
            <ul>
                <li><a href="#">Direktorat SD</a></li>
                <li><a href="#">Direktorat SMP</a></li>
                <li><a href="#">Direktorat SMA</a></li>
                <li><a href="#">Direktorat SMK</a></li>
                <li><a href="#">Direktorat PMPK</a></li>
            </ul>
        </div>
        <div class="footer-column" aria-labelledby="contact-title">
            <h3 id="contact-title">HUBUNGI KAMI</h3>
            <p><strong>Direktorat Jenderal Pendidikan Anak Usia Dini, Pendidikan Dasar dan Pendidikan Menengah</strong></p>
            <p>Kompleks Kemendikdasmen Gedung E Lantai 5<br />
            Jl. Jenderal Sudirman Senayan Jakarta, 10270</p>
            <p>No Telp: 021-5725610<br />
            Fax: 021-5725610<br/>
            Email: dapo@kemdikbud.go.id<br />
            Instagram: dapodik_official</p>
        </div>
    </div>
    <p class="copyright">Hak Cipta &copy; Kementerian Pendidikan Dasar dan Menengah 2025</p>
</footer>

<script>
function filterTable() {
    let input = document.getElementById('search');
    let filter = input.value.toLowerCase();
    let table = document.getElementById('progresTable');
    let trs = table.tBodies[0].getElementsByTagName('tr');

    for (let i = 0; i < trs.length; i++) {
        let tds = trs[i].getElementsByTagName('td');
        let show = false;
        for (let j = 0; j < tds.length; j++) {
            if (tds[j].textContent.toLowerCase().indexOf(filter) > -1) {
                show = true;
                break;
            }
        }
        trs[i].style.display = show ? '' : 'none';
    }
}
</script>

</body>
</html>
