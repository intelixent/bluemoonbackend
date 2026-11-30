<style type="text/css">
    .atn_table th:first-child,
    .atn_table td:first-child {
        position: sticky;
        left: 0;
        background-color: #ad6c80;
        color: #373737;
    }
</style>
<?php
$this->load->view($role . '/temp_top');
?>
<div class="modal  fade" id="view_modal">
</div>

<div class="modal  fade" id="add_modal"></div>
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

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4"><b>Generate PL Report Master</b></h4>
                        <form method="post" class="get_attendance" name="get_attendance">
                            <div class="row">
                                <div class="col-lg-3" id="custom_div">
                                    <label class="control-label mt-3">Month</label>
                                    <?php
                                    $months = array(1 => 'Jan.', 2 => 'Feb.', 3 => 'Mar.', 4 => 'Apr.', 5 => 'May', 6 => 'Jun.', 7 => 'Jul.', 8 => 'Aug.', 9 => 'Sep.', 10 => 'Oct.', 11 => 'Nov.', 12 => 'Dec.');
                                    ?>
                                    <select class="form-control select_common" name="month" id="month">
                                        <?php foreach ($months as $key => $month) : ?>
                                            <option value="<?php echo $key; ?>"><?php echo $month; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-2">
                                    <label class="control-label mt-3">Year</label>
                                    <select class="form-select select_common" id="year" name="year">
                                        <option value="">Select Year</option>
                                        <?php foreach ($years as $year): ?>
                                            <option value="<?= $year['year'] ?>"><?= $year['year'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-2 ">
                                    <div class="mt-5">
                                        <button type="submit" class="btn btn-info" style="float:right">Generate Report</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4"><b>PL Report Master</b></h4>
                        <div class="table-responsive m-t-40">
                            <table class="table table-bordered myTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Report Month</th>
                                        <th>Report Year</th>
                                        <th>Report Requested At</th>
                                        <th>Report Requested By</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($reports)): ?>
                                        <?php
                                        $i = 1;
                                        foreach ($reports as $report):
                                        ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $report['month_name']; ?></td>
                                                <td><?php echo $report['year']; ?></td>
                                                <td><?php echo $report['formatted_date']; ?></td>
                                                <td><?php echo $report['emp_name']; ?></td>
                                                <td><?php echo $report['status_text']; ?></td>
                                                <td><?php echo $report['action']; ?></td>
                                            </tr>
                                        <?php
                                            $i++;
                                        endforeach;
                                        ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No PL report available</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->
<?php
$this->load->view($role . '/temp_bottom');
?>
<script type="text/javascript">
    $(document).ready(function(e) {
        $(".select_common").select2();
        $('.date_timepicker').bootstrapMaterialDatePicker({
            format: 'DD-MM-YYYY HH:mm',
            weekStart: 0,
            time: true
        });
        <?php
        if ($this->session->flashdata('not')) {
        ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>
    });

    $(document).on("submit", ".get_attendance", function(e) {
        e.preventDefault();
        var data = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>PL_controller/check_existing_report",
            data: data,
            dataType: "json",
            beforeSend: function() {
                loadera_show('Checking report existence...');
            },
            success: function(response) {
                loadera_hide();
                if (response.status === "exists") {
                    Swal.fire({
                        title: "Report Already Exists!",
                        text: response.message,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Regenerate",
                        cancelButtonText: "Cancel"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            generateReport(data, response.report_id);
                        }
                    });
                } else {
                    generateReport(data);
                }
            },
            error: function() {
                loadera_hide();
                Swal.fire({
                    title: "Error!",
                    text: "Failed to check existing report. Please try again.",
                    icon: "error"
                });
            }
        });
    });

    function generateReport(data, report_id = null) {
        if (report_id) {
            data += "&regenerate=true&report_id=" + report_id;
        }

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>PL_controller/create_report",
            data: data,
            dataType: "json",
            beforeSend: function() {
                loadera_show('Generating report...');
            },
            success: function(response) {
                loadera_hide();
                if (response.status === true) {
                    Swal.fire({
                        title: "Success!",
                        text: "Report has been generated.",
                        icon: "success",
                        confirmButtonText: "OK"
                    }).then(function() {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        title: "Error!",
                        text: response.message,
                        icon: "error"
                    });
                }
            },
            error: function(xhr, status, error) {
                loadera_hide();
                console.error("create_report error:", status, error, xhr.responseText);
                Swal.fire({
                    title: "Error!",
                    text: "Failed to start report generation. Please try again.",
                    icon: "error"
                });
            }
        });
    }
</script>
<?php
$this->load->view($role . '/temp_footer');
?>