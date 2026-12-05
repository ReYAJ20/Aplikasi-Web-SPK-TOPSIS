<?php require_once('includes/init.php'); ?>
<?php cek_login($role = array(1)); ?>

<?php
// Cek apakah Data Alternatif sudah dimigrasikan jadi per-periode (kolom id_periode ada)
$cek_kolom_periode = mysqli_query($koneksi, "SHOW COLUMNS FROM alternatif LIKE 'id_periode'");
$alternatif_sudah_periode = ($cek_kolom_periode && mysqli_num_rows($cek_kolom_periode) > 0);

$page = "Alternatif";
require_once('template/header.php');

$periode_aktif = $alternatif_sudah_periode ? get_periode_aktif($koneksi) : null;
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
		<i class="fas fa-fw fa-users"></i> Data Alternatif
		<?php if($periode_aktif): ?>
			<small class="text-muted">&mdash; Periode <?= nama_bulan($periode_aktif['bulan']) . ' ' . $periode_aktif['tahun']; ?></small>
		<?php endif; ?>
	</h1>

	<?php if($alternatif_sudah_periode): ?>
    <a href="tambah-alternatif.php" class="btn btn-success"> <i class="fa fa-plus"></i> Tambah Data </a>
	<?php endif; ?>
</div>

<?php if(!$alternatif_sudah_periode): ?>
	<div class="alert alert-warning">
		<i class="fa fa-exclamation-triangle mr-1"></i>
		Data Alternatif belum dimigrasikan jadi per-periode. Silakan jalankan
		<a href="migrasi-alternatif.php"><b>Migrasi Data Alternatif</b></a> terlebih dahulu (sekali saja).
	</div>
<?php elseif(!$periode_aktif): ?>
	<div class="alert alert-warning">
		Belum ada periode. Silakan <a href="list-periode.php">buat periode</a> terlebih dahulu.
	</div>
<?php endif; ?>
	
<?php
$status = isset($_GET['status']) ? $_GET['status'] : '';
$msg = '';
switch($status):
	case 'sukses-baru':
		$msg = 'Data berhasil disimpan';
		break;
	case 'sukses-hapus':
		$msg = 'Data behasil dihapus';
		break;
	case 'sukses-edit':
		$msg = 'Data behasil diupdate';
		break;
endswitch;

if($msg):
	echo '<div class="alert alert-info">'.$msg.'</div>';
endif;
?>

<div class="card shadow mb-4">
    <!-- /.card-header -->
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-success"><i class="fa fa-table"></i> Daftar Data Alternatif</h6>
    </div>

    <div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
				<thead class="bg-success text-white">
					<tr align="center">	
						<th width="5%">No</th>
						<th>Nama</th>
						<th width="15%">Aksi</th>
					</tr>
				</thead>
				<tbody>			
				<?php
				$no=0;
				$id_periode_aktif = $periode_aktif ? $periode_aktif['id_periode'] : 0;
				$query = $alternatif_sudah_periode ? mysqli_query($koneksi,"SELECT * FROM alternatif WHERE id_periode='$id_periode_aktif'") : false;			
				while($query && $data = mysqli_fetch_array($query)):
				$no++;
				?>
					<tr align="center">
						<td><?php echo $no; ?></td>
						<td align="left"><?php echo $data['nama']; ?></td>
						<td>
							<div class="btn-group" role="group">
								<a data-toggle="tooltip" data-placement="bottom" title="Edit Data" href="edit-alternatif.php?id=<?php echo $data['id_alternatif']; ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
								<a  data-toggle="tooltip" data-placement="bottom" title="Hapus Data" href="hapus-alternatif.php?id=<?php echo $data['id_alternatif']; ?>" class="btn btn-danger btn-sm btn-hapus-confirm" data-message="Apakah Anda yakin ingin menghapus data alternatif &quot;<?php echo htmlspecialchars($data['nama'] ?? '', ENT_QUOTES); ?>&quot; ini?"><i class="fa fa-trash"></i></a>
							</div>
						</td>
					</tr>
				<?php endwhile; ?>
				<?php if($no == 0): ?>
					<tr>
						<td colspan="3" class="text-center text-muted py-3">
							Belum ada Data Alternatif untuk periode ini.
						</td>
					</tr>
				<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<?php
require_once('template/footer.php');
?>