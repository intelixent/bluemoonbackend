<?php
$this->load->view($role . '/temp_top');
?>

<div class="modal  fade" id="view_modal"></div>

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

        <form class="get_purchase_data" method="post">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="my_style card-body">
                            <h4 class="card-title mb-4">
                                <b>Product Purchase Master</b>
                                <div class="float-right mb-4">
                                    <a class="btn btn-eci_1 purchase_add" href="javascript:void(0)"><i class="fas fa-plus-circle"></i> Purchase</a>
                                </div>
                            </h4>
                            <div class="row">
                                <div class="col-lg-4">
                                    <label class="control-label mt-3">Date</label>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" id="from_date" name="from_date" placeholder="Form" value="<?php echo (isset($_GET['from_date']) ? $_GET['from_date'] : date('Y-m-d')); ?>">
                                            <span class="input-group-text">TO</span>
                                            <input type="text" id="to_date" name="to_date" class="form-control datepicker" placeholder="To" value="<?php echo (isset($_GET['to_date']) ? $_GET['to_date'] : date('Y-m-d')); ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <label class="control-label mt-3">Vendor</label>
                                    <select class="form-select select_common vendor_id" id="vendor_id" name="vendor_id" style="width: 100%;">
                                        <option value="">Choose Vendor</option>
                                        <?php foreach ($list_vendors as $vendor) : ?>
                                            <option value="<?php echo $vendor['id']; ?>"><?php echo $vendor['name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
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
        <div class="view_html_div">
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

    $(document).on('submit', '.get_purchase_data', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Admin/Purchase/get_purchases",
            cache: false,
            data: formData,
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(result) {
                $(".view_html_div").html(result);
                $(".myTable_2").DataTable({
                    paging: false,
                });
                loadera_hide();
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    $(document).on('click', '.purchase_add', function() {
        window.location.href = '<?php echo base_url('Admin/Purchase/add_purchase/'); ?>'
    });

    $(document).on('click', '.purchase_edit', function() {
        var sno = $(this).data('sno');
        window.location.href = '<?php echo base_url('Admin/Purchase/edit_purchase/'); ?>' + sno;
    });

    $(document).on('click', '.purchase_view', function() {
        var sno = $(this).data('sno');

        $.ajax({
            url: '<?php echo base_url('Admin/Purchase/get_purchase_view'); ?>',
            type: 'POST',
            data: {
                sno: sno
            },
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(response) {
                if (response) {
                    $("#view_modal").html(response);
                    $('#view_modal').modal('show');
                    loadera_hide();
                } else {
                    alert('Empty or invalid response from the server.');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error: ' + textStatus, errorThrown);
                alert('Error fetching purchase data. Please check the console for more details.');
            }
        });
    });

    $(document).on('click', '.purchase_delete', function(e) {
        var sno = $(this).data('sno');

        Swal.fire({
            title: "Are you sure?",
            text: "You want to delete this purchase?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
        }).then((result) => {
            if (result.value === true) {
                $.ajax({
                    type: 'POST',
                    url: "<?php echo base_url(); ?>Admin/Purchase/purchase_delete",
                    cache: false,
                    data: {
                        "sno": sno
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        loadera_show('Deleting...');
                    },
                    success: function(response) {
                        loadera_hide();

                        if (response.status === 'success') {
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Purchase has been deleted successfully.',
                                type: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Cannot Delete',
                                text: response.message || 'Failed to delete purchase',
                                type: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(err, sts, xh) {
                        loadera_hide();
                        Swal.fire({
                            title: 'Error!',
                            text: 'An error occurred while deleting the purchase.',
                            type: 'error',
                            confirmButtonText: 'OK'
                        });
                        console.log(err.responseText);
                    }
                });
            }
        });
    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>