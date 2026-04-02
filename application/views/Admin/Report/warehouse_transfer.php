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

        <form method="get" class="get_atn_reports">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header"> Filters </div>
                        <div class="my_style card-body">
                            <div class="row">
                                <div class="col-lg-4" id="custom_div">
                                    <label class="control-label mt-3">Date</label>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" id="from_date" name="from_date" placeholder="Form" value="<?php echo (isset($_GET['from_date']) ? $_GET['from_date'] : date('Y-m-d')); ?>">
                                            <span class="input-group-text">TO</span>
                                            <input type="text" id="to_date" name="to_date" class="form-control datepicker" placeholder="To" value="<?php echo (isset($_GET['to_date']) ? $_GET['to_date'] : date('Y-m-d')); ?>">
                                        </div>
                                    </div>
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


        $(document).on('submit', '.get_atn_reports', function(e) {
            e.preventDefault();
            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();

            $.ajax({
                type: 'GET',
                url: "<?php echo base_url(); ?>Admin/Report/warehouse_transfer_table",
                data: {
                    from_date: from_date,
                    to_date: to_date
                },
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {
                    $(".view_html_div").html(result);
                    $(".myTable_2").DataTable({
                        paging: false
                    });
                    loadera_hide();
                },
                error: function(err) {
                    console.log(err.responseText);
                }
            });
        });


        $(document).on('click', '.unique_pro_count', function(e) {
            var transfer_id = $(this).data('transfer_id');
            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>Admin/Report/product_details",
                cache: false,
                data: {
                    "transfer_id": transfer_id
                },
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {
                    $("#view_modal").html(result);
                    $("#view_modal").modal('show');
                    loadera_hide();
                },
                error: function(err, sts, xh) {
                    console.log(err.responseText);
                }
            });
        });

    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>