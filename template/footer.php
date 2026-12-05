	
</div>
</div>
</div>

  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>
  
  <!-- Logout Modal-->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Konfirmasi Logout</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">Apakah Anda yakin ingin keluar dari aplikasi APERTA?</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal"><i class="fas fa-fw fa-times mr-1"></i> Batal</button>
          <a class="btn btn-danger" href="logout.php"><i class="fas fa-fw fa-sign-out-alt mr-1"></i> Keluar</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Hapus Data -->
  <div class="modal fade" id="confirmHapusModal" tabindex="-1" role="dialog" aria-labelledby="confirmHapusModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="confirmHapusModalLabel"><i class="fas fa-fw fa-exclamation-triangle text-danger mr-1"></i> Konfirmasi Hapus</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body" id="confirmHapusModalBody">Apakah Anda yakin ingin menghapus data ini?</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal"><i class="fas fa-fw fa-times mr-1"></i> Batal</button>
          <a class="btn btn-danger" id="confirmHapusModalBtn" href="#"><i class="fas fa-fw fa-trash mr-1"></i> Hapus</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="assets/js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="assets/vendor/chart.js/Chart.min.js"></script>
  
  <!-- Page level plugins -->
  <script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="assets/js/demo/datatables-demo.js"></script>
  
  <script>
  $(function () {
		$('[data-toggle="tooltip"]').tooltip({
			container: 'body',
			boundary: 'window'
		});

		// Tooltip nama menu di sidebar hanya perlu tampil saat sidebar dikecilkan
		// (mode ikon saja). Saat sidebar normal, teks menu sudah terlihat jelas,
		// jadi tooltip tidak perlu muncul lagi.
		var $navTooltips = $('.sidebar .nav-link[data-toggle="tooltip"]');

		function syncSidebarTooltips() {
			if ($('.sidebar').hasClass('toggled')) {
				$navTooltips.tooltip('enable');
			} else {
				$navTooltips.tooltip('hide');
				$navTooltips.tooltip('disable');
			}
		}

		syncSidebarTooltips();

		$('#sidebarToggle, #sidebarToggleTop').on('click', function () {
			setTimeout(syncSidebarTooltips, 0);
		});

		$(window).on('resize', function () {
			setTimeout(syncSidebarTooltips, 0);
		});

		// Konfirmasi hapus data pakai modal Bootstrap, gantikan window.confirm() bawaan browser
		$(document).on('click', '.btn-hapus-confirm', function(e) {
			e.preventDefault();
			var url = $(this).attr('href');
			var pesan = $(this).data('message') || 'Apakah Anda yakin ingin menghapus data ini?';

			$('#confirmHapusModalBody').text(pesan);
			$('#confirmHapusModalBtn').attr('href', url);
			$('#confirmHapusModal').modal('show');
		});
  })
  </script>

</body>

</html>
<?php
if(isset($pdo)) {
	// Tutup Koneksi
	$pdo = null;
}
?>