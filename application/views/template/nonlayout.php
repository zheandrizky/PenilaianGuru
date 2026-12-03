<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo $pageTitle ?></title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="<?php echo base_url() . "admin/template/"; ?>assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="<?php echo base_url() . "admin/template/"; ?>assets/vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="<?php echo base_url() . "admin/template/"; ?>assets/vendors/jvectormap/jquery-jvectormap.css">
    <link rel="stylesheet" href="<?php echo base_url() . "admin/template/"; ?>assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="<?php echo base_url() . "admin/template/"; ?>assets/vendors/owl-carousel-2/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo base_url() . "admin/template/"; ?>assets/vendors/owl-carousel-2/owl.theme.default.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="<?php echo base_url() . "admin/template/"; ?>assets/css/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="<?php echo base_url() . "admin/template/"; ?>assets/images/favicon.png" />
</head>

<body>
    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <nav class="navbar p-0 fixed-top d-flex flex-row">
            <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
                <a class="navbar-brand brand-logo-mini" href="index.html"><img src="assets/images/logo-mini.svg" alt="logo" /></a>
            </div>
            <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
                <ul class="navbar-nav navbar-nav-right">
                    <li class="nav-item dropdown d-none d-lg-block">
                        <a href="<?php echo base_url('auth/login') ?>" class="nav-link btn btn-success create-new-button"> Login </a>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- partial -->
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Login User</h4>
                            <!-- <p class="card-description"> Add class <code>.table-bordered</code> -->
                            </p>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th> No </th>
                                            <th> Level </th>
                                            <th> Username </th>
                                            <th> Password </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td> 1 </td>
                                            <td> Admin </td>
                                            <td> administrator </td>
                                            <td> password </td>
                                        </tr>
                                        <tr>
                                            <td> 2 </td>
                                            <td> guru </td>
                                            <td> bunadia </td>
                                            <td> 123456 </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <script src="<?php echo base_url() . "admin/template/"; ?>assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="<?php echo base_url() . "admin/template/"; ?>assets/vendors/chart.js/Chart.min.js"></script>
    <script src="<?php echo base_url() . "admin/template/"; ?>assets/vendors/progressbar.js/progressbar.min.js"></script>
    <script src="<?php echo base_url() . "admin/template/"; ?>assets/vendors/jvectormap/jquery-jvectormap.min.js"></script>
    <script src="<?php echo base_url() . "admin/template/"; ?>assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
    <script src="<?php echo base_url() . "admin/template/"; ?>assets/vendors/owl-carousel-2/owl.carousel.min.js"></script>
    <script src="<?php echo base_url() . "admin/template/"; ?>assets/js/jquery.cookie.js" type="text/javascript"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="<?php echo base_url() . "admin/template/"; ?>assets/js/off-canvas.js"></script>
    <script src="<?php echo base_url() . "admin/template/"; ?>assets/js/hoverable-collapse.js"></script>
    <script src="<?php echo base_url() . "admin/template/"; ?>assets/js/misc.js"></script>
    <script src="<?php echo base_url() . "admin/template/"; ?>assets/js/settings.js"></script>
    <script src="<?php echo base_url() . "admin/template/"; ?>assets/js/todolist.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="<?php echo base_url() . "admin/template/"; ?>assets/js/dashboard.js"></script>
    <!-- End custom js for this page -->
</body>

</html>