<!-- Content Wrapper. Contains page content -->
<marquee>Selamat Datang di SITAMU </marquee>			

<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
    Dashboard
    <small>Control panel</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Dashboard</li>
  </ol>
</section>

<?php 

if(@$_SESSION['admin']){
  $sql_t = $koneksi->query("select * from tb_tamu");
  $data = $sql_t->num_rows;
}else{
  $sql_t = $koneksi->query("select * from tb_tamu where id_unit_kerja='$unit_kerja'");
  $data = $sql_t->num_rows;
}

$tgl= date("Y-m-d");

if(@$_SESSION['admin']){
  $sql_tm = $koneksi->query("select * from tb_tamu where tanggal='$tgl'");
  $data_h = $sql_tm->num_rows;
}else{
  $sql_tm = $koneksi->query("select * from tb_tamu where tanggal='$tgl' and id_unit_kerja='$unit_kerja'");
  $data_h = $sql_tm->num_rows;
}

if(@$_SESSION['admin']){
  $sql_p = $koneksi->query("select * from tb_pegawai2");
  $data_p = $sql_p->num_rows;
}else{
  $sql_p = $koneksi->query("select * from tb_pegawai2 where id_u_kerja='$unit_kerja'");
  $data_p = $sql_p->num_rows;
}

$sql_u = $koneksi->query("select * from t_u_kerja");
$data_u = $sql_u->num_rows;

?>

<!-- Main content -->
<section class="content">

<div class="row">

<div class="col-lg-3 col-xs-6">
<div class="small-box bg-aqua">
<div class="inner">
<h3><?php echo $data; ?></h3>
<p>Total Tamu</p>
</div>
<div class="icon">
<i class="ion-social-vimeo"></i>
</div>
<a href="?page=d_tamu" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
</div>
</div>

<div class="col-lg-3 col-xs-6">
<div class="small-box bg-green">
<div class="inner">
<h3><?php echo $data_h; ?></h3>
<p>Tamu Hari Ini</p>
</div>
<div class="icon">
<i class="ion ion-stats-bars"></i>
</div>
<a href="?page=d_tamu" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
</div>
</div>

<div class="col-lg-3 col-xs-6">
<div class="small-box bg-yellow">
<div class="inner">
<h3><?php echo $data_p; ?></h3>
<p>Pegawai</p>
</div>
<div class="icon">
<i class="ion-ios-people"></i>
</div>
<a href="?page=pegawai" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
</div>
</div>

<?php if(@$_SESSION['admin']){ ?>

<div class="col-lg-3 col-xs-6">
<div class="small-box bg-red">
<div class="inner">
<h3><?php echo $data_u; ?></h3>
<p>Unit Kerja</p>
</div>
<div class="icon">
<i class="ion ion-pie-graph"></i>
</div>
<a href="?page=u_kerja" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
</div>
</div>

<?php } ?>

</div>

<?php

if(@$_SESSION['admin']){

$sql5 = $koneksi->query("select * from tb_spk where pertanyaan='Apakah anda puas dengan Pelayanan Kantor Kami ?' and jawaban='Sangat Puas'");
$sangat_puas=$sql5->num_rows;

$sql = $koneksi->query("select * from tb_spk where pertanyaan='Apakah anda puas dengan Pelayanan Kantor Kami ?' and jawaban='Puas'");
$puas=$sql->num_rows;

$sql2 = $koneksi->query("select * from tb_spk where pertanyaan='Apakah anda puas dengan Pelayanan Kantor Kami ?' and jawaban='Cukup Puas'");
$cukup_puas=$sql2->num_rows;

$sql3 = $koneksi->query("select * from tb_spk where pertanyaan='Apakah anda puas dengan Pelayanan Kantor Kami ?' and jawaban='Tidak Puas'");
$tidak_puas=$sql3->num_rows;

}else{

$sql5 = $koneksi->query("select * from tb_spk where pertanyaan='Apakah anda puas dengan Pelayanan Kantor Kami ?' and jawaban='Sangat Puas' and id_unit_kerja='$unit_kerja'");
$sangat_puas=$sql5->num_rows;

$sql = $koneksi->query("select * from tb_spk where pertanyaan='Apakah anda puas dengan Pelayanan Kantor Kami ?' and jawaban='Puas' and id_unit_kerja='$unit_kerja'");
$puas=$sql->num_rows;

$sql2 = $koneksi->query("select * from tb_spk where pertanyaan='Apakah anda puas dengan Pelayanan Kantor Kami ?' and jawaban='Cukup Puas' and id_unit_kerja='$unit_kerja'");
$cukup_puas=$sql2->num_rows;

$sql3 = $koneksi->query("select * from tb_spk where pertanyaan='Apakah anda puas dengan Pelayanan Kantor Kami ?' and jawaban='Tidak Puas' and id_unit_kerja='$unit_kerja'");
$tidak_puas=$sql3->num_rows;

}

?>

<script src="https://www.gstatic.com/charts/loader.js"></script>

<script>

google.charts.load('current', {'packages':['corechart']});
google.charts.setOnLoadCallback(drawChart);

function drawChart(){

var data = google.visualization.arrayToDataTable([
['Task','Jumlah'],
['Sangat Puas', <?php echo $sangat_puas ?>],
['Puas', <?php echo $puas ?>],
['Cukup Puas', <?php echo $cukup_puas ?>],
['Tidak Puas', <?php echo $tidak_puas ?>]
]);

var options = {
title: 'Apakah anda puas dengan Pelayanan Kantor Kami ?'
};

var chart = new google.visualization.PieChart(document.getElementById('piechart'));

chart.draw(data, options);

}

</script>

<div class="col-md-4">
<span id="piechart" style="width: 400px; height: 400px;"></span>
</div>

</section>