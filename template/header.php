<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>APERTA | <?php echo $page; ?></title>

  <!-- Custom fonts for this template-->
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
  <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
  <link href="assets/css/custom-theme.css" rel="stylesheet">
  <script src="assets/vendor/jquery/jquery.min.js"></script>
  <link rel="shortcut icon" href="assets/img/New-logo-cropped.png" type="image/png">
  <link rel="icon" href="assets/img/New-logo-cropped.png" type="image/png">

</head>
<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <div class="sidebar-brand-icon sidebar-brand-icon-logo">
          <img src="assets/img/New-logo-cropped.png" alt="APERTA">
        </div>
        <div class="sidebar-brand-text mx-3">APERTA</div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - Dashboard -->
      <li class="nav-item <?php if($page == "Dashboard"){echo "active";} ?>">
        <a class="nav-link" data-toggle="tooltip" data-placement="right" title="Dashboard" href="index.php">
          <i class="fas fa-fw fa-home"></i>
          <span>Dashboard</span></a>
      </li>
	  
	  <?php
	  $user_role = get_role();
	  if($user_role == 'admin') {
	  ?>
	  <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Heading -->
      <div class="sidebar-heading">
        Master Data
      </div>

	  
	  <li class="nav-item <?php if($page == "Periode"){echo "active";} ?>">
        <a class="nav-link" data-toggle="tooltip" data-placement="right" title="Data Periode" href="list-periode.php">
          <i class="fas fa-fw fa-calendar-alt"></i>
          <span>Data Periode</span></a>
      </li>
	  
	  <li class="nav-item <?php if($page == "Kriteria"){echo "active";} ?>">
        <a class="nav-link" data-toggle="tooltip" data-placement="right" title="Data Kriteria" href="list-kriteria.php">
          <i class="fas fa-fw fa-cube"></i>
          <span>Data Kriteria</span></a>
      </li>
	  
	  <li class="nav-item <?php if($page == "Sub Kriteria"){echo "active";} ?>">
        <a class="nav-link" data-toggle="tooltip" data-placement="right" title="Data Sub Kriteria" href="list-sub-kriteria.php">
          <i class="fas fa-fw fa-cubes"></i>
          <span>Data Sub Kriteria</span></a>
      </li>
	  
	  <li class="nav-item <?php if($page == "Alternatif"){echo "active";} ?>">
        <a class="nav-link" data-toggle="tooltip" data-placement="right" title="Data Alternatif" href="list-alternatif.php">
          <i class="fas fa-fw fa-users"></i>
          <span>Data Alternatif</span></a>
      </li>
	  
	  <li class="nav-item <?php if($page == "Penilaian"){echo "active";} ?>">
        <a class="nav-link" data-toggle="tooltip" data-placement="right" title="Data Penilaian" href="list-penilaian.php">
          <i class="fas fa-fw fa-edit"></i>
          <span>Data Penilaian</span></a>
      </li>
	  
	  <li class="nav-item <?php if($page == "Perhitungan"){echo "active";} ?>">
        <a class="nav-link" data-toggle="tooltip" data-placement="right" title="Data Perhitungan" href="perhitungan.php">
          <i class="fas fa-fw fa-calculator"></i>
          <span>Data Perhitungan</span></a>
      </li>	
	  
	  <li class="nav-item <?php if($page == "Hasil"){echo "active";} ?>">
        <a class="nav-link" data-toggle="tooltip" data-placement="right" title="Data Hasil Akhir" href="hasil.php">
          <i class="fas fa-fw fa-chart-area"></i>
          <span>Data Hasil Akhir</span></a>
      </li>	
	  
	  <!-- Divider -->
      <hr class="sidebar-divider">
	  
	  <!-- Heading -->
      <div class="sidebar-heading">
        Master User
      </div>

	  
	  <li class="nav-item <?php if($page == "User"){echo "active";} ?>">
        <a class="nav-link" data-toggle="tooltip" data-placement="right" title="Data User" href="list-user.php">
          <i class="fas fa-fw fa-users-cog"></i>
          <span>Data User</span></a>
      </li>	
	  
	  <li class="nav-item <?php if($page == "Profile"){echo "active";} ?>">
        <a class="nav-link" data-toggle="tooltip" data-placement="right" title="Data Profile" href="list-profile.php">
          <i class="fas fa-fw fa-user"></i>
          <span>Data Profile</span></a>
      </li>	
	  
	  <?php
	  }elseif($user_role == 'user') {
	  ?>
	  
	  <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Heading -->
      <div class="sidebar-heading">
        Master Data
      </div>
	  
	  <li class="nav-item <?php if($page == "Hasil"){echo "active";} ?>">
        <a class="nav-link" data-toggle="tooltip" data-placement="right" title="Data Hasil Akhir" href="hasil.php">
          <i class="fas fa-fw fa-chart-area"></i>
          <span>Data Hasil Akhir</span></a>
      </li>	
	  
	  <!-- Divider -->
      <hr class="sidebar-divider">
	  
	  <!-- Heading -->
      <div class="sidebar-heading">
        Master User
      </div>
	  
	  <li class="nav-item <?php if($page == "Profile"){echo "active";} ?>">
        <a class="nav-link" data-toggle="tooltip" data-placement="right" title="Data Profile" href="list-profile.php">
          <i class="fas fa-fw fa-user"></i>
          <span>Data Profile</span></a>
      </li>	
	  
	  <?php
	  }
	  ?>

      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block">

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <!-- Sidebar Toggle (Topbar) -->
		  <button id="sidebarToggleTop" class="btn text-success d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>

          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">

			<?php
			$user_role_topbar = get_role();
			$periode_aktif_topbar = $user_role_topbar ? get_periode_aktif($koneksi) : null;
			?>
			<?php if($periode_aktif_topbar): ?>
			<!-- Nav Item - Pemilih Periode -->
			<li class="nav-item dropdown no-arrow mx-1">
				<a class="nav-link dropdown-toggle" href="#" id="periodeDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fas fa-calendar-alt text-success"></i>
					<span class="text-gray-700 small font-weight-bold d-none d-sm-inline ml-1">
						Periode: <?= nama_bulan($periode_aktif_topbar['bulan']) . ' ' . $periode_aktif_topbar['tahun']; ?>
					</span>
					<span class="text-gray-700 small font-weight-bold d-inline d-sm-none ml-1">
						<?= substr(nama_bulan($periode_aktif_topbar['bulan']), 0, 3) . ' ' . $periode_aktif_topbar['tahun']; ?>
					</span>
				</a>
				<div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="periodeDropdown">
					<h6 class="dropdown-header">Ganti Periode</h6>
					<?php
					$qp_topbar = mysqli_query($koneksi, "SELECT * FROM periode ORDER BY tahun DESC, bulan DESC");
					if($qp_topbar):
						while($p_topbar = mysqli_fetch_array($qp_topbar)):
							$tujuan = urlencode(basename($_SERVER['PHP_SELF']) . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : ''));
					?>
						<a class="dropdown-item <?php if($p_topbar['id_periode'] == $periode_aktif_topbar['id_periode']) echo 'active'; ?>" href="ganti-periode.php?id=<?= $p_topbar['id_periode']; ?>&kembali=<?= $tujuan; ?>">
							<?= nama_bulan($p_topbar['bulan']) . ' ' . $p_topbar['tahun']; ?>
							<?php if($p_topbar['id_periode'] == $periode_aktif_topbar['id_periode']): ?>
								<i class="fas fa-check text-success ml-1"></i>
							<?php endif; ?>
						</a>
					<?php
						endwhile;
					endif;
					?>
					<?php if($user_role_topbar == 'admin'): ?>
						<div class="dropdown-divider"></div>
						<a class="dropdown-item" href="list-periode.php"><i class="fas fa-cog mr-1"></i> Kelola Periode</a>
					<?php endif; ?>
				</div>
			</li>
			<?php endif; ?>

            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="text-uppercase mr-2 d-none d-lg-inline text-gray-600 small">
					<?php
					echo $_SESSION['username'];
					?>
				</span>
                <img class="img-profile rounded-circle" src="assets/img/user.png">
              </a>
              <!-- Dropdown - User Information -->
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="list-profile.php">
                  <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                  Profile
                </a>
				<div class="dropdown-divider"></div>
				<a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                  <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                  Logout
                </a>
              </div>
            </li>

          </ul>

        </nav>
        <!-- End of Topbar -->
		
		<div class="container-fluid">