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

        <form class="get_sale_data" method="post">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="my_style card-body">
                            <h4 class="card-title mb-4">
                                <b>Product Sale Master</b>
                                <div class="float-right mb-4">
                                    <a class="btn btn-eci_1 sale_add" href="javascript:void(0)"><i class="fas fa-plus-circle"></i> Sale</a>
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
                                    <label class="control-label mt-3">Customer</label>
                                    <select class="form-select select_common customer_id" id="customer_id" name="customer_id" style="width: 100%;">
                                        <option value="">Choose Customer</option>
                                        <?php foreach ($list_customers as $customer) : ?>
                                            <option value="<?php echo $customer['id']; ?>"><?php echo $customer['name']; ?></option>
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

    $(document).on('submit', '.get_sale_data', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Admin/Sale/get_sales",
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

    $(document).on('click', '.sale_add', function() {
        window.location.href = '<?php echo base_url('Admin/Sale/add_sale/'); ?>'
    });

    $(document).on('click', '.sale_edit', function() {
        var sno = $(this).data('sno');
        window.location.href = '<?php echo base_url('Admin/Sale/edit_sale/'); ?>' + sno;
    });

    $(document).on('click', '.sale_view', function() {
        var sno = $(this).data('sno');

        $.ajax({
            url: '<?php echo base_url('Admin/Sale/get_sale_view'); ?>',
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
                alert('Error fetching sale data. Please check the console for more details.');
            }
        });
    });

    $(document).on('click', '.sale_delete', function(e) {

        var sno = $(this).data('sno');

        Swal.fire({
            title: "Are you sure ? You Want to Delete",
            type: "warning",
            showCancelButton: !0,
            reverseButtons: !0,
        }).then((willDelete) => {

            if (willDelete.value == true) {
                $.ajax({
                    type: 'POST',
                    url: "<?php echo base_url(); ?>Admin/Sale/sale_delete",
                    cache: false,
                    data: {
                        "sno": sno
                    },
                    //dataType:"json",
                    beforeSend: function() {
                        loadera_show('Loading...');
                    },
                    success: function(data) {
                        loadera_hide();
                        location.reload(-1);
                    },
                    error: function(err, sts, xh) {
                        console.log(err.responseText);
                    }
                });
            }
        });
    });

    $(document).on('click', '.view_pl_details', function() {
        var sale_id = $(this).data('sale-id');

        $.ajax({
            url: '<?php echo base_url('Admin/Sale/get_sale_pl_details'); ?>',
            type: 'POST',
            data: {
                sale_id: sale_id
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
                alert('Error fetching P/L data. Please check the console for more details.');
                loadera_hide();
            }
        });
    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>