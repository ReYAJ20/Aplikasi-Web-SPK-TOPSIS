<?php
require_once('includes/init.php');
cek_login($role = array(1, 2));

$id_periode = isset($_GET['id']) ? trim($_GET['id']) : '';
$kembali    = isset($_GET['kembali']) ? $_GET['kembali'] : 'index.php';

// Hanya izinkan redirect ke halaman internal (file .php tanpa domain lain),
// mencegah open-redirect lewat parameter kembali.
if(!preg_match('/^[A-Za-z0-9_\-]+\.php(\?.*)?$/', $kembali)) {
	$kembali = 'index.php';
}

if($id_periode !== '') {
	$q = mysqli_query($koneksi, "SELECT id_periode FROM periode WHERE id_periode = '" . mysqli_real_escape_string($koneksi, $id_periode) . "'");
	if($q && mysqli_num_rows($q) > 0) {
		$_SESSION['id_periode_aktif'] = $id_periode;
	}
}

redirect_to($kembali);
?>
