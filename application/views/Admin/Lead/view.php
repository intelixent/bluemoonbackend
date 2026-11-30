<div class="modal-dialog modal-xl" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Lead Details - # <?php echo $lead_details['lead_no']; ?></b> </h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-body">
            <table class="table table-bordered" style="width:100%">
                <tr>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Customer Name</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['lead_name'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Mobile Number</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['mobile_number'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Email</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['email']; ?></span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Company Name</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['company_name'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td colspan="2">
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Address</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['address'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">City</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['city_name'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">District</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['district_name'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">State</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['state_name']; ?></span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Source</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['source_name'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Intro By</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['intro_by_name'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Assigned To</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['assigned_to_name'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Created At</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['created_at'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Created By</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['created_by_name'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Attachment</span>
                            <?php if (!empty($lead_details['attachment'])): ?>
                                <a href="<?php echo base_url('assets/lead/' . $lead_details['attachment']); ?>"
                                    download
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-download me-1"></i> Download Attachment
                                </a>
                            <?php else: ?>
                                <span class="text-muted">No attachment</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td colspan="2">
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Notes</span>
                            <span class="fw-semibold text-dark"><?php echo $lead_details['notes'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
        </div>
    </div>
</div>