<?php
$this->load->view($role . '/temp_top');
?>

<div class="modal  fade" id="addModal"></div>
<div class="modal  fade" id="updateModal"></div>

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

        <form method="get" class="get_expense_reports" method="post">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="my_style card-body">
                            <h4 class="card-title mb-4"><b>Office Expense Master</b></h4>
                            <div class="float-right mb-4">
                                <a class="btn btn-eci_1 office_expense_add"><i class="fas fa-plus-circle"></i> Expense</a>
                            </div>
                            <div class="row">
                                <div class="col-lg-6" id="custom_div">
                                    <label class="control-label mt-3">Date</label>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" id="from_date" name="from_date" placeholder="Form" value="<?php echo (isset($_GET['from_date']) ? $_GET['from_date'] : date('Y-m-d')); ?>">
                                            <span class="input-group-text">TO</span>
                                            <input type="text" id="to_date" name="to_date" class="form-control datepicker" placeholder="To" value="<?php echo (isset($_GET['to_date']) ? $_GET['to_date'] : date('Y-m-d')); ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label class="control-label mt-3">Expense Category</label>
                                    <select class="form-control select_common " name="category[]" id="category" multiple="multiple">

                                        <?php
                                        foreach ($expense_categorys as $expense_category) :

                                            if (isset($_GET['category'])) {
                                                if (in_array($expense_category['id'], $_GET['category'])) {
                                                    $selected = "selected";
                                                } else {
                                                    $selected = "";
                                                }
                                            } else {
                                                $selected = "";
                                            }
                                        ?>
                                            <option value="<?php echo $expense_category['id']; ?>" <?php echo $selected; ?>><?php echo $expense_category['name']; ?></option>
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

    $(document).on('submit', '.get_expense_reports', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            url: "<?php echo base_url(); ?>Admin/Office/get_expense",
            cache: false,
            data: formData,
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(result) {
                $(".view_html_div").html(result);
                $(".select_common").select2();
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

    $(document).on('click', '.office_expense_add', function() {
        var id = $(this).data('id');

        $.ajax({
            url: '<?php echo base_url('Admin/Office/expense_add'); ?>',
            type: 'POST',
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(response) {
                if (response) {
                    $("#addModal").html(response);
                    $(".select_common").select2();
                    $('#addModal').modal('show');
                    loadera_hide();
                } else {
                    alert('Empty or invalid response from the server.');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error: ' + textStatus, errorThrown);
                alert('Error fetching expense data. Please check the console for more details.');
            }
        });
    });

    $(document).on('click', '.office_expense_update', function() {
        var id = $(this).data('id');

        $.ajax({
            url: '<?php echo base_url('Admin/Office/get_expense_data'); ?>',
            type: 'POST',
            data: {
                id: id
            },
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(response) {
                if (response) {
                    $("#updateModal").html(response);
                    $(".select_common").select2();
                    $('#updateModal').modal('show');
                    loadera_hide();
                } else {
                    alert('Empty or invalid response from the server.');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error: ' + textStatus, errorThrown);
                alert('Error fetching expense data. Please check the console for more details.');
            }
        });
    });

    $(document).on('click', '.office_expense_delete', function(e) {

        var id = $(this).data('id');

        Swal.fire({
            title: "Are you sure ? You Want to Delete",
            type: "warning",
            showCancelButton: !0,
            reverseButtons: !0,
        }).then((willDelete) => {

            if (willDelete.value == true) {
                $.ajax({
                    type: 'POST',
                    url: "<?php echo base_url(); ?>Admin/Office/expense_delete",
                    cache: false,
                    data: {
                        "id": id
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
</script>
<?php
$this->load->view($role . '/temp_footer');
?>