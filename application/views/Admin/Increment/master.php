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

        <form method="get" class="get_inc_reports" method="post">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="my_style card-body">
                            <h4 class="card-title mb-4"><b>Employee Increment Master</b></h4>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label for="employee_filter" class="form-label">Filter by Employee:</label>
                                    <select class="form-select select_common emp_id" id="emp_id" name="emp_id">
                                        <option value="">All Employees</option>
                                        <?php foreach ($list_employee as $employee) : ?>
                                            <option value="<?php echo $employee['emp_id']; ?>"><?php echo $employee['name'] . '-' . $employee['emp_code']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <div class="view_html_div">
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
        $('.date_timepicker').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD HH:mm',
            weekStart: 0,
            time: true
        });

        <?php if ($this->session->flashdata('not')) { ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>

        fetchIncrements();
    });

    function fetchIncrements(emp_id = '') {
        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Admin/Increment/get_increment",
            cache: false,
            data: {
                "emp_id": emp_id
            },
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(result) {
                $(".view_html_div").html(result);
                $(".select_common").select2();

                // Initialize DataTable if not already initialized
                if (!$.fn.DataTable.isDataTable('.myTable_2')) {
                    $(".myTable_2").DataTable({});
                }

                loadera_hide();
            },
            error: function(err, sts, xh) {
                console.log(err.responseText);
                loadera_hide();
            }
        });
    }

    $(document).on('change', '.emp_id', function(e) {
        var emp_id = $(this).val();
        fetchIncrements(emp_id);
    });

    $(document).on('submit', '.increment_form', function(e) {
        e.preventDefault();
        var data = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Admin/Increment/add_increment",
            cache: false,
            data: data,
            beforeSend: function() {
                loadera_show('Saving...');
            },
            success: function(result) {
                loadera_hide();
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Increment added successfully!',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            },
            error: function(err, sts, xh) {
                console.log(err.responseText);
                loadera_hide();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to add increment. Please try again.'
                });
            }
        });
    });

    // Delete Increment Handler
    $(document).on('click', '.delete-increment', function(e) {
        e.preventDefault();

        var incrementId = $(this).data('id');
        var employeeName = $(this).data('employee');

        Swal.fire({
            title: 'Are you sure?',
            html: 'Do you want to delete increment for <strong>' + employeeName + '</strong>?<br><br>This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                deleteIncrement(incrementId);
            }
        });
    });

    // Open Edit Modal and populate fields
    $(document).on('click', '.edit-increment', function(e) {
        e.preventDefault();

        var id = $(this).data('id');
        var emp_id = $(this).data('emp_id');
        var start_month = $(this).data('start_month');
        var start_year = $(this).data('start_year');
        var end_month = $(this).data('end_month');
        var end_year = $(this).data('end_year');
        var amount = $(this).data('amount');
        var remarks = $(this).data('remarks');

        // Populate the edit modal fields
        $('#edit_increment_id').val(id);
        $('#edit_emp_name').val(emp_id).trigger('change'); // select2
        $('#edit_start_month').val(start_month).trigger('change');
        $('#edit_start_year').val(start_year).trigger('change');
        $('#edit_end_month').val(end_month).trigger('change');
        $('#edit_end_year').val(end_year).trigger('change');
        $('#edit_amount').val(amount);
        $('#edit_remarks').val(remarks);

        $('#edit_modal').modal('show');
    });

    // Submit Edit Form
    $(document).on('submit', '.edit_increment_form', function(e) {
        e.preventDefault();
        var data = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Admin/Increment/edit_increment",
            cache: false,
            data: data,
            dataType: 'json',
            beforeSend: function() {
                loadera_show('Updating...');
            },
            success: function(response) {
                loadera_hide();
                if (response.success) {
                    $('#edit_modal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        var emp_id = $('.emp_id').val();
                        fetchIncrements(emp_id);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message
                    });
                }
            },
            error: function(err) {
                console.log(err.responseText);
                loadera_hide();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to update increment.'
                });
            }
        });
    });

    function deleteIncrement(incrementId) {
        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Admin/Increment/delete_increment",
            cache: false,
            data: {
                increment_id: incrementId
            },
            dataType: 'json',
            beforeSend: function() {
                Swal.fire({
                    title: 'Deleting...',
                    html: 'Please wait',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        // Refresh the increment list
                        var emp_id = $('.emp_id').val();
                        fetchIncrements(emp_id);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message
                    });
                }
            },
            error: function(err, sts, xh) {
                console.log(err.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to delete increment. Please try again.'
                });
            }
        });
    }
</script>

<?php
$this->load->view($role . '/temp_footer');
?>