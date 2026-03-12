<?php 

date_default_timezone_set('Asia/Makassar');
$tgl = date('Y-m-d');
$jam = date("H:i:s");

?>

<div class="box-tamu">
<div class="row">

<form method="POST" enctype="multipart/form-data" action="upload.php">

<!-- FOTO BASE64 -->
<input type="hidden" name="image" class="image-tag">

<div class="column-isian">   
<div class="column-isian-margin">  
<div class="margin-min5">

<div class="column-2">
<div class="pd-lr-5">
<div class="form-group">
<input type="text" name="nama" class="form-control" placeholder="Nama" required>
</div>
</div>
</div>

<div class="column-2">
<div class="pd-lr-5">
<div class="form-group">
<input type="text" name="telp" class="form-control" placeholder="No Telpon" required>
</div>
</div>
</div>

<div class="column-2">
<div class="pd-lr-5">
<div class="form-group">
<input type="text" name="instansi" class="form-control" placeholder="Asal Instansi" required>
</div>
</div>
</div>

<div class="column-2">
<div class="pd-lr-5">
<div class="form-group">
<select class="form-control" name="jk" required>
<option value="">--Pilih Jenis Kelamin--</option>
<option value="L">Laki-laki</option>
<option value="P">Perempuan</option>
</select>
</div>
</div>
</div>

<div class="column-100">
<div class="pd-lr-5">
<div class="form-group">
<input type="text" name="alamat" class="form-control" placeholder="Alamat" required>
</div>
</div>
</div>

<div class="column-100">
<div class="pd-lr-5">
<div class="form-group">

<div class="isian-left">
<label>Bertemu</label>
</div>

<div class="isian-right">
<select class="form-control select2" name="pegawai" required>

<option value="">Pilih Bertemu</option>

<?php
$query = $koneksi->query("SELECT * FROM tb_pegawai2 ORDER BY nip");

while ($row = $query->fetch_assoc()) {
?>

<option value="<?php echo $row['nip']; ?>">
<?php echo $row['nama_peg']; ?>
</option>

<?php } ?>

</select>        
</div>

</div>
</div>
</div>

<div class="column-100">
<div class="pd-lr-5">

<div class="form-group">

<div class="isian-left">
<label>Keperluan</label>
</div>

<div class="isian-right">

<select class="form-control select2" name="perlu" required>

<option value="">Pilih Keperluan</option>

<?php

$query = $koneksi->query("SELECT * FROM tb_perlu ORDER BY id");

while ($row = $query->fetch_assoc()) {

?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['judul']; ?>
</option>

<?php } ?>

</select>

</div>
</div>

</div>
</div>

</div>
</div>
</div>

<!-- KAMERA -->

<div class="box-camera">

<div class="ambil-biru" style="text-align:center;">
<p class="flexcenter">Ambil Foto</p>
</div>

<div id="camera"></div>

<div class="tombol flexright">

<div id="webcam" style="margin-top:5px;">
<input type="button" value="Ambil Foto" class="btn ambilfoto" onclick="preview()">
</div>

<div id="simpan" style="display:none;margin-top:5px;">

<input type="button" value="Batal" class="btn batal" onclick="batal()">

<input type="submit" value="Register" class="btn btn-primary" onclick="simpan()">

</div>

</div>
</div>

</form>

</div>
</div>

<script src="webcam/webcam.min.js"></script>

<script>

Webcam.set({
width: 280,
height: 210,
image_format: 'png',
png_quality: 90
});

Webcam.attach('#camera');

function preview(){

Webcam.freeze();

document.getElementById('webcam').style.display='none';
document.getElementById('simpan').style.display='block';

}

function batal(){

Webcam.unfreeze();

document.getElementById('webcam').style.display='block';
document.getElementById('simpan').style.display='none';

}

function simpan(){

Webcam.snap(function(data_uri){

document.querySelector(".image-tag").value = data_uri;

});

}

</script>