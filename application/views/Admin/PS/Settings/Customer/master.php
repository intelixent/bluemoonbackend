<?php
$this->load->view($role . '/temp_top');
?>

<div class="modal fade" id="add_modal"></div>
<div class="modal fade" id="view_modal"></div>
<div class="modal fade" id="edit_modal"></div>

<div class="page-content">
    <div class="container-fluid">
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
                        <div class="float-right mb-4">
                            <a class="btn btn-bb add_customer" style="color: #fff;"><i class="fas fa-plus-circle"></i> Customer</a>
                        </div>
                        <h4 class="card-title mb-4"><b>PS Customer Master</b></h4>
                        <div class="table-responsive">
                            <table class="table table-bordered myTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Mobile No</th>
                                        <th>State</th>
                                        <th>GST No</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($customers as $customer):
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $customer['name']; ?></td>
                                            <td><?php echo $customer['mobile_no']; ?></td>
                                            <td><?php echo $customer['state_name']; ?></td>
                                            <td><?php echo $customer['gst_no']; ?></td>
                                            <td>
                                                <div class="btn-group mr-1 mt-2">
                                                    <button class="btn <?php echo ($customer['status'] == 0 ? "btn-primary" : "btn-danger"); ?> btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Action <i class="mdi mdi-chevron-down"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item details_customer" href="javascript:void(0)" data-id="<?php echo $customer['id']; ?>">View</a>
                                                        <a class="dropdown-item edit_customer" href="javascript:void(0)" data-id="<?php echo $customer['id']; ?>">Edit</a>
                                                        <?php if ($customer['status'] == 0) { ?>
                                                            <a class="dropdown-item operation" href="javascript:void(0);" data-id="<?php echo $customer['id']; ?>" data-oper_type="1" data-key="<?php echo base64_encode("ps_customer_master~id"); ?>"><i class="fa fa-lock text-danger"></i> In-Active</a>
                                                        <?php } else { ?>
                                                            <a class="dropdown-item operation" href="javascript:void(0);" data-id="<?php echo $customer['id']; ?>" data-oper_type="0" data-key="<?php echo base64_encode("ps_customer_master~id"); ?>"><i class="fa fa-unlock text-success"></i> Active</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item operation" href="javascript:void(0);" data-id="<?php echo $customer['id']; ?>" data-oper_type="2" data-key="<?php echo base64_encode("ps_customer_master~id"); ?>"><i class="fa fa-trash text-danger"></i> Delete</a>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php $i++;
                                    endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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

        $(document).on('click', '.add_customer', function(e) {
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url('Admin/PS_Settings/customer_add'); ?>',
                cache: false,
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {
                    $("#add_modal").html(result);
                    $(".select_common_1").select2();
                    $("#add_modal").modal('show');
                    loadera_hide();
                },
                error: function(err, sts, xh) {
                    console.log(err.responseText);
                }
            });
        });

        $(document).on('click', '#add_customer_btn', function() {
            $('.is-invalid').removeClass('is-invalid');
            $('.select2-container').removeClass('is-invalid');

            var isValid = true;

            var requiredFields = [
                'name', 'mobile_no', 'state'
            ];

            requiredFields.forEach(function(fieldId) {
                var $field = $('#' + fieldId);

                if ($field.hasClass('select_common_1')) {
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

            var formData = new FormData($('#add_customer_form')[0]);

            if (isValid) {
                $.ajax({
                    url: '<?php echo base_url('Admin/PS_Settings/customer_store'); ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    beforeSend: function() {
                        loadera_show('Loading...');
                        $('#add_customer_btn').prop('disabled', true);
                    },
                    success: function(response) {
                        loadera_hide();
                        $('#add_customer_btn').prop('disabled', false);

                        if (response.status) {
                            toastr.success(response.message);
                            $('#add_modal').modal('hide');
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        loadera_hide();
                        console.error('AJAX Error: ' + textStatus, errorThrown);
                    }
                });
            }
        });

        $(document).on('click', '.details_customer', function(e) {
            var id = $(this).data('id');
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url('Admin/PS_Settings/customer_details'); ?>',
                cache: false,
                data: {
                    "id": id
                },
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {
                    $("#view_modal").html(result);
                    $("#view_modal").modal('show');
                    loadera_hide();
                },
                error: function(err, sts, xh) {
                    console.log(err.responseText);
                }
            });
        });

        $(document).on('click', '.edit_customer', function(e) {
            var id = $(this).data('id');
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url('Admin/PS_Settings/customer_edit'); ?>',
                cache: false,
                data: {
                    "id": id
                },
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {
                    $("#edit_modal").html(result);
                    $(".select_common_1").select2();
                    $("#edit_modal").modal('show');
                    loadera_hide();
                },
                error: function(err, sts, xh) {
                    console.log(err.responseText);
                }
            });
        });

        $(document).on('click', '#update_customer_btn', function() {
            $('.is-invalid').removeClass('is-invalid');
            $('.select2-container').removeClass('is-invalid');

            var isValid = true;

            var requiredFields = [
                'name', 'mobile_no', 'state'
            ];

            requiredFields.forEach(function(fieldId) {
                var $field = $('#' + fieldId);

                if ($field.hasClass('select_common_1')) {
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

            var formData = new FormData($('#edit_customer_form')[0]);

            if (isValid) {
                $.ajax({
                    url: '<?php echo base_url('Admin/PS_Settings/customer_update'); ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    beforeSend: function() {
                        loadera_show('Loading...');
                        $('#update_customer_btn').prop('disabled', true);
                    },
                    success: function(response) {
                        loadera_hide();
                        $('#update_customer_btn').prop('disabled', false);

                        if (response.status) {
                            toastr.success(response.message);
                            $('#edit_modal').modal('hide');
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        loadera_hide();
                        console.error('AJAX Error: ' + textStatus, errorThrown);
                    }
                });
            }
        });
    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>