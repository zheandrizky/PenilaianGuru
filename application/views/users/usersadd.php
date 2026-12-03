<?php if ($this->session->userdata('role_id') == "admin") : ?>
    <div class="content-wrapper">
        <div class="row">
            <div class="page-header">
                <h3 class="page-title"> Add Account </h3>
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
                                    <label for="exampleInputEmail1">Nama Lengkap</label>
                                    <input type="text" class="form-control" name="nama_lengkap" style="color: white;" id="exampleInputEmail1" placeholder="Nama Lengkap">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Email address</label>
                                    <input type="email" class="form-control" name="email" style="color: white;" id="exampleInputEmail1" placeholder="Email">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Username</label>
                                    <input type="text" class="form-control" name="username" style="color: white;" id="exampleInputUsername1" placeholder="Username">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputPassword1">Password</label>
                                    <input type="password" class="form-control" name="password" style="color: white;" id="exampleInputPassword1" placeholder="Password">
                                </div>
                                <!-- <form class="forms-sample" action="<?= base_url('users/aksi_upload/' . $id_jadwal); ?>" method="post" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Penilaian</label>
                                        <input type="file" class="form-control" name="berkas" style="color: white;" id="exampleInputEmail1" placeholder="Penilaian">
                                    </div>
                                </form> -->
                                <div class="form-group">
                                    <label for="exampleSelectGender">Set Active</label>
                                    <select class="form-control" id="exampleSelectGender" name="set_active" style="color: white;">
                                        <option style="color: white;" readonly>Selected</option>
                                        <option style="color: white;" value="1">Active</option>
                                        <option style="color: white;" value="0">Non Active</option>
                                    </select>
                                </div>
                                <input type="submit" name="submit" class="btn btn-primary me-2" value="Submit">
                                <a href="<?php echo base_url('users'); ?>" class="btn btn-dark">Back</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else : ?>
        <?php redirect('auth/blocked') ?>
    <?php endif ?>