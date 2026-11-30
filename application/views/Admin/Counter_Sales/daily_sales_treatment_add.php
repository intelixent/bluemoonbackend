<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content border-0 shadow">
        <div class="modal-header">
            <h5 class="modal-title font-weight-bold" id="addTreatmentModalLabel">
                Add Treatment
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body p-4">
            <div class="form-group mb-3">
                <label class="control-label font-weight-bold" for="modal_treatment_select">
                    Select Treatment <span class="text-danger">*</span>
                </label>
                <select class="form-control select_treatment" id="modal_treatment_select" style="width: 100%;">
                    <option value="">-- Choose Treatment --</option>
                    <?php if (!empty($mapped_treatments)): ?>
                        <?php foreach ($mapped_treatments as $treatment): ?>
                            <option value="<?php echo $treatment['treatment_id']; ?>"
                                data-treatment-name="<?php echo htmlspecialchars($treatment['treatment_name']); ?>"
                                data-category-id="<?php echo $treatment['treatment_category_id']; ?>"
                                data-category-name="<?php echo htmlspecialchars($treatment['treatment_category_name'] ?: 'General'); ?>"
                                data-unit-price="<?php echo (float)$treatment['unit_price']; ?>">
                                <?php echo htmlspecialchars($treatment['treatment_name']) . ' - ' . htmlspecialchars($treatment['treatment_category_name'] ?: 'General'); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-group mb-3">
                <label class="control-label font-weight-bold" for="modal_qty">Quantity <span class="text-danger">*</span></label>
                <input type="number" min="1" step="1" class="form-control font-weight-bold" id="modal_qty" value="1">
            </div>
        </div>
        <div class="modal-footer bg-light">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary font-weight-bold px-4" id="btn_modal_add_treatment">
                Add to Table
            </button>
        </div>
    </div>
</div>
