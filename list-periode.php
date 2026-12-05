<?php
require_once('includes/init.php');
cek_login($role = array(1));
$page = "Periode";

// PENTING: semua proses simpan/redirect harus dilakukan SEBELUM header.php
// di-require, karena header.php sudah mulai mencetak HTML - kalau header()
// PHP (dipakai redirect_to) dipanggil setelah ada output, akan error
// "headers already sent".
$errors = array();
$sts = array();

// ---------------------------------------------------------------------
// Tambah periode baru
// ---------------------------------------------------------------------
if(isset($_POST['tambah'])):

	$bulan  = isset($_POST['bulan']) ? (int) $_POST['bulan'] : 0;
	$tahun  = isset($_POST['tahun']) ? (int) $_POST['tahun'] : 0;
	$salin  = isset($_POST['salin']) ? true : false;

	if(!$bulan || $bulan < 1 || $bulan > 12) {
		$errors[] = 'Bulan tidak valid';
	}
	if(!$tahun || $tahun < 2000 || $tahun > 2100) {
		$errors[] = 'Tahun tidak valid';
	}

	if(empty($errors)):
		$cek = mysqli_query($koneksi, "SELECT id_periode FROM periode WHERE bulan='$bulan' AND tahun='$tahun'");
		if($cek && mysqli_num_rows($cek) > 0) {
			$errors[] = 'Periode ' . nama_bulan($bulan) . ' ' . $tahun . ' sudah ada, tidak boleh dobel';
		} else {

			// Periode sumber untuk disalin: pakai pilihan admin dari dropdown kalau ada,
			// kalau tidak, otomatis pilih periode PALING BARU YANG BENAR-BENAR PUNYA
			// KRITERIA (bukan sekadar periode kronologis terakhir - supaya tidak salah
			// menyalin dari periode yang kebetulan masih kosong).
			$periode_sumber = null;
			$id_periode_sumber_pilihan = isset($_POST['id_periode_sumber']) ? trim($_POST['id_periode_sumber']) : '';

			if($id_periode_sumber_pilihan !== '') {
				$qs = mysqli_query($koneksi, "SELECT * FROM periode WHERE id_periode = '$id_periode_sumber_pilihan'");
				if($qs && mysqli_num_rows($qs) > 0) {
					$periode_sumber = mysqli_fetch_array($qs);
				}
			} else {
				$qs = mysqli_query($koneksi, "SELECT periode.* FROM periode INNER JOIN kriteria ON kriteria.id_periode = periode.id_periode GROUP BY periode.id_periode ORDER BY periode.tahun DESC, periode.bulan DESC LIMIT 1");
				if($qs && mysqli_num_rows($qs) > 0) {
					$periode_sumber = mysqli_fetch_array($qs);
				}
			}

			$keterangan = nama_bulan($bulan) . ' ' . $tahun;
			$simpan = mysqli_query($koneksi, "INSERT INTO periode (bulan, tahun, keterangan) VALUES ('$bulan', '$tahun', '$keterangan')");

			if($simpan) {
				$id_periode_baru = mysqli_insert_id($koneksi);

				if($salin) {
					if($periode_sumber) {
						$jml_kriteria_disalin = copy_kriteria_periode($koneksi, $periode_sumber['id_periode'], $id_periode_baru);

						$jml_alternatif_disalin = 0;
						if(alternatif_sudah_periode($koneksi)) {
							$jml_alternatif_disalin = copy_alternatif_periode($koneksi, $periode_sumber['id_periode'], $id_periode_baru);
						}

						if($jml_kriteria_disalin > 0 || $jml_alternatif_disalin > 0) {
							$bagian = array();
							if($jml_kriteria_disalin > 0) {
								$bagian[] = $jml_kriteria_disalin . ' kriteria (beserta sub kriterianya)';
							}
							if($jml_alternatif_disalin > 0) {
								$bagian[] = $jml_alternatif_disalin . ' data alternatif (pegawai)';
							}
							$_SESSION['flash_salin'] = implode(' dan ', $bagian) . ' berhasil disalin dari periode ' . nama_bulan($periode_sumber['bulan']) . ' ' . $periode_sumber['tahun'] . '.';
						} else {
							$_SESSION['flash_salin_warning'] = 'Periode ' . nama_bulan($periode_sumber['bulan']) . ' ' . $periode_sumber['tahun'] . ' ternyata belum punya Data Kriteria maupun Data Alternatif, jadi tidak ada yang disalin. Silakan isi manual.';
						}
					} else {
						$_SESSION['flash_salin_warning'] = 'Tidak ditemukan periode lain yang punya Data Kriteria untuk disalin. Silakan isi Data Kriteria & Data Alternatif secara manual.';
					}
				}

				// Jadikan periode baru ini sebagai periode aktif GLOBAL (resmi, berlaku
				// untuk semua orang & tersimpan permanen) - bukan cuma sesi ini saja.
				set_periode_aktif_global($koneksi, $id_periode_baru);
				unset($_SESSION['id_periode_aktif']);

				redirect_to('list-periode.php?status=sukses-baru');
			} else {
				$errors[] = 'Data gagal disimpan';
			}
		}
	endif;
