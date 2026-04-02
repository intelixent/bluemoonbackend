<style>
.is-invalid {
    border-color: #dc3545;
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}
.select2-container.is-invalid .select2-selection {
        border-color: #dc3545;
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }
</style>
<div class="modal-dialog modal-xl" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Add Lead</b></h5>
        </div>
        <form id="lead_form" class="form-horizontal" method="post" enctype="multipart/form-data">
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-6">
                        <label class="control-label">Company</label>
                        <select class="form-select select_common" id="company_id" name="company_id" required>
                            <option value="">Select Company</option>
                            <?php foreach ($companies as $company) : ?>
                                <option value="<?php echo $company['id']; ?>">
                                    <?php echo $company['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" class="form-control " name="name" id="name" placeholder="Name" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Mobile Number</label>
                            <input type="text" class="form-control " name="mobile_number" id="mobile_number" placeholder="Mobile Number" required>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control " name="email" id="email" placeholder="Email">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Address</label>
                            <textarea class="form-control" name="address" id="address" placeholder="Address" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Contact Person</label>
                            <input type="text" class="form-control " name="contact_person" id="contact_person" placeholder="Contact Person" required>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Designation</label>
                            <input type="text" class="form-control " name="designation" id="designation" placeholder="Designation" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <label class="control-label">City</label>
                        <select class="form-select select_common" id="city_id" name="city_id" required>
                            <option value="">Select City</option>
                            <?php foreach ($cities as $city) : ?>
                                <option value="<?php echo $city['city_code']; ?>">
                                    <?php echo $city['city_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="control-label">District</label>
                        <select class="form-select select_common" id="district_id" name="district_id" required>
                            <option value="">Select District</option>
                            <?php foreach ($districts as $district) : ?>
                                <option value="<?php echo $district['dist_code']; ?>">
                                    <?php echo $district['dist_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <label class="control-label">State</label>
                        <select class="form-select select_common" id="state_id" name="state_id" required>
                            <option value="">Select State</option>
                            <?php foreach ($states as $state) : ?>
                                <option value="<?php echo $state['state_code']; ?>">
                                    <?php echo $state['state_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="control-label">Intro By</label>
                        <select class="form-select select_common" id="intro_by" name="intro_by">
                            <option value="">Select Intro By</option>
                            <?php foreach ($all_users as $user) : ?>
                                <option value="<?php echo $user['emp_id']; ?>">
                                    <?php echo $user['name'] . '-' . $user['emp_code']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <label class="control-label">Assigned To</label>
                        <select class="form-select select_common" id="assigned_to" name="assigned_to" required>
                            <option value="">Select State</option>
                            <?php foreach ($assign_users as $assign_user) : ?>
                                <option value="<?php echo $assign_user['emp_id']; ?>">
                                    <?php echo $assign_user['name'] . '-' . $assign_user['emp_code']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="control-label">Source</label>
                        <select class="form-select select_common" id="source_id" name="source_id">
                            <option value="">Select Source</option>
                            <?php foreach ($sources as $source) : ?>
                                <option value="<?php echo $source['id']; ?>">
                                    <?php echo $source['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Notes</label>
                            <textarea class="form-control" name="notes" id="notes" placeholder="Notes" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Attachment</label>
                            <input type="file" class="form-control" id="attachment" name="attachment" placeholder="Attachment" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="add_lead_btn" class="btn btn-primary">Add</button>
                <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
            </div>
        </form>
    </div>
</div>