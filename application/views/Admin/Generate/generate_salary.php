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
                            <li class="breadcrumb-item active"><?php echo $page_title; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Month/Year Selection Form -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="post" id="salaryForm">
                            <div class="row">
                                <div class="col-lg-4">
                                    <label class="control-label">Month</label>
                                    <?php
                                    $months = array(
                                        1 => 'January',
                                        2 => 'February',
                                        3 => 'March',
                                        4 => 'April',
                                        5 => 'May',
                                        6 => 'June',
                                        7 => 'July',
                                        8 => 'August',
                                        9 => 'September',
                                        10 => 'October',
                                        11 => 'November',
                                        12 => 'December'
                                    );
                                    ?>
                                    <select class="form-control select_common" name="month" id="month">
                                        <?php foreach ($months as $key => $month) : ?>
                                            <option value="<?php echo $key; ?>"><?php echo $month; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <label class="control-label">Year</label>
                                    <select class="form-select select_common" id="year" name="year">
                                        <option value="">Select Year</option>
                                        <?php foreach ($years as $year): ?>
                                            <option value="<?= $year['year'] ?>"><?= $year['year'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <label class="control-label">&nbsp;</label>
                                    <button type="submit" class="btn btn-info form-control" id="goBtn">
                                        <i class="fas fa-search"></i> Go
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

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $(".select_common").select2();

        $('#salaryForm').submit(function(e) {
            e.preventDefault();

            var month = $('#month').val();
            var year = $('#year').val();

            $.ajax({
                url: '<?php echo base_url("Admin/Generate/check_salary_exists"); ?>',
                type: 'POST',
                data: {
                    month: month,
                    year: year
                },
                dataType: 'json',
                beforeSend: function() {
                    $('#goBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Loading...');
                },
                success: function(response) {
                    $('#goBtn').prop('disabled', false).html('<i class="fas fa-search"></i> Go');

                    // Convert status to integer for comparison
                    var statusCode = parseInt(response.status);

                    if (response.exists && statusCode === 0) {
                        // Salary already generated - redirect to view page
                        window.location.href = '<?php echo base_url("Admin/Generate/view_salary/"); ?>' + month + '/' + year;
                    } else if (response.status === 'processing') {
                        // Generation in progress
                        Swal.fire({
                            title: 'Generation In Progress',
                            text: 'Salary generation for this month/year is already in progress. Please wait or try again later.',
                            icon: 'info',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        // New generation needed
                        Swal.fire({
                            title: 'Generate Salary?',
                            text: 'No salary data found for this month/year. Do you want to generate it now?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, Generate!',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                startGeneration(month, year);
                            }
                        });
                    }
                },
                error: function() {
                    $('#goBtn').prop('disabled', false).html('<i class="fas fa-search"></i> Go');
                    toastr.error('Failed to check salary status');
                }
            });
        });

        function startGeneration(month, year) {
            $.ajax({
                url: '<?php echo base_url("Admin/Generate/trigger_generation"); ?>',
                type: 'POST',
                data: {
                    month: month,
                    year: year
                },
                dataType: 'json',
                beforeSend: function() {
                    Swal.fire({
                        title: 'Generating Salary',
                        html: '<p>Please wait...</p><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>',
                        icon: 'info',
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    });
                },
                success: function(response) {
                    if (response.success) {
                        checkGenerationStatus(response.generate_id, month, year);
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to start generation', 'error');
                }
            });
        }

        function checkGenerationStatus(generateId, month, year) {
            var statusInterval = setInterval(function() {
                $.ajax({
                    url: '<?php echo base_url("Admin/Generate/check_status/"); ?>' + generateId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status_code === 0) {
                            // Complete
                            clearInterval(statusInterval);
                            Swal.close();
                            toastr.success('Salary generation completed!');
                            setTimeout(function() {
                                window.location.href = '<?php echo base_url("Admin/Generate/view_salary/"); ?>' + month + '/' + year;
                            }, 1000);
                        } else if (response.status_code === 2) {
                            // Failed
                            clearInterval(statusInterval);
                            Swal.fire('Error', 'Salary generation failed', 'error');
                        }
                    },
                    error: function() {
                        clearInterval(statusInterval);
                    }
                });
            }, 2000);
        }
    });
</script>

<?php
$this->load->view($role . '/temp_footer');
?>