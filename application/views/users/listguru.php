<?php if ($this->session->userdata('role_id') == "admin") : ?>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">List Guru</h4>
                        <?php if (validation_errors()) : ?>
                            <div class="alert alert-danger" role="alert" style="padding-left: 23px;"><?php echo validation_errors('<p>', '</p>'); ?></div>
                        <?php endif; ?>
                        <?php if ($message = $this->session->flashdata('message')) : ?>
                            <div class="alert alert-success" role="alert" style="padding-left: 23px;"><?php echo $message['message']; ?></div>
                        <?php endif; ?>
                        <a href="<?php echo base_url('guru/add'); ?>" class="btn btn-inverse-success for inverse buttons mb-2">Add data</a>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th> No </th>
                                        <th> Username </th>
                                        <th> Periode </th>
                                        <th> Nama Guru </th>
                                        <th> Alamat </th>
                                        <th> Email </th>
                                        <th> No Telepon </th>
                                        <th> Jenis Kelamin </th>
                                        <th> Set Active </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($guru as $g) : ?>
                                        <tr>
                                            <td> <?php echo $no++ ?> </td>
                                            <td> <?php echo $g->username; ?> </td>
                                            <td> <?php echo $g->tahun_penilai; ?> </td>
                                            <td> <?php echo $g->nama_guru; ?> </td>
                                            <td> <?php echo $g->alamat; ?> </td>
                                            <td> <?php echo $g->email; ?> </td>
                                            <td> <?php echo $g->no_telp; ?> </td>
                                            <td> <?php echo $g->jenis_kelamin; ?> </td>
                                            <td> <?php if ($g->set_active == 0) {
                                                        echo "<button class='btn btn-outline-danger'>Non Active</button>";
                                                    } else {
                                                        echo "<button class='btn btn-outline-success'>Active</button>";
                                                    } ?>
                                            </td>
                                            <td>
                                                <?php

                                                $query = $this->db->query("select id_guru from nilai where id_guru='$g->id_guru' ");
                                                if ($query->num_rows() > 0) { ?>
                                                    <a href="<?php echo base_url('repairment/print_doc/') .  $g->id_guru ?>" class="btn btn-inverse-primary for inverse buttons">Print</a>
                                                <?php } ?>
                                                <a href="<?php echo base_url('penilaian/update/') .  $g->id_guru ?>" class="btn btn-inverse-warning for inverse buttons">Nilai</a>
                                                <a href="<?php echo base_url('guru/update/') . $g->id_users . '/' . $g->id_guru ?>" class="btn btn-inverse-warning for inverse buttons">Edit</a>
                                                <a href="<?php echo base_url('guru/delete/') . $g->id_guru . '/' . $g->id_users ?>" class="btn btn-inverse-danger for inverse buttons">Hapus</a>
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