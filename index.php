<?php 
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
include "koneksi/koneksi.php";

/* ===== SET WAKTU WITA ===== */
date_default_timezone_set("Asia/Makassar");

$sql  = $koneksi->query("select * from tb_profile ");
$data = $sql->fetch_assoc();

$satu_hari = mktime(0,0,0,date("n"),date("j"),date("Y"));

function tglIndonesia($str){
    $tr = trim($str);
    $str = str_replace(
        array(
            'Sun','Mon','Tue','Wed','Thu','Fri','Sat',
            'January','February','March','April','May','June',
            'July','August','September','October','November','December'
        ),
        array(
            'Minggu','Senin','Selasa','Rabu','Kamis','Jum\'at','Sabtu',
            'Januari','Februari','Maret','April','Mei','Juni',
            'Juli','Agustus','September','Oktober','November','Desember'
        ),
        $tr
    );
    return $str;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>SITAMU</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="assets/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/custom.css">

<style>

/* ================= BACKGROUND ================= */
.latar-bottom{
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: url('assets/background-baru.jpg') no-repeat center center fixed;
    background-size:cover;
    z-index:-1;
}

/* ================= HEADER ================= */
.header-home{
    width:100%;
    background:#0d47a1 !important;
    padding:12px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#ffffff !important;
}

.header-home-title h1{
    margin:0;
    font-size:22px;
    font-weight:bold;
    color:#ffffff !important;
}

/* Jam & tanggal */
.header-home .tanggal p,
#clock{
    color:#ffffff !important;
    margin:0;
    font-weight:bold;
}

/* ================= WARNA BIRU UTAMA ================= */

/* Buku Tamu Digital */
.judul h1{
    color:#0d47a1 !important;
    font-weight:bold;
}

/* Register Tamu */
.heading-register{
    background:#0d47a1 !important;
    color:#ffffff !important;
}

/* Tombol Ambil Foto */
.btn-foto,
button[name="ambil_foto"],
button.ambil-foto{
    background:#1565c0 !important;
    color:#ffffff !important;
    border:none !important;
    font-weight:bold;
}

.btn-foto:hover,
button[name="ambil_foto"]:hover,
button.ambil-foto:hover{
    background:#0d47a1 !important;
}

/* Hapus warna hijau */
.hijau1,
.reg,
.color-body{
    background:#ffffff !important;
}

/* Tombol IKM */
.link-top{
    background:#1565c0 !important;
    color:#ffffff !important;
    padding:6px 15px;
    border-radius:6px;
    font-weight:bold;
}

.form-register{
    background:#ffffff !important;
    border-radius:10px;
}

body{
    color:#000 !important;
}

/* ================= FORCE WARNA BIRU ================= */

.heading-register,
.heading-register h2{
    background:#0d47a1 !important;
    color:#ffffff !important;
    text-align: center !important;
}

/* Tombol Ambil Foto */
button,
.btn,
.btn-success,
.hijau1,
.reg,
.ambil-foto,
.btn-foto{
    background:#1565c0 !important;
    color:#ffffff !important;
    border:none !important;
}

/* Hover */
button:hover,
.btn:hover,
.btn-success:hover,
.hijau1:hover,
.reg:hover,
.ambil-foto:hover,
.btn-foto:hover{
    background:#0d47a1 !important;
}
/* ================= BIRU FIX TOTAL ================= */

.ambil-biru{
    background:#1565c0;
    color:#ffffff;
    font-weight:bold;
    padding:8px;
}

.ambil-biru p{
    color:#ffffff;
    margin:0;
}

/* Hover */
.ambil-biru:hover{
    background:#0d47a1;
}

/* Foto tamu */
.foto-tamu{
width:130px;
height:130px;
object-fit:cover;
border-radius:10px;
border:3px solid #0d47a1;
}

/* Nama tamu */
.nama-tamu{
color:#0d47a1 !important;
font-weight:bold;
font-size:18px;
text-align:center;
}

/* Box tamu */
.box-kepuasan{
text-align:center;
margin:10px;
}

</style>
</head>

<body class="color-body">

<div class="latar-bottom"></div>

<!-- ================= HEADER ================= -->
<div class="header-home">
    <div class="header-home-left">
        <a href="index.php" style="text-decoration:none;">
            <div class="flexleft">
                <div class="header-home-logo">
                    <img src="admin/images/<?php echo $data['foto']; ?>">
                </div>
                <div class="header-home-title">
                    <h1><?php echo $data['nama_perusahaan']; ?></h1>
                </div>
            </div>
        </a>
    </div>

    <div class="header-home-right">
        <div class="tanggal">
            <p>
                <b><?php echo tglIndonesia(date('D, d F Y', $satu_hari)); ?></b>
            </p>
            <p id="clock"></p>
        </div>

        <div class="flexright">
            <?php 
            $page = isset($_GET['page']) ? $_GET['page'] : "";
            if ($page=="") { ?>
                <a href="?page=spk">
                    <div class="link-top">IKM</div>
                </a>
            <?php } else { ?>
                <a href="index.php">
                    <div class="link-top">Register Tamu</div>
                </a>
            <?php } ?>
        </div>
    </div>
</div>

<!-- ================= CONTENT ================= -->
<div class="container-custom">
    <div class="row">

        <div class="left-register">
            <div class="left-register-margin">
                <div class="left-register-inner">
                    <div class="judul">
                        <h2>Selamat Datang</h2>
                        <h1>Buku Tamu Digital</h1>
                        <h3>
                            <b><?php echo $data['nama_perusahaan']; ?></b>
                            <br/><br/>
                        </h3>
                    </div>
                    <div class="left-register-image">
                        <img src="admin/images/<?php echo $data['foto2']; ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="right-register">
            <div class="tab-content">
                <form method="POST" enctype="multipart/form-data" action="upload.php">
                    <div class="form-register">

                        <?php if ($page=="") { ?>
                            <div class="heading-register">
                                <h2>Register Tamu</h2>
                            </div>
                        <?php } else { ?>
                            <div class="heading-register">
                                <h2>Indeks Kepuasan</h2>
                            </div>
                        <?php } ?>

                        <div class="form-register-inner">
                            <?php include "isi.php"; ?>
                        </div>

                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
function clock(){
    var now = new Date();

    var hour   = now.getHours();
    var minute = now.getMinutes();
    var second = now.getSeconds();

    hour   = hour < 10 ? "0"+hour : hour;
    minute = minute < 10 ? "0"+minute : minute;
    second = second < 10 ? "0"+second : second;

    document.getElementById("clock").innerHTML =
        hour+":"+minute+":"+second+" WITA";
}
setInterval(clock,1000);
clock();
</script>

</body>
</html>