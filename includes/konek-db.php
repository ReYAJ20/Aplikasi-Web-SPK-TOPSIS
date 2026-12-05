<?php 
$koneksi = mysqli_connect("localhost","root","","spk_topsis_pegawai");
 
// Check connection
if (mysqli_connect_errno()){
	echo "Koneksi database gagal : " . mysqli_connect_error();
}

// Pastikan koneksi menggunakan utf8mb4 agar karakter seperti ≥ ≤ tidak berubah jadi "?"
mysqli_set_charset($koneksi, "utf8mb4");

?>
