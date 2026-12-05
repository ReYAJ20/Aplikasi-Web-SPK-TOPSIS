<?php
require_once('includes/init.php');
cek_login($role = array(1));

$ada_error = false;

$id_periode = (isset($_GET['id'])) ? trim($_GET['id']) : '';

if(!$id_periode) {
	$ada_error = 'Maaf, data tidak dapat diproses.';
} else {
	$query = mysqli_query($koneksi,"SELECT * FROM periode WHERE id_periode = '$id_periode'");
	$cek = mysqli_num_rows($query);

	if($cek <= 0) {
		$ada_error = 'Maaf, data tidak dapat diproses.';
	} else {

		$q_total = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM periode");
		$total_periode = mysqli_fetch_array($q_total)['jml'];

		if($total_periode <= 1) {
			$ada_error = 'Tidak bisa menghapus satu-satunya periode yang ada. Buat periode lain terlebih dahulu.';
		} else {

		// Hapus seluruh sub_kriteria milik kriteria-kriteria periode ini
		$q_krit = mysqli_query($koneksi, "SELECT id_kriteria FROM kriteria WHERE id_periode = '$id_periode'");
		while($k = mysqli_fetch_array($q_krit)) {
			mysqli_query($koneksi, "DELETE FROM sub_kriteria WHERE id_kriteria = '{$k['id_kriteria']}';");
		}

		// Hapus kriteria, penilaian, dan hasil milik periode ini
		mysqli_query($koneksi,"DELETE FROM kriteria WHERE id_periode = '$id_periode';");
		mysqli_query($koneksi,"DELETE FROM penilaian WHERE id_periode = '$id_periode';");
		mysqli_query($koneksi,"DELETE FROM hasil WHERE id_periode = '$id_periode';");

		// Hapus salinan Data Alternatif milik periode ini (kalau sudah dimigrasikan per-periode)
		if(alternatif_sudah_periode($koneksi)) {
			mysqli_query($koneksi,"DELETE FROM alternatif WHERE id_periode = '$id_periode';");
		}

		// Baru hapus periode-nya sendiri
		mysqli_query($koneksi,"DELETE FROM periode WHERE id_periode = '$id_periode';");

		// Kalau periode yang dihapus adalah periode aktif GLOBAL, otomatis
		// jadikan periode terbaru yang MASIH ADA sebagai penggantinya - supaya
		// selalu ada satu periode aktif global yang valid.
		$q_masih_ada_global = mysqli_query($koneksi, "SELECT id_periode FROM periode WHERE status_aktif = 1");
		if(!$q_masih_ada_global || mysqli_num_rows($q_masih_ada_global) == 0) {
			$q_pengganti = mysqli_query($koneksi, "SELECT id_periode FROM periode ORDER BY tahun DESC, bulan DESC LIMIT 1");
			if($q_pengganti && mysqli_num_rows($q_pengganti) > 0) {
				$pengganti = mysqli_fetch_array($q_pengganti);
				set_periode_aktif_global($koneksi, $pengganti['id_periode']);
			}
		}

		// Kalau periode yang dihapus sedang jadi tampilan pribadi (session) admin,
		// reset session supaya otomatis fallback ke periode aktif global.
		if(isset($_SESSION['id_periode_aktif']) && $_SESSION['id_periode_aktif'] == $id_periode) {
			unset($_SESSION['id_periode_aktif']);
		}

		redirect_to('list-periode.php?status=sukses-hapus');
		}
	}
}
?>

<?php
$page = "Periode";
require_once('template/header.php');
?>
	<?php if($ada_error): ?>
		<?php echo '<div class="alert alert-danger">'.$ada_error.'</div>'; ?>	
	<?php endif; ?>
<?php
require_once('template/footer.php');
?>
