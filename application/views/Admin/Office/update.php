<div class="modal-dialog" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Update ORB</b> </h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <form name="update_form" class="from-horizontal update_form" method="post" action="<?php echo base_url('Admin/Office/update_expense/' . $id); ?>" enctype="multipart/form-data">
            <div class="row modal-padding">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Choose Employee</label>
                        <select class="form-control select_common" name="expense_cat" id="expense_cat" style="width:100%" required>
                            <option value="">Choose Employee</option>
                            <?php foreach ($expense_categorys as $expense_category) :
                                $selected = ($expense_details['id'] == $expense_category['id']) ? "selected" : "";
                            ?>
                                <option value="<?php echo $expense_category['id']; ?>" <?php echo $selected; ?>><?php echo $expense_category['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="number" class="form-control " name="expense_name" id="" value="<?php echo $expense_details['expense_name']; ?>" placeholder="ORB Amount" required>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" class="form-control datepicker" name="date" id="" value="<?php echo $expense_details['date']; ?>" placeholder="ORB Date" required>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Amount</label>
                        <input type="number" class="form-control " name="expense_amount" id="" value="<?php echo $expense_details['expense_amount']; ?>" placeholder="ORB Amount" required>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" name="expense_description" id="" placeholder="Description"><?php echo $expense_details['expense_description']; ?></textarea>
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