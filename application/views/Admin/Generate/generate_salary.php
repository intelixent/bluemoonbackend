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
                                    $months = [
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
                                    ];
                                    ?>
                                    <select class="form-control select_common" name="month" id="month">
                                        <?php foreach ($months as $key => $mname) : ?>
                                            <option value="<?php echo $key; ?>"
                                                <?php echo ($key == date('n')) ? 'selected' : ''; ?>>
                                                <?php echo $mname; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <label class="control-label">Year</label>
                                    <select class="form-select select_common" id="year" name="year">
                                        <option value="">Select Year</option>
                                        <?php foreach ($years as $y): ?>
                                            <option value="<?= $y['year'] ?>"
                                                <?php echo ($y['year'] == date('Y')) ? 'selected' : ''; ?>>
                                                <?= $y['year'] ?>
                                            </option>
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

<?php $this->load->view($role . '/temp_bottom'); ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $(".select_common").select2();

        var pollTimer = null; // modal polling timer

        // ── Form submit ──────────────────────────────────────────────────────────
        $('#salaryForm').submit(function(e) {
            e.preventDefault();

            var month = parseInt($('#month').val());
            var year = parseInt($('#year').val());

            if (!year) {
                Swal.fire('Warning', 'Please select a year.', 'warning');
                return;
            }

            $('#goBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Checking...');

            // Step 1: check if any generation is running globally
            checkAnyProcessing(function(proc) {

                // Step 2: check this specific month/year in DB
                $.ajax({
                    url: '<?php echo base_url("Admin/Generate/check_salary_exists"); ?>',
                    type: 'POST',
                    data: {
                        month: month,
                        year: year
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#goBtn').prop('disabled', false).html('<i class="fas fa-search"></i> Go');

                        // Case 1: This month/year is already complete → view it
                        if (response.exists && parseInt(response.status) === 0) {
                            window.location.href = '<?php echo base_url("Admin/Generate/view_salary/"); ?>' + month + '/' + year;

                            // Case 2: This exact month/year is currently processing
                        } else if (response.status === 'processing') {
                            openTrackingModal(response.generate_id, month, year);

                            // Case 3: A DIFFERENT month/year is running → show blocking modal
                        } else if (proc.processing && (proc.month != month || proc.year != year)) {
                            showDifferentMonthBlockModal(proc, month, year);

                            // Case 4: Nothing running, no data → confirm then generate
                        } else {
                            Swal.fire({
                                title: 'Generate Salary?',
                                text: 'No salary found for ' + getMonthName(month) + ' ' + year + '. Generate now?',
                                icon: 'question',
                                showCancelButton: true,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Yes, Generate!',
                                cancelButtonText: 'Cancel'
                            }).then(function(result) {
                                if (result.isConfirmed) startGeneration(month, year);
                            });
                        }
                    },
                    error: function() {
                        $('#goBtn').prop('disabled', false).html('<i class="fas fa-search"></i> Go');
                        Swal.fire('Error', 'Failed to check salary status.', 'error');
                    }
                });
            });
        });

        // =========================================================================
        // Case 3: A DIFFERENT month is already running
        // Shows live count inside modal. Closeable. Auto-prompts when done.
        // =========================================================================
        function showDifferentMonthBlockModal(proc, wantedMonth, wantedYear) {
            var bgCountTimer = null;

            Swal.fire({
                title: 'Generation In Progress',
                html: buildBlockHtml(proc.month_name, proc.year, proc.record_count),
                iconHtml: '<i class="fas fa-exclamation-triangle" style="color:#f0ad4e;font-size:48px;"></i>',
                customClass: {
                    icon: 'border-0'
                },
                confirmButtonText: "OK, I'll Wait",
                confirmButtonColor: '#f0ad4e',
                allowOutsideClick: true,
                allowEscapeKey: true,
                didOpen: function() {
                    // Poll every 3s to update count and detect completion
                    bgCountTimer = setInterval(function() {
                        checkAnyProcessing(function(p) {
                            if (!p.processing) {
                                // Finished — offer to generate the wanted month
                                clearInterval(bgCountTimer);
                                bgCountTimer = null;
                                Swal.fire({
                                    title: 'Generation Complete!',
                                    html: '<p>Salary for <strong>' + proc.month_name + ' ' + proc.year + '</strong> has finished.</p>' +
                                        '<p>You can now generate <strong>' + getMonthName(wantedMonth) + ' ' + wantedYear + '</strong>.</p>',
                                    icon: 'success',
                                    showCancelButton: true,
                                    confirmButtonText: '<i class="fas fa-play"></i> Generate Now',
                                    cancelButtonText: 'Not Now',
                                    confirmButtonColor: '#3085d6'
                                }).then(function(r) {
                                    if (r.isConfirmed) startGeneration(wantedMonth, wantedYear);
                                });
                            } else {
                                var el = document.getElementById('swal-bg-count');
                                if (el) el.textContent = p.record_count;
                            }
                        });
                    }, 3000);
                },
                willClose: function() {
                    if (bgCountTimer) {
                        clearInterval(bgCountTimer);
                        bgCountTimer = null;
                    }
                }
            });
        }

        // =========================================================================
        // Trigger generation (fire-and-forget)
        // =========================================================================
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
                        title: 'Starting...',
                        html: '<p>Connecting to generation service...</p>',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: function() {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(response) {
                    if (response.success) {
                        openTrackingModal(response.generate_id, month, year);
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to reach the server.', 'error');
                }
            });
        }

        // =========================================================================
        // Tracking modal — closeable at any time
        // =========================================================================
        function openTrackingModal(generateId, month, year) {
            if (pollTimer) {
                clearInterval(pollTimer);
                pollTimer = null;
            }

            Swal.fire({
                title: 'Generating Salary',
                html: buildProgressHtml(0, month, year),
                icon: 'info',
                showConfirmButton: true,
                confirmButtonText: '<i class="fas fa-times"></i>&nbsp; Close &amp; Run in Background',
                confirmButtonColor: '#6c757d',
                allowOutsideClick: true,
                allowEscapeKey: true,
                didOpen: function() {
                    pollTimer = setInterval(function() {
                        $.ajax({
                            url: '<?php echo base_url("Admin/Generate/check_status/"); ?>' + generateId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(res) {
                                if (res.status_code === 0) {
                                    clearInterval(pollTimer);
                                    pollTimer = null;
                                    Swal.fire({
                                        title: 'Done!',
                                        html: '<p>Salary generated for <strong>' + res.record_count + ' employees</strong>.</p>' +
                                            '<p>Total Salary: <strong>&#8377;' + formatNum(res.total_salary) + '</strong></p>',
                                        icon: 'success',
                                        confirmButtonText: 'View Salary'
                                    }).then(function() {
                                        window.location.href = '<?php echo base_url("Admin/Generate/view_salary/"); ?>' + month + '/' + year;
                                    });
                                } else if (res.status_code === 2) {
                                    clearInterval(pollTimer);
                                    pollTimer = null;
                                    Swal.fire('Generation Failed', 'Please check the logs and retry.', 'error');
                                } else {
                                    Swal.update({
                                        html: buildProgressHtml(res.record_count || 0, month, year)
                                    });
                                }
                            },
                            error: function() {
                                clearInterval(pollTimer);
                                pollTimer = null;
                            }
                        });
                    }, 3000);
                },
                willClose: function() {
                    // Stop polling when modal is closed — generation continues in Python
                    if (pollTimer) {
                        clearInterval(pollTimer);
                        pollTimer = null;
                    }
                }
            });
        }

        // =========================================================================
        // Helpers
        // =========================================================================
        function checkAnyProcessing(cb) {
            $.ajax({
                url: '<?php echo base_url("Admin/Generate/check_any_processing"); ?>',
                type: 'GET',
                dataType: 'json',
                success: function(r) {
                    cb(r);
                },
                error: function() {
                    cb({
                        processing: false
                    });
                }
            });
        }

        function buildProgressHtml(count, month, year) {
            return '<p class="mb-1">Processing <strong>' + getMonthName(month) + ' ' + year + '</strong>...</p>' +
                '<div class="progress mb-2" style="height:10px;">' +
                '  <div class="progress-bar progress-bar-striped progress-bar-animated bg-info" style="width:100%"></div>' +
                '</div>' +
                '<small class="text-muted">You can close this — generation continues in the background.</small>';
        }

        function buildBlockHtml(monthName, year, count) {
            return '<p>Salary generation for <strong>' + monthName + ' ' + year + '</strong> is currently running.</p>' +
                '<div class="progress mb-3" style="height:8px;">' +
                '  <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" style="width:100%"></div>' +
                '</div>' +
                '<p class="text-muted mb-0" style="font-size:13px;">' +
                'Please wait for it to complete before starting a new generation. ' +
                'You will be prompted automatically when it finishes.' +
                '</p>';
        }

        function getMonthName(m) {
            var n = ['', 'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];
            return n[parseInt(m)] || m;
        }

        function formatNum(n) {
            return parseFloat(n).toLocaleString('en-IN', {
                minimumFractionDigits: 2
            });
        }
    });
</script>

<?php $this->load->view($role . '/temp_footer'); ?>