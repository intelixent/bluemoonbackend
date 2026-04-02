<div class="modal-dialog modal-lg" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Lead Status Update</b></h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form id="lead_status_form" class="form-horizontal" method="post" enctype="multipart/form-data">
            <div class="modal-body">
            <input type="hidden" name="lead_id" value="<?php echo $id; ?>">
                <div class="row">
                    <div class="col-sm-6">
                        <label class="control-label">Lead Status</label>
                        <select class="form-select select_common" id="lead_status" name="lead_status" required>
                            <option value="">Select Lead Status</option>
                            <?php foreach ($lead_statuses as $statues) : ?>
                                <option value="<?php echo $statues['id']; ?>">
                                    <?php echo $statues['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Follow Up Date</label>
                            <input type="date" class="form-control " name="follow_up_date" id="follow_up_date" required>
                        </div>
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
            </div>
            <div class="modal-footer">
                <button type="button" id="update_lead_status_btn" class="btn btn-primary">Update</button>
                <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
            </div>
        </form>
    </div>
</div>