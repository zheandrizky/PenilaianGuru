<?php if ($this->session->userdata('role_id') == "guru") : ?>
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">
                <!-- <h4 class="card-title">Horizontal Two column</h4> -->
                <form class="form-sample" method="post" enctype="multipart/form-data">
                    <?php if (validation_errors()) : ?>
                        <div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>
                    <?php endif; ?>
                    <?php if ($message = $this->session->flashdata('message')) : ?>
                        <div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
                    <?php endif; ?>
                    <p class="card-description"> Personal info </p>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Status</label>
                                <div class="col-sm-9">
                                    <select name="status" class="form-control" style="color: white;">
                                        <option value="3">Izin</option>
                                        <option value="4">Sakit</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <input type="file" name="image" class="file-upload-default">
                                <div class="input-group col-xs-12">
                                    <input type="text" class="form-control file-upload-info" disabled placeholder="Upload Bukti">
                                    <span class="input-group-append">
                                        <button class="file-upload-browse btn btn-primary" type="button">Upload</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Tanggal awal Izin</label>
                                <div class="col-sm-9">
                                    <input type="date" name="tgl_masuk" class="form-control" />
                                    <input type="hidden" name="tgl" value="<?php echo date('Y-m-d') ?>" class="form-control" />
                                    <input type="hidden" name="id_users" value="<?php echo $users['id_users'] ?>" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Tanggal akhir Izin</label>
                                <div class="col-sm-9">
                                    <input type="date" name="tgl_keluar" class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="submit" name="submit" class="btn btn-outline-success" value="Simpan">
                    <a href="<?php echo base_url('absensi/add'); ?>" class="btn btn-outline-warning">Kembali</a>
                </form>
            </div>
        </div>
        <script src="<?php echo base_url() . "admin/template/"; ?>assets/js/file-upload.js"></script>
        <script src="<?php echo base_url() . "admin/template/"; ?>assets/js/typeahead.js"></script>
        <script src="<?php echo base_url() . "admin/template/"; ?>assets/js/select2.js"></script>
    <?php else : ?>
        <?php redirect('auth/blocked'); ?>
    <?php endif; ?>