<?php if ($this->session->userdata('role_id') == "admin") : ?>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Penilaian</h4>
                        <!-- <small>*klik nilai pada menu users/admin dahulu agar guru dapat muncul pada menu penilaian</small> -->
                        <?php if (validation_errors()) : ?>
                            <div class="alert alert-danger" role="alert" style="padding-left: 23px;"><?php echo validation_errors('<p>', '</p>'); ?></div>
                        <?php endif; ?>
                        <?php if ($message = $this->session->flashdata('message')) : ?>
                            <div class="alert alert-success" role="alert" style="padding-left: 23px;"><?php echo $message['message']; ?></div>
                        <?php endif; ?>
                        <!-- <a href="<?php echo base_url('penilaian/add'); ?>" class="btn btn-inverse-success for inverse buttons mb-2">Add data</a> -->
                        <div class="table-responsive">
                            <table class="table table-bordered" id="example">
                                <thead>
                                    <tr>
                                        <th> No </th>
                                        <!-- <th> Periode </th> -->
                                        <th> Nama Guru </th>
                                        <!-- <th> kriteria </th> -->
                                        <!-- <th> Nilai </th> -->
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($penilaian as $p) : ?>
                                        <tr>
                                            <td> <?php echo $no++ ?> </td>
                                            <!-- <td> <?php echo $p->tahun_penilai; ?> </td> -->
                                            <td> <?php echo $p->nama_guru; ?> </td>
                                            <!-- <td> <?php echo $p->nama_kriteria; ?> </td> -->
                                            <!-- <td> <?php echo $p->nilai; ?> </td> -->
                                            <td>
                                                <a href="<?php echo base_url('penilaian/update/' . $p->id_guru); ?>" class="btn btn-inverse-warning for inverse buttons">Nilai sekarang!!</a>
                                                <a href="<?php echo base_url('penilaian/delete/' . $p->id_guru); ?>" class="btn btn-inverse-danger for inverse buttons">Hapus</a>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <script>
            $(document).ready(function() {
                $('#example').DataTable();
            });
        </script> -->
    <?php else : ?>
        <?php redirect('auth/blocked') ?>
    <?php endif ?>