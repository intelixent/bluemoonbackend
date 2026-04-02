<?php
$this->load->view($role . '/temp_top');
?>

<div class="modal  fade" id="view_modal">
</div>

<div class="modal fade" id="scheduleModal" tabindex="-1" role="dialog" aria-labelledby="scheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="scheduleModalLabel">Payment Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="scheduleForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="paymentDate">Payment Date:</label>
                        <input type="date" class="form-control" id="paymentDate" name="paymentDate" required>
                    </div>
                    <input type="hidden" id="selectedExpId" name="exp_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Payment Done</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editExpenseModal" tabindex="-1" role="dialog" aria-labelledby="editExpenseLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editExpenseLabel">Edit Expense</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editExpenseForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="editExpenseDate">Expense Date:</label>
                        <input type="date" class="form-control" id="editExpenseDate" name="expense_date" required>
                    </div>
                    <div class="form-group">
                        <label for="editAmount">Amount:</label>
                        <input type="number" class="form-control" id="editAmount" name="amount" step="0.01" required>
                    </div>
                    <input type="hidden" id="editExpId" name="exp_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Expense</button>
                </div>
            </form>
        </div>
    </div>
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

        <form method="get">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header"> Filters </div>
                        <div class="my_style card-body">
                            <div class="row">
                                <div class="col-lg-2" id="custom_div">
                                    <label class="control-label mt-3">Date</label>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" id="from_date" name="from_date" placeholder="Form" value="<?php echo (isset($_GET['from_date']) ? $_GET['from_date'] : date('Y-m-d')); ?>">
                                            <span class="input-group-text">TO</span>
                                            <input type="text" id="to_date" name="to_date" class="form-control datepicker" placeholder="To" value="<?php echo (isset($_GET['to_date']) ? $_GET['to_date'] : date('Y-m-d')); ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <label class="control-label mt-3">Expense Category</label>
                                    <select class="form-control select_common" name="category[]" id="category" multiple="multiple">
                                        <?php
                                        foreach ($expense_categorys as $expense_category) :
                                            if (isset($_GET['category'])) {
                                                if (in_array($expense_category['type_id'], $_GET['category'])) {
                                                    $selected = "selected";
                                                } else {
                                                    $selected = "";
                                                }
                                            } else {
                                                $selected = "";
                                            }
                                        ?>
                                            <option value="<?php echo $expense_category['type_id']; ?>" <?php echo $selected; ?>><?php echo $expense_category['type_name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-2">
                                    <label class="control-label mt-3">Site</label>
                                    <select class="form-control select_common" name="site_id" id="site_id">
                                        <option value="">Choose Site</option>
                                        <?php
                                        foreach ($sites as $site) :
                                            if (isset($_GET['site_id']) && $_GET['site_id'] == $site['site_id']) {
                                                $selected = "selected";
                                            } else {
                                                $selected = "";
                                            }
                                        ?>
                                            <option value="<?php echo $site['site_id']; ?>" <?php echo $selected; ?>><?php echo $site['site_name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-3">
                                    <label class="control-label mt-3">Site Incharge/Area Manager</label>
                                    <select class="form-control select_common" name="site_incharge" id="site_incharge">
                                        <option value="">Choose Site Incharge/Area Manager</option>
                                        <?php
                                        foreach ($list_site_incharges as $list_site_incharge) :
                                            if (isset($_GET['site_incharge']) && $_GET['site_incharge'] == $list_site_incharge['emp_id']) {
                                                $selected = "selected";
                                            } else {
                                                $selected = "";
                                            }
                                        ?>
                                            <option value="<?php echo $list_site_incharge['emp_id']; ?>" <?php echo $selected; ?>><?php echo $list_site_incharge['name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-2">
                                    <label class="control-label mt-3">Paid Status</label>
                                    <select class="form-control select_common" id="paid_status" name="paid_status">
                                        <option value="">Choose Paid Status</option>
                                        <option value="0" <?php echo (isset($_GET['paid_status']) && $_GET['paid_status'] == '0') ? 'selected' : ''; ?>>Un-Paid</option>
                                        <option value="1" <?php echo (isset($_GET['paid_status']) && $_GET['paid_status'] == '1') ? 'selected' : ''; ?>>Paid</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-muted">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="d-flex flex-column">
                                    <div class="d-flex align-items-center mb-1">
                                        <span class="p-1 border border-light rounded-circle bg-success" style="display: inline-block;"></span>
                                        <span class="ms-3">Paid</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="p-1 border border-light rounded-circle bg-primary" style="display: inline-block;"></span>
                                        <span class="ms-3">Unpaid</span>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-info">GO</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">

                        <?php
                        if (count($list_expenses) > 0) {

                        ?>
                            <button class="btn btn-success schedule_btn_lead d-none" style="margin:auto 0px; float:left;"><span class="btn-label"><i class="fa fa-plus-circle"></i></span> Paid <span class="badge bg-light text-dark total_selec_lead">0</span> </button>
                            <a class="btn btn-primary" target="_blank" href="<?php echo base_url('Excel_class/expense?from_date=' . $from_date . '&to_date=' . $to_date . '&emp_id=' . $f_emp_id . '&site_id=' . $f_site_id); ?>" style="float:right"><i class="fa fa-download"></i></a>
                        <?php } ?>

                        <div class="table-responsive">
                            <table class="myTable display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th></th>
                                        <th>Expense Date</th>
                                        <th>Expense Category</th>
                                        <th>Amount</th>
                                        <th>Description</th>
                                        <th>Site</th>
                                        <th>Created</th>
                                        <th>Attachment</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $exp_total_amount = 0;
                                    if (count($list_expenses) > 0) {
                                        $i = 1;
                                        $exp_total_amount = 0;
                                        foreach ($list_expenses as $list_expense) :
                                            $exp_total_amount += $list_expense['amount'];
                                            if ($list_expense['site_id'] != 0) {
                                                $this->db->select('t1.site_name');
                                                $this->db->from('site_master as t1');

                                                $this->db->where(array("t1.status" => "0", "t1.site_id" => $list_expense['site_id']));

                                                $site_detail = $this->db->get()->row_array();
                                                $site_name = $site_detail['site_name'];
                                            } else {
                                                $site_name = "NA";
                                            }

                                    ?>
                                            <tr>
                                                <td>
                                                    <?php echo $i;
                                                    $circle_color = ($list_expense['paid_status'] == 1) ? 'bg-success' : 'bg-primary';
                                                    ?>
                                                    <a class="expense_delete" href="javascript:void(0);" data-exp_id="<?php echo $list_expense['exp_id']; ?>">
                                                        <i class="fa fa-trash text-danger"></i>
                                                    </a>

                                                    <?php if ($list_expense['paid_status'] == 0) { ?>
                                                        <a class="expense_edit ml-2" href="javascript:void(0);"
                                                            data-exp_id="<?php echo $list_expense['exp_id']; ?>"
                                                            data-amount="<?php echo $list_expense['amount']; ?>"
                                                            data-date="<?php echo $list_expense['date']; ?>">
                                                            <i class="fa fa-edit text-primary"></i>
                                                        </a>
                                                    <?php } ?>
                                                </td>
                                                <td>
                                                    <div class="form-check checkbox-xl">
                                                        <input type="checkbox" class="selected_lead_cus form-check-input" name="selected_cus" data-exp_id="<?php echo $list_expense['exp_id']; ?>" id="checkbox-<?php echo $list_expense['exp_id']; ?>" value="<?php echo $list_expense['exp_id']; ?>">

                                                        <span class="position-relative">
                                                            <span class="position-absolute top-0 start-100 translate-middle p-1 border border-light rounded-circle <?php echo $circle_color; ?>"></span>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td><?php echo $this->Admin_modal->date_change_2($list_expense['date']); ?></td>
                                                <td><?php echo $list_expense['type_name']; ?></td>
                                                <td><?php echo $list_expense['amount']; ?></td>
                                                <td>
                                                    <p style=" word-wrap: break-word;"><?php echo $list_expense['descrp']; ?></p>
                                                </td>
                                                <td>
                                                    <p style=" word-wrap: break-word;"><?php echo $site_name; ?></p>
                                                </td>
                                                <td>
                                                    <b><?php echo $list_expense['emp_name']; ?></b>
                                                    <br>
                                                    <?php echo $list_expense['date_log']; ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    if ($list_expense['attachment'] != "") {
                                                    ?>
                                                        <a href="https://hhh.intelixent.in/storage/app/public/expense_images/<?php echo $list_expense['attachment']; ?>" download target="_blank">
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    <?php } else { ?>
                                                        <span class="text-danger">NA</span>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                    <?php $i++;
                                        endforeach;
                                    } ?>
                                </tbody>
                                <tfoot class="bg-dark">
                                    <tr>
                                        <td colspan=4 class="text-white">Expense Total Amount:</td>
                                        <td colspan=5 class="text-white" align="left"><?php echo $exp_total_amount; ?></td>
                                    </tr>
                                </tfoot>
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


        var selectedCheckBoxArray = [];
        $('.myTable tbody').on('click', 'input[type="checkbox"]', function(e) {
            var checkBoxId = $(this).val();
            var rowIndex = $.inArray(checkBoxId, selectedCheckBoxArray); //Checking if the Element is in the array.
            if (this.checked && rowIndex === -1) {
                selectedCheckBoxArray.push(checkBoxId); // If checkbox selected and element is not in the list->Then push it in array.
            } else if (!this.checked && rowIndex !== -1) {
                selectedCheckBoxArray.splice(rowIndex, 1); // Remove it from the array.
            }
            $(".total_selec_lead,.sel_calls_lead").html(selectedCheckBoxArray.length);
            if (selectedCheckBoxArray.length > 0) {
                $(".schedule_btn_lead").removeClass("d-none");
            } else {
                $(".schedule_btn_lead").addClass("d-none");
            }
            //console.log(selectedCheckBoxArray);
        });

        $(".myTable").on('draw.dt', function() {
            for (var i = 0; i < selectedCheckBoxArray.length; i++) {
                checkboxId = selectedCheckBoxArray[i];
                $('#' + checkboxId).attr('checked', true);
            }
        });

        $(document).on('click', '.schedule_btn_lead', function(e) {
            var exp_id = selectedCheckBoxArray;
            $('#selectedExpId').val(exp_id);
            $('#scheduleModal').modal('show');
        });

        $(document).on('submit', '#scheduleForm', function(e) {
            e.preventDefault();
            var formData = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>Admin/Expense/expense_paid_status",
                cache: false,
                data: formData,
                dataType: "json",
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(data) {
                    loadera_hide();
                    $('#scheduleModal').modal('hide');
                    location.reload(-1);
                },
                error: function(err, sts, xh) {
                    console.log(err.responseText);
                }
            });
        });

        $(document).on('submit', '.get_atn_reports', function(e) {
            e.preventDefault();
            var data = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>Report_controller/attendance_report",
                cache: false,
                data: data,
                //dataType:"json",
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {
                    $(".view_html_div").html(result);
                    //$(".myTable_1").dataTable();
                    loadera_hide();
                },
                error: function(err, sts, xh) {
                    console.log(err.responseText);
                }
            });
        });

        $(document).on('click', '.view_order', function(e) {

            var order_id = $(this).data('order_id');
            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>Common_controller/order_view",
                cache: false,
                data: {
                    "order_id": order_id
                },
                //dataType:"json",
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

        $(document).on('click', '.expense_delete', function(e) {

            var exp_id = $(this).data('exp_id');

            Swal.fire({
                title: "Are you sure ? You Want to Delete",
                type: "warning",
                showCancelButton: !0,
                reverseButtons: !0,
            }).then((willDelete) => {

                if (willDelete.value == true) {
                    $.ajax({
                        type: 'POST',
                        url: "<?php echo base_url(); ?>Admin/Expense/expense_delete",
                        cache: false,
                        data: {
                            "exp_id": exp_id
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

        $(document).on('click', '.expense_edit', function(e) {
            var exp_id = $(this).data('exp_id');
            var amount = $(this).data('amount');
            var expense_date = $(this).data('date');

            $('#editExpId').val(exp_id);
            $('#editAmount').val(amount);
            $('#editExpenseDate').val(expense_date);
            $('#editExpenseModal').modal('show');
        });

        $(document).on('submit', '#editExpenseForm', function(e) {
            e.preventDefault();
            var formData = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>Admin/Expense/update_amount",
                cache: false,
                data: formData,
                dataType: "json",
                beforeSend: function() {
                    loadera_show('Updating...');
                },
                success: function(data) {
                    loadera_hide();
                    $('#editExpenseModal').modal('hide');
                    location.reload();
                },
                error: function(err) {
                    console.log(err.responseText);
                }
            });
        });

    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>