endif;

// ---------------------------------------------------------------------
// Jadikan aktif (GLOBAL/resmi - berlaku utk semua orang, tersimpan permanen)
// ---------------------------------------------------------------------
if(isset($_GET['aktifkan'])):
	$id_periode = trim($_GET['aktifkan']);
	$cek = mysqli_query($koneksi, "SELECT id_periode FROM periode WHERE id_periode='$id_periode'");
	if($cek && mysqli_num_rows($cek) > 0) {
		set_periode_aktif_global($koneksi, $id_periode);
		unset($_SESSION['id_periode_aktif']);
		redirect_to('list-periode.php?status=sukses-aktif');
	}
endif;

$status = isset($_GET['status']) ? $_GET['status'] : '';
$msg = '';
switch($status):
	case 'sukses-baru':
		$msg = 'Periode baru berhasil dibuat dan dijadikan periode aktif';
		break;
	case 'sukses-aktif':
		$msg = 'Periode aktif berhasil diganti';
		break;
	case 'sukses-hapus':
		$msg = 'Periode berhasil dihapus beserta seluruh data kriteria, penilaian, dan hasilnya';
		break;
endswitch;

// Pesan hasil "Salin Data Kriteria" (kalau ada), lalu langsung dibuang dari
// session supaya tidak muncul lagi kalau halaman di-refresh.
$flash_salin = isset($_SESSION['flash_salin']) ? $_SESSION['flash_salin'] : '';
$flash_salin_warning = isset($_SESSION['flash_salin_warning']) ? $_SESSION['flash_salin_warning'] : '';
unset($_SESSION['flash_salin'], $_SESSION['flash_salin_warning']);

$jml_periode = 0;
$q_jml_periode = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM periode");
if($q_jml_periode) { $jml_periode = mysqli_fetch_array($q_jml_periode)['jml']; }

// Daftar periode yang PUNYA kriteria - dipakai untuk dropdown pilihan "salin dari periode"
$periode_dengan_kriteria = array();
$qpk = mysqli_query($koneksi, "SELECT periode.*, COUNT(kriteria.id_kriteria) AS jml_kriteria FROM periode INNER JOIN kriteria ON kriteria.id_periode = periode.id_periode GROUP BY periode.id_periode ORDER BY periode.tahun DESC, periode.bulan DESC");
if($qpk) {
	while($pk = mysqli_fetch_array($qpk)) {
		$periode_dengan_kriteria[] = $pk;
	}
}

require_once('template/header.php');

// Periode yang SEDANG DITAMPILKAN untuk viewer ini (bisa jadi cuma preferensi
// pribadi/sementara kalau baru dipakai pemilih cepat di navbar).
$periode_aktif = get_periode_aktif($koneksi);

