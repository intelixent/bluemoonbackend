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
            <h5 class="modal-title" id="modalTitle"><b>Edit Lead</b></h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form id="lead_form" class="form-horizontal" method="post" enctype="multipart/form-data">
            <input type="hidden" name="lead_id" value="<?php echo $lead['id']; ?>">
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-6">
                        <label class="control-label">Company</label>
                        <select class="form-select select_common" id="company_id" name="company_id" required>
                            <option value="">Select Company</option>
                            <?php foreach ($companies as $company): ?>
                                <option value="<?php echo $company['id']; ?>"
                                    <?php echo ($lead['company_id'] == $company['id']) ? 'selected' : ''; ?>>
                                    <?php echo $company['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="control-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="<?php echo $lead['name']; ?>" required>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-6">
                        <label class="control-label">Mobile Number</label>
                        <input type="text" class="form-control" id="mobile_number" name="mobile_number"
                            value="<?php echo $lead['mobile_number']; ?>" required>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control " name="email" id="email" placeholder="Email" value="<?php echo $lead['email']; ?>">
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Address</label>
                            <textarea class="form-control" name="address" id="address" placeholder="Address" required><?php echo $lead['address']; ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-6">
                        <label class="control-label">Contact Person</label>
                        <input type="text" class="form-control" id="contact_person" name="contact_person"
                            value="<?php echo $lead['contact_person']; ?>">
                    </div>
                    <div class="col-sm-6">
                        <label class="control-label">Designation</label>
                        <input type="text" class="form-control" id="designation" name="designation"
                            value="<?php echo $lead['designation']; ?>">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-6">
                        <label class="control-label">City</label>
                        <select class="form-select select_common" id="city_id" name="city_id" required>
                            <option value="">Select City</option>
                            <?php foreach ($cities as $city): ?>
                                <option value="<?php echo $city['city_code']; ?>"
                                    <?php echo ($lead['city_id'] == $city['city_code']) ? 'selected' : ''; ?>>
                                    <?php echo $city['city_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="control-label">District</label>
                        <select class="form-select select_common" id="district_id" name="district_id" required>
                            <option value="">Select District</option>
                            <?php foreach ($districts as $district): ?>
                                <option value="<?php echo $district['dist_code']; ?>"
                                    <?php echo ($lead['district_id'] == $district['dist_code']) ? 'selected' : ''; ?>>
                                    <?php echo $district['dist_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-6">
                        <label class="control-label">State</label>
                        <select class="form-select select_common" id="state_id" name="state_id" required>
                            <option value="">Select State</option>
                            <?php foreach ($states as $state): ?>
                                <option value="<?php echo $state['state_code']; ?>"
                                    <?php echo ($lead['state_id'] == $state['state_code']) ? 'selected' : ''; ?>>
                                    <?php echo $state['state_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="control-label">Intro By</label>
                        <select class="form-select select_common" id="intro_by" name="intro_by" required>
                            <option value="">Select Intro By</option>
                            <?php foreach ($all_users as $user): ?>
                                <option value="<?php echo $user['emp_id']; ?>"
                                    <?php echo ($lead['intro_by'] == $user['emp_id']) ? 'selected' : ''; ?>>
                                    <?php echo $user['name'] . '-' . $user['emp_code']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-6">
                        <label class="control-label">Assigned To</label>
                        <select class="form-select select_common" id="assigned_to" name="assigned_to" required>
                            <option value="">Select User</option>
                            <?php foreach ($assign_users as $user): ?>
                                <option value="<?php echo $user['emp_id']; ?>"
                                    <?php echo ($lead['assigned_to'] == $user['emp_id']) ? 'selected' : ''; ?>>
                                    <?php echo $user['name'] . '-' . $user['emp_code']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="control-label">Source</label>
                        <select class="form-select select_common" id="source_id" name="source_id">
                            <option value="">Select Source</option>
                            <?php foreach ($sources as $source): ?>
                                <option value="<?php echo $source['id']; ?>"
                                    <?php echo ($lead['source_id'] == $source['id']) ? 'selected' : ''; ?>>
                                    <?php echo $source['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Notes</label>
                            <textarea class="form-control" name="notes" id="notes" placeholder="Notes" required><?php echo $lead['notes']; ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12">
                        <label class="control-label">Attachment</label>
                        <input type="file" class="form-control" id="attachment" name="attachment">
                        <?php if (!empty($lead['attachment'])): ?>
                            <a href="<?php echo base_url('assets/lead/' . $lead['attachment']); ?>"
                                download
                                class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download me-1"></i> Download Attachment
                            </a>
                        <?php else: ?>
                            <span class="text-muted">No attachment</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" id="update_lead_btn" class="btn btn-primary">Update Lead</button>
                <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $(".select_common").select2();
    });
</script>