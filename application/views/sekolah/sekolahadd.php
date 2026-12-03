<?php if ($this->session->userdata('role_id') == "admin") : ?>
    <div class="content-wrapper">
        <div class="row">
            <div class="page-header">
                <h3 class="page-title"> Add Kriteria </h3>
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
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Nama Sekolah</label>
                                    <input type="text" class="form-control" name="nama_sekolah" style="color: white;" id="exampleInputEmail1" placeholder="Nama Sekolah">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Kepala Sekolah</label>
                                    <input type="text" class="form-control" name="kepala_sekolah" style="color: white;" id="exampleInputEmail1" placeholder="Kepala Sekolah">
                                </div>
                                <input type="submit" name="submit" class="btn btn-primary me-2 mt-2" value="Submit">
                                <a href="<?php echo base_url('sekolah'); ?>" class="btn btn-dark me-2 mt-2">Back</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else : ?>
        <?php redirect('auth/blocked') ?>
    <?php endif ?>