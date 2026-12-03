<?php if ($this->session->userdata('role_id') == "admin") : ?>
    <div class="content-wrapper">
        <div class="row">
            <div class="page-header">
                <h3 class="page-title"> Add Pelajaran </h3>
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
                                    <div class="form-group col-6">
                                        <label>Periode</label>
                                        <select class="js-example-basic-single" name="id_periode" style="width:100%">
                                            <option disabled selected>Pilih Periode</option>
                                            <?php foreach ($periode as $p) : ?>
                                                <option value="<?php echo $p->id_periode; ?>"><?php echo $p->tahun_penilai; ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-6">
                                        <label>Nama Guru</label>
                                        <select class="js-example-basic-single" name="id_guru" style="width:100%">
                                            <option disabled selected>Pilih Guru</option>
                                            <?php foreach ($guru as $g) : ?>
                                                <option value="<?php echo $g->id_guru; ?>"><?php echo $g->nama_guru; ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                    <!-- <div class="form-group col-6">
                                        <label>Kriteria</label>
                                        <select class="js-example-basic-single" name="id_kriteria" style="width:100%">
                                            <option disabled selected>Pilih Kriteria</option>
                                            <?php foreach ($kriteria as $k) : ?>
                                                <option value="<?php echo $k->id_kriteria; ?>"><?php echo $k->nama_kriteria; ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div> -->
                                    <!-- <div class="form-group col-6">
                                        <label for="exampleInputEmail1">Nilai</label>
                                        <input type="number" class="form-control" name="nilai" style="color: white;" id="exampleInputEmail1" placeholder="Masukan nama pelajaran">
                                    </div> -->
                                </div>
                                <input type="submit" name="submit" class="btn btn-primary me-2 mt-2" value="Submit">
                                <a href="<?php echo base_url('pelajaran'); ?>" class="btn btn-dark me-2 mt-2">Back</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else : ?>
        <?php redirect('auth/blocked') ?>
    <?php endif ?>