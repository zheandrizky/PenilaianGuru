<?php
$tanggal = mktime(date("m"), date("d"), date("Y"));

date_default_timezone_set("Asia/Jakarta");

$jam = date("H:i:s");
$a = date("H");
$b = date("i");

$awal = date_create('07:45:00');
$akhir = date_create(); // waktu sekarang
$diff = date_diff($awal, $akhir);
?>

<?php if ($this->session->userdata('role_id') == "admin") : ?>
	<section class="container-fluid">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title">Selamat Datang <b><?php echo $this->session->userdata('nama_lengkap'); ?></b></h3>
				<?php
				echo "<h4>Sekarang ";
				echo "Tanggal : <b>" . date("d-M-Y", $tanggal) . "</b> ";
				echo "| Pukul :"
				?>
				<b class="display">
					<b id="time"></b>
				</b>
				<?php
				// echo "| Pukul : <b>" . $jam . " " . "</b>";
				if (($a >= 6) && ($a <= 11)) {
					echo "<b>, Selamat Pagi !!</b>";
				} else if (($a > 11) && ($a <= 15)) {
					echo ", Selamat Siang !!";
				} else if (($a > 15) && ($a <= 18)) {
					echo ", Selamat Sore !!";
				} else {
					echo ", <b> Selamat Malam </b></h4>";
				}
				?>
				<script>
					setInterval(() => {
						const time = document.querySelector(".display #time");
						let date = new Date();
						let hours = date.getHours();
						let minutes = date.getMinutes();
						let seconds = date.getSeconds();
						let day_night = "AM";
						if (hours > 12) {
							day_night = "PM";
							hours = hours - 12;
						}
						if (seconds < 10) {
							seconds = "0" + seconds;
						}
						if (minutes < 10) {
							minutes = "0" + minutes;
						}
						if (hours < 10) {
							hours = "0" + hours;
						}
						time.textContent = hours + ":" + minutes + ":" + seconds + " " + day_night;
					});
				</script>
				<div class="row">
					<div class="col-sm-4 grid-margin">
						<div class="card">
							<div class="card-body">
								<a href="<?php echo base_url('users') ?>" style="text-decoration: none; color:white;">
									<h5>Total Admin</h5>
									<div class="row">
										<div class="col-8 col-sm-12 col-xl-8 my-auto">
											<div class="d-flex d-sm-block d-md-flex align-items-center">
												<h2 class="mb-0"><?php echo $totaladmin; ?></h2>
												<!-- <p class="text-success ms-2 mb-0 font-weight-medium">+3.5%</p> -->
											</div>
											<!-- <h6 class="text-muted font-weight-normal">Admin App Penilaian Guru</h6> -->
										</div>
										<div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
											<i class="icon-lg mdi mdi-account text-primary ms-auto"></i>
										</div>
									</div>
								</a>
							</div>
						</div>
					</div>
					<div class="col-sm-4 grid-margin">
						<div class="card">
							<div class="card-body">
								<a href="<?php echo base_url('guru') ?>" style="text-decoration: none; color:white;">
									<h5>Total Guru</h5>
									<div class="row">
										<div class="col-8 col-sm-12 col-xl-8 my-auto">
											<div class="d-flex d-sm-block d-md-flex align-items-center">
												<h2 class="mb-0"><?php echo $totalguru; ?></h2>
												<!-- <p class="text-success ms-2 mb-0 font-weight-medium">+8.3%</p> -->
											</div>
											<h6 class="text-muted font-weight-normal"></h6>
										</div>
										<div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
											<i class="icon-lg mdi mdi-account-card-details text-danger ms-auto"></i>
										</div>
									</div>
								</a>
							</div>
						</div>
					</div>
					<div class="col-sm-4 grid-margin">
						<div class="card">
							<div class="card-body">
								<h5>Detail Penilaian</h5>
								<div class="row">
									<div class="col-8 col-sm-12 col-xl-8 my-auto">
										<div class="d-flex d-sm-block d-md-flex align-items-center">
											<h2 class="mb-0">#</h2>
											<!-- <p class="text-danger ms-2 mb-0 font-weight-medium">-2.1% </p> -->
										</div>
										<!-- <h6 class="text-muted font-weight-normal">2.27% Since last month</h6> -->
									</div>
									<div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
										<i class="icon-lg mdi mdi-contrast text-success ms-auto"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php endif ?>
		<?php if ($this->session->userdata('role_id') == "guru") : ?>
			<center>
				<section class="container">
					<div class="box">
						<div class="box-header with-border">
							<h3 class="box-title">Selamat Datang <b><?php echo $this->session->userdata('username'); ?></b></h3>
							<!-- <?php
									echo "<h4>Sekarang ";
									echo "Tanggal : <b>" . date("d-M-Y", $tanggal) . "</b> ";
									echo "| Pukul :"
									?>
							<b class="display">
								<b id="time"></b>
							</b>
							<?php
							// echo "| Pukul : <b>" . $jam . " " . "</b>";
							if (($a >= 6) && ($a <= 11)) {
								echo "<b>, Selamat Pagi !!</b>";
							} else if (($a > 11) && ($a <= 15)) {
								echo ", Selamat Siang !!";
							} else if (($a > 15) && ($a <= 18)) {
								echo ", Selamat Sore !!";
							} else {
								echo ", <b> Selamat Malam </b></h4>";
							}
							?> -->
							<script>
								setInterval(() => {
									const time = document.querySelector(".display #time");
									let date = new Date();
									let hours = date.getHours();
									let minutes = date.getMinutes();
									let seconds = date.getSeconds();
									let day_night = "AM";
									if (hours > 12) {
										day_night = "PM";
										hours = hours - 12;
									}
									if (seconds < 10) {
										seconds = "0" + seconds;
									}
									if (minutes < 10) {
										minutes = "0" + minutes;
									}
									if (hours < 10) {
										hours = "0" + hours;
									}
									time.textContent = hours + ":" + minutes + ":" + seconds + " " + day_night;
								});
							</script>
						</div>
						<img src="<?php echo base_url() ?>admin/img/favicon.png" alt="" style="width: 300px;">
						<h4 style="font-size: 15px; padding-top:15px;">Di app penilaian guru dan absensi.</h4>
						<h1>SMK 2 ANTARTIKA SIDOARJO</h1>
					<?php endif ?>