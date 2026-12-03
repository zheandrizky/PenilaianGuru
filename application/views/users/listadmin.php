<?php if ($this->session->userdata('role_id') == "admin") : ?>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">List Admin</h4>
                        <?php if (validation_errors()) : ?>
                            <div class="alert alert-danger" role="alert" style="padding-left: 23px;"><?php echo validation_errors('<p>', '</p>'); ?></div>
                        <?php endif; ?>
                        <?php if ($message = $this->session->flashdata('message')) : ?>
                            <div class="alert alert-success" role="alert" style="padding-left: 23px;"><?php echo $message['message']; ?></div>
                        <?php endif; ?>
                        <a href="<?php echo base_url('users/add'); ?>" class="btn btn-inverse-success for inverse buttons mb-2">Add data</a>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th> No </th>
                                        <th> Nama Lengkap </th>
                                        <th> Username </th>
                                        <th> Email </th>
                                        <th> Role </th>
                                        <th> Set Active </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($admin as $g) : ?>
                                        <?php if ($g->role_id == "admin") : ?>
                                            <tr>
                                                <td> <?php echo $no++ ?> </td>
                                                <td> <?php echo $g->nama_lengkap; ?> </td>
                                                <td> <?php echo $g->username; ?> </td>
                                                <td> <?php echo $g->email; ?> </td>
                                                <td> <?php echo $g->role_id; ?> </td>
                                                <td> <?php if ($g->set_active == 0) {
                                                            echo "<button class='btn btn-outline-danger'>Non Active</button>";
                                                        } else {
                                                            echo "<button class='btn btn-outline-success'>Active</button>";
                                                        } ?>
                                                </td>
                                                <td>
                                                    <a href="<?php echo base_url('users/update/' . $g->id_users); ?>" class="btn btn-inverse-warning for inverse buttons">Edit</a>
                                                    <a href="<?php echo base_url('users/delete/' . $g->id_users); ?>" class="btn btn-inverse-danger for inverse buttons">Hapus</a>
                                                </td>
                                            </tr>
                                        <?php endif
                                        ?>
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