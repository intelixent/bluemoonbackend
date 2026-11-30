<div class="modal  fade" id="add_modal">
    <div class="modal-dialog" role="document" data-backdrop="false">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle"><b>Add Increment</b> </h5>
                <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form name="increment_form" class="from-horizontal increment_form" method="post" action="#" enctype="multipart/form-data">

                <div class="row modal-padding">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Choose Employee</label>
                            <select class="select_common" name="emp_name" id="emp_name" style="width:100%" required>
                                <option value="">Choose Employee</option>
                                <?php
                                foreach ($list_employee as $list_employee_1) :
                                ?>
                                    <option value="<?php echo $list_employee_1['emp_id']; ?>"><?php echo $list_employee_1['name'] . '-' . $list_employee_1['emp_code']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-12" id="custom_div">
                        <label class="control-label mt-3">Start Month</label>
                        <?php
                        $months = array(1 => 'Jan.', 2 => 'Feb.', 3 => 'Mar.', 4 => 'Apr.', 5 => 'May', 6 => 'Jun.', 7 => 'Jul.', 8 => 'Aug.', 9 => 'Sep.', 10 => 'Oct.', 11 => 'Nov.', 12 => 'Dec.');
                        ?>
                        <select class="form-control select_common" name="start_month" id="start_month" required>
                            <?php foreach ($months as $key => $month) : ?>
                                <option value="<?php echo $key; ?>"><?php echo $month; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-sm-12">
                        <label class="control-label mt-3">Start Year</label>
                        <select class="form-control select_common" name="start_year" id="start_year" required>
                            <?php foreach ($increment_years as $yr): ?>
                                <option value="<?php echo $yr['year'] + 1; ?>">
                                    <?php echo $yr['year'] + 1; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-sm-12" id="custom_div">
                        <label class="control-label mt-3">End Month</label>
                        <?php
                        $months = array(1 => 'Jan.', 2 => 'Feb.', 3 => 'Mar.', 4 => 'Apr.', 5 => 'May', 6 => 'Jun.', 7 => 'Jul.', 8 => 'Aug.', 9 => 'Sep.', 10 => 'Oct.', 11 => 'Nov.', 12 => 'Dec.');
                        ?>
                        <select class="form-control select_common" name="end_month" id="end_month" required>
                            <?php foreach ($months as $key => $month) : ?>
                                <option value="<?php echo $key; ?>"><?php echo $month; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-sm-12">
                        <label class="control-label mt-3">End Year</label>
                        <select class="form-control select_common" name="end_year" id="end_year" required>
                            <?php foreach ($increment_years as $yr): ?>
                                <option value="<?php echo $yr['year'] + 1; ?>">
                                    <?php echo $yr['year'] + 1; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Amount</label>
                            <input type="number" class="form-control " name="amount" id="amount" placeholder="Amount" required>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Remarks</label>
                            <textarea class="form-control" name="remarks" id="remarks" placeholder="Remarks" required></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary no-print status_submit " id="update_statue" type="submit"><i class="fa fa-print"></i> Submit </button>
                    <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Increment Modal -->
<div class="modal fade" id="edit_modal">
    <div class="modal-dialog" role="document" data-backdrop="false">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><b>Edit Increment</b></h5>
                <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form name="edit_increment_form" class="from-horizontal edit_increment_form" method="post" action="#" enctype="multipart/form-data">
                <input type="hidden" name="increment_id" id="edit_increment_id">

                <div class="row modal-padding">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Choose Employee</label>
                            <select class="select_common" name="emp_name" id="edit_emp_name" style="width:100%" required>
                                <option value="">Choose Employee</option>
                                <?php foreach ($list_employee as $list_employee_1) : ?>
                                    <option value="<?php echo $list_employee_1['emp_id']; ?>">
                                        <?php echo $list_employee_1['name'] . '-' . $list_employee_1['emp_code']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <label class="control-label mt-3">Start Month</label>
                        <?php
                        $months = array(
                            1 => 'Jan.',
                            2 => 'Feb.',
                            3 => 'Mar.',
                            4 => 'Apr.',
                            5 => 'May',
                            6 => 'Jun.',
                            7 => 'Jul.',
                            8 => 'Aug.',
                            9 => 'Sep.',
                            10 => 'Oct.',
                            11 => 'Nov.',
                            12 => 'Dec.'
                        );
                        ?>
                        <select class="form-control select_common" name="start_month" id="edit_start_month" required>
                            <?php foreach ($months as $key => $month) : ?>
                                <option value="<?php echo $key; ?>"><?php echo $month; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-sm-12">
                        <label class="control-label mt-3">Start Year</label>
                        <select class="form-control select_common" name="start_year" id="edit_start_year" required>
                            <?php foreach ($increment_years as $yr): ?>
                                <option value="<?php echo $yr['year'] + 1; ?>"><?php echo $yr['year'] + 1; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-sm-12">
                        <label class="control-label mt-3">End Month</label>
                        <select class="form-control select_common" name="end_month" id="edit_end_month" required>
                            <?php foreach ($months as $key => $month) : ?>
                                <option value="<?php echo $key; ?>"><?php echo $month; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-sm-12">
                        <label class="control-label mt-3">End Year</label>
                        <select class="form-control select_common" name="end_year" id="edit_end_year" required>
                            <?php foreach ($increment_years as $yr): ?>
                                <option value="<?php echo $yr['year'] + 1; ?>"><?php echo $yr['year'] + 1; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Amount</label>
                            <input type="number" class="form-control" name="amount" id="edit_amount" placeholder="Amount" required>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Remarks</label>
                            <textarea class="form-control" name="remarks" id="edit_remarks" placeholder="Remarks" required></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-warning no-print" type="submit">
                        <i class="fa fa-save"></i> Update
                    </button>
                    <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">
                    <b>Employee Increment Entry </b>
                    <div class="float-right mb-4">
                        <a class="btn btn-eci_1 " href="#add_modal" data-toggle="modal"><i class="fas fa-plus-circle"></i> Increment</a>
                    </div>
                </h4>

                <div class="table-responsive m-t-40">
                    <table class="table table-bordered myTable_2">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Starting At</th>
                                <th>Ending At</th>
                                <th>Employee</th>
                                <th>Amount</th>
                                <th>Remarks</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            foreach ($increments as $increment) :
                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $months[$increment['start_month']] . '-' . $increment['start_year']; ?></td>
                                    <td><?php echo $months[$increment['end_month']] . '-' . $increment['end_year']; ?></td>
                                    <td><?php echo $increment['name'] . '-' . $increment['emp_code']; ?></td>
                                    <td><?php echo number_format($increment['amount'], 2); ?></td>
                                    <td><?php echo $increment['remarks']; ?></td>
                                    <td>
                                        <button type="button"
                                            class="btn btn-warning btn-sm edit-increment"
                                            data-id="<?php echo $increment['id']; ?>"
                                            data-emp_id="<?php echo $increment['emp_id']; ?>"
                                            data-start_month="<?php echo $increment['start_month']; ?>"
                                            data-start_year="<?php echo $increment['start_year']; ?>"
                                            data-end_month="<?php echo $increment['end_month']; ?>"
                                            data-end_year="<?php echo $increment['end_year']; ?>"
                                            data-amount="<?php echo $increment['amount']; ?>"
                                            data-remarks="<?php echo htmlspecialchars($increment['remarks']); ?>"
                                            title="Edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button type="button"
                                            class="btn btn-danger btn-sm delete-increment"
                                            data-id="<?php echo $increment['id']; ?>"
                                            data-employee="<?php echo $increment['name']; ?>"
                                            title="Delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                            <?php $i++;
                            endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>