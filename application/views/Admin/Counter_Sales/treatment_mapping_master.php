<?php
$this->load->view($role . '/temp_top');
?>

<div class="modal  fade" id="view_modal"></div>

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
                            <a href="<?php echo base_url('Admin/Counter_Sales/add_treatment_mapping'); ?>" class="btn btn-bb text-white"><i class="fas fa-plus-circle"></i> Counter Sales Treatment</a>
                        </div>
                        <h4 class="card-title mb-4"><b>Counter Sales Treatment Mapping Master</b></h4>
                        <div class="table-responsive">
                            <table class="table table-bordered myTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Treatment Name</th>
                                        <th>Treatment Count</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($mapping as $map):
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $map['site_name']; ?></td>
                                            <td><?php echo $map['treatment_count']; ?></td>
                                            <td>
                                                <div class="btn-group mr-1 mt-2">
                                                    <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Action <i class="mdi mdi-chevron-down"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item view-treatment-mapping" href="javascript:void(0);" data-id="<?php echo $map['id']; ?>">View</a>
                                                        <a class="dropdown-item" href="<?php echo base_url('Admin/Counter_Sales/edit_treatment_mapping/' . $map['id']); ?>">Update</a>
                                                        <a class="dropdown-item delete-treatment-mapping" href="javascript:void(0);" data-id="<?php echo $map['id']; ?>"><i class="fa fa-trash text-danger"></i> Delete</a>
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

        $(document).on('click', '.view-treatment-mapping', function() {
            var id = $(this).data('id');

            $.ajax({
                url: '<?php echo base_url('Admin/Counter_Sales/treatment_mapping_view'); ?>',
                type: 'POST',
                data: {
                    id: id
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
                    alert('Error fetching data. Please check the console for more details.');
                }
            });
        });

        $(document).on('click', '.delete-treatment-mapping', function(e) {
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
                        url: "<?php echo base_url(); ?>Admin/Counter_Sales/treatment_mapping_delete",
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