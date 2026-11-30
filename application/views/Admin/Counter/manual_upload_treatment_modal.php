<?php
/*
 * Modal body for Counter Treatments
 * Variables passed in:
 *   $treatments — array of [
 *       treatment_id, treatment_name, category_name, category_id,
 *       amount        ← current mapping amount (counter_treatment_mapping_details.amount)
 *       saved_count   ← last saved count from DB (0 if never saved)
 *       saved_unit_amount ← unit amount that was used when last saved (amount/count),
 *                           or 0 if never saved. Used for "unchecked" recalc.
 *   ]
 *   Only treatments where mapping amount > 0 are included.
 *   $site_id, $site_name, $month, $year, $month_name
 */
?>

<?php if (empty($treatments)): ?>
    <div class="alert alert-info mb-0">
        No treatment mapping found for <strong><?php echo htmlspecialchars($site_name); ?></strong> with an amount greater than zero.
        Please set up a counter treatment mapping with amounts first.
    </div>
<?php else: ?>

    <!-- Hidden context fields read by JS -->
    <input type="hidden" id="modal_site_id" value="<?php echo $site_id; ?>">
    <input type="hidden" id="modal_month" value="<?php echo $month; ?>">
    <input type="hidden" id="modal_year" value="<?php echo $year; ?>">

    <div class="table-responsive">
        <table class="table table-bordered table-sm table-hover mb-0" id="modalTreatmentTable">
            <thead class="thead-light">
                <tr>
                    <th width="40">#</th>
                    <th>Treatment Name</th>
                    <th>Category</th>
                    <th width="100" class="text-center">Count</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;
                foreach ($treatments as $t):
                    $tid              = $t['treatment_id'];
                    $mapping_amount   = (float)$t['amount'];
                    $saved_count      = (int)$t['saved_count'];
                    $saved_unit_amt   = (float)$t['saved_unit_amount'];
                ?>
                    <tr>
                        <td class="align-middle text-center"><?php echo $i++; ?></td>
                        <td class="align-middle"><?php echo htmlspecialchars($t['treatment_name']); ?></td>
                        <td class="align-middle"><?php echo htmlspecialchars($t['category_name']); ?></td>
                        <td class="text-center align-middle">
                            <input type="number" min="0" step="1"
                                class="form-control form-control-sm text-center count-input"
                                data-treatment-id="<?php echo $tid; ?>"
                                data-mapping-amount="<?php echo $mapping_amount; ?>"
                                data-saved-unit-amount="<?php echo $saved_unit_amt; ?>"
                                data-category-id="<?php echo (int)($t['category_id'] ?? 0); ?>"
                                value="<?php echo $saved_count; ?>"
                                placeholder="0">
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="thead-light font-weight-bold">
                    <td colspan="3" class="text-right">Total Treatments:</td>
                    <td class="text-center" id="modal-total-count">
                        <?php echo array_sum(array_column($treatments, 'saved_count')); ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Checkbox at the bottom -->
    <div class="d-flex align-items-center mt-3 p-2 bg-light rounded">
        <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="chkLoadAmounts">
            <label class="custom-control-label font-weight-bold" for="chkLoadAmounts">
                Recalculate using latest mapped amounts
            </label>
        </div>
        <!-- <span class="ml-2 text-muted small">
            (When unchecked, the previously saved unit amount is used. When checked, the current mapping amount is applied.)
        </span> -->
    </div>

    <div class="mt-2 text-muted small">
        <strong><?php echo htmlspecialchars($site_name); ?></strong> —
        <?php echo htmlspecialchars($month_name); ?> <?php echo htmlspecialchars($year); ?> |
        <?php echo count($treatments); ?> treatment(s)
    </div>

<?php endif; ?>