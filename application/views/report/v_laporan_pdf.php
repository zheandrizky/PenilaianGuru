<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Sertifikat</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- <link rel="stylesheet" href="<?php echo base_url() . 'assets/report/printable.css'; ?>"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <style>
        body {
            /* font-family: Arial, Helvetica, sans-serif; */
            font-size: 14px;
            border-style: solid;
            border-color: #094f71;
            border-width: 5px;
        }

        .konten,
        .container {
            margin-top: 50px;
            margin-bottom: 100px;
            margin-right: 100px;
            margin-left: 80px;
        }

        #service th {
            border: 1px solid black !important;
        }

        #service td {
            border: 1px solid black !important;
            padding: 2px;
        }
    </style>
</head>

<body>
    <div class="konten">
        <header class="align-center">
            <div class="row">
                <div class="col-12">
                    <p align="center" style=" font-size:1.5rem; font-weight: bold;">Hasil Penilaian Guru</p>
                </div>
            </div>
        </header><br>
        <footer class="align-center">
        </footer>
        <main class="wrapper">
            <section class="invoice">
                <div class="row">
                    <div class="col-12">
                        <table>
                            <tbody>
                                <tr>
                                    <td>Nama</td>
                                    <td></td>
                                    <td>: </td>
                                    <?php foreach ($guru as $g) : ?>
                                        <td><?php echo $g->nama_guru; ?></td>
                                    <?php endforeach ?>
                                </tr>
                                <tr>
                                    <td>Alamat</td>
                                    <td></td>
                                    <td>: </td>
                                    <?php foreach ($guru as $g) : ?>
                                        <td><?php echo $g->alamat; ?></td>
                                    <?php endforeach ?>
                                </tr>
                                <tr>
                                    <td>Jenis kelamin</td>
                                    <td></td>
                                    <td>: </td>
                                    <?php foreach ($guru as $g) : ?>
                                        <td><?php echo $g->jenis_kelamin; ?></td>
                                    <?php endforeach ?>
                                </tr>
                                <tr>
                                    <td>No. Telp</td>
                                    <td></td>
                                    <td>: </td>
                                    <?php foreach ($guru as $g) : ?>
                                        <td><?php echo $g->no_telp; ?></td>
                                    <?php endforeach ?>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class=" row">
                    <div class="col-12">
                        <table id="service">
                            <thead>
                                <tr>
                                    <th style="width: 25px;text-align: center;">No</th>
                                    <th style="width: 420px;">Kompetensi</th>
                                    <!-- <th style="width: 420px;">Program Pelatihan Yang Dinilai</th> -->
                                    <th style="width: 80px; text-align:center">Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($nilai as $n) : ?>
                                    <tr>
                                        <td>
                                            <center> <?php echo $no++; ?> </center>
                                        </td>
                                        <td><?php echo $n->nama_indikator; ?></td>
                                        <td style="width: 80px; text-align:center"><?php echo $n->nilai; ?></td>
                                        <!-- <td></td> -->
                                    </tr>
                                <?php endforeach ?>
                            <tfoot>

                                <tr>
                                    <!-- <td colspan="2" style="background-color: skyblue;"><b>Nilai Rata Rata Akhir Sikap</b> </td> -->

                                    <td colspan="2" style="background-color: skyblue;">
                                        <center> <b>Rata-rata (Hasil Penilaian Kinerja Guru)</b> </center>
                                    </td>
                                    <td style="background-color: skyblue;">
                                        <center>
                                            <?php
                                            $total = 0;
                                            foreach ($nilai as $n) {
                                                $total += $n->nilai;
                                            }

                                            $query = $this->db->query('SELECT * FROM indikator');

                                            $nrow = $query->num_rows();

                                            echo $total / $nrow;
                                            ?>
                                        </center>

                                    </td>
                                </tr>
                                <!-- <tr>
                                    <td colspan="2"><b>Pengetahuan Dan Keterampilan</b> </td>
                                    <td></td>
                                </tr> -->
                                <!-- <tr>
                                </tr> -->
                            </tfoot>
                            <!-- <tr>
                                <td class="align-right" colspan="2"><b>Nilai Rata Rata Akhir Pengetahuan Dan Keterampilan</b></td>
                                <td></td>
                            </tr> -->
                            <!-- <tr>
                                <td></td>
                                <td class="align-right"><b>Jumlah Total Seluruh Nilai</b></td>
                                <td align="center" class="font-bold"><b>

                                    </b>
                                </td>
                            </tr> -->
                            <!-- <tr>
                                <td style="background-color: skyblue;"></td>
                                <td class="align-right" style="background-color: skyblue;"><b>Rata Rata Nilai</b></td>
                                <td class="font-bold" align="center" style="background-color: skyblue;"><b><u>
                                        </u></b>
                                </td>
                            </tr> -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>

</html>