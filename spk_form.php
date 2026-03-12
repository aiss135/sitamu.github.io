<?php
include "koneksi/koneksi.php";
date_default_timezone_set('Asia/Makassar');

$tgl = date('Y-m-d');
?>

<div class="kepuasan-judul flexcenter">
<h1 style="text-align:center;" class="box-title">Pilih Nama Anda</h1>
</div>

<div class="kepuasan">
<div class="withscroll">
<div class="kepuasan-inner">

<?php

$query = $koneksi->query("SELECT * FROM tb_tamu 
                          WHERE tanggal='$tgl' 
                          AND status!='sudah'
                          ORDER BY jam DESC");

if(!$query){
    die("Query error: ".$koneksi->error);
}

while ($data = $query->fetch_assoc()) {

$foto = $data['foto'];
$nama = $data['nama'];

?>

<div class="box-kepuasan">

<a href="?page=spk&aksi=spk_aksi&nama=<?php echo urlencode($nama); ?>">

<div class="box-kepuasan-image">

<?php if($foto!=""){ ?>

<img src="upload/<?php echo $foto; ?>" class="foto-tamu">

<?php } else { ?>

<img src="assets/no-image.png" class="foto-tamu">

<?php } ?>

</div>

<div class="box-kepuasan-title">
<div class="box-kepuasan-nama flexcenter nama-tamu">

<?php echo htmlspecialchars($nama); ?>

</div>
</div>

</a>

</div>

<?php } ?>

</div>
</div>
</div>