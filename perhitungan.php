<?php
require_once('includes/init.php');

$user_role = get_role();
if($user_role == 'admin') {

$page = "Perhitungan";
require_once('template/header.php');

$periode_aktif = get_periode_aktif($koneksi);

if(!$periode_aktif) {
?>
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-calculator"></i> Data Perhitungan</h1>
	</div>
	<div class="alert alert-warning">
		Belum ada periode. Silakan <a href="list-periode.php">buat periode</a> terlebih dahulu sebelum menghitung.
	</div>
<?php
	require_once('template/footer.php');
	exit();
}

if(!alternatif_sudah_periode($koneksi)) {
?>
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-calculator"></i> Data Perhitungan</h1>
	</div>
	<div class="alert alert-warning">
		Data Alternatif belum dimigrasikan jadi per-periode. Silakan jalankan
		<a href="migrasi-alternatif.php"><b>Migrasi Data Alternatif</b></a> terlebih dahulu (sekali saja).
	</div>
<?php
	require_once('template/footer.php');
	exit();
}

$id_periode = $periode_aktif['id_periode'];

// Hanya hapus & ganti hasil untuk periode yang sedang aktif ini saja -
// hasil TOPSIS periode/bulan lain TIDAK ikut terhapus.
mysqli_query($koneksi,"DELETE FROM hasil WHERE id_periode = '$id_periode';");

$kriterias = array();
$q1 = mysqli_query($koneksi,"SELECT * FROM kriteria WHERE id_periode = '$id_periode' ORDER BY LENGTH(kode_kriteria) ASC, kode_kriteria ASC");			
while($krit = mysqli_fetch_array($q1)){
	$kriterias[$krit['id_kriteria']]['id_kriteria'] = $krit['id_kriteria'];
	$kriterias[$krit['id_kriteria']]['kode_kriteria'] = $krit['kode_kriteria'];
	$kriterias[$krit['id_kriteria']]['nama'] = $krit['nama'];
	$kriterias[$krit['id_kriteria']]['type'] = $krit['type'];
	$kriterias[$krit['id_kriteria']]['bobot'] = $krit['bobot'];
	$kriterias[$krit['id_kriteria']]['ada_pilihan'] = $krit['ada_pilihan'];
}

if(empty($kriterias)) {
?>
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">
			<i class="fas fa-fw fa-calculator"></i> Data Perhitungan
			<small class="text-muted">&mdash; Periode <?= nama_bulan($periode_aktif['bulan']) . ' ' . $periode_aktif['tahun']; ?></small>
		</h1>
	</div>
	<div class="alert alert-warning">
		Periode ini belum punya Data Kriteria. Silakan isi <a href="list-kriteria.php">Data Kriteria</a> terlebih dahulu.
	</div>
<?php
	require_once('template/footer.php');
	exit();
}

$alternatifs = array();
$q2 = mysqli_query($koneksi,"SELECT * FROM alternatif WHERE id_periode = '$id_periode'");			
while($alt = mysqli_fetch_array($q2)){
	$alternatifs[$alt['id_alternatif']]['id_alternatif'] = $alt['id_alternatif'];
	$alternatifs[$alt['id_alternatif']]['nama'] = $alt['nama'];
} 

//Matrix Keputusan (X)
$matriks_x = array();
$data_belum_lengkap = array();
foreach($kriterias as $kriteria):
	foreach($alternatifs as $alternatif):
		
		$id_alternatif = $alternatif['id_alternatif'];
		$id_kriteria = $kriteria['id_kriteria'];
		
		if($kriteria['ada_pilihan']==1){
			$q4 = mysqli_query($koneksi,"SELECT sub_kriteria.nilai FROM penilaian JOIN sub_kriteria WHERE penilaian.nilai=sub_kriteria.id_sub_kriteria AND penilaian.id_alternatif='$alternatif[id_alternatif]' AND penilaian.id_kriteria='$kriteria[id_kriteria]' AND penilaian.id_periode='$id_periode'");
			$data = mysqli_fetch_array($q4);
		}else{
			$q4 = mysqli_query($koneksi,"SELECT nilai FROM penilaian WHERE id_alternatif='$alternatif[id_alternatif]' AND id_kriteria='$kriteria[id_kriteria]' AND id_periode='$id_periode'");
			$data = mysqli_fetch_array($q4);
		}
		
		// Jika data penilaian untuk kombinasi alternatif & kriteria ini belum diisi,
		// $data akan bernilai null. Catat sebagai data belum lengkap dan gunakan 0
		// sebagai nilai sementara agar perhitungan tidak menimbulkan warning/error.
		if($data === null){
			$data_belum_lengkap[] = $alternatif['nama'] . ' - ' . $kriteria['kode_kriteria'];
			$nilai = 0;
		}else{
			$nilai = $data['nilai'];
		}
		
		$matriks_x[$id_kriteria][$id_alternatif] = $nilai;
	endforeach;
endforeach;

//Matriks Ternormalisasi (R)
$matriks_r = array();
foreach($matriks_x as $id_kriteria => $penilaians):
	
	$jumlah_kuadrat = 0;
	foreach($penilaians as $penilaian):
		$jumlah_kuadrat += pow($penilaian, 2);
	endforeach;
	$akar_kuadrat = sqrt($jumlah_kuadrat);
	
	foreach($penilaians as $id_alternatif => $penilaian):
		// Jika akar_kuadrat = 0 (misalnya kriteria baru yang semua nilainya masih 0
		// karena belum diisi), hasil normalisasi diset 0 agar tidak division by zero.
		$matriks_r[$id_kriteria][$id_alternatif] = ($akar_kuadrat > 0) ? ($penilaian / $akar_kuadrat) : 0;
	endforeach;
	
endforeach;

 //Matriks Y
$matriks_y = array();
foreach($kriterias as $kriteria):
	foreach($alternatifs as $alternatif):
		
		$bobot = $kriteria['bobot'];
		$id_alternatif = $alternatif['id_alternatif'];
		$id_kriteria = $kriteria['id_kriteria'];
		
		$nilai_r = $matriks_r[$id_kriteria][$id_alternatif];
		$matriks_y[$id_kriteria][$id_alternatif] = $bobot * $nilai_r;

	endforeach;
endforeach;

//Solusi Ideal Positif & Negarif
$solusi_ideal_positif = array();
$solusi_ideal_negatif = array();
foreach($kriterias as $kriteria):

	$id_kriteria = $kriteria['id_kriteria'];
	$type_kriteria = $kriteria['type'];
	
	$nilai_max = @(max($matriks_y[$id_kriteria]));
	$nilai_min = @(min($matriks_y[$id_kriteria]));
	
	if($type_kriteria == 'Benefit'):
		$s_i_p = $nilai_max;
		$s_i_n = $nilai_min;
	elseif($type_kriteria == 'Cost'):
		$s_i_p = $nilai_min;
		$s_i_n = $nilai_max;
	endif;
	
	$solusi_ideal_positif[$id_kriteria] = $s_i_p;
	$solusi_ideal_negatif[$id_kriteria] = $s_i_n;

endforeach;

//Jarak Ideal Positif & Negatif
$jarak_ideal_positif = array();
$jarak_ideal_negatif = array();
foreach($alternatifs as $alternatif):

	$id_alternatif = $alternatif['id_alternatif'];		
	$jumlah_kuadrat_jip = 0;
	$jumlah_kuadrat_jin = 0;
	
	// Mencari penjumlahan kuadrat
	foreach($matriks_y as $id_kriteria => $penilaians):
		
		$hsl_pengurangan_jip = $penilaians[$id_alternatif] - $solusi_ideal_positif[$id_kriteria];
		$hsl_pengurangan_jin = $penilaians[$id_alternatif] - $solusi_ideal_negatif[$id_kriteria];
		
		$jumlah_kuadrat_jip += pow($hsl_pengurangan_jip, 2);
		$jumlah_kuadrat_jin += pow($hsl_pengurangan_jin, 2);
	
	endforeach;
	
	// Mengakarkan hasil penjumlahan kuadrat
	$akar_kuadrat_jip = sqrt($jumlah_kuadrat_jip);
	$akar_kuadrat_jin = sqrt($jumlah_kuadrat_jin);
	
	// Memasukkan ke array matriks jip & jin
	$jarak_ideal_positif[$id_alternatif] = $akar_kuadrat_jip;
	$jarak_ideal_negatif[$id_alternatif] = $akar_kuadrat_jin;
	
endforeach;

//Kedekatan Relatif Terhadap Solusi Ideal (V)
$kedekatan_relatif = array();
foreach($alternatifs as $alternatif):

	$s_negatif = $jarak_ideal_negatif[$alternatif['id_alternatif']];
	$s_positif = $jarak_ideal_positif[$alternatif['id_alternatif']];	
	
	// Jika s_positif + s_negatif = 0 (mis. hanya ada 1 alternatif, atau semua
	// nilai kriteria masih identik/kosong), hasil preferensi diset 0 agar
	// tidak terjadi division by zero.
	$penyebut = $s_positif + $s_negatif;
	$nilai_v = ($penyebut > 0) ? ($s_negatif / $penyebut) : 0;
	
	$kedekatan_relatif[$alternatif['id_alternatif']]['id_alternatif'] = $alternatif['id_alternatif'];
	$kedekatan_relatif[$alternatif['id_alternatif']]['nama'] = $alternatif['nama'];
	$kedekatan_relatif[$alternatif['id_alternatif']]['nilai'] = $nilai_v;
	
endforeach;
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
		<i class="fas fa-fw fa-calculator"></i> Data Perhitungan
		<small class="text-muted">&mdash; Periode <?= nama_bulan($periode_aktif['bulan']) . ' ' . $periode_aktif['tahun']; ?></small>
	</h1>
</div>

<?php if(!empty($data_belum_lengkap)): ?>
<div class="alert alert-warning">
	<strong><i class="fas fa-exclamation-triangle"></i> Data penilaian belum lengkap!</strong>
	<p class="mb-2 mt-2">Kombinasi alternatif dan kriteria berikut belum memiliki nilai penilaian (sementara dihitung sebagai 0). Silakan lengkapi terlebih dahulu di menu <strong>Data Penilaian</strong> agar hasil perhitungan akurat:</p>
	<ul class="mb-0">
		<?php foreach($data_belum_lengkap as $item): ?>
			<li><?= htmlspecialchars($item) ?></li>
		<?php endforeach; ?>
	</ul>
</div>
<?php endif; ?>

<div class="card shadow mb-4">
    <!-- /.card-header -->
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-success"><i class="fa fa-table"></i> Matrix Keputusan (X)</h6>
    </div>

    <div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered" width="100%" cellspacing="0">
				<thead class="bg-success text-white">
					<tr align="center">
						<th width="5%" rowspan="2">No</th>
						<th>Nama Alternatif</th>
						<?php foreach ($kriterias as $kriteria): ?>
							<th><?= $kriteria['kode_kriteria'] ?></th>
						<?php endforeach ?>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach ($alternatifs as $alternatif): ?>
					<tr align="center">
						<td><?= $no; ?></td>
						<td align="left"><?= $alternatif['nama'] ?></td>
						<?php
						foreach ($kriterias as $kriteria):
							$id_alternatif = $alternatif['id_alternatif'];
							$id_kriteria = $kriteria['id_kriteria'];
							echo '<td>';
							echo $matriks_x[$id_kriteria][$id_alternatif];
							echo '</td>';
						endforeach
						?>
					</tr>
					<?php
						$no++;
						endforeach
					?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<div class="card shadow mb-4">
    <!-- /.card-header -->
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white"><i class="fa fa-table mr-2"></i> Bobot Preferensi Kriteria (W)</h6>
    </div>

    <div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered" width="100%" cellspacing="0">
				<thead class="bg-success text-white">
					<tr align="center">
						<?php foreach ($kriterias as $kriteria): ?>
						<th>
							<?= $kriteria['kode_kriteria'] ?> 
							<span class="badge <?= ($kriteria['type'] == 'Benefit') ? 'badge-benefit' : 'badge-cost'; ?> ml-1"><?= $kriteria['type'] ?></span>
						</th>
						<?php endforeach ?>
					</tr>
				</thead>
				<tbody>
					<tr align="center">
						<?php foreach ($kriterias as $kriteria): ?>
						<td>
							<span class="box-val-small"><?= $kriteria['bobot']; ?></span>
						</td>
						<?php endforeach ?>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
</div>

<div class="card shadow mb-4">
    <!-- /.card-header -->
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white"><i class="fa fa-table mr-2"></i> Matriks Ternormalisasi (R)</h6>
    </div>

    <div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered" width="100%" cellspacing="0">
				<thead class="bg-success text-white">
					<tr align="center">
						<th width="5%" rowspan="2">No</th>
						<th>Nama Alternatif</th>
						<?php foreach ($kriterias as $kriteria): ?>
							<th><?= $kriteria['kode_kriteria'] ?></th>
						<?php endforeach ?>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach ($alternatifs as $alternatif): ?>
					<tr align="center">
						<td><?= $no; ?></td>
						<td align="left"><?= $alternatif['nama'] ?></td>
						<?php						
						foreach($kriterias as $kriteria):
							$id_alternatif = $alternatif['id_alternatif'];
							$id_kriteria = $kriteria['id_kriteria'];
							echo '<td class="font-weight-bold" style="color: #3D3D3D;">';
							echo number_format($matriks_r[$id_kriteria][$id_alternatif], 4);
							echo '</td>';
						endforeach;
						?>
					</tr>
					<?php
						$no++;
						endforeach
					?>
				</tbody>
			</table>
		</div>
	</div>
</div>


<div class="card shadow mb-4">
    <!-- /.card-header -->
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white"><i class="fa fa-table mr-2"></i> Matriks Ternormalisasi Terbobot (Y)</h6>
    </div>

    <div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered" width="100%" cellspacing="0">
				<thead class="bg-success text-white">
					<tr align="center">
						<th width="5%" rowspan="2">No</th>
						<th>Nama Alternatif</th>
						<?php foreach ($kriterias as $kriteria): ?>
							<th><?= $kriteria['kode_kriteria'] ?></th>
						<?php endforeach ?>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach ($alternatifs as $alternatif): ?>
					<tr align="center">
						<td><?= $no; ?></td>
						<td align="left"><?= $alternatif['nama'] ?></td>
						<?php						
						foreach($kriterias as $kriteria):
							$id_alternatif = $alternatif['id_alternatif'];
							$id_kriteria = $kriteria['id_kriteria'];
							echo '<td class="font-weight-bold" style="color: #3D3D3D;">';
							echo number_format($matriks_y[$id_kriteria][$id_alternatif], 4);
							echo '</td>';
						endforeach;
						?>
					</tr>
					<?php
						$no++;
						endforeach
					?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<div class="card shadow mb-4">
    <!-- /.card-header -->
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white"><i class="fa fa-table mr-2"></i> Solusi Ideal Positif (A+) & Negatif (A-)</h6>
    </div>

    <div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered mb-3" width="100%" cellspacing="0">
				<thead class="bg-success text-white">
					<tr align="center">
						<th width="20%">Solusi Ideal</th>
						<?php foreach($kriterias as $kriteria ): ?>
							<th><?php echo $kriteria['kode_kriteria']; ?></th>
						<?php endforeach; ?>
					</tr>
				</thead>
				<tbody>
					<tr align="center">
						<td class="font-weight-bold text-success">Positif (A+)</td>
						<?php foreach($kriterias as $kriteria ): ?>
							<td><span class="box-val-small"><?= number_format($solusi_ideal_positif[$kriteria['id_kriteria']], 4); ?></span></td>
						<?php endforeach; ?>
					</tr>	
					<tr align="center">
						<td class="font-weight-bold text-danger">Negatif (A-)</td>
						<?php foreach($kriterias as $kriteria ): ?>
							<td><span class="box-val-small"><?= number_format($solusi_ideal_negatif[$kriteria['id_kriteria']], 4); ?></span></td>
						<?php endforeach; ?>
					</tr>					
				</tbody>
			</table>
		</div>
	</div>
</div>

<div class="card shadow mb-4">
    <!-- /.card-header -->
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white"><i class="fa fa-table mr-2"></i> Jarak Ideal Positif (S<sub>i</sub>+) & Negatif (S<sub>i</sub>-)</h6>
    </div>

    <div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered" width="100%" cellspacing="0">
				<thead class="bg-success text-white">
					<tr align="center">
						<th width="5%">No</th>
						<th>Nama Alternatif</th>
						<th width="35%">Jarak Ideal Positif (D+)</th>
						<th width="35%">Jarak Ideal Negatif (D-)</th>
					</tr>
				</thead>
				<tbody>
				<?php 
				$no=1;
				foreach($alternatifs as $alternatif ): 
					$id_alternatif = $alternatif['id_alternatif'];
				?>
					<tr align="center">
						<td><?php echo $no; ?></td>
						<td align="left"><?php echo $alternatif['nama']; ?></td>
						<td><span class="box-val-small"><?= number_format($jarak_ideal_positif[$id_alternatif], 4); ?></span></td>
						<td><span class="box-val-small"><?= number_format($jarak_ideal_negatif[$id_alternatif], 4); ?></span></td>
					</tr>
				<?php 
				$no++;
				endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Output Tahapan Keputusan (Oranye Utama) -->
<div class="card shadow mb-4">
    <!-- /.card-header -->
    <div class="card-header card-header-orange py-3">
        <h6 class="m-0 font-weight-bold text-white"><i class="fa fa-chart-line mr-2"></i> Kedekatan Relatif Terhadap Solusi Ideal / Nilai Preferensi (V<sub>i</sub>)</h6>
    </div>

    <div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered align-items-center" width="100%" cellspacing="0">
				<thead class="bg-orange-header text-white">
					<tr align="center">
						<th width="8%">No</th>
						<th>Nama Alternatif (Pegawai)</th>
						<th width="30%">Nilai Preferensi (V<sub>i</sub>)</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$no=1;
					foreach($kedekatan_relatif as $alternatif ): ?>
						<tr align="center">
							<td><?php echo $no; ?></td>
							<td align="left" class="font-weight-bold"><?php echo $alternatif['nama']; ?></td>
							<td class="val-preference"><?php echo number_format($alternatif['nilai'], 4); ?></td>											
						</tr>
					<?php 
					$no++;
					mysqli_query($koneksi,"INSERT INTO hasil (id_periode, id_alternatif, nilai) VALUES ('$id_periode', '$alternatif[id_alternatif]', '$alternatif[nilai]')");
					endforeach; ?>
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