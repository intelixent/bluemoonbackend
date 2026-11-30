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
                            <li class="breadcrumb-item">
                                <a href="<?php echo base_url('Admin/Counter/treatment_mapping_master'); ?>">Treatment Mapping</a>
                            </li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="alert alert-info mb-4">
                            <i class="fas fa-info-circle mr-1"></i>
                            Editing treatment mapping for <strong><?php echo $site_name; ?></strong>
                        </div>

                        <form id="editMappingForm">
                            <input type="hidden" name="master_id" value="<?php echo $master['id']; ?>">

                            <table class="table table-bordered table-hover" id="editTreatmentTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Treatment Name</th>
                                        <th>Category</th>
                                        <th style="width:160px;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1;
                                    foreach ($treatments as $t): ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo $t['name']; ?></td>
                                            <td><?php echo $t['category']; ?></td>
                                            <td>
                                                <?php
                                                $saved = isset($existing_amounts[$t['sno']])
                                                    ? $existing_amounts[$t['sno']] : 0;
                                                ?>
                                                <input type="number" step="0.01" min="0"
                                                    class="form-control form-control-sm"
                                                    name="amount[<?php echo $t['sno']; ?>]"
                                                    value="<?php echo $saved; ?>">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-between mt-3">
                                <a href="<?php echo base_url('Admin/Counter/treatment_mapping_master'); ?>"
                                    class="btn btn-secondary">
                                    <i class="fas fa-arrow-left mr-1"></i> Back
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save mr-1"></i> Update Mapping
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $this->load->view($role . '/temp_bottom'); ?>

<script>
    $(document).ready(function() {
        var dataTable = $('#editTreatmentTable').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "columnDefs": [{
                "orderable": false,
                "targets": 3
            }]
        });

        $('#editMappingForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData();
            formData.append('master_id', $('input[name="master_id"]').val());

            // Collect ALL rows including paginated ones
            dataTable.rows().every(function() {
                var input = $(this.node()).find('input[name^="amount"]');
                if (input.length) {
                    formData.append(input.attr('name'), input.val() || '0');
                }
            });

            $.ajax({
                url: '<?php echo base_url("Admin/Counter/update_treatment_mapping"); ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    loadera_show('Updating...');
                },
                success: function(res) {
                    loadera_hide();
                    try {
                        var r = JSON.parse(res);
                        if (r.status === 'success') {
                            toastr.success(r.message);
                            setTimeout(function() {
                                window.location.href = '<?php echo base_url("Admin/Counter/treatment_mapping_master"); ?>';
                            }, 1500);
                        } else {
                            toastr.error(r.message);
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