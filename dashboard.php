<?php
require_once('includes/init.php');

$user_role = get_role();
if($user_role == 'admin' || $user_role == 'user') {
$page = "Dashboard";
require_once('template/header.php');

$periode_aktif = get_periode_aktif($koneksi);
?>

<div class="mb-4">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-home text-danger"></i> Dashboard</h1>
    </div>

    <!-- Welcome Banner -->
    <div class="card mb-4 border-0 shadow-sm" style="background: linear-gradient(135deg, #5A7A2E 0%, #7C9A4A 100%); color: #ffffff; border-radius: 16px;">
        <div class="card-body p-4">
            <div class="d-flex align-items-center">
                <div class="mr-3 d-none d-md-block">
                    <div style="width: 56px; height: 56px; background: rgba(255,255,255,0.18); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-circle fa-2x text-white"></i>
                    </div>
                </div>
                <div>
                    <h4 class="font-weight-bold mb-1" style="font-weight: 800;">Selamat Datang, <span class="text-uppercase"><?php echo $_SESSION['username']; ?></span>!</h4>
                    <p class="mb-0 text-white-50" style="font-size: 0.95rem;">
                        Anda masuk sebagai <b class="text-white text-uppercase"><?php echo $user_role; ?></b>. Silakan pilih menu di bawah ini untuk mengoperasikan sistem SPK TOPSIS.
						<?php if($periode_aktif): ?>
							<br>Periode aktif saat ini: <b class="text-white"><?= nama_bulan($periode_aktif['bulan']) . ' ' . $periode_aktif['tahun']; ?></b>
							<?php if($user_role == 'admin'): ?>
								&mdash; <a href="list-periode.php" class="text-white" style="text-decoration: underline;">ganti periode</a>
							<?php endif; ?>
						<?php else: ?>
							<?php if($user_role == 'admin'): ?>
								<br><b class="text-white">Belum ada periode aktif</b> &mdash; <a href="list-periode.php" class="text-white" style="text-decoration: underline;">buat periode dahulu</a>
							<?php else: ?>
								<br><b class="text-white">Belum ada periode aktif</b> &mdash; silakan hubungi admin.
							<?php endif; ?>
						<?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

	<?php
	if($user_role == 'admin') {
	?>
    <!-- Content Row (Proses & Hasil TOPSIS) -->
    <div class="row">
        <!-- Data Periode (Input) -->
        <div class="col-xl-4 col-md-6 mb-4">
            <a href="list-periode.php" class="text-decoration-none">
                <div class="card stat-card-modern border-left-success h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #5A7A2E;">Input & Tahapan Proses</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Data Periode</div>
                            </div>
                            <div class="col-auto">
                                <div class="stat-card-icon bg-green-dark">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Data Kriteria (Input) -->
        <div class="col-xl-4 col-md-6 mb-4">
            <a href="list-kriteria.php" class="text-decoration-none">
                <div class="card stat-card-modern border-left-success h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #5A7A2E;">Input & Tahapan Proses</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Data Kriteria</div>
                            </div>
                            <div class="col-auto">
                                <div class="stat-card-icon bg-green-dark">
                                    <i class="fas fa-cube"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
		
        <!-- Data Sub Kriteria (Input) -->
		<div class="col-xl-4 col-md-6 mb-4">
            <a href="list-sub-kriteria.php" class="text-decoration-none">
                <div class="card stat-card-modern border-left-success h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #5A7A2E;">Input & Tahapan Proses</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Data Sub Kriteria</div>
                            </div>
                            <div class="col-auto">
                                <div class="stat-card-icon bg-green-olive">
                                    <i class="fas fa-cubes"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
		
        <!-- Data Alternatif (Input) -->
		<div class="col-xl-4 col-md-6 mb-4">
            <a href="list-alternatif.php" class="text-decoration-none">
                <div class="card stat-card-modern border-left-success h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #5C8A3A;">Input & Data Pegawai</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Data Alternatif</div>
                            </div>
                            <div class="col-auto">
                                <div class="stat-card-icon bg-green-medium">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
		
        <!-- Data Penilaian (Proses) -->
		<div class="col-xl-4 col-md-6 mb-4">
            <a href="list-penilaian.php" class="text-decoration-none">
                <div class="card stat-card-modern border-left-info h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #7C9A4A;">Input Matriks Penilaian</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Data Penilaian</div>
                            </div>
                            <div class="col-auto">
                                <div class="stat-card-icon bg-green-olive">
                                    <i class="fas fa-edit"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Data Perhitungan (Proses) -->
        <div class="col-xl-4 col-md-6 mb-4">
            <a href="perhitungan.php" class="text-decoration-none">
                <div class="card stat-card-modern border-left-info h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #5A7A2E;">Perhitungan Matriks TOPSIS</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Data Perhitungan</div>
                            </div>
                            <div class="col-auto">
                                <div class="stat-card-icon bg-green-dark">
                                    <i class="fas fa-calculator"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
		
        <!-- Data Hasil Akhir (Output / Keputusan - Oranye Utama) -->
		<div class="col-xl-4 col-md-6 mb-4">
            <a href="hasil.php" class="text-decoration-none">
                <div class="card stat-card-modern border-left-warning h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #E8720C;">Output & Pegawai Terbaik</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Data Hasil Akhir</div>
                            </div>
                            <div class="col-auto">
                                <div class="stat-card-icon bg-orange-main">
                                    <i class="fas fa-award"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
	<?php
	}elseif($user_role == 'user') {
	?>
	<!-- Content Row -->
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <a href="index.php" class="text-decoration-none">
                <div class="card stat-card-modern border-left-success h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #5A7A2E;">Navigasi</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Dashboard</div>
                            </div>
                            <div class="col-auto">
                                <div class="stat-card-icon bg-green-dark">
                                    <i class="fas fa-home"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
		
		<div class="col-xl-4 col-md-6 mb-4">
            <a href="hasil.php" class="text-decoration-none">
                <div class="card stat-card-modern border-left-warning h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #E8720C;">Output & Hasil Akhir</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Data Hasil Akhir</div>
                            </div>
                            <div class="col-auto">
                                <div class="stat-card-icon bg-orange-main">
                                    <i class="fas fa-chart-area"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
		
		<div class="col-xl-4 col-md-6 mb-4">
            <a href="list-profile.php" class="text-decoration-none">
                <div class="card stat-card-modern border-left-info h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #7C9A4A;">Akun</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Data Profile</div>
                            </div>
                            <div class="col-auto">
                                <div class="stat-card-icon bg-green-olive">
                                    <i class="fas fa-user font-weight-bold"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
	</div>
	<?php
	}
	?>
</div>

<?php
require_once('template/footer.php');
}else {
	header('Location: login.php');
}
?>