// Periode aktif GLOBAL/RESMI (dari kolom status_aktif) - ini yang dipakai untuk
// badge "Aktif" & tombol di tabel bawah, TIDAK dipengaruhi oleh pemilih cepat
// pribadi di navbar.
$id_periode_aktif_global = null;
$q_global = mysqli_query($koneksi, "SELECT id_periode FROM periode WHERE status_aktif = 1 LIMIT 1");
if($q_global && mysqli_num_rows($q_global) > 0) {
	$id_periode_aktif_global = mysqli_fetch_array($q_global)['id_periode'];
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-calendar-alt"></i> Data Periode</h1>

    <a href="#tambahPeriode" data-toggle="modal" class="btn btn-success"> <i class="fa fa-plus"></i> Tambah Periode </a>
</div>

<?php if(!empty($errors)): ?>
	<div class="alert alert-danger">
		<?php foreach($errors as $error): ?>
			<?php echo $error; ?><br>
		<?php endforeach; ?>
	</div>
<?php endif; ?>

<?php if($msg): ?>
	<div class="alert alert-info"><?php echo $msg; ?></div>
<?php endif; ?>

<?php if($flash_salin): ?>
	<div class="alert alert-success"><i class="fa fa-check-circle mr-1"></i> <?php echo $flash_salin; ?></div>
<?php endif; ?>

<?php if($flash_salin_warning): ?>
	<div class="alert alert-warning"><i class="fa fa-exclamation-triangle mr-1"></i> <?php echo $flash_salin_warning; ?></div>
<?php endif; ?>

<div class="alert alert-light border">
	<i class="fas fa-info-circle mr-1"></i>
	Periode aktif menentukan bulan mana yang jadi bawaan (default) di menu Data Alternatif, Data Kriteria,
	Data Sub Kriteria, Data Penilaian, Perhitungan, dan Hasil - berlaku untuk semua orang dan tetap tersimpan
	walau logout/login ulang. Ganti periode aktif resmi lewat tombol <b>"Jadikan Aktif"</b> di bawah.
	Pemilih periode di pojok kanan atas hanya untuk lihat-lihat sementara secara pribadi (tidak mempengaruhi
	orang lain, dan reset kalau logout) &mdash; data bulan-bulan sebelumnya tetap tersimpan dan bisa
	dibuka/diedit lagi kapan saja.
</div>

<!-- Modal Tambah Periode -->
<div class="modal fade" id="tambahPeriode" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="myModalLabel"><i class="fa fa-plus"></i> Tambah Periode Baru</h5>
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<form action="" method="post">
				<div class="modal-body">
					<div class="form-group">
						<label class="font-weight-bold">Bulan</label>
						<select name="bulan" class="form-control" required>
							<option value="">--Pilih Bulan--</option>
							<?php for($b = 1; $b <= 12; $b++): ?>
								<option value="<?= $b ?>"><?= nama_bulan($b) ?></option>
							<?php endfor; ?>
						</select>
					</div>
					<div class="form-group">
						<label class="font-weight-bold">Tahun</label>
						<input autocomplete="off" type="number" name="tahun" min="2000" max="2100" value="<?= date('Y') ?>" required class="form-control"/>
					</div>
					<div class="form-group form-check">
						<input type="checkbox" class="form-check-input" id="salinCheck" name="salin" value="1" checked>
						<label class="form-check-label" for="salinCheck">
							Salin Data Kriteria, Sub Kriteria &amp; Data Alternatif dari periode lain
						</label>
						<small class="form-text text-muted">
							Supaya tidak perlu input ulang kriteria & daftar pegawai dari nol. Setelah disalin,
							kriteria atau pegawai baru tetap bisa ditambahkan manual, dan mengubah/menghapus
							datanya di periode ini tidak akan mempengaruhi periode lain.
						</small>
					</div>
					<div class="form-group" id="pilihSumberWrapper">
						<label class="font-weight-bold">Salin dari periode</label>
						<?php if(!empty($periode_dengan_kriteria)): ?>
							<select name="id_periode_sumber" class="form-control">
								<?php foreach($periode_dengan_kriteria as $i => $pk): ?>
									<option value="<?= $pk['id_periode'] ?>" <?php if($i == 0) echo 'selected'; ?>>
										<?= nama_bulan($pk['bulan']) . ' ' . $pk['tahun'] ?> (<?= $pk['jml_kriteria'] ?> kriteria)
									</option>
								<?php endforeach; ?>
							</select>
						<?php else: ?>
							<div class="alert alert-warning py-2 px-3 mb-0">
								Belum ada periode manapun yang punya Data Kriteria untuk disalin.
							</div>
						<?php endif; ?>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-warning" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
					<button type="submit" name="tambah" class="btn btn-success"><i class="fa fa-save"></i> Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-success"><i class="fa fa-table"></i> Daftar Periode</h6>
    </div>

	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered" width="100%" cellspacing="0">
				<thead class="bg-success text-white">
					<tr align="center">
						<th width="5%">No</th>
						<th>Periode</th>
						<th width="13%">Jumlah Alternatif</th>
						<th width="13%">Jumlah Kriteria</th>
						<th width="13%">Jumlah Hasil</th>
						<th width="15%">Status</th>
						<th width="15%">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$no = 1;
					$alternatif_siap_global = alternatif_sudah_periode($koneksi);
					$query = mysqli_query($koneksi, "SELECT * FROM periode ORDER BY tahun DESC, bulan DESC");
					while($data = mysqli_fetch_array($query)):
						$id_periode = $data['id_periode'];

						$jml_alternatif = 0;
						if($alternatif_siap_global) {
							$q_alternatif = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM alternatif WHERE id_periode='$id_periode'");
							$jml_alternatif = $q_alternatif ? mysqli_fetch_array($q_alternatif)['jml'] : 0;
						}

						$q_kriteria = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM kriteria WHERE id_periode='$id_periode'");
						$jml_kriteria = $q_kriteria ? mysqli_fetch_array($q_kriteria)['jml'] : 0;

						$q_hasil = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM hasil WHERE id_periode='$id_periode'");
						$jml_hasil = $q_hasil ? mysqli_fetch_array($q_hasil)['jml'] : 0;

						$is_aktif = ($id_periode_aktif_global !== null && $id_periode_aktif_global == $id_periode);
					?>
					<tr align="center" <?php if($is_aktif) echo 'style="background-color:#eaf7e6;"'; ?>>
						<td><?= $no ?></td>
						<td class="font-weight-bold"><?= nama_bulan($data['bulan']) . ' ' . $data['tahun'] ?></td>
						<td><?= $alternatif_siap_global ? $jml_alternatif . ' pegawai' : '-'; ?></td>
						<td><?= $jml_kriteria ?> kriteria</td>
						<td><?= $jml_hasil ?> pegawai</td>
						<td>
							<?php if($is_aktif): ?>
								<span class="badge badge-success py-2 px-3"><i class="fa fa-check mr-1"></i> Aktif</span>
							<?php else: ?>
								<span class="badge badge-light border py-2 px-3">Tidak aktif</span>
							<?php endif; ?>
						</td>
						<td>
							<div class="d-flex justify-content-center flex-wrap" style="gap: 4px;">
								<?php if(!$is_aktif): ?>
								<a href="list-periode.php?aktifkan=<?= $id_periode ?>" class="btn btn-sm btn-success"><i class="fa fa-check"></i> Jadikan Aktif</a>
								<?php else: ?>
								<span class="text-muted mr-1">&mdash;</span>
								<?php endif; ?>

								<?php if($jml_periode > 1): ?>
								<a data-toggle="tooltip" data-placement="bottom" title="Hapus Periode" href="hapus-periode.php?id=<?= $id_periode ?>" class="btn btn-danger btn-sm btn-hapus-confirm" data-message="Apakah Anda yakin ingin menghapus periode &quot;<?= nama_bulan($data['bulan']).' '.$data['tahun'] ?>&quot;? Seluruh data Kriteria, Sub Kriteria, Penilaian, dan Hasil pada periode ini akan ikut terhapus dan TIDAK BISA dikembalikan."><i class="fa fa-trash"></i></a>
								<?php else: ?>
								<button type="button" class="btn btn-danger btn-sm" disabled data-toggle="tooltip" title="Tidak bisa menghapus satu-satunya periode yang ada"><i class="fa fa-trash"></i></button>
								<?php endif; ?>
							</div>
						</td>
					</tr>
					<?php
						$no++;
					endwhile;
					?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
	var checkbox = document.getElementById('salinCheck');
	var wrapper = document.getElementById('pilihSumberWrapper');
	if(!checkbox || !wrapper) { return; }

	function syncTampilan() {
		wrapper.style.display = checkbox.checked ? '' : 'none';
	}
	syncTampilan();
	checkbox.addEventListener('change', syncTampilan);
});
</script>

<?php
require_once('template/footer.php');
?>
