<div class="modal-dialog modal-xl" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Customer Details</b></h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <table class="table table-bordered" style="width:100%">
                <tr>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Name</span>
                            <span class="fw-semibold text-dark"><?php echo $customer_detail['name'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Mobile No</span>
                            <span class="fw-semibold text-dark"><?php echo $customer_detail['mobile_no'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Email</span>
                            <span class="fw-semibold text-dark"><?php echo $customer_detail['email'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">GST No</span>
                            <span class="fw-semibold text-dark"><?php echo $customer_detail['gst_no'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">State</span>
                            <span class="fw-semibold text-dark"><?php echo $customer_detail['state_name'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="3">
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Address</span>
                            <span class="fw-semibold text-dark"><?php echo $customer_detail['address'] ?? 'N/A'; ?></span>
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