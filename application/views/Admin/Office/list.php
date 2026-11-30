<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">
                        <b>Office Expense Master</b>
                    </h4>
                    <a class="btn btn-success" target="_blank"
                        href="<?php echo base_url('Excel_class/office_expense?from_date=' . $from_date . '&to_date=' . $to_date . (isset($_GET['category']) ? '&category=' . implode(',', $_GET['category']) : '')); ?>"
                        style="float:right">
                        <i class="fa fa-download"></i> Download Excel
                    </a>
                </div>

                <div class="table-responsive m-t-40">
                    <table class="table table-bordered myTable_2">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Attachment</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $i = 1;
                            $total_amount = 0;

                            foreach ($list_expenses as $list_expense) :
                                $total_amount += $list_expense['expense_amount'];
                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $list_expense['expense_name']; ?></td>
                                    <td><?php echo $list_expense['expense_amount']; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($list_expense['date'])); ?></td>
                                    <td><?php echo $list_expense['expense_description']; ?></td>
                                    <td><?php echo $list_expense['cat_name']; ?></td>
                                    <td>
                                        <?php if ($list_expense['attachment'] != "") { ?>
                                            <a href="<?php echo base_url('assets/expense_image/') . $list_expense['attachment']; ?>" download target="_blank">
                                                <i class="fa fa-download"></i>
                                            </a>
                                        <?php } else { ?>
                                            <span class="text-danger">NA</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn <?php echo ($list_expense['status'] == 0 ? " btn-primary" : " btn-danger"); ?> dropdown-toggle"
                                                data-toggle="dropdown">
                                                Action <i class="mdi mdi-chevron-down"></i>
                                            </button>

                                            <div class="dropdown-menu">
                                                <a class="dropdown-item office_expense_update"
                                                    data-id="<?php echo $list_expense['id']; ?>"
                                                    href="javascript:void(0)">Update</a>

                                                <a class="dropdown-item office_expense_delete"
                                                    data-id="<?php echo $list_expense['id']; ?>"
                                                    data-status="2"
                                                    href="javascript:void(0)">Delete</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                $i++;
                            endforeach;
                            ?>
                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="2" class="text-right">Total</th>
                                <th><?php echo number_format($total_amount, 2); ?></th>
                                <th colspan="5"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>