<?php
$this->load->view($role . '/temp_top');
?>

<div class="modal  fade" id="add_modal"></div>
<div class="modal  fade" id="view_modal"></div>
<div class="modal  fade" id="edit_modal"></div>
<div class="modal  fade" id="history_modal"></div>
<div class="modal  fade" id="status_modal"></div>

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

        <form method="get" class="get_leads" method="post">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="my_style card-body">
                            <h4 class="card-title mb-4"><b>Lead Master</b>
                                <div class="float-right mb-4">
                                    <a class="btn btn-eci_1 add-lead"><i class="fas fa-plus-circle"></i> Add</a>
                                </div>
                            </h4>
                            <div class="row">
                                <div class="col-sm-4" id="custom_div">
                                    <label class="control-label">Date</label>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" id="from_date" name="from_date" placeholder="Form" value="<?php echo (isset($_GET['from_date']) ? $_GET['from_date'] : date('Y-m-d')); ?>">
                                            <span class="input-group-text">TO</span>
                                            <input type="text" id="to_date" name="to_date" class="form-control datepicker" placeholder="To" value="<?php echo (isset($_GET['to_date']) ? $_GET['to_date'] : date('Y-m-d')); ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <label class="control-label">Created By</label>
                                    <select class="form-select select_common" id="emp_id" name="emp_id">
                                        <option value="">Choose Created By</option>
                                        <?php foreach ($list_employee as $employee) : ?>
                                            <option value="<?php echo $employee['emp_id']; ?>"><?php echo $employee['name'] . '-' . $employee['emp_code']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label class="control-label">Lead Status</label>
                                    <select class="form-select select_common" id="lead_status_id" name="lead_status_id">
                                        <option value="">Choose Lead Status</option>
                                        <?php foreach ($lead_status as $status) : ?>
                                            <option value="<?php echo $status['id']; ?>"><?php echo $status['name']; ?></option>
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
        <div class="view_html_div"></div>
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

    $(document).on('click', '.add-lead', function() {
        $.ajax({
            url: '<?php echo base_url('Admin/Lead/add_lead'); ?>',
            type: 'POST',
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(response) {
                if (response) {
                    $("#add_modal").html(response);
                    $(".select_common").select2();
                    $('#add_modal').modal('show');
                    loadera_hide();
                } else {
                    alert('Empty or invalid response from the server.');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error: ' + textStatus, errorThrown);
                alert('Error fetching lead data. Please check the console for more details.');
            }
        });
    });

    $(document).on('click', '#add_lead_btn', function() {
        $('.is-invalid').removeClass('is-invalid');
        $('.select2-container').removeClass('is-invalid');

        var isValid = true;

        var requiredFields = [
            'company_id', 'name', 'mobile_number', 'address',
            'contact_person', 'designation', 'city_id',
            'district_id', 'state_id', 'assigned_to', 'notes', 'attachment'
        ];

        requiredFields.forEach(function(fieldId) {
            var $field = $('#' + fieldId);

            if ($field.hasClass('select_common')) {
                var $container = $field.next('.select2-container');
                if (!$field.val()) {
                    $container.addClass('is-invalid');
                    isValid = false;
                }
            } else {
                if (!$field.val()) {
                    $field.addClass('is-invalid');
                    isValid = false;
                }
            }
        });

        var formData = new FormData($('#lead_form')[0]);

        if (isValid) {
            $.ajax({
                url: '<?php echo base_url('Admin/Lead/lead_store'); ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(response) {
                    loadera_hide();

                    if (response.status) {
                        $('#add_modal').modal('hide');
                        location.reload();
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    loadera_hide();
                    console.error('AJAX Error: ' + textStatus, errorThrown);
                }
            });
        }
    });

    $(document).on('click', '.lead_status', function() {
        var lead_id = $(this).data('lead_id');

        $.ajax({
            url: '<?php echo base_url('Admin/Lead/get_lead_status'); ?>',
            type: 'POST',
            data: {
                lead_id: lead_id
            },
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(response) {
                if (response) {
                    $("#status_modal").html(response);
                    $(".select_common").select2();
                    $('#status_modal').modal('show');
                    loadera_hide();
                } else {
                    alert('Empty or invalid response from the server.');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error: ' + textStatus, errorThrown);
                alert('Error fetching lead data. Please check the console for more details.');
            }
        });
    });

    $(document).on('click', '#update_lead_status_btn', function() {
        var formData = new FormData($('#lead_status_form')[0]);
        $.ajax({
            url: '<?php echo base_url('Admin/Lead/update_lead_status'); ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(response) {
                loadera_hide();
                if (response.status) {
                    $('#status_modal').modal('hide');
                    location.reload();
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                loadera_hide();
                console.error('AJAX Error: ' + textStatus, errorThrown);
            }
        });
    });

    $(document).on('submit', '.get_leads', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Admin/Lead/get_leads",
            cache: false,
            data: formData,
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(result) {
                $(".view_html_div").html(result);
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

    $(document).on('click', '.view_lead', function() {
        var lead_id = $(this).data('lead_id');

        $.ajax({
            url: '<?php echo base_url('Admin/Lead/get_lead_details'); ?>',
            type: 'POST',
            data: {
                lead_id: lead_id
            },
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(response) {
                if (response) {
                    $("#view_modal").html(response);
                    $('#view_modal').modal('show');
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

    $(document).on('click', '.edit_lead', function() {
        var lead_id = $(this).data('lead_id');

        $.ajax({
            url: '<?php echo base_url('Admin/Lead/edit_lead'); ?>',
            type: 'POST',
            data: {
                lead_id: lead_id
            },
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(response) {
                if (response) {
                    $("#edit_modal").html(response);
                    $(".select_common").select2();
                    $('#edit_modal').modal('show');
                    loadera_hide();
                } else {
                    alert('Empty or invalid response from the server.');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error: ' + textStatus, errorThrown);
                alert('Error fetching lead data. Please check the console for more details.');
            }
        });
    });

    $(document).on('click', '#update_lead_btn', function() {
        $('.is-invalid').removeClass('is-invalid');
        $('.select2-container').removeClass('is-invalid');

        var isValid = true;

        var requiredFields = [
            'company_id', 'name', 'mobile_number', 'address',
            'contact_person', 'designation', 'city_id',
            'district_id', 'state_id', 'assigned_to', 'notes'
        ];

        requiredFields.forEach(function(fieldId) {
            var $field = $('#' + fieldId);

            if ($field.hasClass('select_common')) {
                var $container = $field.next('.select2-container');
                if (!$field.val()) {
                    $container.addClass('is-invalid');
                    isValid = false;
                }
            } else {
                if (!$field.val()) {
                    $field.addClass('is-invalid');
                    isValid = false;
                }
            }
        });

        var formData = new FormData($('#lead_form')[0]);

        if (isValid) {
            $.ajax({
                url: '<?php echo base_url('Admin/Lead/update_lead'); ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(response) {
                    loadera_hide();

                    if (response.status) {
                        $('#edit_modal').modal('hide');
                        location.reload();
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    loadera_hide();
                    console.error('AJAX Error: ' + textStatus, errorThrown);
                    alert('Error updating lead');
                }
            });
        }
    });

    $(document).on('click', '.lead_history', function() {
        var lead_id = $(this).data('lead_id');

        $.ajax({
            url: '<?php echo base_url('Admin/Lead/get_lead_log'); ?>',
            type: 'POST',
            data: {
                lead_id: lead_id
            },
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(response) {
                if (response) {
                    $("#history_modal").html(response);
                    $('#history_modal').modal('show');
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

    $(document).on('click', '.lead_delete', function(e) {

        var lead_id = $(this).data('lead_id');
        var status = $(this).data('status');

        Swal.fire({
            title: "Are you sure ? You Want to Delete",
            type: "warning",
            showCancelButton: !0,
            reverseButtons: !0,
        }).then((willDelete) => {

            if (willDelete.value == true) {
                $.ajax({
                    type: 'POST',
                    url: "<?php echo base_url(); ?>Admin/Lead/lead_delete",
                    cache: false,
                    data: {
                        "lead_id": lead_id,
                        "status": status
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