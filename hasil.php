<?php
require_once('includes/init.php');

$user_role = get_role();
if($user_role == 'admin' || $user_role == 'user') {

$page = "Hasil";
require_once('template/header.php');

$periode_aktif = get_periode_aktif($koneksi);
$id_periode_aktif = $periode_aktif ? $periode_aktif['id_periode'] : 0;
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
		<i class="fas fa-fw fa-award" style="color: #E8720C;"></i> Data Hasil Akhir & Pegawai Terbaik
		<?php if($periode_aktif): ?>
			<small class="text-muted">&mdash; Periode <?= nama_bulan($periode_aktif['bulan']) . ' ' . $periode_aktif['tahun']; ?></small>
		<?php endif; ?>
	</h1>
	
	<a href="cetak.php" target="_blank" class="btn btn-orange-decision shadow-sm"> <i class="fa fa-print mr-1"></i> Cetak Laporan </a>
</div>

<?php if(!$periode_aktif): ?>
	<div class="alert alert-warning">
		Belum ada periode. Silakan <a href="list-periode.php">buat periode</a> terlebih dahulu.
	</div>
<?php endif; ?>

<div class="card shadow mb-4">
    <!-- /.card-header -->
    <div class="card-header card-header-orange py-3">
        <h6 class="m-0 font-weight-bold text-white"><i class="fa fa-trophy mr-2"></i> Hasil Akhir Perankingan TOPSIS (Nilai Preferensi Vi)</h6>
    </div>

    <div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered align-items-center" width="100%" cellspacing="0">
				<thead class="bg-orange-header text-white">
					<tr align="center">
						<th width="8%">No</th>
						<th>Nama Alternatif (Pegawai)</th>
						<th>Nilai Preferensi (Vi)</th>
						<th width="20%">Peringkat & Keputusan</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=0;
						$query = mysqli_query($koneksi,"SELECT * FROM hasil JOIN alternatif ON hasil.id_alternatif=alternatif.id_alternatif WHERE hasil.id_periode='$id_periode_aktif' ORDER BY hasil.nilai DESC");
						while($data = mysqli_fetch_array($query)){
						$no++;
					?>
					<tr align="center" <?php if($no==1) echo 'class="row-rank-1" style="background-color: #F5C89A !important;"'; ?>>
						<td><?= $no; ?></td>
						<td align="left" class="font-weight-bold"><?= $data['nama'] ?></td>
						<td class="val-preference"><?= $data['nilai'] ?></td>
						<td>
							<?php if($no == 1): ?>
								<span class="badge badge-rank-1 py-2 px-3 shadow-sm" style="background-color: #F0A868 !important;">
									<i class="fas fa-crown mr-1"></i> Pegawai Terbaik (Juara 1)
								</span>
							<?php elseif($no == 2): ?>
								<span class="badge badge-secondary py-2 px-3 shadow-sm" style="background-color: #7C9A4A !important; color: #fff;">
									<i class="fas fa-medal mr-1"></i> Peringkat 2
								</span>
							<?php elseif($no == 3): ?>
								<span class="badge badge-secondary py-2 px-3 shadow-sm" style="background-color: #5A7A2E !important; color: #fff;">
									<i class="fas fa-award mr-1"></i> Peringkat 3
								</span>
							<?php else: ?>
								<span class="badge badge-light border py-1 px-3" style="font-size: 0.85rem; border-radius: 20px;">
									Peringkat <?= $no; ?>
								</span>
							<?php endif; ?>
						</td>
					</tr>
					<?php
						}
						if($no == 0):
					?>
					<tr>
						<td colspan="4" class="text-center text-muted py-3">
							Belum ada hasil perhitungan untuk periode ini. Jalankan menu <a href="perhitungan.php">Data Perhitungan</a> dahulu.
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
}
else {
	header('Location: login.php');
}
?>