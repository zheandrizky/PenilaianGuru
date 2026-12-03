<?php if ($this->session->userdata('role_id') == "admin") : ?>
    <div class="content-wrapper">
        <div class="row">
            <div class="page-header">
                <h3 class="page-title"> Update Guru </h3>
            </div>
            <div class="row">
                <div class="col-12 grid-margin">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title"></h4>
                            <form class="form-sample" method="post">
                                <?php if (validation_errors()) : ?>
                                    <div class="alert alert-danger" role="alert" style="padding-left: 23px;"><?php echo validation_errors('<p>', '</p>'); ?></div>
                                <?php endif; ?>
                                <?php if ($message = $this->session->flashdata('message')) : ?>
                                    <div class="alert alert-success" role="alert" style="padding-left: 23px;"><?php echo $message['message']; ?></div>
                                <?php endif; ?>
                                <?php echo form_hidden('id_users', $users->id_users); ?>
                                <?php echo form_hidden('id_guru', $guru->id_guru); ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Nama lengkap</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="nama_guru" value="<?= $guru->nama_guru ?>" style="color: white;" placeholder="Nama Lengkap" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Username</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="username" value="<?= $users->username ?>" style="color: white;" placeholder="Username" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Email</label>
                                            <div class="col-sm-9">
                                                <input type="email" class="form-control" name="email" value="<?= $users->email ?>" style="color: white;" placeholder="Email" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Periode</label>
                                            <div class="col-sm-9">
                                                <select class="form-control" id="exampleSelectGender" name="id_periode" style="color: white;">
                                                    <option disabled selected>Selected</option>
                                                    <?php foreach ($priode as $g) : ?>
                                                        <option value="<?php echo $g->id_periode; ?>" <?php if ($guru->id_periode === $g->id_periode) echo "selected" ?>><?php echo $g->tahun_penilai; ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">


                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Jenis Kelamin</label>

                                                <div class="col-sm-4">
                                                    <div class="form-check">
                                                        <label class="form-check-label">

                                                            <input type="radio" class="form-check-input" name="jenis_kelamin" id="membershipRadios1" value="Laki-Laki" <?php if ($guru->jenis_kelamin == 'Laki-laki') { ?> checked <?php } ?>>Laki Laki </label>

                                                    </div>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-check">
                                                        <label class="form-check-label">

                                                            <input type="radio" class="form-check-input" name="jenis_kelamin" id="membershipRadios2" value="Perempuan" <?php if ($guru->jenis_kelamin == 'Perempuan') { ?> checked <?php } ?>>Perempuan </label>

                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Alamat</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="alamat" value="<?= $guru->alamat ?>" style="color: white;" placeholder="Alamat" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">No Telepon</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" value="<?= $guru->no_telp ?>" name="no_telp" style="color: white;" placeholder="No Telepon" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Set Active</label>
                                            <div class="col-sm-4">
                                                <div class="form-check">
                                                    <label class="form-check-label">
                                                        <input type="radio" class="form-check-input" name="set_active" id="membershipRadios1" value="0" <?php if ($users->set_active == '0') { ?> checked <?php } ?>> Non Active </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-5">
                                                <div class="form-check">
                                                    <label class="form-check-label">
                                                        <input type="radio" class="form-check-input" name="set_active" id="membershipRadios2" value="1" <?php if ($users->set_active == '1') { ?> checked <?php } ?>> Active </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="submit" name="update" class="btn btn-primary me-2" value="Submit">
                                <a href="<?php echo base_url('guru'); ?>" class="btn btn-dark me-2 mt-2">Back</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else : ?>
        <?php redirect('auth/blocked') ?>
    <?php endif ?>