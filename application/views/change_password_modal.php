<div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="changePasswordForm" method="post" action="<?php echo base_url('Login/change_password'); ?>">
                <div class="modal-body">
                    <div id="cp_error_msg" class="alert alert-danger d-none" role="alert"></div>
                    <div class="form-group">
                        <label for="cp_new_password">New Password</label>
                        <input type="password" class="form-control" id="cp_new_password" name="new_password" placeholder="Enter New Password" required>
                    </div>
                    <div class="form-group">
                        <label for="cp_confirm_password">Confirm Password</label>
                        <input type="password" class="form-control" id="cp_confirm_password" name="confirm_password" placeholder="Confirm New Password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="cp_submit_btn">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
