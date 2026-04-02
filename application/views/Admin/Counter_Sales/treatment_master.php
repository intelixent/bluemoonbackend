<?php
$this->load->view($role . '/temp_top');
?>

<div class="modal  fade" id="add_modal"></div>
<div class="modal  fade" id="edit_modal"></div>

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
                            <a class="btn btn-bb text-white add-treatment"><i class="fas fa-plus-circle"></i> Counter Sales Treatment</a>
                        </div>
                        <h4 class="card-title mb-4"><b>Counter Sales Treatment Master</b></h4>
                        <div class="table-responsive">
                            <table class="table table-bordered  myTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Treatment Name</th>
                                        <th>Treatment Category</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($treatments as $treatment):
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $treatment['name']; ?></td>
                                            <td><?php echo $treatment['counter_sales_category_name']; ?></td>
                                            <td>
                                                <div class="btn-group mr-1 mt-2">
                                                    <button class="btn <?php echo ($treatment['status'] == 0 ? "btn-primary" : "btn-danger"); ?> btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Action <i class="mdi mdi-chevron-down"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item edit-treatment" href="javascript:void(0)" data-id="<?php echo $treatment['id']; ?>">Update</a>
                                                        <?php if ($treatment['status'] == 0) { ?>
                                                            <a class="dropdown-item operation" href="javascript:void(0);" data-id="<?php echo $treatment['id']; ?>" data-oper_type="1" data-key="<?php echo base64_encode("counter_sales_treatment~id"); ?>"><i class="fa fa-lock text-danger"></i> In-Active</a>
                                                        <?php } else { ?>
                                                            <a class="dropdown-item operation" href="javascript:void(0);" data-id="<?php echo $treatment['id']; ?>" data-oper_type="0" data-key="<?php echo base64_encode("counter_sales_treatment~id"); ?>"><i class="fa fa-unlock text-success"></i> Active</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item operation" href="javascript:void(0);" data-id="<?php echo $treatment['id']; ?>" data-oper_type="2" data-key="<?php echo base64_encode("counter_sales_treatment~id"); ?>"><i class="fa fa-trash text-danger"></i> Delete</a>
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

        $(document).on('click', '.add-treatment', function() {
            $.ajax({
                url: '<?php echo base_url('Admin/Counter_Sales/treatment_add'); ?>',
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
                    alert('Error fetching Incentive data. Please check the console for more details.');
                }
            });
        });

        $(document).on('click', '.edit-treatment', function() {
            var id = $(this).data('id');

            $.ajax({
                url: '<?php echo base_url('Admin/Counter_Sales/treatment_edit'); ?>',
                type: 'POST',
                data: {
                    id: id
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
                    alert('Error fetching orb data. Please check the console for more details.');
                }
            });
        });

        $(document).on('click', '.delete-treatment', function(e) {

            var id = $(this).data('id');

            Swal.fire({
                title: "Are you sure ? You Want to Delete",
                type: "warning",
                showCancelButton: !0,
                reverseButtons: !0,
            }).then((willDelete) => {

                if (willDelete.value == true) {
                    $.ajax({
                        type: 'POST',
                        url: "<?php echo base_url(); ?>Admin/Counter_Sales/treatment_delete",
                        cache: false,
                        data: {
                            "id": id
                        },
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
    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>