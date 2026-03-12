<?php
include "koneksi/koneksi.php";
date_default_timezone_set('Asia/Makassar');

// Ambil parameter dari URL dan escape
$nama = $koneksi->real_escape_string($_GET['nama'] ?? '');
$pertanyaan = $koneksi->real_escape_string($_GET['pertanyaan'] ?? '');
$unit_kerja = $koneksi->real_escape_string($_GET['unit_kerja'] ?? '');
$jawaban = $koneksi->real_escape_string($_GET['jawaban'] ?? 'Sangat Puas');

// Simpan jawaban jika semua parameter lengkap
if($nama && $pertanyaan && $unit_kerja){
    $sql1 = $koneksi->query("INSERT INTO tb_spk (nama, pertanyaan, jawaban, id_unit_kerja) 
                             VALUES ('$nama', '$pertanyaan', '$jawaban', '$unit_kerja')");
    if(!$sql1){
        die("Gagal menyimpan jawaban: ".$koneksi->error);
    }

    $sql2 = $koneksi->query("UPDATE tb_tamu SET status='sudah' WHERE nama='$nama'");
    if(!$sql2){
        die("Gagal update status tamu: ".$koneksi->error);
    }
}

// Popup TERIMA KASIH dan redirect
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
setTimeout(function() {
    Swal.fire({
        title: 'TERIMA KASIH..!!',
        text: 'Anda Telah Membantu Kami Untuk Melayani Lebih Baik Lagi.',
        icon: 'success',
        confirmButtonText: 'OK'
    }).then(function() {
        window.location = 'index.php';
    });
}, 300);
</script>