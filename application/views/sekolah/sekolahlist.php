<?php if ($this->session->userdata('role_id') == "admin") : ?>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">List Kriteria</h4>
                        <?php if (validation_errors()) : ?>
                            <div class="alert alert-danger" role="alert" style="padding-left: 23px;"><?php echo validation_errors('<p>', '</p>'); ?></div>
                        <?php endif; ?>
                        <?php if ($message = $this->session->flashdata('message')) : ?>
                            <div class="alert alert-success" role="alert" style="padding-left: 23px;"><?php echo $message['message']; ?></div>
                        <?php endif; ?>
                        <a href="<?php echo base_url('sekolah/add'); ?>" class="btn btn-inverse-success for inverse buttons mb-2">Add data</a>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th> No </th>
                                        <th> Nama Sekolah </th>
                                        <th> Kepala Sekolah </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($sekolah as $s) : ?>
                                        <tr>
                                            <td> <?php echo $no++ ?> </td>
                                            <td> <?php echo $s->nama_sekolah; ?> </td>
                                            <td> <?php echo $s->kepala_sekolah; ?> </td>
                                            <td>
                                                <a href="<?php echo base_url('sekolah/update/' . $s->id_sekolah); ?>" class="btn btn-inverse-warning for inverse buttons">Edit</a>
                                                <a href="<?php echo base_url('sekolah/delete/' . $s->id_sekolah); ?>" class="btn btn-inverse-danger for inverse buttons">Hapus</a>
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
    <?php else : ?>
        <?php redirect('auth/blocked') ?>
    <?php endif ?>