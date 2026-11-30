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
                            <li class="breadcrumb-item active">Add</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Add Counter Treatment Mapping</h4>

                        <!-- Step 1: Counter Selection -->
                        <div class="row mb-4">
                            <div class="col-lg-4">
                                <label class="control-label">Choose Counter <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="site_id" name="site_id">
                                    <option value="">-- Select Counter --</option>
                                    <?php foreach ($list_active_sites as $site): ?>
                                        <option value="<?php echo $site['site_id']; ?>"
                                            data-already="<?php echo in_array($site['site_id'], $mapped_site_ids) ? '1' : '0'; ?>">
                                            <?php echo $site['site_name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small id="duplicate_warning" class="text-danger d-none">
                                    This counter already has a mapping. Please edit it from the master list.
                                </small>
                            </div>
                        </div>

                        <!-- Treatment Table (hidden until counter selected) -->
                        <div id="treatment_section" style="display:none;">
                            <form id="addMappingForm">
                                <input type="hidden" name="site_id" id="hidden_site_id">

                                <table class="table table-bordered table-hover" id="addTreatmentTable">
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
                                                    <input type="number" step="0.01" min="0"
                                                        class="form-control form-control-sm"
                                                        name="amount[<?php echo $t['sno']; ?>]"
                                                        value="0">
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
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save mr-1"></i> Save Mapping
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $this->load->view($role . '/temp_bottom'); ?>

<script>
    $(document).ready(function() {
        $('#site_id').select2();

        var dataTable;
        var mappedIds = <?php echo json_encode(array_map('intval', $mapped_site_ids)); ?>;

        $('#site_id').on('change', function() {
            var val = parseInt($(this).val());
            var editUrl = '<?php echo base_url("Admin/Counter/treatment_mapping_master"); ?>';

            if (!val) {
                $('#treatment_section').hide();
                return;
            }

            // ✅ Already mapped — show SweetAlert, reset dropdown, hide table
            if (mappedIds.indexOf(val) !== -1) {
                $('#treatment_section').hide();

                Swal.fire({
                    icon: 'warning',
                    title: 'Already Mapped',
                    text: 'A treatment mapping already exists for this counter. Please edit the existing one from the master list.',
                    showCancelButton: true,
                    confirmButtonText: 'Go to Master List',
                    cancelButtonText: 'Close',
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#6c757d'
                }).then(function(result) {
                    if (result.isConfirmed) {
                        window.location.href = editUrl;
                    }
                });

                // Reset the dropdown back to placeholder
                $('#site_id').val('').trigger('change');
                return;
            }

            // Not mapped — show treatment table
            $('#hidden_site_id').val(val);

            if (!dataTable) {
                $('#treatment_section').show();
                dataTable = $('#addTreatmentTable').DataTable({
                    "paging": true,
                    "searching": true,
                    "ordering": true,
                    "columnDefs": [{
                        "orderable": false,
                        "targets": 3
                    }]
                });
            } else {
                $('#treatment_section').show();
            }
        });

        $('#addMappingForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData();
            formData.append('site_id', $('#hidden_site_id').val());

            dataTable.rows().every(function() {
                var input = $(this.node()).find('input[name^="amount"]');
                if (input.length) {
                    formData.append(input.attr('name'), input.val() || '0');
                }
            });

            $.ajax({
                url: '<?php echo base_url("Admin/Counter/save_treatment_mapping"); ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    loadera_show('Saving...');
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