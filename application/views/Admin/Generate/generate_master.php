<?php
$this->load->view($role . '/temp_top');
?>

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

        <!-- Master Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0"><b>Salary Generation Master</b></h5>
                        <a href="<?php echo base_url('Admin/Generate/salary'); ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> New Generation
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="masterTable">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Month</th>
                                        <th>Year</th>
                                        <th>Status</th>
                                        <th>Employees</th>
                                        <th>Total Salary</th>
                                        <th>Total Expenditure</th>
                                        <th>Last Updated</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="masterTableBody">
                                    <?php
                                    $i = 1;
                                    foreach ($generates as $generate) :
                                        $status       = (int)($generate['status']       ?? 0);
                                        $month_num    = (int)($generate['month']        ?? 0);
                                        $gen_id       = (int)$generate['id'];
                                        $month_name   = $generate['month_name']  ?? $generate['month'];
                                        $year_val     = $generate['year']        ?? '-';
                                        $status_label = $generate['status_label'] ?? 'Complete';
                                        $status_class = $generate['status_class'] ?? 'badge bg-success';
                                    ?>
                                        <tr id="row-<?php echo $gen_id; ?>"
                                            data-id="<?php echo $gen_id; ?>"
                                            data-status="<?php echo $status; ?>"
                                            data-month="<?php echo $month_num; ?>"
                                            data-year="<?php echo $year_val; ?>">
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo htmlspecialchars($month_name); ?></td>
                                            <td><?php echo htmlspecialchars($year_val); ?></td>
                                            <td class="status-cell">
                                                <span class="<?php echo htmlspecialchars($status_class); ?>">
                                                    <?php if ($status === 1): ?>
                                                        <i class="fas fa-spinner fa-spin me-1"></i>
                                                    <?php endif; ?>
                                                    <?php echo htmlspecialchars($status_label); ?>
                                                </span>
                                            </td>
                                            <td class="count-cell">
                                                <?php echo (int)($generate['record_count'] ?? 0); ?>
                                            </td>
                                            <td class="salary-cell">
                                                ₹<?php echo number_format((float)($generate['total_salary'] ?? 0), 2); ?>
                                            </td>
                                            <td class="exp-cell">
                                                ₹<?php echo number_format((float)($generate['total_expenditure'] ?? 0), 2); ?>
                                            </td>
                                            <td class="updated-cell" style="font-size:11px;">
                                                <?php echo $generate['updated_at'] ?? '-'; ?>
                                            </td>
                                            <td class="action-cell">
                                                <?php if ($status === 0) : ?>
                                                    <a href="<?php echo base_url('Admin/Generate/view_salary/' . $month_num . '/' . $year_val); ?>"
                                                        class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                    <a href="<?php echo base_url('Excel_class/download_salary_excel/' . $gen_id); ?>"
                                                        class="btn btn-sm btn-success" target="_blank">
                                                        <i class="fas fa-file-excel"></i> Excel
                                                    </a>
                                                    <a href="<?php echo base_url('Admin/Generate/download_log/' . $gen_id); ?>"
                                                        class="btn btn-sm btn-secondary download-log-btn"
                                                        title="Download generation log for <?php echo htmlspecialchars($month_name . ' ' . $year_val); ?>"
                                                        target="_blank">
                                                        <i class="fas fa-file-alt"></i> Log
                                                    </a>
                                                    <button class="btn btn-sm btn-warning regenerate-btn"
                                                        data-id="<?php echo $gen_id; ?>">
                                                        <i class="fas fa-sync"></i> Regenerate
                                                    </button>
                                                <?php elseif ($status === 1) : ?>
                                                    <span class="text-info">
                                                        <i class="fas fa-spinner fa-spin"></i> Generating...
                                                    </span>
                                                <?php elseif ($status === 2) : ?>
                                                    <!-- Log may still exist from a partial/failed run -->
                                                    <a href="<?php echo base_url('Admin/Generate/download_log/' . $gen_id); ?>"
                                                        class="btn btn-sm btn-secondary download-log-btn"
                                                        title="Download error log"
                                                        target="_blank">
                                                        <i class="fas fa-file-alt"></i> Log
                                                    </a>
                                                    <button class="btn btn-sm btn-warning regenerate-btn"
                                                        data-id="<?php echo $gen_id; ?>">
                                                        <i class="fas fa-redo"></i> Retry
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php $i++;
                                    endforeach; ?>
                                </tbody>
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

        var BASE_URL = '<?php echo base_url(); ?>';
        var refreshTimer = null;

        // =========================================================================
        // Update a single row's cells from API data
        // =========================================================================
        function updateRow(row, d) {
            var statusHtml = (d.status_code === 1) ?
                '<span class="' + d.status_class + '"><i class="fas fa-spinner fa-spin me-1"></i>' + d.status_label + '</span>' :
                '<span class="' + d.status_class + '">' + d.status_label + '</span>';

            row.attr('data-status', d.status_code);
            row.find('.status-cell').html(statusHtml);
            row.find('.count-cell').text(d.record_count);
            row.find('.salary-cell').text('₹' + formatNum(d.total_salary));
            row.find('.exp-cell').text('₹' + formatNum(d.total_expenditure));
            row.find('.updated-cell').text(d.updated_at || '-');

            var actionHtml = buildActionHtml(d);
            row.find('.action-cell').html(actionHtml);
        }

        // =========================================================================
        // Build action buttons HTML — single source of truth
        // =========================================================================
        function buildActionHtml(d) {
            var html = '';

            if (d.status_code === 0) {
                html += '<a href="' + BASE_URL + 'Admin/Generate/view_salary/' + d.month + '/' + d.year +
                    '" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i> View</a> ';
                html += '<a href="' + BASE_URL + 'Excel_class/download_salary_excel/' + d.id +
                    '" class="btn btn-sm btn-success" target="_blank"><i class="fas fa-file-excel"></i> Excel</a> ';
                html += '<a href="' + BASE_URL + 'Admin/Generate/download_log/' + d.id +
                    '" class="btn btn-sm btn-secondary download-log-btn" target="_blank" title="Download generation log">' +
                    '<i class="fas fa-file-alt"></i> Log</a> ';
                html += '<button class="btn btn-sm btn-warning regenerate-btn" data-id="' + d.id +
                    '"><i class="fas fa-sync"></i> Regenerate</button>';

            } else if (d.status_code === 1) {
                html = '<span class="text-info"><i class="fas fa-spinner fa-spin"></i> Generating...</span>';

            } else if (d.status_code === 2) {
                // Show log even on failure so the admin can inspect what went wrong
                html += '<a href="' + BASE_URL + 'Admin/Generate/download_log/' + d.id +
                    '" class="btn btn-sm btn-secondary download-log-btn" target="_blank" title="Download error log">' +
                    '<i class="fas fa-file-alt"></i> Log</a> ';
                html += '<button class="btn btn-sm btn-warning regenerate-btn" data-id="' + d.id +
                    '"><i class="fas fa-redo"></i> Retry</button>';
            }

            return html;
        }

        // =========================================================================
        // Live refresh — only runs while a row is processing
        // =========================================================================
        function startLiveRefresh(trackId) {
            if (refreshTimer) return;

            refreshTimer = setInterval(function() {
                $.ajax({
                    url: BASE_URL + 'Admin/Generate/check_status/' + trackId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        var row = $('#row-' + trackId);
                        if (row.length) updateRow(row, res);

                        if (res.status_code !== 1) {
                            stopLiveRefresh();
                        }
                    }
                });
            }, 3000);
        }

        function stopLiveRefresh() {
            if (refreshTimer) {
                clearInterval(refreshTimer);
                refreshTimer = null;
            }
        }

        // =========================================================================
        // Regenerate button
        // =========================================================================
        $(document).on('click', '.regenerate-btn', function(e) {
            e.preventDefault();
            var generateId = $(this).data('id');
            var $row = $('#row-' + generateId);

            Swal.fire({
                title: 'Regenerate Salary?',
                text: 'All previous records for this period will be replaced.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Regenerate!',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: BASE_URL + 'Admin/Generate/regenerate/' + generateId,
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
                            openTrackingModal(generateId, $row);
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Failed to start regeneration.', 'error');
                    }
                });
            });
        });

        // =========================================================================
        // Tracking modal — closeable, log button appears on completion
        // =========================================================================
        function openTrackingModal(generateId, $row) {
            // Immediately reflect processing state in the row
            $row.find('.status-cell').html(
                '<span class="badge bg-warning text-dark"><i class="fas fa-spinner fa-spin me-1"></i>Processing</span>'
            );
            $row.find('.action-cell').html(
                '<span class="text-info"><i class="fas fa-spinner fa-spin"></i> Generating...</span>'
            );
            $row.attr('data-status', 1);

            Swal.fire({
                title: 'Regenerating Salary',
                html: buildProgressHtml(),
                icon: 'info',
                showConfirmButton: true,
                confirmButtonText: '<i class="fas fa-times"></i>&nbsp; Close &amp; Run in Background',
                confirmButtonColor: '#6c757d',
                allowOutsideClick: true,
                allowEscapeKey: true,
                didOpen: function() {
                    startLiveRefresh(generateId);
                }
            });

            // Modal poll updates Swal content while open
            var modalPoll = setInterval(function() {
                if (!Swal.isVisible()) {
                    clearInterval(modalPoll);
                    return;
                }

                $.ajax({
                    url: BASE_URL + 'Admin/Generate/check_status/' + generateId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        if (res.status_code === 0) {
                            clearInterval(modalPoll);
                            stopLiveRefresh();

                            // Update row with fresh data including the Log button
                            updateRow($row, {
                                status_code: 0,
                                status_label: 'Complete',
                                status_class: 'badge bg-success text-white',
                                record_count: res.record_count,
                                total_salary: res.total_salary,
                                total_expenditure: res.total_expenditure,
                                updated_at: res.updated_at,
                                month: $row.data('month'),
                                year: $row.data('year'),
                                id: generateId
                            });

                            Swal.fire({
                                title: 'Done!',
                                html: '<p>Salary regenerated for <strong>' + res.record_count + ' employees</strong>.</p>' +
                                    '<p>Total Salary: <strong>&#8377;' + formatNum(res.total_salary) + '</strong></p>' +
                                    '<p><a href="' + BASE_URL + 'Admin/Generate/download_log/' + generateId +
                                    '" class="btn btn-sm btn-secondary" target="_blank">' +
                                    '<i class="fas fa-file-alt"></i> Download Log</a></p>',
                                icon: 'success',
                                confirmButtonText: 'OK'
                            });

                        } else if (res.status_code === 2) {
                            clearInterval(modalPoll);
                            stopLiveRefresh();

                            updateRow($row, {
                                status_code: 2,
                                status_label: 'Failed',
                                status_class: 'badge bg-danger text-white',
                                record_count: 0,
                                total_salary: 0,
                                total_expenditure: 0,
                                updated_at: '-',
                                month: $row.data('month'),
                                year: $row.data('year'),
                                id: generateId
                            });

                            Swal.fire({
                                title: 'Regeneration Failed',
                                html: '<p>Please check the log for details.</p>' +
                                    '<p><a href="' + BASE_URL + 'Admin/Generate/download_log/' + generateId +
                                    '" class="btn btn-sm btn-secondary" target="_blank">' +
                                    '<i class="fas fa-file-alt"></i> Download Error Log</a></p>',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });

                        } else {
                            Swal.update({
                                html: buildProgressHtml()
                            });
                        }
                    }
                });
            }, 3000);
        }

        // =========================================================================
        // Helpers
        // =========================================================================
        function buildProgressHtml() {
            return '<div class="progress mb-2" style="height:10px;">' +
                '  <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" style="width:100%"></div>' +
                '</div>' +
                '<small class="text-muted">You can close this — regeneration continues in the background.</small>';
        }

        function formatNum(n) {
            return parseFloat(n).toLocaleString('en-IN', {
                minimumFractionDigits: 2
            });
        }

        <?php if ($this->session->flashdata('not')) { ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>

        <?php if ($this->session->flashdata('error')) { ?>
            toastr.error('<?php echo $this->session->flashdata('error'); ?>');
        <?php } ?>
    });
</script>

<?php $this->load->view($role . '/temp_footer'); ?>