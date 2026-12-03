<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo $pageTitle ?></title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="<?php echo base_url(). "admin/template/"; ?>assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="<?php echo base_url(). "admin/template/"; ?>assets/vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="<?php echo base_url(). "admin/template/"; ?>assets/vendors/select2/select2.min.css">
    <link rel="stylesheet" href="<?php echo base_url(). "admin/template/"; ?>assets/vendors/select2-bootstrap-theme/select2-bootstrap.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="<?php echo base_url(). "admin/template/"; ?>assets/css/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="<?php echo base_url(). "admin/template/"; ?>assets/images/favicon.png" />
  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:<?php echo base_url(). "admin/template/"; ?>partials/_sidebar.html -->
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:<?php echo base_url(). "admin/template/"; ?>partials/_navbar.html -->
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> Register Account </h3>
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
                      <div class="form-group">
                        <label for="exampleInputEmail1">Email address</label>
                        <input type="email" class="form-control" name="email" style="color: white;" id="exampleInputEmail1" placeholder="Email">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputUsername1">Username</label>
                        <input type="text" class="form-control" name="username" style="color: white;" id="exampleInputUsername1" placeholder="Username">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1">Password</label>
                        <input type="password" class="form-control" name="password" style="color: white;" id="exampleInputPassword1" placeholder="Password">
                      </div>
                      <!-- <div class="form-group">
                        <label for="exampleInputConfirmPassword1">Confirm Password</label>
                        <input type="password" class="form-control" name="password_conf" style="color: white;" id="exampleInputConfirmPassword1" placeholder="Password">
                      </div> -->
                      <input type="submit" name="submit" class="btn btn-primary me-2" value="Submit">
                      <a href="<?php echo base_url('auth/login'); ?>" class="btn btn-dark">Back</a>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- content-wrapper ends -->
          <!-- partial:<?php echo base_url(). "admin/template/"; ?>partials/_footer.html -->
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="<?php echo base_url(). "admin/template/"; ?>assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="<?php echo base_url(). "admin/template/"; ?>assets/vendors/select2/select2.min.js"></script>
    <script src="<?php echo base_url(). "admin/template/"; ?>assets/vendors/typeahead.js/typeahead.bundle.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="<?php echo base_url(). "admin/template/"; ?>assets/js/off-canvas.js"></script>
    <script src="<?php echo base_url(). "admin/template/"; ?>assets/js/hoverable-collapse.js"></script>
    <script src="<?php echo base_url(). "admin/template/"; ?>assets/js/misc.js"></script>
    <script src="<?php echo base_url(). "admin/template/"; ?>assets/js/settings.js"></script>
    <script src="<?php echo base_url(). "admin/template/"; ?>assets/js/todolist.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="<?php echo base_url(). "admin/template/"; ?>assets/js/file-upload.js"></script>
    <script src="<?php echo base_url(). "admin/template/"; ?>assets/js/typeahead.js"></script>
    <script src="<?php echo base_url(). "admin/template/"; ?>assets/js/select2.js"></script>
    <!-- End custom js for this page -->
  </body>
</html>