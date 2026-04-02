<div class="modal-dialog" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Add Expense</b> </h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <form name="advance_form" class="from-horizontal advance_form" method="post" action="<?php echo base_url(); ?>Admin/Office/add_expense" enctype="multipart/form-data">
            <div class="row modal-padding">
                <div class="col-sm-12">
                    <label class="control-label mt-3">Category</label>
                    <select class="form-control select_common" name="exp_cat" id="exp_cat">
                        <option value="">Choose Category</option>
                        <?php foreach ($expense_categorys as $expense_category) : ?>
                            <option value="<?php echo $expense_category['id']; ?>">
                                <?php echo $expense_category['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" class="form-control datepicker" name="exp_date" placeholder="Expense Date" required>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" name="exp_name" placeholder="Expense Name" required>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Amount</label>
                        <input type="number" class="form-control" name="exp_amount" placeholder="Expense Amount" required>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" name="exp_desc" placeholder="Expense Description"></textarea>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Attachment</label><br>
                        <input type="file" name="exp_file" class="exp_file" />
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary no-print status_submit" type="submit">
                    <i class="fa fa-print"></i> Submit
                </button>
                <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
            </div>
        </form>
    </div>
</div>