<?php

function redirect_to($url = '') {
	header('Location: '.$url);
	exit();
}

function cek_login($role = array()) {
	
	if(isset($_SESSION['user_id']) && isset($_SESSION['role']) && in_array($_SESSION['role'], $role)) {
		// do nothing
	} else {
		redirect_to("login.php");
	}	
}

function get_role() {
	
	if(isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
		if($_SESSION['role'] == '1') {
			return 'admin';
		} else {
			return 'user';
		}
	} else {
		return false;
	}	
}

// ---------------------------------------------------------------------
// Helper untuk fitur multi-periode (bulan & tahun)
// ---------------------------------------------------------------------

// Mengambil data periode yang sedang aktif (dipilih user lewat pemilih
// periode di navbar). Jika belum pernah dipilih, otomatis pakai periode
// paling baru (bulan & tahun terbesar) sebagai default.
// Mengambil data periode yang sedang aktif/ditampilkan untuk request saat ini.
// Urutan prioritas:
//   1. Override PRIBADI & SEMENTARA di session (misal dari pemilih cepat di
//      navbar) - hanya berlaku untuk browser/login saat ini, hilang kalau
//      logout, TIDAK mempengaruhi orang lain.
//   2. Periode aktif GLOBAL/RESMI (kolom status_aktif di tabel periode) -
//      diset lewat tombol "Jadikan Aktif" di halaman Data Periode, berlaku
//      untuk SEMUA orang dan tetap tersimpan walau logout/login ulang.
//   3. Kalau belum ada satupun yang ditandai aktif global (kondisi awal),
//      otomatis jadikan periode TERBARU sebagai aktif global.
function get_periode_aktif($koneksi) {

	if(isset($_SESSION['id_periode_aktif'])) {
		$id_periode = $_SESSION['id_periode_aktif'];
		$q = mysqli_query($koneksi, "SELECT * FROM periode WHERE id_periode = '$id_periode'");
		if($q && mysqli_num_rows($q) > 0) {
			return mysqli_fetch_array($q);
		}
		// Periode di session ternyata sudah tidak ada (misal dihapus) - buang,
		// lanjut fallback ke periode aktif global di bawah.
		unset($_SESSION['id_periode_aktif']);
	}

	// Pastikan kolom status_aktif sudah ada (migrasi otomatis sekali saja,
	// supaya tidak perlu langkah migrasi manual tambahan).
	pastikan_kolom_status_aktif($koneksi);

	$q2 = mysqli_query($koneksi, "SELECT * FROM periode WHERE status_aktif = 1 LIMIT 1");
	if($q2 && mysqli_num_rows($q2) > 0) {
		return mysqli_fetch_array($q2);
	}

	// Belum ada periode yang ditandai aktif global sama sekali (kondisi awal) -
	// otomatis jadikan periode TERBARU sebagai aktif global.
	$q3 = mysqli_query($koneksi, "SELECT * FROM periode ORDER BY tahun DESC, bulan DESC LIMIT 1");
	if($q3 && mysqli_num_rows($q3) > 0) {
		$periode_terbaru = mysqli_fetch_array($q3);
		mysqli_query($koneksi, "UPDATE periode SET status_aktif = 1 WHERE id_periode = '{$periode_terbaru['id_periode']}'");
		return $periode_terbaru;
	}
	return null;
}

// Nama bulan dalam Bahasa Indonesia, dipakai untuk label tampilan.
// Memastikan kolom status_aktif sudah ada di tabel periode (migrasi otomatis
// sekali saja, dipanggil dari get_periode_aktif() maupun set_periode_aktif_global()
// supaya keduanya aman dipanggil dalam urutan apapun).
function pastikan_kolom_status_aktif($koneksi) {
	$cek_kolom = mysqli_query($koneksi, "SHOW COLUMNS FROM periode LIKE 'status_aktif'");
	if($cek_kolom && mysqli_num_rows($cek_kolom) == 0) {
		mysqli_query($koneksi, "ALTER TABLE periode ADD COLUMN status_aktif TINYINT(1) NOT NULL DEFAULT 0");
	}
}

// Menjadikan satu periode sebagai periode aktif GLOBAL/RESMI (berlaku untuk
// SEMUA orang, tersimpan permanen di database). Dipanggil dari tombol
// "Jadikan Aktif" dan saat periode baru dibuat di halaman Data Periode.
function set_periode_aktif_global($koneksi, $id_periode) {
	pastikan_kolom_status_aktif($koneksi);
	mysqli_query($koneksi, "UPDATE periode SET status_aktif = 0");
	mysqli_query($koneksi, "UPDATE periode SET status_aktif = 1 WHERE id_periode = '$id_periode'");
}

