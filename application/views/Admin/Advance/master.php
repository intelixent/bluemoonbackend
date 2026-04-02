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

        <div class="modal fade" id="add_modal">
            <div class="modal-dialog" role="document" data-backdrop="false">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle"><b>Add Advance</b></h5>
                        <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <form name="advance_form" class="from-horizontal advance_form" method="post" action="#" enctype="multipart/form-data">
                        <div class="row modal-padding">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label>Choose Employee</label>
                                    <select class="select_common" name="emp_name" id="emp_name" style="width:100%" required>
                                        <option value="">Choose Employee</option>
                                        <?php
                                        foreach ($list_employee as $list_employee_1) :
                                        ?>
                                            <option value="<?php echo $list_employee_1['emp_id']; ?>"><?php echo $list_employee_1['name'] . '-' . $list_employee_1['emp_code']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" class="form-control datepicker" name="adv_date" id="" placeholder="Advance Date" required>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label>Amount</label>
                                    <input type="number" class="form-control " name="adv_amount" id="" placeholder="Advance Amount" required>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label>Remarks</label>
                                    <textarea class="form-control" name="adv_remarks" id="" placeholder="Remarks" required></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-primary no-print status_submit " id="update_statue" type="submit"><i class="fa fa-print"></i> Submit </button>
                            <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Approve Advance Modal -->
        <div class="modal fade" id="approve_modal">
            <div class="modal-dialog" role="document" data-backdrop="false">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="approveModalTitle"><b>Approve Advance</b></h5>
                        <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <form name="approve_advance_form" class="from-horizontal approve_advance_form" method="post" action="#" enctype="multipart/form-data">
                        <input type="hidden" name="approve_sno" id="approve_sno">

                        <div class="row modal-padding">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label>Employee</label>
                                    <input type="text" class="form-control" id="approve_emp_name" readonly style="background-color: #f8f9fa;">
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" class="form-control datepicker" name="approve_adv_date" id="approve_adv_date" placeholder="Advance Date" required>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label>Amount</label>
                                    <input type="number" class="form-control" name="approve_adv_amount" id="approve_adv_amount" placeholder="Advance Amount" required>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label>Remarks</label>
                                    <textarea class="form-control" id="approve_adv_remarks" readonly style="background-color: #f8f9fa;"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-success no-print" type="submit"><i class="fa fa-check"></i> Approve</button>
                            <button class="btn btn-danger no-print" type="button" id="decline_btn"><i class="fa fa-times"></i> Decline</button>
                            <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <form method="get" class="get_inc_reports" method="post">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="my_style card-body">
                            <h4 class="card-title mb-4"><b>Employee Advance Master</b></h4>
                            <div class="row">
                                <div class="col-lg-4" id="custom_div">
                                    <label class="control-label mt-3">Date</label>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" id="from_date" name="from_date" placeholder="Form" value="<?php echo (isset($_GET['from_date']) ? $_GET['from_date'] : date('Y-m-d')); ?>">
                                            <span class="input-group-text">TO</span>
                                            <input type="text" id="to_date" name="to_date" class="form-control datepicker" placeholder="To" value="<?php echo (isset($_GET['to_date']) ? $_GET['to_date'] : date('Y-m-d')); ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label class="control-label mt-3">Employee</label>
                                    <select class="form-select select_common emp_id" id="emp_id" name="emp_id">
                                        <option value="">All Employees</option>
                                        <?php foreach ($list_employee as $employee) : ?>
                                            <option value="<?php echo $employee['emp_id']; ?>"><?php echo $employee['name'] . '-' . $employee['emp_code']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-muted">
                            <button type="submit" class="btn btn-info" style="float:right">GO</button>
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
        $('.datepicker').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });

        <?php if ($this->session->flashdata('not')) { ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>

        // Load table on page load with current date
        $('.get_inc_reports').submit();
    });

    $(document).on('submit', '.get_inc_reports', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Admin/Advance/get_advance",
            cache: false,
            data: formData,
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(result) {
                $(".view_html_div").html(result);
                $(".select_common").select2();
                $(".myTable_2").DataTable({
                    paging: false,
                });
                loadera_hide();
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    $(document).on('submit', '.advance_form', function(e) {
        e.preventDefault();
        var data = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Admin/Employee/add_advance",
            cache: false,
            data: data,
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(result) {
                $('#add_modal').modal('hide');
                toastr.success('Advance added successfully!');
                $('.get_inc_reports').submit(); // Refresh the list instead of page reload
                loadera_hide();
            },
            error: function(err, sts, xh) {
                console.log(err.responseText);
                loadera_hide();
            }
        });
    });

    $(document).on('click', '.adv_delete', function(e) {
        var sno = $(this).data('sno');

        Swal.fire({
            title: "Are you sure? You want to delete this advance?",
            type: "warning",
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel'
        }).then((willDelete) => {
            if (willDelete.value == true) {
                $.ajax({
                    type: 'POST',
                    url: "<?php echo base_url(); ?>Admin/Advance/adv_delete",
                    cache: false,
                    data: {
                        "sno": sno
                    },
                    beforeSend: function() {
                        loadera_show('Loading...');
                    },
                    success: function(data) {
                        toastr.success('Advance deleted successfully!');
                        $('.get_inc_reports').submit(); // Refresh the list instead of page reload
                        loadera_hide();
                    },
                    error: function(err, sts, xh) {
                        console.log(err.responseText);
                        loadera_hide();
                    }
                });
            }
        });
    });

    // Approve advance click handler - populate modal
    $(document).on('click', '.adv_approve', function(e) {
        var sno = $(this).data('sno');
        var emp_id = $(this).data('emp');
        var emp_name = $(this).data('empname');
        var amount = $(this).data('amount');
        var date = $(this).data('date');
        var remarks = $(this).data('remarks');

        $('#approve_sno').val(sno);
        $('#approve_emp_name').val(emp_name);
        $('#approve_adv_amount').val(amount);
        $('#approve_adv_date').val(date);
        $('#approve_adv_remarks').val(remarks);
    });

    // Approve form submission
    $(document).on('submit', '.approve_advance_form', function(e) {
        e.preventDefault();
        var data = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Admin/Advance/approve_advance",
            cache: false,
            data: data,
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(result) {
                $('#approve_modal').modal('hide');
                toastr.success('Advance approved successfully!');
                $('.get_inc_reports').submit(); // Refresh the list
                loadera_hide();
            },
            error: function(err, sts, xh) {
                console.log(err.responseText);
                loadera_hide();
            }
        });
    });

    // Decline button in modal
    $(document).on('click', '#decline_btn', function(e) {
        var sno = $('#approve_sno').val();

        Swal.fire({
            title: "Are you sure you want to decline this advance?",
            type: "warning",
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonText: 'Yes, Decline',
            cancelButtonText: 'Cancel'
        }).then((willDecline) => {
            if (willDecline.value == true) {
                $.ajax({
                    type: 'POST',
                    url: "<?php echo base_url(); ?>Admin/Advance/decline_advance",
                    cache: false,
                    data: {
                        "sno": sno
                    },
                    beforeSend: function() {
                        loadera_show('Loading...');
                    },
                    success: function(data) {
                        $('#approve_modal').modal('hide');
                        toastr.info('Advance declined successfully!');
                        $('.get_inc_reports').submit(); // Refresh the list
                        loadera_hide();
                    },
                    error: function(err, sts, xh) {
                        console.log(err.responseText);
                        loadera_hide();
                    }
                });
            }
        });
    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>