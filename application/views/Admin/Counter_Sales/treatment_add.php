<div class="modal-dialog" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Add Counter Sales Treatment</b> </h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <form name="treatment_save" class="from-horizontal treatment_save" method="post" action="<?php echo base_url(); ?>Admin/Counter_Sales/treatment_save" enctype="multipart/form-data">
            <div class="row modal-padding">
                <div class="col-sm-12">
                    <label class="control-label mt-3">Category</label>
                    <select class="form-control select_common" name="treatment_category_id" id="treatment_category_id">
                        <option value="">Choose Category</option>
                        <?php foreach ($categories as $category) : ?>
                            <option value="<?php echo $category['id']; ?>">
                                <?php echo $category['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Name" required>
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