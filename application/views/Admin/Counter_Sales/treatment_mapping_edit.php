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
                        <h4 class="card-title mb-4"><b>Edit Counter Sales Treatment Mapping</b></h4>
                        
                        <form id="edit_treatment_mapping_form" action="<?php echo base_url('Admin/Counter_Sales/update_treatment_mapping'); ?>" method="post">
                            <input type="hidden" name="mapping_id" value="<?php echo $mapping['id']; ?>">
                            
                            <div class="form-group">
                                <label>Site</label>
                                <input type="text" class="form-control" value="<?php echo $site_name; ?>" readonly>
                                <input type="hidden" name="site_id" value="<?php echo $mapping['site_id']; ?>">
                            </div>
                            
                            <div class="form-group mt-3">
                                <label>Select Treatment <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <select class="form-control select_common" id="treatment_dropdown">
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
                                        <?php foreach ($treatment_details as $detail) : ?>
                                            <tr data-id="<?php echo $detail['treatment_id']; ?>">
                                                <td>
                                                    <?php echo $detail['treatment_name']; ?>
                                                    <input type="hidden" name="treatment_ids[]" value="<?php echo $detail['treatment_id']; ?>">
                                                </td>
                                                <td>
                                                    <input type="number" name="amounts[]" class="form-control" value="<?php echo $detail['amount']; ?>" required>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-danger btn-sm remove-treatment"><i class="fas fa-trash"></i></button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="form-group text-right mt-4">
                                <a href="<?php echo base_url('Admin/Counter_Sales/treatment_mapping_master'); ?>" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update</button>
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

        $(document).on('submit', '#edit_treatment_mapping_form', function(e) {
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