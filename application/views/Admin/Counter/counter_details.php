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
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">
                            <b>Counter Invoice Details</b>
                        </h4>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="d-flex align-items-center">
                                <h5 class="mb-0 mr-3">Site: <span class="text-primary"><?php echo $counter_name; ?></span></h5>
                                <h5 class="mb-0 mr-3">Month: <span class="text-primary"><?php echo $month_name; ?></span></h5>
                                <h5 class="mb-0">Year: <span class="text-primary"><?php echo $year; ?></span></h5>
                            </div>
                        </div>

                        <div class="table-responsive m-t-40">
                            <table class="table table-bordered  myTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Treatment Date</th>
                                        <th>Treatment Name</th>
                                        <th>Vehicle Model</th>
                                        <th>Register No</th>
                                        <th>Ro No</th>
                                        <th>Advisor Name</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($sales as $sale) :
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $sale['treatment_date']; ?></td>
                                            <td><?php echo $sale['treatment_desc']; ?></td>
                                            <td><?php echo $sale['vehicle_model']; ?></td>
                                            <td><?php echo $sale['reg_no']; ?></td>
                                            <td><?php echo $sale['ro_no']; ?></td>
                                            <td><?php echo $sale['advisor_name']; ?></td>
                                            <td>₹ <?php echo $sale['amount']; ?></td>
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
        </div>
    </div>
</div>

<?php $this->load->view($role . '/temp_bottom'); ?>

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