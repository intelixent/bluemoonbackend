<?php
$this->load->view($role . '/temp_top');
?>

<style type="text/css">
    .table-scroll {
        position: relative;
        width: 100%;
        z-index: 1;
        margin: auto;
        overflow: auto;
        height: 450px;
    }

    .table-scroll table {
        width: 100%;
        min-width: 1280px;
        margin: auto;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-scroll th,
    .table-scroll td {
        padding: 5px 10px;
        border: 1px solid #000;
        vertical-align: top;
    }

    .table-scroll thead th {
        position: -webkit-sticky;
        position: sticky;
        top: 0;
    }

    .table-scroll tfoot,
    .table-scroll tfoot th,
    .table-scroll tfoot td {
        position: -webkit-sticky;
        position: sticky;
        bottom: 0;
        z-index: 4;
    }

    th:first-child {
        position: -webkit-sticky;
        position: sticky;
        left: 0;
        z-index: 2;
    }

    thead th:first-child,
    tfoot th:first-child {
        z-index: 5;
    }
</style>

<div class="modal fade" id="view_modal"></div>

<div class="page-content">
    <div class="container-fluid">
        <!-- Page Title -->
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

        <!-- Salary Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h5 class="card-title mb-0">
                                    Salary Details - <?php echo $generation['month']; ?> <?php echo $generation['year']; ?>
                                </h5>
                            </div>
                            <div class="col-md-6 text-right">
                                <button type="button" class="btn btn-warning btn-sm" id="regenerateBtn">
                                    <i class="fas fa-sync"></i> Regenerate
                                </button>
                                <a href="<?php echo base_url('Excel_class/download_salary_excel/' . $generation_id); ?>"
                                    class="btn btn-success btn-sm text-white" target="_blank">
                                    <i class="fa fa-file-excel"></i> Download Excel
                                </a>
                                <a href="<?php echo base_url('Admin/Generate/salary'); ?>" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left"></i> Back
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php
                        $month         = $generation['month'];
                        $year          = $generation['year'];
                        $query_date    = $year . '-' . $month . '-01';
                        $numberof_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                        $from_date     = date('Y-m-01', strtotime($query_date));

                        if ($month == date("m")) {
                            $current_date = date("d");
                            $to_date = date('Y-m-' . $current_date, strtotime($query_date));
                        } else {
                            $to_date = date('Y-m-t', strtotime($query_date));
                        }
                        ?>

                        <div id="table-scroll" class="table-scroll">
                            <table id="main-table" class="main-table" style="font-size:12px">
                                <thead class="bg_bb">
                                    <tr>
                                        <th class="bg_bb">Name</th>
                                        <th class="bg_bb">Total Days<br /><span style="font-size:10px">In Month</span></th>
                                        <th class="bg_bb">Total Working Days</th>
                                        <th class="bg-danger text-white" align="center">LOP</th>
                                        <th class="bg-success text-white" align="center">Extra Working</th>
                                        <th class="bg_bb" align="right">Ea. Gross Amount<br /><span style="font-size:10px">(Pay Slip Amount)</span></th>
                                        <th class="bg-primary text-white" align="right">CTC Amount</th>
                                        <th class="bg-pink text-white" align="right">Extra Amount<br /><span style="font-size:10px">(Sunday + Holiday)</span></th>
                                        <th class="bg-danger text-white" align="right">Advance</th>
                                        <th class="bg_bb" align="center">OT</th>
                                        <th class="bg-danger text-white" align="right">ORB</th>
                                        <th class="bg-success text-white" align="right">Increment</th>
                                        <th class="bg-success text-white" align="right">F.Salary</th>
                                        <th class="bg_bb" align="center">Company<br />Expenditure</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $g_exp = $g_gross = $g_salary = $g_ctc = $g_ot = $g_advance = $g_extra = $g_orb = $g_inc = 0;

                                    foreach ($salary_details as $detail) {
                                        $employee_name = $detail['emp_name'];
                                        $employee_code = $detail['emp_code_current'];
                                        $pf_status     = $detail['pf_status'];
                                        $gross         = $detail['gross_salary'];
                                        $per_day_gross = $gross / $numberof_days;
                                        $inc_row       = $this->Admin_modal->calculate_inc($detail['emp_id'], $month, $year);
                                        $actual_increment_amount = ($inc_row !== false) ? (float)$inc_row['amount'] : 0;
                                        $per_day_gross_inc       = ($gross + $actual_increment_amount) / $numberof_days;
                                        $pf_star       = ($pf_status == 1) ? '<i class="fa fa-star text-primary"></i>' : '';

                                        $g_exp     += $detail['company_expenditure'];
                                        $g_gross   += $detail['ea_gross_amount'];
                                        $g_salary  += $detail['final_salary'];
                                        $g_ctc     += $detail['ctc_amount'];
                                        $g_ot      += $detail['ot_amount'];
                                        $g_advance += $detail['advance'];
                                        $g_extra   += $detail['extra_amount'];
                                        $g_orb     += $detail['orb'];
                                        $g_inc     += $detail['increment'];
                                    ?>
                                        <tr>
                                            <td>
                                                <b>Emp Name:</b> <?php echo $employee_name . ' ' . $pf_star; ?><br />
                                                <small><b>Code: <?php echo $employee_code; ?></b></small><br />
                                                <b>Gross Amount:</b> <?php echo number_format($gross, 2); ?><br />
                                                <b>Per Day Salary:</b> <?php echo number_format($per_day_gross, 2); ?><br />
                                                <b>Actual Increment Amount:</b> <?php echo number_format($actual_increment_amount, 2); ?><br />
                                                <b>Per Day Salary (Including Gross + Increment):</b> <?php echo number_format($per_day_gross_inc, 2); ?>
                                            </td>
                                            <td><?php echo $numberof_days; ?></td>
                                            <td>
                                                <a class="badge badge-success" href="#" title="Total Working Days" style="font-size:15px">
                                                    <?php echo $detail['total_working_days']; ?>
                                                </a>
                                            </td>
                                            <td class="bg-danger text-white" align="center">
                                                <a href="javascript:void(0)" class="view_lop text-white text-underline"
                                                    data-emp_id="<?php echo $detail['emp_id']; ?>"
                                                    data-month="<?php echo $month; ?>"
                                                    data-year="<?php echo $year; ?>"
                                                    data-gross="<?php echo $detail['ea_gross_amount']; ?>"
                                                    data-workingdays="<?php echo $detail['total_working_days']; ?>"
                                                    data-lop="<?php echo $detail['lop']; ?>"
                                                    style="text-decoration:underline !important">
                                                    <?php echo $detail['lop']; ?>
                                                </a>
                                            </td>
                                            <td class="bg-success text-white" align="center"><?php echo $detail['extra_working']; ?></td>
                                            <td class="bg_bb text-default" align="right">
                                                <a href="javascript:void(0)" class="view_salary_slip text-dark text-underline"
                                                    data-emp_id="<?php echo $detail['emp_id']; ?>"
                                                    data-month="<?php echo $month; ?>"
                                                    data-year="<?php echo $year; ?>"
                                                    data-gross="<?php echo $detail['ea_gross_amount']; ?>"
                                                    data-workingdays="<?php echo $detail['total_working_days']; ?>"
                                                    data-lop="<?php echo $detail['lop']; ?>"
                                                    style="text-decoration:underline !important">
                                                    <?php echo number_format($detail['ea_gross_amount'], 2); ?>
                                                </a>
                                            </td>
                                            <td class="bg-primary text-white" align="right"><?php echo number_format($detail['ctc_amount'],       2); ?></td>
                                            <td class="bg-pink text-white" align="right"><?php echo number_format($detail['extra_amount'],      2); ?></td>
                                            <td class="bg-danger text-white" align="right"><?php echo number_format($detail['advance'],           2); ?></td>
                                            <td align="center">
                                                <?php echo number_format($detail['ot_amount'], 2); ?><br />
                                                [<?php echo number_format($detail['ot_hours'], 2); ?> Hr]
                                            </td>
                                            <td align="center"><?php echo number_format($detail['orb'],       2); ?></td>
                                            <td align="center"><?php echo number_format($detail['increment'], 2); ?></td>
                                            <td class="bg-success text-white" align="right">
                                                <strong><?php echo number_format($detail['final_salary'], 2); ?></strong>
                                            </td>
                                            <td align="center"><?php echo number_format($detail['company_expenditure'], 2); ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot class="bg-dark text-white" style="font-size:14px">
                                    <tr>
                                        <td colspan="5"><strong>Total</strong></td>
                                        <td align="right"><strong><?php echo number_format($g_gross,   2); ?></strong></td>
                                        <td align="right"><strong><?php echo number_format($g_ctc,     2); ?></strong></td>
                                        <td align="right"><strong><?php echo number_format($g_extra,   2); ?></strong></td>
                                        <td align="right"><strong><?php echo number_format($g_advance, 2); ?></strong></td>
                                        <td align="right"><strong><?php echo number_format($g_ot,      2); ?></strong></td>
                                        <td align="center"><strong><?php echo number_format($g_orb,    2); ?></strong></td>
                                        <td align="center"><strong><?php echo number_format($g_inc,    2); ?></strong></td>
                                        <td align="right"><strong><?php echo number_format($g_salary,  2); ?></strong></td>
                                        <td align="right"><strong><?php echo number_format($g_exp,     2); ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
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

        var generateId = <?php echo (int)$generation_id; ?>;
        var pollTimer = null;

        // =========================================================================
        // Regenerate button — confirm first
        // =========================================================================
        $('#regenerateBtn').click(function() {
            Swal.fire({
                title: 'Regenerate Salary?',
                text: 'All previous records for this month will be replaced with fresh data.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Regenerate!',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (result.isConfirmed) triggerRegenerate();
            });
        });

        // =========================================================================
        // Fire regeneration (fire-and-forget)
        // =========================================================================
        function triggerRegenerate() {
            $.ajax({
                url: '<?php echo base_url("Admin/Generate/regenerate/"); ?>' + generateId,
                type: 'POST',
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
                        openTrackingModal();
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
        function openTrackingModal() {
            if (pollTimer) {
                clearInterval(pollTimer);
                pollTimer = null;
            }

            Swal.fire({
                title: 'Regenerating Salary',
                html: buildProgressHtml(0),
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
                                    // ✅ Complete
                                    clearInterval(pollTimer);
                                    pollTimer = null;
                                    Swal.fire({
                                        title: 'Done!',
                                        html: '<p>Salary regenerated for <strong>' + res.record_count + ' employees</strong>.</p>' +
                                            '<p>Total Salary: <strong>&#8377;' + formatNum(res.total_salary) + '</strong></p>',
                                        icon: 'success',
                                        confirmButtonText: 'Reload Page'
                                    }).then(function() {
                                        location.reload();
                                    });

                                } else if (res.status_code === 2) {
                                    // ❌ Failed
                                    clearInterval(pollTimer);
                                    pollTimer = null;
                                    Swal.fire('Regeneration Failed', 'Please check the logs and try again.', 'error');

                                } else {
                                    // ⏳ Still running
                                    Swal.update({
                                        html: buildProgressHtml(res.record_count || 0)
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
                    // Stop polling when modal closed — regeneration continues in Python
                    if (pollTimer) {
                        clearInterval(pollTimer);
                        pollTimer = null;
                    }
                }
            });
        }

        // =========================================================================
        // HTML builder
        // =========================================================================
        function buildProgressHtml(count) {
            return
                '<div class="progress mb-2" style="height:10px;">' +
                '  <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" style="width:100%"></div>' +
                '</div>' +
                '<small class="text-muted">You can close this — regeneration continues in the background.</small>';
        }

        function formatNum(n) {
            return parseFloat(n).toLocaleString('en-IN', {
                minimumFractionDigits: 2
            });
        }

        // =========================================================================
        // View Salary Slip
        // =========================================================================
        $(document).on('click', '.view_salary_slip', function(e) {
            var emp_id = $(this).data('emp_id');
            var month = $(this).data('month');
            var year = $(this).data('year');
            var gross = $(this).data('gross');
            var workingdays = $(this).data('workingdays');
            var lop = $(this).data('lop');

            $.ajax({
                type: 'POST',
                url: '<?php echo base_url(); ?>Attendance_controller/salary_slip',
                cache: false,
                data: {
                    emp_id: emp_id,
                    month: month,
                    year: year,
                    gross: gross,
                    workingdays: workingdays,
                    lop: lop
                },
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {
                    $('#view_modal').html(result);
                    $('#view_modal').modal('show');
                    loadera_hide();
                },
                error: function(err) {
                    console.log(err.responseText);
                    loadera_hide();
                }
            });
        });

        // =========================================================================
        // View LOP Details
        // =========================================================================
        $(document).on('click', '.view_lop', function(e) {
            var emp_id = $(this).data('emp_id');
            var month = $(this).data('month');
            var year = $(this).data('year');
            var gross = $(this).data('gross');
            var workingdays = $(this).data('workingdays');

            $.ajax({
                type: 'POST',
                url: '<?php echo base_url(); ?>Attendance_controller/lop_details',
                cache: false,
                data: {
                    emp_id: emp_id,
                    month: month,
                    year: year,
                    gross: gross,
                    workingdays: workingdays
                },
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {
                    $('#view_modal').html(result);
                    $('#view_modal').modal('show');
                    loadera_hide();
                },
                error: function(err) {
                    console.log(err.responseText);
                    loadera_hide();
                }
            });
        });
    });
</script>

<?php $this->load->view($role . '/temp_footer'); ?>