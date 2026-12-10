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
              <li class="breadcrumb-item"><a href="javascript: void(0);">HHH Car Care</a></li>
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

            <h4 class="card-title"> Update Employee

            </h4>
            <form method="post" action="<?php echo base_url('Admin/employee/update_emp/' . $emp_id); ?>" enctype="multipart/form-data" id="emp_update_form" required>
              <div class="row">
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Name</label>
                    <input type="text" class="form-control" name="emp_name" id="emp_name" placeholder="Employee Name" value="<?php echo $emp_details['name']; ?>" required>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Employee Code</label>
                    <input type="text" class="form-control" name="emp_code" id="" value="<?php echo $emp_details['emp_code']; ?>" placeholder="Employee Code">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="text" class="form-control" name="emp_mob" id="" value="<?php echo $emp_details['mobile']; ?>" placeholder="Employee Mobile">
                  </div>
                </div>


              </div>


              <div class="row">
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Choose Site</label>
                    <select class="form-control select_common" name="site[]" multiple required>
                      <option value="">Choose Site</option>
                      <?php
                      foreach ($site_master as $site_master_1) {
                        if (in_array($site_master_1['site_id'], explode(',', $emp_details['site_id'])) == true) {
                          $selected = "selected";
                        } else {
                          $selected = "";
                        }
                      ?>
                        <option value="<?php echo $site_master_1['site_id']; ?>" <?php echo $selected; ?>><?php echo $site_master_1['site_name'] . '-' . $site_master_1['site_location']; ?></option>
                      <?php } ?>


                    </select>
                  </div>
                </div>

                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Choose Department</label>
                    <select class="form-control select_common" name="department" required>
                      <option value="">Choose department</option>
                      <?php
                      foreach ($department_master as $department_master_1) {
                        if ($emp_details['department'] == $department_master_1['sno']) {
                          $selected = "selected";
                        } else {
                          $selected = "";
                        }
                      ?>
                        <option value="<?php echo $department_master_1['sno']; ?>" <?php echo $selected; ?>><?php echo $department_master_1['dep_name']; ?></option>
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
                        if ($emp_details['designation'] == $designation_1['des_id']) {
                          $selected = "selected";
                        } else {
                          $selected = "";
                        }
                      ?>
                        <option value="<?php echo $designation_1['des_id']; ?>" <?php echo $selected; ?>><?php echo $designation_1['des_name']; ?></option>
                      <?php } ?>

                    </select>
                  </div>
                </div>

              </div>

              <div class="row">
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Aadhar Number</label>
                    <input type="text" class="form-control" name="aadhar" id="" value="<?php echo $emp_details['aadhar']; ?>" placeholder="Employee Aadhar Number">
                  </div>
                </div>

                <div class="col-sm-4">
                  <div class="form-group">
                    <label>DOJ</label>
                    <input type="date" class="form-control" name="doj" id="doj" value="<?php echo $emp_details['doj']; ?>" required>
                  </div>
                </div>

                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Address</label>
                    <textarea class="form-control" name="address" id="address" placeholder="Address" required><?php echo $emp_details['address']; ?></textarea>
                  </div>
                </div>
              </div>

              <hr />

              <div class="row">


                <div class="col-sm-3">
                  <div class="form-group">
                    <label>Gross Salary</label>
                    <input type="text" class="form-control" name="gross_salary" id="" value="<?php echo $emp_details['gross']; ?>" placeholder="Gross Amount" required>
                  </div>
                </div>

                <div class="col-sm-3">
                  <div class="form-group">
                    <label>PF Number</label>
                    <input type="text" class="form-control" name="uan" id="uan" placeholder="Employee PF Number" value="<?php echo $emp_details['uan']; ?>" required>
                  </div>
                </div>

                <div class="col-sm-3">
                  <div class="form-group">
                    <label>ESI Number</label>
                    <input type="text" class="form-control" name="esic" id="esic" placeholder="Employee ESI Number" value="<?php echo $emp_details['esic']; ?>" required>
                  </div>
                </div>

                <div class="col-sm-3 p-4">
                    <div class="form-group d-flex align-items-center">
                        <input type="checkbox" name="pf_status" value="1" <?php echo ($emp_details['pf_status'] == 1) ? 'checked' : ''; ?>>
                        <label class="me-2">ESI / PF Employee</label>
                    </div>
                </div>

                <div class="col-sm-3">
                  <div class="form-group">
                    <label>Gross (PF &amp; ESI)</label>
                    <input type="number" step="0.01" min="0" class="form-control" name="gross_pf_esi" id="gross_pf_esi" value="<?php echo isset($emp_details['gross_pf_esi']) ? $emp_details['gross_pf_esi'] : ''; ?>" placeholder="Gross for PF &amp; ESI">
                  </div>
                </div>
              </div>

              <div class="row">

                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Roles</label>
                    <select class="form-control " name="role" required>
                      <option value="">Choose Roles</option>
                      <option value="admin" <?php echo ($emp_details['role'] == "admin" ? "selected" : ""); ?>>Admin</option>
                      <option value="employee" <?php echo ($emp_details['role'] == "employee" ? "selected" : ""); ?>>Employee</option>
                      <option value="siteincharge" <?php echo ($emp_details['role'] == "siteincharge" ? "selected" : ""); ?>>Site Incharge</option>
                      <option value="areamanager" <?php echo ($emp_details['role'] == "areamanager" ? "selected" : ""); ?>>Area Manager</option>
                    </select>
                  </div>
                </div>




                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Username</label>
                    <input type="text" class="form-control" name="username" id="" value="<?php echo $emp_details['user_name']; ?>" placeholder="Username" required>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Password</label>
                    <input type="text" class="form-control" name="pasword" id="" value="<?php echo $emp_details['org_pwd']; ?>" placeholder="Password" required>
                  </div>
                </div>

              </div>

              <hr />
              <div class="row">
                <div class="col-sm-3">
                  <div class="form-group">
                    <label>Account Number</label>
                    <input type="text" class="form-control" name="acc_no" id="acc_no" placeholder="Employee Account Number" value="<?php echo $emp_details['acc_no']; ?>" required>
                  </div>
                </div>

                <div class="col-sm-3">
                  <div class="form-group">
                    <label>Bank Name</label>
                    <input type="text" class="form-control" name="bank_name" id="bank_name" placeholder="Employee Bank" value="<?php echo $emp_details['bank_name']; ?>" required>
                  </div>
                </div>

                <div class="col-sm-3">
                  <div class="form-group">
                    <label>Branch Name</label>
                    <input type="text" class="form-control" name="branch_name" id="branch_name" placeholder="Employee Branch" value="<?php echo $emp_details['branch_name']; ?>" required>
                  </div>
                </div>

                <div class="col-sm-3">
                  <div class="form-group">
                    <label>IFSC Code</label>
                    <input type="text" class="form-control" name="ifsc_code" id="ifsc_code" placeholder="Employee IFSC" value="<?php echo $emp_details['ifsc_code']; ?>" required>
                  </div>
                </div>
              </div>

              <hr />

              <div class="row">
                <div class="col-sm-12">
                  <label>KYC Documents</label>

                  <ul id="existing_kyc_list" class="list-group mb-2">
                    <?php
                    if (!empty($emp_details['kyc_files'])) {
                        $kyc_files_arr = explode(',', $emp_details['kyc_files']);
                        foreach ($kyc_files_arr as $kyc_file) {
                            $kyc_file = trim($kyc_file);
                            if ($kyc_file === '') continue;
                    ?>
                      <li class="list-group-item d-flex justify-content-between align-items-center" data-filename="<?php echo $kyc_file; ?>">
                        <a href="<?php echo base_url('Admin/employee/download_kyc_file/' . $kyc_file); ?>" target="_blank">
                          <?php echo $kyc_file; ?>
                        </a>
                        <button type="button" class="btn btn-sm btn-danger remove_kyc_file" data-filename="<?php echo $kyc_file; ?>">
                          Remove
                        </button>
                      </li>
                    <?php
                        }
                    }
                    ?>
                  </ul>

                  <input type="file" class="form-control" name="kyc_files[]" id="kyc_files" multiple>
                  <small class="text-muted">Add more documents if needed.</small>

                  <!-- Collects filenames marked for removal, comma separated -->
                  <input type="hidden" name="removed_kyc_files" id="removed_kyc_files" value="">
                </div>
              </div>

              <div class="row">
                <div class="col-sm-12">
                  <button class="btn btn-primary" type="submit" name="emp_submit">Update</button>
                </div>
              </div>
            </form>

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

    // ---- KYC Remove file handling ----
    $(document).on('click', '.remove_kyc_file', function(e) {
        e.preventDefault();
        var filename = $(this).data('filename');
        var removedInput = $('#removed_kyc_files');
        var current = removedInput.val();
        var removedArr = current ? current.split(',') : [];

        if (removedArr.indexOf(filename) === -1) {
            removedArr.push(filename);
        }
        removedInput.val(removedArr.join(','));

        // Remove the row from the visible list
        $('#existing_kyc_list li[data-filename="' + filename + '"]').remove();
    });
  });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>