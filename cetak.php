<?php
require_once('includes/init.php');

$user_role = get_role();
if($user_role == 'admin' || $user_role == 'user') {

// Nomor laporan otomatis, format resmi: <tanggal>/LAP-SPK/APERTA/<bulan romawi>/<tahun>
function angka_ke_romawi($bulan) {
	$romawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
	return $romawi[$bulan - 1];
}
$nomor_laporan = date('d') . '/LAP-SPK/APERTA/' . angka_ke_romawi((int)date('m')) . '/' . date('Y');

// Periode yang sedang aktif - laporan cetak mengikuti periode ini
$periode_aktif = get_periode_aktif($koneksi);
$id_periode_aktif = $periode_aktif ? $periode_aktif['id_periode'] : 0;
$label_periode = $periode_aktif ? (nama_bulan($periode_aktif['bulan']) . ' ' . $periode_aktif['tahun']) : '-';

// Jumlah alternatif (pegawai) yang dinilai — HANYA untuk periode yang sedang aktif,
// bukan dijumlah dari semua periode yang ada.
$jml_alternatif = 0;
if(alternatif_sudah_periode($koneksi)) {
	$q_jml = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM alternatif WHERE id_periode = '$id_periode_aktif'");
	if($q_jml){
		$row_jml = mysqli_fetch_array($q_jml);
		$jml_alternatif = $row_jml['jml'];
	}
}

$dicetak_oleh = isset($_SESSION['username']) ? $_SESSION['username'] : '-';
?>	

<!DOCTYPE html>
<html>
	<head>
		<title>Laporan Hasil Perankingan - APERTA</title>
		<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet" />
		<style>
			@page {
				size: A4 portrait;
				margin: 1.8cm 1.5cm;
			}
			* {
				box-sizing: border-box;
			}
			body {
				font-family: 'Plus Jakarta Sans', Arial, sans-serif;
				color: #222;
				margin: 0;
				padding: 0;
				background: #ffffff;
			}
			.lembar-laporan {
				width: 100%;
				max-width: 800px;
				margin: 0 auto;
			}

			/* Kop Surat */
			.kop-surat {
				display: flex;
				align-items: center;
				gap: 16px;
				padding-bottom: 12px;
			}
			.kop-surat img {
				width: 62px;
				height: 62px;
				flex-shrink: 0;
			}
			.kop-surat-text {
				flex: 1;
				text-align: center;
			}
			.kop-surat-text h1 {
				margin: 0;
				color: #1a1a1a;
				font-weight: 800;
				font-size: 1.15rem;
				letter-spacing: 0.3px;
				text-transform: uppercase;
			}
			.kop-surat-text h2 {
				margin: 2px 0 0 0;
				color: #1a1a1a;
				font-weight: 800;
				font-size: 1.05rem;
				text-transform: uppercase;
			}
			.kop-surat-text p {
				margin: 4px 0 0 0;
				color: #444;
				font-style: italic;
				font-size: 0.88rem;
			}
			.kop-garis {
				border: none;
				border-top: 3px solid #1a1a1a;
				margin: 0 0 20px 0;
			}

			/* Judul Laporan */
			.judul-laporan {
				text-align: center;
				margin-bottom: 22px;
			}
			.judul-laporan h3 {
				margin: 0;
				font-size: 1.05rem;
				font-weight: 800;
				text-transform: uppercase;
				text-decoration: underline;
				color: #1a1a1a;
			}
			.judul-laporan p {
				margin: 4px 0 0 0;
				font-size: 0.88rem;
				color: #444;
			}

			/* Info Meta */
			.info-meta {
				margin-bottom: 18px;
				font-size: 0.9rem;
			}
			.info-meta table {
				border-collapse: collapse;
			}
			.info-meta td {
				border: none;
				padding: 2px 0;
				font-size: 0.9rem;
			}
			.info-meta td.label {
				width: 130px;
				color: #333;
			}
			.info-meta td.titik-dua {
				width: 15px;
			}

			/* Tabel Hasil */
			table.tabel-hasil {
				width: 100%;
				border-collapse: collapse;
				margin-top: 10px;
			}
			table.tabel-hasil thead {
				display: table-header-group;
			}
			table.tabel-hasil tr {
				page-break-inside: avoid;
			}
			table.tabel-hasil th {
				background-color: #f0f0f0 !important;
				color: #1a1a1a !important;
				font-weight: 700;
				padding: 8px 10px;
				font-size: 0.88rem;
				border: 1px solid #999;
				-webkit-print-color-adjust: exact;
				print-color-adjust: exact;
			}
			table.tabel-hasil td {
				padding: 7px 10px;
				border: 1px solid #999;
				font-size: 0.88rem;
			}
			table.tabel-hasil tr.rank-1-row td {
				font-weight: 800;
			}

			.catatan-kaki {
				margin-top: 10px;
				font-size: 0.78rem;
				font-style: italic;
				color: #555;
			}

			/* Blok Tanda Tangan */
			.blok-ttd {
				margin-top: 55px;
				text-align: right;
				font-size: 0.9rem;
				page-break-inside: avoid;
			}
			.blok-ttd .ruang-ttd {
				height: 70px;
			}

			/* Footer Disclaimer */
			.footer-disclaimer {
				margin-top: 45px;
				padding-top: 10px;
				border-top: 1px solid #ccc;
				font-size: 0.75rem;
				color: #777;
				text-align: center;
				page-break-inside: avoid;
			}

			@media print {
				.lembar-laporan {
					max-width: 100%;
				}
			}

			/* Kalau laporan ini dibuka langsung di layar HP (bukan lewat dialog
			   print), beri sedikit padding & kecilkan kolom label supaya tidak
			   mepet/terpotong di layar sempit. */
			@media screen and (max-width: 480px) {
				.lembar-laporan {
					padding: 0 12px;
				}
				.info-meta td.label {
					width: 92px;
					font-size: 0.82rem;
				}
				.info-meta td {
					font-size: 0.82rem;
				}
				.kop-surat {
					gap: 10px;
				}
			}
		</style>
	</head>
<body onload="window.print();">

<div class="lembar-laporan">
	<div class="kop-surat">
		<img src="assets/img/New-logo-cropped.png" alt="Logo APERTA">
		<div class="kop-surat-text">
			<h1>APERTA</h1>
			<h2>Sistem Pendukung Keputusan Pemilihan Pegawai Terbaik</h2>
			<p>Aplikasi Penilaian Kinerja Pegawai &mdash; Metode TOPSIS</p>
		</div>
	</div>
	<hr class="kop-garis">

	<div class="judul-laporan">
		<h3>Laporan Hasil Perankingan Pegawai Terbaik</h3>
		<p>Metode Technique for Order Preference by Similarity to Ideal Solution (TOPSIS)</p>
		<p><b>Periode Penilaian: <?= htmlspecialchars($label_periode); ?></b></p>
	</div>

	<div class="info-meta">
		<table>
			<tr>
				<td class="label">Nomor Laporan</td>
				<td class="titik-dua">:</td>
				<td><?= $nomor_laporan; ?></td>
			</tr>
			<tr>
				<td class="label">Periode Penilaian</td>
				<td class="titik-dua">:</td>
				<td><?= htmlspecialchars($label_periode); ?></td>
			</tr>
			<tr>
				<td class="label">Tanggal Cetak</td>
				<td class="titik-dua">:</td>
				<td><?= date('d-m-Y H:i'); ?> WIB</td>
			</tr>
			<tr>
				<td class="label">Dicetak Oleh</td>
				<td class="titik-dua">:</td>
				<td><?= htmlspecialchars($dicetak_oleh); ?></td>
			</tr>
			<tr>
				<td class="label">Jumlah Alternatif</td>
				<td class="titik-dua">:</td>
				<td><?= $jml_alternatif; ?> pegawai</td>
			</tr>
		</table>
	</div>

	<table class="tabel-hasil">
		<thead>
			<tr align="center">
				<th width="8%">No</th>
				<th>Nama Alternatif / Pegawai</th>
				<th width="20%">Nilai Preferensi</th>
				<th width="15%">Peringkat</th>
			</tr>
		</thead>
		<tbody>
			<?php 
				$no=0;
				$query = mysqli_query($koneksi,"SELECT * FROM hasil JOIN alternatif ON hasil.id_alternatif=alternatif.id_alternatif WHERE hasil.id_periode='$id_periode_aktif' ORDER BY hasil.nilai DESC");
				while($data = mysqli_fetch_array($query)){
				$no++;
			?>
			<tr <?php if($no==1) echo 'class="rank-1-row"'; ?>>
				<td align="center"><?= $no; ?></td>
				<td align="left"><?= $data['nama'] ?></td>
				<td align="center"><?= number_format($data['nilai'], 6, ',', '.'); ?></td>
				<td align="center"><?= $no; ?></td>
			</tr>
			<?php
				}
			?>
		</tbody>
	</table>

	<p class="catatan-kaki">* Peringkat diurutkan berdasarkan nilai preferensi (Vi) tertinggi ke terendah hasil perhitungan metode TOPSIS.</p>

	<div class="blok-ttd">
		<p>.........................................., <?= date('d F Y'); ?></p>
		<p>Mengetahui,</p>
		<div class="ruang-ttd"></div>
		<p>( .............................................. )</p>
		<p>Pimpinan / Manajemen</p>
	</div>

	<div class="footer-disclaimer">
		Dokumen ini dihasilkan secara otomatis oleh Sistem APERTA dan sah tanpa tanda tangan basah untuk keperluan internal.
	</div>
</div>

</body>
</html>

<?php
}
else {
	header('Location: login.php');
}
?>
