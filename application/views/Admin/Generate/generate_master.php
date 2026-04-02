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
                            <li class="breadcrumb-item active"><?php echo $page_title; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4"><b>Salary Generate Master</b></h4>
                        <div class="table-responsive m-t-40">
                            <table class="table table-bordered myTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Month</th>
                                        <th>Year</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($generates as $generate) :
                                    ?>
                                        <tr data-id="<?php echo $generate['id']; ?>">
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo htmlspecialchars($generate['month_name'] ?? ($generate['month'] ?? '-')); ?></td>
                                            <td><?php echo htmlspecialchars($generate['year'] ?? '-'); ?></td>
                                            <td class="status-cell">
                                                <?php
                                                $status_label = htmlspecialchars($generate['status_label'] ?? '-');
                                                $status_class = htmlspecialchars($generate['status_class'] ?? 'badge bg-secondary');
                                                ?>
                                                <span class="<?php echo $status_class; ?>"><?php echo $status_label; ?></span>
                                            </td>
                                            <td class="action-cell">
                                                <?php if (!empty($generate['download_url'])) : ?>
                                                    <a class="btn btn-sm btn-primary" href="<?php echo $generate['download_url']; ?>" target="_blank" download>
                                                        <i class="fa fa-download"></i> Download
                                                    </a>
                                                    <button class="btn btn-sm btn-warning regenerate-btn" data-id="<?php echo $generate['id']; ?>">
                                                        <i class="fa fa-refresh"></i> Regenerate
                                                    </button>
                                                <?php elseif ($generate['status'] == 1) : ?>
                                                    <span class="text-info"><i class="fa fa-spinner fa-spin"></i> Generating...</span>
                                                <?php elseif ($generate['status'] == 2) : ?>
                                                    <button class="btn btn-sm btn-warning regenerate-btn" data-id="<?php echo $generate['id']; ?>">
                                                        <i class="fa fa-refresh"></i> Retry
                                                    </button>
                                                <?php else : ?>
                                                    <span class="text-muted">No file</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php
                                        $i++;
                                    endforeach;
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

<?php
$this->load->view($role . '/temp_bottom');
?>
<script type="text/javascript">
    $(document).ready(function(e) {
        var table = $(".myTable").DataTable();
        $(".select_common").select2();
        $('.datepicker').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });

        <?php if ($this->session->flashdata('not')) { ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>

        // Regenerate button handler
        $(document).on('click', '.regenerate-btn', function(e) {
            e.preventDefault();
            
            var generateId = $(this).data('id');
            var $row = $(this).closest('tr');
            var $statusCell = $row.find('.status-cell');
            var $actionCell = $row.find('.action-cell');
            
            if (!confirm('Are you sure you want to regenerate this salary report?')) {
                return;
            }

            // Update UI to show processing
            $statusCell.html('<span class="badge bg-warning text-dark">Processing</span>');
            $actionCell.html('<span class="text-info"><i class="fa fa-spinner fa-spin"></i> Generating...</span>');

            $.ajax({
                url: '<?php echo base_url("Admin/Generate/regenerate/"); ?>' + generateId,
                type: 'POST',
                dataType: 'json',
                beforeSend: function() {
                    toastr.info('Starting salary regeneration...');
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                        // Reload page to show correct status
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    }
                },
                error: function() {
                    toastr.error('Failed to start regeneration');
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                }
            });
        });
    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>