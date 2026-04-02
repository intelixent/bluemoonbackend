<?php
$this->load->view($role . '/temp_top');
?>
<style>
    .select2-container {
        width: 100% !important;
    }

    /* Optional: Align the dropdown with the parent container */
    .select2-container .select2-selection--single {
        height: auto;
        line-height: inherit;
        padding: 6px;
        border-radius: 4px;
    }

    /* Adjust the dropdown to prevent overlapping */
    .select2-dropdown {
        z-index: 1050;
        /* Higher than modal dialogs */
    }
</style>
<div class="modal fade" id="add_modal"></div>
<div class="modal  fade" id="update_modal"></div>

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

        <form method="get" class="get_incentive_reports" method="post">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="my_style card-body">
                            <h4 class="card-title mb-4">
                                <b>Incentive Master </b>
                                <div class="float-right mb-4">
                                    <a class="btn btn-eci_1 add-incentive"><i class="fas fa-plus-circle"></i> Add</a>
                                </div>
                            </h4>
                            <div class="row">
                                <div class="col-lg-3">
                                    <label class="control-label mt-3">Employee</label>
                                    <select class="form-select select_common" id="emp_id" name="emp_id">
                                        <option value="">Select Employees</option>
                                        <?php foreach ($employees as $employee) : ?>
                                            <option value="<?php echo $employee['emp_id']; ?>">
                                                <?php echo $employee['name'] . '-' . $employee['emp_code']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-3">
                                    <label class="control-label mt-3">Sites</label>
                                    <select class="form-select select_common" id="site_id" name="site_id">
                                        <option value="">Select Sites</option>
                                        <?php foreach ($sites as $site) : ?>
                                            <option value="<?php echo $site['site_id']; ?>"><?php echo $site['site_name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-3">
                                    <label class="control-label mt-3">Month</label>
                                    <select class=" form-select select_common" id="month" name="month">
                                        <option value="">Select Month</option>
                                        <?php foreach ($months as $key => $month): ?>
                                            <option value="<?= $key ?>"><?= $month ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-3">
                                    <label class="control-label mt-3">Year</label>
                                    <select class="form-select select_common" id="year" name="year">
                                        <option value="">Select Year</option>
                                        <?php foreach ($years as $year): ?>
                                            <option value="<?= $year['year'] ?>"><?= $year['year'] ?></option>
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
    var dbYears = <?php echo json_encode(array_column($years, 'year')); ?>;

    $(document).ready(function() {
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

        $(document).on('submit', '.get_incentive_reports', function(e) {
            e.preventDefault();
            var formData = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>Admin/Incentive/get_incentive",
                cache: false,
                data: formData,
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {
                    $(".view_html_div").html(result);
                    $(".select_common").select2();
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

        $(document).on('click', '.add-incentive', function() {
            $.ajax({
                url: '<?php echo base_url('Admin/Incentive/add_incentive'); ?>',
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

        $(document).on('change', '#emp_id', function(e) {
            var emp_id = $(this).val();
            if (emp_id) {
                $.ajax({
                    url: '<?php echo base_url("Admin/Incentive/get_employee_sites"); ?>',
                    type: 'POST',
                    data: {
                        emp_id: emp_id
                    },
                    dataType: 'json',
                    success: function(sites) {
                        var sitesContainer = $('#sites_container');
                        var siteSelection = $('#site_selection');
                        var sitesAccordion = $('#sites_accordion');

                        sitesContainer.hide();
                        siteSelection.empty();
                        sitesAccordion.empty();

                        if (sites.length > 0) {
                            sites.forEach(function(site) {
                                siteSelection.append(
                                    `<option value="${site.site_id}">${site.site_name}</option>`
                                );
                            });

                            siteSelection.select2({
                                placeholder: "Select Sites"
                            });

                            sitesContainer.show();
                        }
                    }
                });
            }
        });

        $(document).on('change', '#site_selection', function() {
            var selectedSites = $(this).val();
            var sitesAccordion = $('#sites_accordion');
            sitesAccordion.empty();

            if (selectedSites && selectedSites.length > 0) {
                selectedSites.forEach(function(siteId, index) {
                    var siteName = $(`#site_selection option[value="${siteId}"]`).text();
                    var accordionItem = `
                <div class="card">
                    <div class="card-header" id="heading${siteId}">
                        <h5 class="mb-0">
                            <button class="btn btn-link" data-toggle="collapse" 
                                data-target="#collapse${siteId}" 
                                aria-expanded="true" 
                                aria-controls="collapse${siteId}">
                                ${siteName}
                            </button>
                        </h5>
                    </div>

                    <div id="collapse${siteId}" class="collapse ${index === 0 ? 'show' : ''}" 
                        aria-labelledby="heading${siteId}">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Target Amount</label>
                                    <input type="number" 
                                        class="form-control target-amount" 
                                        data-site-id="${siteId}" 
                                        placeholder="Enter Target Amount">
                                </div>
                                <div class="col-md-4">
                                    <label>Month</label>
                                    <select class="form-control target-month" 
                                        data-site-id="${siteId}">
                                        <option value="">Select Month</option>
                                        ${generateMonthOptions()}
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label>Year</label>
                                    <select class="form-control target-year" 
                                        data-site-id="${siteId}">
                                        <option value="">Select Year</option>
                                        ${generateYearOptions()}
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Attained Target Percentage</label>
                                    <input type="number" 
                                        class="form-control attained-target-percentage" 
                                        data-site-id="${siteId}" 
                                        placeholder="Enter Attained Target Percentage"
                                        min="0" 
                                        max="100" 
                                        step="0.01">
                                </div>
                                <div class="col-md-4">
                                    <label>Incentive Value Percentage</label>
                                    <input type="number" 
                                        class="form-control incentive-value-percentage" 
                                        data-site-id="${siteId}" 
                                        placeholder="Enter Incentive Value Percentage"
                                        min="0" 
                                        max="100" 
                                        step="0.01">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                `;
                    sitesAccordion.append(accordionItem);
                });

                $('#generate_incentives').show();
            } else {
                $('#generate_incentives').hide();
            }
        });

        function generateMonthOptions() {
            const months = [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];
            return months.map((month, index) =>
                `<option value="${index + 1}">${month}</option>`
            ).join('');
        }

        function generateYearOptions() {
            let options = '';
            dbYears.forEach(function(year) {
                options += `<option value="${year}">${year}</option>`;
            });
            return options;
        }

        $(document).on('change', '#site_selection', function() {
            var selectedSites = $(this).val();
            var sitesAccordion = $('#sites_accordion');
            sitesAccordion.empty();

            if (selectedSites && selectedSites.length > 0) {
                selectedSites.forEach(function(siteId, index) {
                    var siteName = $(`#site_selection option[value="${siteId}"]`).text();
                    var accordionItem = `
            <div class="card">
                <div class="card-header" id="heading${siteId}">
                    <h5 class="mb-0">
                        <button class="btn btn-link btn-block text-left" 
                            type="button" 
                            data-toggle="collapse" 
                            data-target="#collapse${siteId}" 
                            aria-expanded="false" 
                            aria-controls="collapse${siteId}">
                            ${siteName}
                        </button>
                    </h5>
                </div>

                <div id="collapse${siteId}" class="collapse show" 
                    aria-labelledby="heading${siteId}">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label>Target Amount</label>
                                <input type="number" 
                                    class="form-control target-amount" 
                                    data-site-id="${siteId}" 
                                    placeholder="Enter Target Amount">
                            </div>
                            <div class="col-md-4">
                                <label>Month</label>
                                <select class="form-control target-month" 
                                    data-site-id="${siteId}">
                                    <option value="">Select Month</option>
                                    ${generateMonthOptions()}
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label>Year</label>
                                <select class="form-control target-year" 
                                    data-site-id="${siteId}">
                                    <option value="">Select Year</option>
                                    ${generateYearOptions()}
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label>Attained Target Percentage</label>
                                <input type="number" 
                                    class="form-control attained-target-percentage" 
                                    data-site-id="${siteId}" 
                                    placeholder="Enter Attained Target Percentage"
                                    min="0" 
                                    max="100" 
                                    step="0.01">
                            </div>
                            <div class="col-md-4">
                                <label>Incentive Value Percentage</label>
                                <input type="number" 
                                    class="form-control incentive-value-percentage" 
                                    data-site-id="${siteId}" 
                                    placeholder="Enter Incentive Value Percentage"
                                    min="0" 
                                    max="100" 
                                    step="0.01">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            `;
                    sitesAccordion.append(accordionItem);
                });

                $('#generate_incentives').show();
            } else {
                $('#generate_incentives').hide();
            }
        });

        $(document).on('click', '#generate_incentives', function() {
            $('.is-invalid').removeClass('is-invalid');
            var isValid = true;
            var errorMessages = [];

            var emp_id = $('#emp_id').val();
            if (!emp_id) {
                $('#emp_id').addClass('is-invalid');
                errorMessages.push('Please select an employee');
                isValid = false;
            }

            var selectedSites = $('#site_selection').val();
            if (!selectedSites || selectedSites.length === 0) {
                $('#site_selection').addClass('is-invalid');
                errorMessages.push('Please select at least one site');
                isValid = false;
            }

            var incentives = [];
            if (selectedSites && selectedSites.length > 0) {
                selectedSites.forEach(function(siteId) {
                    var $targetAmount = $(`.target-amount[data-site-id="${siteId}"]`);
                    var $targetMonth = $(`.target-month[data-site-id="${siteId}"]`);
                    var $targetYear = $(`.target-year[data-site-id="${siteId}"]`);
                    var $attainedTargetPercentage = $(`.attained-target-percentage[data-site-id="${siteId}"]`);
                    var $incentiveValuePercentage = $(`.incentive-value-percentage[data-site-id="${siteId}"]`);

                    var siteName = $(`#site_selection option[value="${siteId}"]`).text();
                    var siteErrors = [];

                    if (!$targetAmount.val() || parseFloat($targetAmount.val()) < 0) {
                        $targetAmount.addClass('is-invalid');
                        siteErrors.push('Target Amount');
                        isValid = false;
                    }

                    if (!$targetMonth.val()) {
                        $targetMonth.addClass('is-invalid');
                        siteErrors.push('Target Month');
                        isValid = false;
                    }

                    if (!$targetYear.val()) {
                        $targetYear.addClass('is-invalid');
                        siteErrors.push('Target Year');
                        isValid = false;
                    }

                    if (!$attainedTargetPercentage.val() ||
                        parseFloat($attainedTargetPercentage.val()) < 0 ||
                        parseFloat($attainedTargetPercentage.val()) > 100) {
                        $attainedTargetPercentage.addClass('is-invalid');
                        siteErrors.push('Attained Target Percentage');
                        isValid = false;
                    }

                    if (!$incentiveValuePercentage.val() ||
                        parseFloat($incentiveValuePercentage.val()) < 0 ||
                        parseFloat($incentiveValuePercentage.val()) > 100) {
                        $incentiveValuePercentage.addClass('is-invalid');
                        siteErrors.push('Incentive Value Percentage');
                        isValid = false;
                    }

                    if (siteErrors.length > 0) {
                        errorMessages.push(`Please check the following fields for ${siteName}: ${siteErrors.join(', ')}`);
                    } else {
                        incentives.push({
                            emp_id: emp_id,
                            site_id: siteId,
                            target_amount: $targetAmount.val(),
                            target_month: $targetMonth.val(),
                            target_year: $targetYear.val(),
                            attained_target_percentage: $attainedTargetPercentage.val(),
                            incentive_value_percentage: $incentiveValuePercentage.val()
                        });
                    }
                });
            }

            if (!isValid) {
                [...new Set(errorMessages)].forEach(function(message) {
                    toastr.error(message);
                });
                return;
            }

            $.ajax({
                url: '<?php echo base_url('Admin/Incentive/save_incentive'); ?>',
                type: 'POST',
                data: {
                    incentives: incentives
                },
                dataType: 'json',
                beforeSend: function() {
                    loadera_show('Saving Incentives...');
                },
                success: function(response) {
                    loadera_hide();

                    if (response.status) {
                        var successMessage = 'Incentives saved successfully.';
                        var warningMessage = '';
                        var hasDuplicates = response.duplicates && response.duplicates.length > 0;

                        if (hasDuplicates) {
                            warningMessage = response.duplicates.map(function(duplicate) {
                                return `Employee: ${duplicate.employee_name}, Site: ${duplicate.site_name}, Month: ${duplicate.month_name}, Year: ${duplicate.target_year}`;
                            }).join('; ');
                            toastr.warning(`${successMessage} However, the following incentives already exist and were not saved: ${warningMessage}`);
                        } else {
                            toastr.success(successMessage);
                            $('#add_modal').modal('hide');
                            location.reload();
                        }
                    } else {
                        toastr.error('Failed to save incentives. Please check the inputs and try again.');
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    loadera_hide();
                    console.error('AJAX Error: ' + textStatus, errorThrown);
                    toastr.error('Error saving incentives. Please try again.');
                }
            });
        });

        $(document).on('click', '.incentive_update', function() {
            var id = $(this).data('id');

            $.ajax({
                url: '<?php echo base_url('Admin/Incentive/edit_incentive'); ?>',
                type: 'POST',
                data: {
                    id: id
                },
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(response) {
                    if (response) {
                        $("#update_modal").html(response);
                        $(".select_common").select2();
                        $('#update_modal').modal('show');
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

        $(document).on('click', '#update_incentive_btn', function() {
            $('.is-invalid').removeClass('is-invalid');
            var isValid = true;
            var errorMessages = [];

            var $targetAmount = $('#update_target_amount');
            if (!$targetAmount.val() || parseFloat($targetAmount.val()) < 0) {
                $targetAmount.addClass('is-invalid');
                errorMessages.push('Target Amount must be a positive number');
                isValid = false;
            }

            var $targetMonth = $('#update_target_month');
            if (!$targetMonth.val()) {
                $targetMonth.addClass('is-invalid');
                errorMessages.push('Please select a valid month');
                isValid = false;
            }

            var $targetYear = $('#update_target_year');
            if (!$targetYear.val()) {
                $targetYear.addClass('is-invalid');
                errorMessages.push('Please select a valid year');
                isValid = false;
            }

            var $attainedTargetPercentage = $('#update_attained_target_percentage');
            if (!$attainedTargetPercentage.val() ||
                parseFloat($attainedTargetPercentage.val()) < 0 ||
                parseFloat($attainedTargetPercentage.val()) > 100) {
                $attainedTargetPercentage.addClass('is-invalid');
                errorMessages.push('Attained Target Percentage must be between 0 and 100');
                isValid = false;
            }

            var $incentiveValuePercentage = $('#update_incentive_value_percentage');
            if (!$incentiveValuePercentage.val() ||
                parseFloat($incentiveValuePercentage.val()) < 0 ||
                parseFloat($incentiveValuePercentage.val()) > 100) {
                $incentiveValuePercentage.addClass('is-invalid');
                errorMessages.push('Incentive Value Percentage must be between 0 and 100');
                isValid = false;
            }

            if (!isValid) {
                [...new Set(errorMessages)].forEach(function(message) {
                    toastr.error(message);
                });
                return;
            }

            var formData = $('#update_incentive_form').serialize();

            $.ajax({
                url: '<?php echo base_url('Admin/Incentive/update_incentive'); ?>',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.status) {
                        toastr.success(response.message);
                        $('#update_modal').modal('hide');
                        location.reload();
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    toastr.error('Error updating incentive');
                    console.error('AJAX Error: ' + textStatus, errorThrown);
                }
            });
        });

        $(document).on('click', '.incentive_delete', function(e) {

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
                        url: "<?php echo base_url(); ?>Admin/Incentive/incentive_delete",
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