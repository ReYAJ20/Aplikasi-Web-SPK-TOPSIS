<?php
require_once('includes/init.php');

$errors = array();
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if(isset($_POST['submit'])):
	
	// Validasi
	if(!$username) {
		$errors[] = 'Username tidak boleh kosong';
	}
	if(!$password) {
		$errors[] = 'Password tidak boleh kosong';
	}
	
	if(empty($errors)):
		$query = mysqli_query($koneksi,"SELECT * FROM user WHERE username = '$username'");
		$cek = mysqli_num_rows($query);
		$data = mysqli_fetch_array($query);
		
		if($cek > 0){
			$hashed_password = sha1($password);
			if($data['password'] === $hashed_password) {
				$_SESSION["user_id"] = $data["id_user"];
				$_SESSION["username"] = $data["username"];
				$_SESSION["role"] = $data["role"];
				redirect_to("dashboard.php");
			} else {
				$errors[] = 'Username atau password salah!';
			}
		} else {
			$errors[] = 'Username atau password salah!';
		}
		
	endif;

endif;	
?>


<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Sistem Pendukung Keputusan Metode TOPSIS - Pemilihan Pegawai Terbaik" />
        <meta name="author" content="" />

        <title>APERTA</title>

        <!-- Custom fonts for this template-->
        <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Custom styles for this template-->
        <link href="assets/css/sb-admin-2.min.css" rel="stylesheet" />
        <link href="assets/css/custom-theme.css" rel="stylesheet" />
        <link rel="shortcut icon" href="assets/img/New-logo-cropped.png" type="image/png">
        <link rel="icon" href="assets/img/New-logo-cropped.png" type="image/png">
    </head>

    <body class="login-bg">
        <div class="login-split">

            <!-- Panel Kiri: Hero (foto, logo, tagline, tentang TOPSIS) -->
            <div class="login-split-left">
                <div class="bg-photo bg-photo-single"></div>
                <div class="bg-color-overlay"></div>
                <div class="blob-orange"></div>
                <div class="blob-green"></div>

                <div class="hero-content fade-in-content">
                    <!-- <div class="mb-3">
                        <span class="feature-tag">
                            <i class="fas fa-shield-alt text-warning mr-2"></i> Sistem Informasi Keputusan Official
                        </span>
                    </div> -->

                    <!-- <span class="hero-logo-badge mb-1"> -->
                        <img src="assets/img/New-logo-APERTA-cropped.png" alt="Logo APERTA" class="hero-logo-img" />
                    <!-- </span> -->

                    <p class="hero-tagline mb-2">
                        <span class="tagline-word tagline-green">Kinerja Terukur,
                            <svg class="tagline-swash" viewBox="0 0 120 14" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M2,9 Q60,2 118,8" />
                            </svg>
                        </span>
                        <span class="tagline-word tagline-orange">Aparatur Unggul.
                            <svg class="tagline-swash" viewBox="0 0 120 14" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M2,9 Q60,2 118,8" />
                            </svg>
                        </span>
                    </p>

                    <hr class="hero-divider">

                    <div class="topsis-toggle-wrap">
                        <a href="#tentang-topsis" class="btn-hero btn-hero-outline" data-toggle="collapse" data-target="#tentang-topsis" aria-expanded="false" aria-controls="tentang-topsis">
                            <i class="fas fa-info-circle mr-2"></i> Tentang TOPSIS
                        </a>

                        <div class="collapse tentang-topsis-collapse" id="tentang-topsis">
                            <div class="tentang-topsis-box">
                                <p class="mb-0 hero-description">
                                    Sistem Pendukung Keputusan (SPK) berbasis <b>TOPSIS</b> (<i>Technique for Order Preference by Similarity to Ideal Solution</i>) dirancang untuk menghasilkan perangkingan pegawai terbaik secara obyektif, terstruktur, dan akurat.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="d-flex flex-wrap gap-2 pt-3 feature-tag-wrapper">
                        <div class="feature-tag">
                            <i class="fas fa-check-circle text-success mr-1.5"></i> Matriks Multi-Kriteria
                        </div>
                        <div class="feature-tag">
                            <i class="fas fa-chart-bar text-warning mr-1.5"></i> Ranking Presisi ($V_i$)
                        </div>
                    </div> -->
                </div>
            </div>

            <!-- Panel Kanan: Form Login (motif sudut + copyright dibawah form) -->
            <div class="login-split-right">
                <div class="motif-corner motif-corner-tl"></div>
                <div class="motif-corner motif-corner-br"></div>

                <div class="login-form-wrapper fade-in-content">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center mb-2 login-icon-circle">
                            <i class="fas fa-user-lock fa-lg"></i>
                        </div>
                        <h2 class="h5 font-weight-bold mb-1 login-welcome-title">Selamat Datang Kembali</h2>
                        <p class="text-muted small mb-0">Silakan masukkan akun untuk mengakses sistem</p>
                    </div>

                    <?php if(!empty($errors)): ?>
                        <?php foreach($errors as $error): ?>
                            <div class="alert alert-danger text-center shadow-sm py-2 mb-3 login-alert-error">
                                <i class="fas fa-exclamation-circle mr-1"></i> <?php echo $error; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?> 

                    <form class="user" action="login.php" method="post">
                        <div class="form-group mb-3">
                            <label for="exampleInputUser" class="small text-muted font-weight-bold mb-1">USERNAME</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text input-group-text-custom"><i class="fas fa-user"></i></span>
                                </div>
                                <input required autocomplete="off" type="text" value="<?php echo htmlentities($username); ?>" class="form-control form-control-custom" id="exampleInputUser" placeholder="Username Anda" name="username" />
                            </div>
                        </div>
                        <div class="form-group mb-4">
                            <label for="exampleInputPassword" class="small text-muted font-weight-bold mb-1">PASSWORD</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text input-group-text-custom"><i class="fas fa-lock"></i></span>
                                </div>
                                <input required autocomplete="off" type="password" class="form-control form-control-custom" id="exampleInputPassword" name="password" placeholder="Password Anda" />
                            </div>
                        </div>
                        <button name="submit" type="submit" class="btn btn-login-glow btn-block py-3 font-weight-bold text-uppercase">
                            <i class="fas fa-fw fa-sign-in-alt mr-2"></i> Masuk Sekarang
                        </button>
                    </form>

                    <div class="login-footer-inline">
                        <span>&copy; <?php echo date('Y'); ?> SPK TOPSIS Native - Pemilihan Pegawai Terbaik</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Bootstrap core JavaScript-->
        <script src="assets/vendor/jquery/jquery.min.js"></script>
        <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

        <!-- Core plugin JavaScript-->
        <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

        <!-- Custom scripts for all pages-->
        <script src="assets/js/sb-admin-2.min.js"></script>
    </body>
</html>
