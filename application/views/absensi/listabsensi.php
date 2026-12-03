<?php if ($this->session->userdata('role_id') == "admin") : ?>
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <?php foreach ($nama as $n) : ?>
                    <h4 class="card-title">List Absen <b><?php echo $n->nama_guru; ?></b></h4>
                <?php endforeach; ?>
                <!-- <p class="card-description"> Add class <code>.table-bordered</code> -->
                </p>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th> No </th>
                                <th> Tanggal Absen </th>
                                <th> Bukti </th>
                                <th> Status </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($absen as $k) : ?>
                                <tr>
                                    <td> <?php echo $no++; ?> </td>
                                    <td> <?php echo $k->tgl; ?> </td>
                                    <td> <?php echo $k->bukti; ?> </td>
                                    <td>
                                        <?php if ($k->status == 1) {
                                            echo '<button class="btn btn-success" style="float:center; width: 90px;" type="button">Masuk</button>';
                                        } elseif ($k->status == 3) {
                                            echo '<button style="float:center; width: 90px;" type="button" class="btn btn-warning">Izin</button>';
                                        } else {
                                            echo '<button style="float:center; width: 90px;" type="button" class="btn btn-danger">Sakit</button>';
                                        } ?>
                                    </td>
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