function nama_bulan($bulan) {
	$nama = array(
		1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
		5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
		9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
	);
	$bulan = (int) $bulan;
	return isset($nama[$bulan]) ? $nama[$bulan] : $bulan;
}

// Menyalin seluruh Data Kriteria & Data Sub Kriteria dari satu periode ke
// periode lain. Dipakai saat admin membuat periode baru dan mencentang
// opsi "salin dari periode sebelumnya", supaya tidak perlu mengetik ulang
// kriteria yang sama setiap bulan. Kriteria baru tetap bisa ditambahkan
// manual sesudahnya lewat menu Data Kriteria seperti biasa.
function copy_kriteria_periode($koneksi, $id_periode_sumber, $id_periode_baru) {

	$jml_disalin = 0;

	$q = mysqli_query($koneksi, "SELECT * FROM kriteria WHERE id_periode = '$id_periode_sumber' ORDER BY LENGTH(kode_kriteria) ASC, kode_kriteria ASC");
	if(!$q) {
		return $jml_disalin;
	}

	while($k = mysqli_fetch_array($q)) {
		$kode_kriteria = mysqli_real_escape_string($koneksi, $k['kode_kriteria']);
		$nama          = mysqli_real_escape_string($koneksi, $k['nama']);
		$type          = mysqli_real_escape_string($koneksi, $k['type']);
		$bobot         = (float) $k['bobot'];
		$ada_pilihan   = (int) $k['ada_pilihan'];

		$ins = mysqli_query($koneksi, "INSERT INTO kriteria (id_periode, kode_kriteria, nama, type, bobot, ada_pilihan) VALUES ('$id_periode_baru', '$kode_kriteria', '$nama', '$type', '$bobot', '$ada_pilihan')");
		if(!$ins) {
			continue; // Lewati kriteria ini kalau gagal, tapi tetap lanjutkan kriteria lain
		}
		$jml_disalin++;
		$id_kriteria_baru = mysqli_insert_id($koneksi);
		$id_kriteria_lama = $k['id_kriteria'];

		$q2 = mysqli_query($koneksi, "SELECT * FROM sub_kriteria WHERE id_kriteria = '$id_kriteria_lama' ORDER BY nilai ASC");
		if($q2) {
			while($sk = mysqli_fetch_array($q2)) {
				$nama_sk  = mysqli_real_escape_string($koneksi, $sk['nama']);
				$nilai_sk = (float) $sk['nilai'];
				mysqli_query($koneksi, "INSERT INTO sub_kriteria (id_kriteria, nama, nilai) VALUES ('$id_kriteria_baru', '$nama_sk', '$nilai_sk')");
			}
		}
	}

	return $jml_disalin;
}

// Cek apakah Data Alternatif sudah dimigrasikan jadi per-periode (kolom
// id_periode sudah ada di tabel alternatif). Dipakai di semua halaman yang
// menyentuh tabel alternatif supaya tidak fatal error kalau migrasi belum
// dijalankan - cukup arahkan admin ke halaman migrasi.
function alternatif_sudah_periode($koneksi) {
	$cek = mysqli_query($koneksi, "SHOW COLUMNS FROM alternatif LIKE 'id_periode'");
	return ($cek && mysqli_num_rows($cek) > 0);
}

// Menyalin seluruh Data Alternatif (pegawai) dari satu periode ke periode
// lain. Sama seperti copy_kriteria_periode di atas - dipakai saat admin
// membuat periode baru dan mencentang opsi salin. Mengembalikan jumlah
// baris yang berhasil disalin.
function copy_alternatif_periode($koneksi, $id_periode_sumber, $id_periode_baru) {

	$jml_disalin = 0;

	$q = mysqli_query($koneksi, "SELECT * FROM alternatif WHERE id_periode = '$id_periode_sumber' ORDER BY nama ASC");
	if(!$q) {
		return $jml_disalin;
	}

	while($a = mysqli_fetch_array($q)) {
		$nama = mysqli_real_escape_string($koneksi, $a['nama']);
		$ins = mysqli_query($koneksi, "INSERT INTO alternatif (id_periode, nama) VALUES ('$id_periode_baru', '$nama')");
		if($ins) {
			$jml_disalin++;
		}
	}

	return $jml_disalin;
}
?>