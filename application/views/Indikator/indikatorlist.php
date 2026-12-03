<?php if ($this->session->userdata('role_id') == "admin") : ?>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">List indikator</h4>
                        <?php if (validation_errors()) : ?>
                            <div class="alert alert-danger" role="alert" style="padding-left: 23px;"><?php echo validation_errors('<p>', '</p>'); ?></div>
                        <?php endif; ?>
                        <?php if ($message = $this->session->flashdata('message')) : ?>
                            <div class="alert alert-success" role="alert" style="padding-left: 23px;"><?php echo $message['message']; ?></div>
                        <?php endif; ?>
                        <a href="<?php echo base_url('indikator/add'); ?>" class="btn btn-inverse-success for inverse buttons mb-2">Add data</a>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th> No </th>
                                        <th> Nama indikator </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($indikator as $g) : ?>
                                        <tr>
                                            <td> <?php echo $no++ ?> </td>
                                            <td> <?php echo $g->nama_indikator; ?> </td>
                                            <td>
                                                <a href="<?php echo base_url('indikator/update/' . $g->id_indikator); ?>" class="btn btn-inverse-warning for inverse buttons">Edit</a>
                                                <a href="<?php echo base_url('indikator/delete/' . $g->id_indikator); ?>" class="btn btn-inverse-danger for inverse buttons">Hapus</a>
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