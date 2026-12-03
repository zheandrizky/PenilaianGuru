<?php if ($this->session->userdata('role_id') == "admin") : ?>
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">List guru</h4>
                <!-- <p class="card-description"> Add class <code>.table-bordered</code> -->
                </p>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th> No </th>
                                <th> Nama lengkap </th>
                                <th> Email </th>
                                <th> Jenis Kelamin </th>
                                <th> Action </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($guru as $k) : ?>
                                <tr>
                                    <td> <?php echo $no++; ?> </td>
                                    <td> <?php echo $k->nama_guru; ?> </td>
                                    <td> <?php echo $k->email; ?> </td>
                                    <td> <?php echo $k->jenis_kelamin; ?> </td>
                                    <td> <a href="<?php echo base_url('absensi/listabsen/') . $k->id_users; ?>" class="btn btn-outline-success" title="Lihat Absensi" data-toggle="tooltip"><i class="mdi mdi-book-open"></i> Lihat</a> </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else : ?>
        <?php redirect('auth/blocked'); ?>
    <?php endif; ?>