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
                            <li class="breadcrumb-item"><a href="javascript: void(0);"><?php echo appname; ?></a></li>
                            <li class="breadcrumb-item active"><?php echo $page_title; ?></li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <form method="post" action="<?php echo base_url('Excel_class/upload_treatments'); ?>" enctype="multipart/form-data">
            <?php
            if ($this->session->flashdata('missing_treatment_code')) {
            ?>
                <div class="alert alert-success">
                    Following Treatments Are Not in Master
                    <?php
                    print_r($this->session->flashdata('missing_treatment_code'));
                    ?>
                </div>
            <?php
            } ?>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="float-right mb-4">

                            </div>
                            <h4 class="card-title mb-4"><b>Upload Treatments</b></h4>

                            <div class="row">

                                <div class="col-lg-4" id="custom_div">
                                    <label class="control-label mt-3">Upload Excel</label>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input type="file" class="form-control" id="excel_file" name="excel_file" placeholder="Upload Excel" required>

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


    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->




<?php
$this->load->view($role . '/temp_bottom');
?>
<script type="text/javascript">
    $(document).ready(function(e) {

        $(".select_common").select2();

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