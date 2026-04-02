<div class="modal-dialog" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Update Treatment</b> </h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <form name="product_forms" class="from-horizontal product_forms" method="post" action="<?php echo base_url('Settings_controller/treatment_update'); ?>" enctype="multipart/form-data">
            <input type="hidden" name="treatment_id" value="<?php echo $treatment_details['sno']; ?>" />
            <div class="row modal-padding">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Treatment Name</label>
                        <input type="text" class="form-control" name="treatment_name" id="" value="<?php echo $treatment_details['name']; ?>" placeholder="Treatment Name">
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="treatment_category">Treatment Category</label>
                        <select class="form-control select_common_1" name="treatment_category" id="treatment_category">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['sno']; ?>"
                                    <?php echo ($category['sno'] == $treatment_details['category']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-primary no-print status_submit " id="update_statue" type="submit"><i class="fa fa-print"></i> Update </button>
                <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
            </div>
        </form>
    </div>
</div>