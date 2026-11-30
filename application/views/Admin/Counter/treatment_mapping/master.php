<?php $this->load->view($role . '/temp_top'); ?>

<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0"><?php echo $page_title; ?></h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);"><?php echo appname; ?></a></li>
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
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Counter Treatment Mappings</h4>
                            <a href="<?php echo base_url('Admin/Counter/add_treatment_mapping'); ?>"
                                class="btn btn-primary btn-sm">
                                <i class="fas fa-plus mr-1"></i> Add New
                            </a>
                        </div>

                        <table class="table table-bordered table-hover" id="masterTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Counter Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1;
                                foreach ($mappings as $row): ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $row['site_name']; ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Action <i class="mdi mdi-chevron-down"></i> </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item counter_update" href="<?php echo base_url('Admin/Counter/edit_treatment_mapping/' . $row['id']); ?>">Update</a>
                                                    <a class="dropdown-item counter_delete" href="javascript:void(0);" data-id="<?php echo $row['id']; ?>" data-name="<?php echo $row['site_name']; ?>">Delete</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $this->load->view($role . '/temp_bottom'); ?>

<script>
    $(document).ready(function() {
        $('#masterTable').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            var name = $(this).data('name');

            if (!confirm('Delete mapping for "' + name + '"? This will remove all treatment amounts. This cannot be undone.')) return;

            $.ajax({
                url: '<?php echo base_url("Admin/Counter/delete_treatment_mapping"); ?>',
                type: 'POST',
                data: {
                    master_id: id
                },
                success: function(res) {
                    try {
                        var result = JSON.parse(res);
                        if (result.status === 'success') {
                            toastr.success(result.message);
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        } else {
                            toastr.error(result.message);
                        }
                    } catch (e) {
                        toastr.error('Unexpected error');
                    }
                }
            });
        });
    });
</script>

<?php $this->load->view($role . '/temp_footer'); ?>