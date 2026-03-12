<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
ob_start();

include "../koneksi/koneksi.php";

/* ==========================
   CEK JIKA SUDAH LOGIN
========================== */
if (isset($_SESSION['admin']) || isset($_SESSION['user']) || isset($_SESSION['direktur'])) {
    header("Location: index.php");
    exit();
}

/* ==========================
   PROSES LOGIN
========================== */
if (isset($_POST['login'])) {

    $nama = trim($_POST['nama']);
    $pass = trim($_POST['pass']);

    if ($nama == "" || $pass == "") {
        echo "<script>alert('Username dan Password tidak boleh kosong!');</script>";
    } else {

        // Prepared Statement (AMAN)
        $stmt = $koneksi->prepare("SELECT * FROM tb_user WHERE username = ? AND pass = ?");
        $stmt->bind_param("ss", $nama, $pass);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $data = $result->fetch_assoc();

            $_SESSION['username'] = $data['username'];
            $_SESSION['level'] = $data['level'];

            if ($data['level'] == "admin") {
                $_SESSION['admin'] = $data['id'];
            } elseif ($data['level'] == "user") {
                $_SESSION['user'] = $data['id'];
            } elseif ($data['level'] == "direktur") {
                $_SESSION['direktur'] = $data['id'];
            }

            header("Location: index.php");
            exit();

        } else {
            echo "<script>alert('Login Gagal! Username atau Password Salah');</script>";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Login Admin SITAMU</title>
<meta content="width=device-width, initial-scale=1" name="viewport">

<link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
<link rel="stylesheet" href="dist/css/AdminLTE.min.css">
<link rel="stylesheet" href="plugins/iCheck/square/blue.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700">

<!-- Custom CSS Biru-Putih -->
<style>
body.login-page {
    background-color: #ffffff; /* background putih */
}

.login-box-body {
    background: #ffffff; /* latar putih */
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
    padding: 30px;
}

.login-box-body h3,
.login-box-body h4,
.login-box-msg {
    color: #080808; /* teks hitam */
    text-align: center;
}

/* Tombol login */
.btn-info {
    background-color: #007BFF;
    border-color: #007BFF;
    font-weight: bold;
}
.btn-info:hover {
    background-color: #0056b3;
    border-color: #004085;
}
</style>
</head>

<body class="hold-transition login-page">

<?php
$sql = $koneksi->query("SELECT * FROM tb_profile");
$data = $sql->fetch_assoc();
?>

<div class="login-box">
  <div class="login-box-body">

    <h3>
      <img src="images/<?php echo $data['foto']; ?>" width="160" height="100">
    </h3>

    <h3><b>SITAMU</b></h3>
    <h4>(Sistem Informasi Buku Tamu Digital)</h4>
    <p class="login-box-msg">Halaman Login</p>

    <form method="post">
      <div class="form-group has-feedback">
        <input type="text" class="form-control" placeholder="Username" name="nama" required>
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
      </div>

      <div class="form-group has-feedback">
        <input type="password" class="form-control" placeholder="Password" name="pass" required>
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>

      <div class="row">
        <div class="col-xs-12">
          <input type="submit" class="btn btn-info btn-block" name="login" value="Login">
        </div>
      </div>
    </form>

  </div>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="plugins/iCheck/icheck.min.js"></script>

<script>
$(function () {
  $('input').iCheck({
    checkboxClass: 'icheckbox_square-blue',
    radioClass: 'iradio_square-blue',
    increaseArea: '20%'
  });
});
</script>

</body>
</html>