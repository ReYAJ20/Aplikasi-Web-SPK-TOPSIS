<?php
require_once('includes/init.php');
cek_login($role = array(1));

$ada_error = false;
$result = '';

$id_sub_kriteria = (isset($_GET['id'])) ? trim($_GET['id']) : '';

if(!$id_sub_kriteria) {
	$ada_error = 'Maaf, data tidak dapat diproses.';
} else {
	$query = mysqli_query($koneksi,"SELECT * FROM sub_kriteria WHERE id_sub_kriteria = '$id_sub_kriteria'");
	$cek = mysqli_num_rows($query);
	
	if($cek <= 0) {
		$ada_error = 'Maaf, data tidak dapat diproses.';
	} else {
		$sub_kriteria = mysqli_fetch_array($query);
		$id_kriteria = $sub_kriteria['id_kriteria'];
		
		mysqli_query($koneksi,"DELETE FROM sub_kriteria WHERE id_sub_kriteria = '$id_sub_kriteria';");
		// Kolom "nilai" pada tabel penilaian menyimpan id_sub_kriteria untuk kriteria
		// bertipe pilihan (bukan kolom id_sub_kriteria, karena kolom itu tidak ada).
		// Dibatasi dengan id_kriteria agar tidak salah menghapus data numerik kriteria lain
		// yang kebetulan bernilai sama.
		mysqli_query($koneksi,"DELETE FROM penilaian WHERE nilai = '$id_sub_kriteria' AND id_kriteria = '$id_kriteria';");
		redirect_to('list-sub-kriteria.php?status=sukses-hapus');
	}
}
?>

<?php
$page = "Sub Kriteria";
require_once('template/header.php');
?>
	<?php if($ada_error): ?>
		<?php echo '<div class="alert alert-danger">'.$ada_error.'</div>'; ?>	
	<?php endif; ?>
<?php
require_once('template/footer.php');
?>
