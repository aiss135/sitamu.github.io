<link rel="stylesheet" type="text/css" href="sw/dist/sweetalert.css">
<script type="text/javascript" src="sw/dist/sweetalert.min.js"></script>

<?php
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
date_default_timezone_set('Asia/Makassar');

include "koneksi/koneksi.php";

$result = array();

/* =========================
   PROSES TANDA TANGAN
========================= */

$img_data = $_POST['img_data'] ?? '';

if (!empty($img_data)) {

    $imagedata = base64_decode($img_data);
    $filename = md5(date("dmYhisA"));
    $file_name = './doc_signs/'.$filename.'.png';

    file_put_contents($file_name, $imagedata);

    $result['status'] = 1;
    $result['file_name'] = $file_name;
}


/* =========================
   PROSES FOTO (BASE64)
========================= */

$img = $_POST['image'] ?? '';
$fileName = '';

if (!empty($img)) {

    $folderPath = "upload/";

    $image_parts = explode(";base64,", $img);

    if (count($image_parts) == 2) {

        $image_base64 = base64_decode($image_parts[1]);
        $fileName = uniqid() . '.png';
        $file = $folderPath . $fileName;

        file_put_contents($file, $image_base64);
    }
}


/* =========================
   DATA TAMU
========================= */

$tgl = date('Y-m-d');
$jam = date("H:i:s");

$pegawai = $_POST['pegawai'] ?? '';

$nip_pegawai = $koneksi->query("SELECT * FROM tb_pegawai2 WHERE nip = '$pegawai'");
$data_peg = $nip_pegawai ? $nip_pegawai->fetch_assoc() : null;

$nama     = htmlspecialchars(strip_tags($_POST['nama'] ?? ''));
$alamat   = htmlspecialchars(strip_tags($_POST['alamat'] ?? ''));
$telp     = htmlspecialchars(strip_tags($_POST['telp'] ?? ''));
$jk       = $_POST['jk'] ?? '';
$instansi = htmlspecialchars(strip_tags($_POST['instansi'] ?? ''));
$perlu    = $_POST['perlu'] ?? '';

$temu        = $data_peg['nama_peg'] ?? '';
$no_hp       = $data_peg['telpon'] ?? '';
$unit_kerja  = $data_peg['id_u_kerja'] ?? '';

/* =========================
   VALIDASI
========================= */

if (empty($nama)) {

    echo "
    <script>
        alert('Nama Tidak Boleh Kosong');
        window.history.back();
    </script>
    ";

} else {

    $sql = $koneksi->query("
        INSERT INTO tb_tamu 
        (nama, alamat, telp, jk, keperluan, tanggal, jam, ketemu, foto, instansi, no_hp, id_unit_kerja)
        VALUES 
        ('$nama', '$alamat', '$telp', '$jk', '$perlu', '$tgl', '$jam', '$temu', '$fileName', '$instansi', '$no_hp', '$unit_kerja')
    ");

    if ($sql) {

        echo "
        <script>
            setTimeout(function() {
                swal({
                    title: 'Register Tamu Berhasil!',
                    text: 'Berhasil Disimpan!',
                    type: 'success'
                }, function() {
                    window.location ='index.php';
                });
            }, 300);
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Gagal menyimpan data!');
            window.history.back();
        </script>
        ";
    }
}
?>