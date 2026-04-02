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
                            <b>Counter Invoice Master</b>
                        </h4>
                        <div class="table-responsive m-t-40">
                            <table class="table table-bordered  myTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Counter</th>
                                        <th>Month</th>
                                        <th>Year</th>
                                        <th>Total Treatments</th>
                                        <th>Total Amount</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($counters as $counter) :
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $counter['site_name']; ?></td>
                                            <td><?php echo $counter['month_name']; ?></td>
                                            <td><?php echo $counter['sales_year']; ?></td>
                                            <td><?php echo $counter['total_sales']; ?></td>
                                            <td>₹ <?php echo $counter['total_amount']; ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Action <i class="mdi mdi-chevron-down"></i> </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item counter_details" href="<?php echo base_url('Admin/Counter/get_counter_details/' . $counter['site_id'] . '/' . $counter['sales_month'] . '/' . $counter['sales_year']); ?>">View</a>
                                                        <a class="dropdown-item counter_delete" data-id="<?php echo $counter['site_id']; ?>" data-month="<?php echo $counter['sales_month']; ?>" data-year="<?php echo $counter['sales_year']; ?>" href="javascript:void(0)">Delete</a>
                                                    </div>
                                                </div>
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

        $(document).on('click', '.counter_delete', function(e) {
            var id = $(this).data('id');
            var month = $(this).data('month');
            var year = $(this).data('year');

            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete this counter sales?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                reverseButtons: true
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        type: 'POST',
                        url: "<?php echo base_url(); ?>Admin/Counter/counter_delete",
                        data: {
                            "id": id,
                            "month": month,
                            "year": year
                        },
                        beforeSend: function() {
                            loadera_show('Loading...');
                        },
                        success: function(response) {
                            loadera_hide();
                            try {
                                let result = JSON.parse(response);
                                if (result.status === 'success') {
                                    toastr.success(result.message);
                                    setTimeout(function() {
                                        location.reload();
                                    }, 1500);
                                } else {
                                    toastr.error(result.message);
                                }
                            } catch (e) {
                                toastr.error('An error occurred while processing the response');
                            }
                        },
                        error: function(xhr, status, error) {
                            loadera_hide();
                            toastr.error('An error occurred while deleting the mapping');
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        });
    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>