<div class="modal-dialog modal-xl" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Product Details</b></h5>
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
                            <span class="fw-semibold text-dark"><?php echo $product_detail['name'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">HSN Code</span>
                            <span class="fw-semibold text-dark"><?php echo $product_detail['hsn_code'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">UOM</span>
                            <span class="fw-semibold text-dark"><?php echo $product_detail['uom'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Tax Percentage</span>
                            <span class="fw-semibold text-dark"><?php echo $product_detail['tax_percentage'] ?? 'N/A'; ?> %</span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Amount</span>
                            <span class="fw-semibold text-dark">₹ <?php echo number_format($product_detail['amount'], 2) ?? 'N/A'; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Opening Stock</span>
                            <span class="fw-semibold text-dark"><?php echo $product_detail['opening_stock'] ?? 'N/A'; ?></span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="3">
                        <div class="d-flex flex-column gap-1">
                            <span class="text-uppercase text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Description</span>
                            <span class="fw-semibold text-dark"><?php echo $product_detail['description'] ?? 'N/A'; ?></span>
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