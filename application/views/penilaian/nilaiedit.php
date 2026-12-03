<?php if ($this->session->userdata('role_id') == "admin") : ?>
    <div class="content-wrapper">
        <div class="row">
            <div class="page-header">
                <h3 class="page-title"> Update nilai </h3>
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
                                <?php echo form_hidden('id_nilai', $penilaian->id_nilai) ?>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $indikator->nama_indikator; ?></label>
                                    <?php if ($penilaian->nilai > 1) : ?>
                                        <input type="number" class="form-control" name="nilai" value="<?php echo $penilaian->nilai; ?>" style="color: white;" id="exampleInputEmail1" placeholder="Masukkan Nilai">
                                    <?php else : ?>
                                        <input type="number" class="form-control" name="nilai" value="" style="color: white;" id="exampleInputEmail1" placeholder="Masukkan Nilai">
                                    <?php endif ?>
                                </div>
                                <input type="submit" name="update" class="btn btn-primary me-2 mt-2" value="Submit">
                                <a href="<?php echo base_url('penilaian/update/' . $guru->id_guru); ?>" class="btn btn-dark me-2 mt-2">Back</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else : ?>
        <?php redirect('auth/blocked') ?>
    <?php endif ?>