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
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive m-t-40">
                            <table class="table table-bordered myTable_2">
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
        $(".myTable_2").DataTable();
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
</script>
<?php
$this->load->view($role . '/temp_footer');
?>