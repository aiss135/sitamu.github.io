<?php

include "koneksi/koneksi.php";

$nama = $_GET['nama'] ?? '';

if($nama==''){
die("Nama tamu tidak ditemukan");
}

/* ambil data tamu */

$sql_tamu = $koneksi->query("SELECT * FROM tb_tamu WHERE nama='$nama'");
$data_tamu = $sql_tamu->fetch_assoc();

$unit_kerja = $data_tamu['id_unit_kerja'];

/* ambil pertanyaan */

$sql = $koneksi->query("SELECT * FROM pertanyaan WHERE id=2");
$data = $sql->fetch_assoc();
$pertanyaan = $data['pertanyaan'];

?>

<div class="pertanyaan">
<h1 style="text-align:center;">
1. <?php echo $pertanyaan; ?>
</h1>
</div>

<div class="margin-min5">

<div class="column-4">
<div class="pd-lr-5">
<a href="?page=sangat_puas&nama=<?php echo urlencode($nama); ?>&pertanyaan=<?php echo urlencode($pertanyaan); ?>&unit_kerja=<?php echo $unit_kerja; ?>">
<div class="box-jawaban flexleft">
<div class="jawaban-icon">
<img src="img/sangat_puas.png">
</div>
<p>SANGAT PUAS</p>
</div>
</a>
</div>
</div>


<div class="column-4">
<div class="pd-lr-5">
<a href="?page=puas&nama=<?php echo urlencode($nama); ?>&pertanyaan=<?php echo urlencode($pertanyaan); ?>&unit_kerja=<?php echo $unit_kerja; ?>">
<div class="box-jawaban flexleft">
<div class="jawaban-icon">
<img src="img/puas.png">
</div>
<p>PUAS</p>
</div>
</a>
</div>
</div>


<div class="column-4">
<div class="pd-lr-5">
<a href="?page=cukup_puas&nama=<?php echo urlencode($nama); ?>&pertanyaan=<?php echo urlencode($pertanyaan); ?>&unit_kerja=<?php echo $unit_kerja; ?>">
<div class="box-jawaban flexleft">
<div class="jawaban-icon">
<img src="img/cukup.png">
</div>
<p>CUKUP PUAS</p>
</div>
</a>
</div>
</div>


<div class="column-4">
<div class="pd-lr-5">
<a href="?page=tidak_puas&nama=<?php echo urlencode($nama); ?>&pertanyaan=<?php echo urlencode($pertanyaan); ?>&unit_kerja=<?php echo $unit_kerja; ?>">
<div class="box-jawaban flexleft">
<div class="jawaban-icon">
<img src="img/tidak_puas.png">
</div>
<p>TIDAK PUAS</p>
</div>
</a>
</div>
</div>

</div>