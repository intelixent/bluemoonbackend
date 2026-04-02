<div class="modal-dialog" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Edit Counter Sales Treatment</b> </h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <form name="update_form" class="from-horizontal update_form" method="post" action="<?php echo base_url('Admin/Counter_Sales/treatment_update/'); ?>" enctype="multipart/form-data">
            <div class="row modal-padding">
                <input type="hidden" name="treatment_id" value="<?php echo $treatment['id']; ?>">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Category</label>
                        <select class="form-control select_common" name="treatment_category_id" id="treatment_category_id" style="width:100%" required>
                            <option value="">Choose Category</option>
                            <?php foreach ($categories as $category) :
                                $selected = ($treatment['treatment_category_id'] == $category['id']) ? "selected" : "";
                            ?>
                                <option value="<?php echo $category['id']; ?>" <?php echo $selected; ?>><?php echo $category['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control " name="name" id="" value="<?php echo $treatment['name']; ?>" placeholder="Amount" required>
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