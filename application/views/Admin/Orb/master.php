<?php
$this->load->view($role . '/temp_top');
?>

<div class="modal  fade" id="updateModal"></div>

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

        <form method="get" class="get_orbs_reports" method="post">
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
        <?php
        if ($this->session->flashdata('not')) {
        ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>

    });

    $(document).on('submit', '.get_orbs_reports', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Admin/Orb/get_orb",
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
            url: "<?php echo base_url(); ?>Admin/Orb/add_orb",
            cache: false,
            data: data,
            //dataType:"json",
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(result) {
                location.reload(-1);
                //	loadera_hide();


            },
            error: function(err, sts, xh) {
                console.log(err.responseText);
            }
        });
    });

    $(document).on('click', '.orb_update', function() {
        var sno = $(this).data('sno');

        $.ajax({
            url: '<?php echo base_url('Admin/Orb/get_orb_data'); ?>',
            type: 'POST',
            data: {
                sno: sno
            },
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(response) {
                if (response) {
                    $("#updateModal").html(response);
                    $(".select_common").select2();
                    $('#updateModal').modal('show');
                    loadera_hide();
                } else {
                    alert('Empty or invalid response from the server.');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error: ' + textStatus, errorThrown);
                alert('Error fetching orb data. Please check the console for more details.');
            }
        });
    });

    $(document).on('click', '.orb_delete', function(e) {

        var sno = $(this).data('sno');

        Swal.fire({
            title: "Are you sure ? You Want to Delete",
            type: "warning",
            showCancelButton: !0,
            reverseButtons: !0,
        }).then((willDelete) => {

            if (willDelete.value == true) {
                $.ajax({
                    type: 'POST',
                    url: "<?php echo base_url(); ?>Admin/Orb/orb_delete",
                    cache: false,
                    data: {
                        "sno": sno
                    },
                    //dataType:"json",
                    beforeSend: function() {
                        loadera_show('Loading...');
                    },
                    success: function(data) {
                        loadera_hide();
                        location.reload(-1);
                    },
                    error: function(err, sts, xh) {
                        console.log(err.responseText);
                    }
                });
            }
        });
    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>