<?php
$this->load->view($role . '/temp_top');
?>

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
      <div class="col-lg-12">
        <div class="card">
          <div class="my_style card-body">
            <h4 class="card-title mb-4"><b>Add Employee Attendance</b></h4>

            <form class="attendance_form">
              <div class="row">
                <!-- Employee -->
                <div class="col-lg-4">
                  <label class="control-label mt-3">Employee <span class="text-danger">*</span></label>
                  <select class="form-select select_common" id="emp_id" name="emp_id" required>
                    <option value="">Select Employee</option>
                    <?php foreach ($list_employee as $employee) : ?>
                      <option value="<?php echo $employee['emp_id']; ?>">
                        <?php echo $employee['name'] . ' - ' . $employee['emp_code']; ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <!-- Date -->
                <div class="col-lg-4">
                  <label class="control-label mt-3">Date <span class="text-danger">*</span></label>
                  <input type="text" class="form-control datepicker" name="date" id="date"
                    value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <!-- In Time -->
                <div class="col-lg-2">
                  <label class="control-label mt-3">In Time <span class="text-danger">*</span></label>
                  <input type="time" class="form-control" name="in_time" id="in_time" required>
                </div>

                <!-- Out Time -->
                <div class="col-lg-2">
                  <label class="control-label mt-3">Out Time <span class="text-danger">*</span></label>
                  <input type="time" class="form-control" name="out_time" id="out_time" required>
                </div>
              </div>

              <div class="text-muted mt-3">
                <button type="submit" class="btn btn-info" style="float:right">Save</button>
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
  $(document).ready(function() {
    $(".select_common").select2();
    $('.datepicker').bootstrapMaterialDatePicker({
      weekStart: 0,
      time: false,
      format: 'YYYY-MM-DD',
      maxDate: new Date()
    });

    <?php if ($this->session->flashdata('not')) { ?>
      toastr.info('<?php echo $this->session->flashdata('not'); ?>');
    <?php } ?>
  });

  $(document).on('submit', '.attendance_form', function(e) {
    e.preventDefault();

    // Get form data
    var emp_id = $('#emp_id').val();
    var date = $('#date').val();
    var in_time = $('#in_time').val();
    var out_time = $('#out_time').val();

    // Validate fields
    if (!emp_id) {
      toastr.error('Please select an employee');
      return false;
    }

    if (!date) {
      toastr.error('Please select a date');
      return false;
    }

    var today = new Date();
    today.setHours(0, 0, 0, 0);
    var selectedDate = new Date(date);
    selectedDate.setHours(0, 0, 0, 0);

    if (selectedDate > today) {
      toastr.error('Attendance cannot be added for a future date');
      return false;
    }

    if (!in_time || !out_time) {
      toastr.error('Please enter both in time and out time');
      return false;
    }

    // Validate time logic
    if (in_time >= out_time) {
      toastr.warning('Out time must be greater than in time');
      return false;
    }

    var data = $(this).serialize();

    $.ajax({
      type: 'POST',
      url: "<?php echo base_url(); ?>Admin/Employee/store_attendance",
      data: data,
      dataType: 'json',
      beforeSend: function() {
        loadera_show('Saving attendance...');
        $('.btn-info').prop('disabled', true);
      },
      success: function(response) {
        loadera_hide();
        $('.btn-info').prop('disabled', false);

        if (response.status === 'success') {
          toastr.success(response.message);
          location.reload();
        } else {
          toastr.error(response.message);
        }
      },
      error: function(xhr, status, error) {
        loadera_hide();
        $('.btn-info').prop('disabled', false);

        console.error('Error:', xhr.responseText);
        toastr.error('An error occurred while saving attendance. Please try again.');
      }
    });

    return false;
  });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>