<?php
$this->load->view($role . '/temp_top');
?>
<div class="modal  fade" id="view_modal">
</div>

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
                        <form method="post" class="get_daily_counter_reports" name="get_daily_counter_reports">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label class="control-label">From Date <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" id="from_date" name="from_date" placeholder="From Date" value="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label class="control-label">To Date <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" id="to_date" name="to_date" placeholder="To Date" value="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <label class="control-label mt-3">Site <span class="text-danger">*</span></label>
                                    <select class="form-control select_common" name="site_id" id="site_id" required>
                                        <option value="">Choose Site</option>
                                        <?php foreach ($list_active_sites as $site_master_1): ?>
                                            <option value="<?php echo $site_master_1['site_id']; ?>"><?php echo $site_master_1['site_name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="mt-5">
                                        <button type="submit" class="btn btn-info" style="float:right">GO</button>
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
        $('.datepicker').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });
        <?php
        if ($this->session->flashdata('not')) {
        ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>
    });

    $(document).on("submit", ".get_daily_counter_reports", function(e) {
        e.preventDefault();

        var from_date = $("#from_date").val();
        var to_date = $("#to_date").val();
        var site_id = $("#site_id").val();

        // Client-side validation
        if (!from_date || !to_date || !site_id) {
            Swal.fire({
                icon: 'warning',
                title: 'Validation Error',
                text: 'Please fill in all required fields: From Date, To Date, and Site.'
            });
            return false;
        }

        if (from_date > to_date) {
            Swal.fire({
                icon: 'warning',
                title: 'Date Validation Error',
                text: 'From Date cannot be greater than To Date.'
            });
            return false;
        }

        var data = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Report_controller/get_daily_counter_reports",
            cache: false,
            data: data,
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(data) {
                loadera_hide();

                try {
                    var response = JSON.parse(data);
                    if (!response.status) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message
                        });
                        return;
                    }
                } catch (e) {
                    $(".show_html").html(data);
                }
            },
            error: function(err, sts, xh) {
                loadera_hide();
                console.log(err.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while fetching the report.'
                });
            }
        });
    });

    $(document).on('click', '.download_excel', function() {
        var date = $(this).data('date');
        var site_id = $(this).data('site-id');

        if (!date || !site_id) {
            Swal.fire({
                icon: 'error',
                title: 'Missing Information',
                text: 'There was a problem when downloading. Please make sure date and Site are selected.'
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

        window.location.href = "<?php echo base_url(); ?>Excel_class/daily_counter_sale?date=" + date + "&site_id=" + site_id;
    });

    $(document).on('click', '.download_combined_excel', function() {
        var from_date = $(this).data('from-date');
        var to_date = $(this).data('to-date');
        var site_id = $(this).data('site-id');

        if (!from_date || !to_date || !site_id) {
            Swal.fire({
                icon: 'error',
                title: 'Missing Information',
                text: 'Required information is missing. Please try again.'
            });
            return;
        }

        Swal.fire({
            icon: 'success',
            title: 'Download Started',
            text: 'Your combined Excel file is being prepared.',
            showConfirmButton: false,
            timer: 1500
        });

        window.location.href = "<?php echo base_url(); ?>Excel_class/combined_counter_sale?from_date=" + from_date + "&to_date=" + to_date + "&site_id=" + site_id;
    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>