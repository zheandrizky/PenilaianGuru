<?php if ($this->session->userdata('role_id') == "admin") : ?>
    <div class="content-wrapper">
        <div class="row">
            <div class="page-header">
                <h3 class="page-title"> Update Account </h3>
            </div>
            <div class="row">
                <div class="col-12 grid-margin">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Horizontal Two column</h4>
                            <?php if (validation_errors()) : ?>
                                <div class="alert alert-danger" role="alert" style="padding-left: 23px;"><?php echo validation_errors('<p>', '</p>'); ?></div>
                            <?php endif; ?>
                            <?php if ($message = $this->session->flashdata('message')) : ?>
                                <div class="alert alert-success" role="alert" style="padding-left: 23px;"><?php echo $message['message']; ?></div>
                            <?php endif; ?>
                            <form class="form-sample" method="post">
                                <?php echo form_hidden('id_users', $users->id_users); ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Email</label>
                                            <div class="col-sm-9">
                                                <input type="email" class="form-control" name="email" value="<?php echo $users->email ?>" style="color: black;" readonly />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Username</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="username" value="<?php echo $users->username ?>" style="color: black;" readonly />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Nama Lengkap</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="nama_lengkap" value="<?php echo $users->nama_lengkap ?>" style="color: white;" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Set Active</label>
                                            <div class="col-sm-9">
                                                <select class="form-control" name="set_active" style="color: white;">
                                                    <option style="color: white;" readonly>Selected</option>
                                                    <option value="0" <?php if ($users->set_active == 0) echo "selected"; ?> style="color: white;">Non Active</option>
                                                    <option value="1" <?php if ($users->set_active == 1) echo "selected"; ?> style="color: white;">Active</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="submit" name="update" class="btn btn-primary me-2" value="Submit">
                                <a href="<?php echo base_url('users'); ?>" class="btn btn-dark">back</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else : ?>
        <?php redirect('auth/blocked') ?>
    <?php endif ?>