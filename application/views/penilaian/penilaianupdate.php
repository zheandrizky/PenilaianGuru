    <?php if ($this->session->userdata('role_id') == "admin") : ?>
        <div class="content-wrapper">
            <div class="row">
                <div class="page-header">
                    <h3 class="page-title"> Update pelajaran </h3>
                </div>
                <div class="row">
                    <div class="container-fluid grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <p class="card-description"> Basic form layout </p>
                                <?php if (validation_errors()) : ?>
                                    <div class="alert alert-danger" role="alert" style="padding-left: 23px;"><?php echo validation_errors('<p>', '</p>'); ?></div>
                                <?php endif; ?>
                                <?php if ($message = $this->session->flashdata('message')) : ?>
                                    <div class="alert alert-success" role="alert" style="padding-left: 23px;"><?php echo $message['message']; ?></div>
                                <?php endif; ?>
                                <form class="forms-sample" method="post">
                                    <div class="row">
                                        <!-- <?php echo form_hidden('id_nilai', $penilaian->id_nilai) ?> -->
                                        <!-- <div class="form-group col-6">
                                            <label for="exampleInputEmail1">Nama Guru</label>
                                            <input type="text" class="form-control" name="nama_pelajaran" value="<?php echo $guru->nama_guru; ?>" style="color: white;" id="exampleInputEmail1" placeholder="Masukan nama pelajaran">
                                        </div> -->
                                        <h3><?php echo $guru->nama_guru; ?></h3>
                                    </div>
                                    <!-- <input type="submit" name="update" class="btn btn-primary me-2 mt-2" value="Submit"> -->
                                </form><br>
                                <form action="post"></form>
                                <div class="table-responsive">
                                    <table id="example1" class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>NO</th>
                                                <th>indikator</th>
                                                <th>Nilai</th>
                                                <th width="20%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 0; ?>
                                            <?php foreach ($penilaian as $row) : ?>
                                                <tr>
                                                    <td><?php echo ++$no; ?></td>
                                                    <td><?php echo $row->nama_indikator; ?></td>
                                                    <td><?php echo $row->nilai; ?></td>
                                                    <td>
                                                        <a href="<?php echo base_url('penilaian/edit/' .  $row->id_guru .  '/' . $row->id_nilai .  '/' . $row->id_indikator); ?>"><button class="btn btn-warning"><i class="fa fa-pencil"></i></button></a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <!-- <tbody>
                                        <tr>
                                            <td colspan="2">rata-rata</td>
                                            <td><?php echo number_format($rata_sikap->rata, 2); ?></td>
                                        </tr>
                                    </tbody> -->
                                    </table>
                                </div>
                                <a href="<?php echo base_url('penilaian'); ?>" class="btn btn-dark me-2 mt-2">Back</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else : ?>
            <?php redirect('auth/blocked') ?>
        <?php endif ?>