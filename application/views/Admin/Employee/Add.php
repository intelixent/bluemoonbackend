    <?php
    $this->load->view($role . '/temp_top');
    ?>
    <div class="modal  fade" id="view_modal">
    </div>


    <div class="page-content">
      <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h4 class="mb-0"><?php echo $page_title; ?></h4>

              <div class="page-title-right">
                <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="javascript: void(0);">Bluemoon</a></li>
                  <li class="breadcrumb-item active"><?php echo $page_title; ?></li>
                </ol>
              </div>

            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body">

                <h4 class="card-title"> Add Employee

                </h4>
                <form method="post" action="<?php echo base_url('Admin/Employee/insert'); ?>" required>
                  <div class="row">
                    <div class="col-sm-4">
                      <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" name="emp_name" id="emp_name" placeholder="Employee Name" required>
                      </div>
                    </div>

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label>Mobile Number</label>
                        <input type="text" class="form-control" name="emp_mob" id="" placeholder="Employee Mobile" required>
                      </div>
                    </div>

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label>Aadhar Number</label>
                        <input type="text" class="form-control" name="aadhar" id="" placeholder="Employee Aadhar Number" required>
                      </div>
                    </div>


                  </div>

                  <div class="row">
                    <div class="col-sm-4">
                      <div class="form-group">
                        <label>Choose Counter</label>
                        <select class="form-control select_common" name="site" required>
                          <option value="">Choose Counter</option>
                          <?php
                          foreach ($site_master as $site_master_1) {
                          ?>
                            <option value="<?php echo $site_master_1['site_id']; ?>"><?php echo $site_master_1['site_name'] . '-' . $site_master_1['site_location']; ?></option>
                          <?php } ?>


                        </select>
                      </div>
                    </div>

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label>Choose Department</label>
                        <select class="form-control select_common" name="department" required>
                          <option value="">Choose Department</option>
                          <?php
                          foreach ($department_master as $department_master_1) {
                          ?>
                            <option value="<?php echo $department_master_1['sno']; ?>"><?php echo $department_master_1['dep_name']; ?></option>
                          <?php } ?>

                        </select>
                      </div>
                    </div>

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label>Choose Designation</label>
                        <select class="form-control select_common" name="designation" required>
                          <option value="">Choose designation</option>
                          <?php
                          foreach ($designation as $designation_1) {
                          ?>
                            <option value="<?php echo $designation_1['des_id']; ?>"><?php echo $designation_1['des_name']; ?></option>
                          <?php } ?>

                        </select>
                      </div>
                    </div>




                  </div>

                  <hr />
                  <div class="row">

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label>Roles</label>
                        <select class="form-control " name="role" required>
                          <option value="">Choose Roles</option>
                          <option value="admin">Admin</option>
                          <option value="employee">Employee</option>
                          <option value="siteincharge">Site Incharge</option>
                          <option value="areamanager">Area Manager</option>

                        </select>
                      </div>

                    </div>

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label>DOJ</label>
                        <input type="date" class="form-control" name="doj" id="doj" required>
                      </div>
                    </div>

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label>Address</label>
                        <textarea class="form-control" name="address" id="address" placeholder="Address" required></textarea>
                      </div>
                    </div>

                  </div>
                  <hr />

                  <div class="row">

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label>PF Number</label>
                        <input type="text" class="form-control" name="uan" id="uan" placeholder="Employee PF Number" required>
                      </div>
                    </div>

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label>ESI Number</label>
                        <input type="text" class="form-control" name="esic" id="esic" placeholder="Employee ESI Number" required>
                      </div>
                    </div>

                    <div class="col-sm-4">
                      <div class="form-group">
                        <label>Gross Pay</label>
                        <input type="text" class="form-control" name="gross" id="gross" placeholder="Employee Gross" required>
                      </div>
                    </div>


                  </div>
                  <hr />

                  <div class="row">

                    <div class="col-sm-3">
                      <div class="form-group">
                        <label>Account Number</label>
                        <input type="text" class="form-control" name="acc_no" id="acc_no" placeholder="Employee Account Number" required>
                      </div>
                    </div>

                    <div class="col-sm-3">
                      <div class="form-group">
                        <label>Bank Name</label>
                        <input type="text" class="form-control" name="bank_name" id="bank_name" placeholder="Employee Bank" required>
                      </div>
                    </div>

                    <div class="col-sm-3">
                      <div class="form-group">
                        <label>Branch Name</label>
                        <input type="text" class="form-control" name="branch_name" id="branch_name" placeholder="Employee Branch" required>
                      </div>
                    </div>

                    <div class="col-sm-3">
                      <div class="form-group">
                        <label>IFSC Code</label>
                        <input type="text" class="form-control" name="ifsc_code" id="ifsc_code" placeholder="Employee IFSC" required>
                      </div>
                    </div>


                  </div>

                  <div class="row">
                    <div class="col-sm-12">
                      <button class="btn btn-primary" type="submit" name="emp_submit">Submit</button>
                    </div>
                  </div>

              </div>
            </div>
          </div>
        </div>


      </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->




    <?php
    $this->load->view($role . '/temp_bottom');
    ?>
    <script type="text/javascript">
      $(document).ready(function(e) {

        $(".select_common").select2();

        <?php
        if ($this->session->flashdata('not')) {
        ?>
          toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>



        $(document).on('change', '.prod_change', function(e) {
          var product_id = $(this).val();

          $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Settings_controller/get_existing_price_list",
            cache: false,
            data: {
              "product_id": product_id
            },
            //dataType:"json",
            beforeSend: function() {
              loadera_show('Loading...');
            },
            success: function(result) {
              $(".view_price_city_form").html(result);

              loadera_hide();
            },
            error: function(err, sts, xh) {
              console.log(err.responseText);
            }
          });

        });

        $(document).on('click', '.view_price_list', function(e) {
          var product_id = $(this).data('product_id');
          $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Settings_controller/price_update_form",
            cache: false,
            data: {
              "product_id": product_id
            },
            //dataType:"json",
            beforeSend: function() {
              loadera_show('Loading...');
            },
            success: function(result) {
              $("#view_modal").html(result);
              $(".select_common_1").select2();
              $("#view_modal").modal('show');
              loadera_hide();
            },
            error: function(err, sts, xh) {
              console.log(err.responseText);
            }
          });

        });
      });
    </script>
    <?php
    $this->load->view($role . '/temp_footer');
    ?>