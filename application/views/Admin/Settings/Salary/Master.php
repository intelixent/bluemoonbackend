<?php
$this->load->view($role . '/temp_top');
?>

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
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                            <li class="breadcrumb-item active"><?php echo $page_title; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 col-md-10">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3">PF &amp; ESI Percentage Settings</h4>
                        <p class="text-muted mb-4">
                            For PF &amp; ESI employees, the employee's <strong>Gross (PF &amp; ESI)</strong> amount is used to compute Basic, PF, and ESI, while the employee's original Gross Amount is shown in reports.
                        </p>

                        <?php if ($this->session->flashdata('salary_settings_success')) : ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $this->session->flashdata('salary_settings_success'); ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="<?php echo base_url('Admin/Settings/update_salary_settings'); ?>">
                            <div class="form-group row mb-3">
                                <label for="basic_percent" class="col-sm-4 col-form-label">Basic Percentage (% of Gross)</label>
                                <div class="col-sm-8">
                                    <input type="number" step="0.01" min="0" max="100" class="form-control" id="basic_percent" name="basic_percent" value="<?php echo htmlspecialchars($salary_settings['basic_percent']); ?>" required>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="employee_pf_percent" class="col-sm-4 col-form-label">Employee PF (% of Basic)</label>
                                <div class="col-sm-8">
                                    <input type="number" step="0.01" min="0" max="100" class="form-control" id="employee_pf_percent" name="employee_pf_percent" value="<?php echo htmlspecialchars($salary_settings['employee_pf_percent']); ?>" required>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="employee_esi_percent" class="col-sm-4 col-form-label">Employee ESI (% of Gross)</label>
                                <div class="col-sm-8">
                                    <input type="number" step="0.01" min="0" max="100" class="form-control" id="employee_esi_percent" name="employee_esi_percent" value="<?php echo htmlspecialchars($salary_settings['employee_esi_percent']); ?>" required>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="employer_pf_percent" class="col-sm-4 col-form-label">Employer PF (% of Basic)</label>
                                <div class="col-sm-8">
                                    <input type="number" step="0.01" min="0" max="100" class="form-control" id="employer_pf_percent" name="employer_pf_percent" value="<?php echo htmlspecialchars($salary_settings['employer_pf_percent']); ?>" required>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="employer_esi_percent" class="col-sm-4 col-form-label">Employer ESI (% of Gross)</label>
                                <div class="col-sm-8">
                                    <input type="number" step="0.01" min="0" max="100" class="form-control" id="employer_esi_percent" name="employer_esi_percent" value="<?php echo htmlspecialchars($salary_settings['employer_esi_percent']); ?>" required>
                                </div>
                            </div>

                            <?php if (!empty($salary_settings['updated_at'])) : ?>
                                <div class="form-group row mb-3">
                                    <label class="col-sm-4 col-form-label">Last Updated</label>
                                    <div class="col-sm-8">
                                        <p class="form-control-plaintext text-muted mb-0"><?php echo htmlspecialchars($salary_settings['updated_at']); ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="form-group row mt-4">
                                <div class="col-sm-8 offset-sm-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save"></i> Update Settings
                                    </button>
                                </div>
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
