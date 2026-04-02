<style>
    .is-invalid {
        border-color: #dc3545;
    }

    .select2-container.is-invalid .select2-selection {
        border-color: #dc3545;
    }
</style>
<div class="modal-dialog modal-xl" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Edit Customer</b></h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form id="edit_customer_form" class="form-horizontal" method="post" enctype="multipart/form-data">
            <input type="hidden" name="customer_id" value="<?php echo $customer_detail['id']; ?>">
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="name" placeholder="Customer Name" value="<?php echo $customer_detail['name']; ?>">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Mobile No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="mobile_no" id="mobile_no" placeholder="Mobile No" maxlength="10" value="<?php echo $customer_detail['mobile_no']; ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email" id="email" placeholder="Email" value="<?php echo $customer_detail['email']; ?>">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>GST No</label>
                            <input type="text" class="form-control" name="gst_no" id="gst_no" placeholder="GST No" value="<?php echo $customer_detail['gst_no']; ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>State <span class="text-danger">*</span></label>
                            <select class="form-control select_common_1" name="state" id="state">
                                <option value="">Select State</option>
                                <?php foreach ($states as $state): ?>
                                    <option value="<?php echo $state['id']; ?>" <?php echo ($customer_detail['state'] == $state['id']) ? 'selected' : ''; ?>><?php echo $state['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Address</label>
                            <textarea class="form-control" name="address" id="address" placeholder="Address" rows="3"><?php echo $customer_detail['address']; ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="update_customer_btn" class="btn btn-primary">Update</button>
                <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
            </div>
        </form>
    </div>
</div>