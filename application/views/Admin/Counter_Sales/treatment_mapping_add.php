<?php
$this->load->view($role . '/temp_top');
?>

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0"><?php echo $page_title; ?></h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Bluemoon</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url('Admin/Counter_Sales/treatment_mapping_master'); ?>">Treatment Mapping Master</a></li>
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
                        <h4 class="card-title mb-4"><b>Add Counter Sales Treatment Mapping</b></h4>

                        <form id="add_treatment_mapping_form" action="<?php echo base_url('Admin/Counter_Sales/save_treatment_mapping'); ?>" method="post">
                            <div class="form-group">
                                <label>Select Site <span class="text-danger">*</span></label>
                                <select class="form-control select_common" name="site_id" id="site_id" required>
                                    <option value="">Select Site</option>
                                    <?php foreach ($sites as $site) : ?>
                                        <option value="<?php echo $site['site_id']; ?>"><?php echo $site['site_name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div id="existing_mapping_info" class="alert alert-warning d-none">
                                <p>This site already has treatment mappings. Existing mappings will be replaced.</p>
                            </div>

                            <div id="treatment_selection_container" class="mt-3 d-none">
                                <div class="form-group">
                                    <label>Select Treatment <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <select class="form-control select_common" id="treatment_dropdown" style="width:80%">
                                            <option value="">Select Treatment</option>
                                            <?php foreach ($treatments as $treatment) : ?>
                                                <option value="<?php echo $treatment['id']; ?>" data-name="<?php echo $treatment['name']; ?>"><?php echo $treatment['name']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-primary" id="add_treatment_btn">Add</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive mt-3">
                                    <table class="table table-bordered" id="treatment_table">
                                        <thead>
                                            <tr>
                                                <th>Treatment</th>
                                                <th>Amount</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Treatments will be added here dynamically -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="form-group text-right mt-4">
                                <a href="<?php echo base_url('Admin/Counter_Sales/treatment_mapping_master'); ?>" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary" id="save_mapping_btn">Save</button>
                            </div>
                        </form>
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

        $(document).on('change', '#site_id', function() {
            var siteId = $(this).val();
            if (siteId) {
                $.ajax({
                    url: '<?php echo base_url("Admin/Counter_Sales/check_site_mapping"); ?>',
                    type: 'POST',
                    data: {
                        site_id: siteId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.exists) {
                            $('#existing_mapping_info').removeClass('d-none');
                        } else {
                            $('#existing_mapping_info').addClass('d-none');
                        }
                        $('#treatment_selection_container').removeClass('d-none');
                    }
                });
            } else {
                $('#treatment_selection_container').addClass('d-none');
                $('#existing_mapping_info').addClass('d-none');
            }
        });

        $(document).on('click', '#add_treatment_btn', function() {
            var treatmentId = $('#treatment_dropdown').val();
            var treatmentName = $('#treatment_dropdown option:selected').data('name');

            if (!treatmentId) {
                toastr.error('Please select a treatment');
                return;
            }

            if ($('#treatment_table tbody tr[data-id="' + treatmentId + '"]').length > 0) {
                toastr.error('This treatment is already added');
                return;
            }

            var newRow = '<tr data-id="' + treatmentId + '">' +
                '<td>' + treatmentName + '<input type="hidden" name="treatment_ids[]" value="' + treatmentId + '"></td>' +
                '<td><input type="number" name="amounts[]" class="form-control" placeholder="Enter amount" required></td>' +
                '<td><button type="button" class="btn btn-danger btn-sm remove-treatment"><i class="fas fa-trash"></i></button></td>' +
                '</tr>';

            $('#treatment_table tbody').append(newRow);
            $('#treatment_dropdown').val('').trigger('change');
        });

        $(document).on('click', '.remove-treatment', function() {
            $(this).closest('tr').remove();
        });

        $(document).on('submit', '#add_treatment_mapping_form', function(e) {
            if ($('#treatment_table tbody tr').length === 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please add at least one treatment'
                });
                return false;
            }

            var isValid = true;
            $('#treatment_table tbody tr').each(function() {
                var amount = $(this).find('input[name="amounts[]"]').val();
                if (!amount || amount <= 0) {
                    isValid = false;
                    return false;
                }
            });

            if (!isValid) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please enter valid amount for all treatments'
                });
                return false;
            }
        });
    });
</script>

<?php
$this->load->view($role . '/temp_footer');
?>