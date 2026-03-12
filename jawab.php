<?php
include "koneksi/koneksi.php";
date_default_timezone_set('Asia/Makassar');

// Ambil parameter dari URL
$nama = $_GET['nama'] ?? '';
$pertanyaan = $_GET['pertanyaan'] ?? '';
$unit_kerja = $_GET['unit_kerja'] ?? '';
$jawaban = $_GET['jawaban'] ?? 'Cukup Puas';

// Simpan jawaban dan update status hanya kalau parameter lengkap
if($nama && $pertanyaan && $unit_kerja){
    $sql1 = $koneksi->query("INSERT INTO tb_spk (nama, pertanyaan, jawaban, id_unit_kerja) 
                             VALUES ('$nama', '$pertanyaan', '$jawaban', '$unit_kerja')");
    
    $sql2 = $koneksi->query("UPDATE tb_tamu SET status='sudah' WHERE nama='$nama'");

    // Debug sementara jika query gagal
    if(!$sql1 || !$sql2){
        error_log("Gagal menyimpan jawaban: ".$koneksi->error);
    }
}

// Tampilkan popup TERIMA KASIH dan redirect ke halaman register
?>
<!-- Tutup PHP sementara untuk menulis HTML/JS -->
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
<?php
// PHP bisa dilanjutkan lagi jika perlu
?>