    <?php if ($this->session->userdata('role_id') === "guru") : ?>
        <?php
        $tanggal = mktime(date("m"), date("d"), date("Y"));
        date_default_timezone_set('Asia/Jakarta');
        $jam = date("H:i:s");
        $a = date("H");
        $b = date("i");

        $awal = date_create('06:45:00');
        $akhir = date_create();
        $diff = date_diff($awal, $akhir);
        ?>
        <a class="btn btn-info btn-icon-text" href="<?php echo base_url('absensi/izin') ?>"><i class="mdi mdi-account-off btn-icon-prepend"></i> Absen Izin/Sakit</a>
        <div class="row" style="padding-top: 25px;">
            <div class="col-xl-6 col-sm-6 grid-margin">
                <div class="card">
                    <div class="card-header">
                        <h4 class="box-title text-center" style="padding-top: 10px;"> Absensi SMK 2 ANTARTIKA SIDOARJO </h4>
                    </div>
                    <div class="card-body">
                        <center><img class="rounded-circle" height="220px" width="200px" src="<?php echo base_url() . "admin/img/"; ?>favicon.png" alt=""></center>
                        <ul style="padding-top: 15px;">
                            <li>Nama guru : <?php echo $users['nama_lengkap']; ?></li>
                            <li>Alamat : <?php echo $dGuru->alamat; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-sm-6 grid-margin">
                <div class="card">
                    <div class="card-header">
                        <h3 class="box-title"><?php echo "<h4> Sekarang ";
                                                echo "tanggal " . date("d-M-Y");
                                                ?></h3>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"></h5>
                        <form action="" method="post">
                            <?php echo $this->session->flashdata('message'); ?>
                            <?php echo form_error('status', '<div class"alert alert-danger" role="alert">', '</div>'); ?>

                            <div>
                                <?php
                                if (date('H:i:s') <= date('06:45:00')) {
                                    echo "<p class='alert alert-success' role='alert'>Selamat kamu tidak terlambat, silahkan absen";
                                } elseif ($diff->h == 0) {
                                    echo "<p class='alert alert-danger' role='alert'>";
                                    echo "Kamu terlambat selama : ";
                                    echo $diff->i . ' menit,';
                                    echo $diff->s . ' detik.';
                                    echo " Silahkan absen";
                                    echo "</p> ";
                                } elseif ($diff->i == 0) {
                                    echo "<p class='alert alert-danger' role='alert'>";
                                    echo "Kamu terlambat selma : ";
                                    echo $diff->s . 'detik.';
                                    echo " Silahkan absen";
                                    echo "</p>";
                                } else {
                                    echo "<p class='alert alert-danger' role='alert'>";
                                    echo "Kamu terlambat selama : ";
                                    echo $diff->h . ' jam, ';
                                    echo $diff->i . ' menit, ';
                                    echo $diff->s . ' detik.';
                                    echo " Silahkan absen";
                                    echo "</p>";
                                }
                                ?>
                            </div>
                            <div class="form-check form-check-success">
                                <label class="form-check-label">
                                    <input type="radio" class="status form-check-input" name="status" value="1"> Absen </label>
                            </div>
                            <div id="form1" style="display:none" class="" style="margin-bottom: 5px;">
                                <label for="jam_masuk">Jam Masuk </label>
                                <input style="font-size:24px; background-color:black;" id="jam_masuk" type="text" name="jam_masuk" value="<?php date_default_timezone_set("Asia/Jakarta");
                                                                                                                                            echo date('H:i:s'); ?>" class="form-control" placeholder="jam masuk">
                            </div>
                            <div class="" style="margin-bottom: 5px;">
                                <input style="font-size:24px;" id="id_user" type="hidden" name="id_users" value="<?php echo $users['id_users']; ?>" class="form-control" placeholder="jam masuk">
                            </div>
                            <div id="form2" style="display:none" class="" style="margin-bottom: 5px;">
                                <label for="jam_keluar">Jam Pulang</label>
                                <input style="font-size:24px" id="jam_keluar" type="text" name="jam_keluar" value="
								<?php
                                if ($a >= 15) {
                                    echo date('H:i:s');
                                } else {
                                    echo 'Belum Boleh Pulang, Kecuali Izin Ke Pimpinan';
                                }
                                ?>" class="form-control" placeholder="jam masuk">
                            </div>
                            <div class="" style="margin-bottom: 5px;">
                                <input style="font-size:24px" id="keterangan" type="hidden" name="keterangan" value="
								<?php if (date('H:i:s') >= date('06:45:00')) {
                                    echo "TERLAMBAT";
                                } else {
                                    echo "TEPAT WAKTU";
                                }; ?>" class="form-control" placeholder="jam masuk">

                            </div>
                            <div class="" style="margin-bottom: 5px;">
                                <input style="font-size:24px" id="keterangan" type="hidden" name="keterangan1" value="HATI-HATI DIJALAN" class="form-control" placeholder="jam masuk">
                                <input style="font-size:24px" id="tgl" type="hidden" value="<?php echo date('Y-m-d'); ?> " name="tgl" class="form-control" placeholder="jam masuk">

                            </div>
                            <div class="" style="margin-bottom: 5px; text-align: left;">
                                <input type="submit" style="margin-top: 20px; margin-bottom: 20px; float:left;" name="submits" class="btn btn-primary btn-icon-text" value="Simpan">
                            </div>
                            <!-- <button onclick="takeSnapshot()" class="btn btn-inverse-success for inverse buttons">Ambil Gambar</button> -->
                            <!-- <div>
                <video autoplay="true" id="video-webcam">
                    Browsermu tidak mendukung bro, upgrade donk!
                </video>
            </div> -->
                        </form>
                        <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.6.1/jquery.min.js"></script>
                        <script type="text/javascript">
                            $(function() {
                                $(":radio.status").click(function() {
                                    $("#form1, #form2").hide()
                                    if ($(this).val() == "1") {
                                        $("#form1").show();
                                    } else {
                                        $("#form2").show();
                                    }
                                });
                            });
                        </script>
                    </div>
                    <!-- <script type="text/javascript">
        // seleksi elemen video
        var video = document.querySelector("#video-webcam");

        // minta izin user
        navigator.getUserMedia = navigator.getUserMedia || navigator.webkitGetUserMedia || navigator.mozGetUserMedia || navigator.msGetUserMedia || navigator.oGetUserMedia;

        // jika user memberikan izin
        if (navigator.getUserMedia) {
            // jalankan fungsi handleVideo, dan videoError jika izin ditolak
            navigator.getUserMedia({
                video: true
            }, handleVideo, videoError);
        }

        // fungsi ini akan dieksekusi jika  izin telah diberikan
        function handleVideo(stream) {
            video.srcObject = stream;
        }

        // fungsi ini akan dieksekusi kalau user menolak izin
        function videoError(e) {
            // do something
            alert("Izinkan menggunakan webcam!")
        }

        function takeSnapshot() {
            // buat elemen img
            var img = document.createElement('img');
            var context;

            // ambil ukuran video
            var width = video.offsetWidth,
                height = video.offsetHeight;

            // buat elemen canvas
            canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;

            // ambil gambar dari video dan masukan 
            // ke dalam canvas
            context = canvas.getContext('2d');
            context.drawImage(video, 0, 0, width, height);

            // render hasil dari canvas ke elemen img
            img.src = canvas.toDataURL('image/png');
            document.body.appendChild(img);
        }
    </script> -->
                </div>
            </div>
        <?php else : ?>
            <?php redirect('auth/blocked'); ?>
        <?php endif; ?>