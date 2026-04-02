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
                        <h4 class="card-title mb-4"><b>Counter Incentive Report</b></h4>
                        <form method="post" class="get_incentive" name="get_incentive">
                            <div class="row">
                                <div class="col-lg-3" id="custom_div">
                                    <label class="control-label mt-3">Month</label>
                                    <?php
                                    $months = array(1 => 'Jan.', 2 => 'Feb.', 3 => 'Mar.', 4 => 'Apr.', 5 => 'May', 6 => 'Jun.', 7 => 'Jul.', 8 => 'Aug.', 9 => 'Sep.', 10 => 'Oct.', 11 => 'Nov.', 12 => 'Dec.');
                                    ?>
                                    <select class="form-control select_common" name="month" id="month" required>
                                        <?php foreach ($months as $key => $month) : ?>
                                            <option value="<?php echo $key; ?>"><?php echo $month; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-3">
                                    <label class="control-label mt-3">Year</label>
                                    <select class="form-select select_common" id="year" name="year" required>
                                        <option value="">Select Year</option>
                                        <?php foreach ($years as $year): ?>
                                            <option value="<?= $year['year'] ?>"><?= $year['year'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <label class="control-label mt-3">Choose Site</label>
                                    <select class="form-control select_common" name="site_id" id="site_id" required>
                                        <option value="">Choose Site</option>
                                        <?php
                                        foreach ($sites as $site) :
                                        ?>
                                            <option value="<?php echo $site['site_id']; ?>"><?php echo $site['site_name']; ?></option>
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
                <div class="show_html"></div>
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

    $(document).on("submit", ".get_incentive", function(e) {
        e.preventDefault();
        var data = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Report_controller/counter_incentive_report",
            cache: false,
            data: data,
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(data) {
                loadera_hide();
                $(".show_html").html(data);
            },
            error: function(err, sts, xh) {
                console.log(err.responseText);
            }
        });
    });

    $(document).on('click', '.download_excel', function() {
        var month = $(this).data('month');
        var year = $(this).data('year');
        var site_id = $(this).data('site-id');

        if (!month || !year || !site_id) {
            Swal.fire({
                icon: 'error',
                title: 'Missing Information',
                text: 'There was a problem when downloading. Please make sure Month, Year, and Site are selected.'
            });
            return;
        }

        Swal.fire({
            icon: 'success',
            title: 'Download Started',
            text: 'Your Excel file is being prepared.',
            showConfirmButton: false,
            timer: 1500
        });

        window.location.href = "<?php echo base_url(); ?>Excel_class/counter_incentive?month=" + month + "&year=" + year + "&site_id=" + site_id;
    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>