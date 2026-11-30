<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
        <div>
            <h5 class="mb-1 font-weight-bold text-dark">
                <?php echo htmlspecialchars($site_name); ?> - <span class="text-primary"><?php echo date('d-m-Y', strtotime($date)); ?></span>
            </h5>
        </div>
        <div>
            <button type="button" class="btn btn-primary" id="btn_open_add_modal">
                <i class="fas fa-plus-circle mr-1"></i> Add Treatment
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        <!-- Hidden meta for saving -->
        <input type="hidden" id="current_site_id" value="<?php echo $site_id; ?>">
        <input type="hidden" id="current_date" value="<?php echo $date; ?>">

        <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0" id="daily_sales_items_table">
                <thead class="thead-light">
                    <tr>
                        <th width="50" class="text-center">#</th>
                        <th>Treatment Name</th>
                        <th width="220">Category</th>
                        <th width="140" class="text-center">Quantity</th>
                        <th width="160" class="text-right">Amount (₹)</th>
                        <th width="90" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="daily_sales_tbody">
                    <?php
                    $total_qty = 0;
                    $total_amount = 0;
                    $i = 1;
                    if (!empty($sales_items)):
                        foreach ($sales_items as $item):
                            $nos        = (float)$item['nos'];
                            $unit_price = (float)$item['unit_price'];
                            $amount     = (float)$item['amount'];
                            if ($amount <= 0 && $nos > 0 && $unit_price > 0) {
                                $amount = $nos * $unit_price;
                            }
                            $total_qty    += $nos;
                            $total_amount += $amount;
                    ?>
                            <tr class="sales-item-row"
                                data-treatment-id="<?php echo $item['treatment_id']; ?>"
                                data-treatment-name="<?php echo htmlspecialchars($item['treatment_name']); ?>"
                                data-category-id="<?php echo $item['treatment_category_id']; ?>"
                                data-category-name="<?php echo htmlspecialchars($item['treatment_category_name'] ?: '-'); ?>"
                                data-unit-price="<?php echo $unit_price; ?>">
                                <td class="text-center row-num"><?php echo $i++; ?></td>
                                <td class="font-weight-bold text-dark treatment-name-cell">
                                    <?php echo htmlspecialchars($item['treatment_name']); ?>
                                </td>
                                <td>
                                    <span class="badge badge-soft-info" style="font-size: 0.85rem;">
                                        <?php echo htmlspecialchars($item['treatment_category_name'] ?: 'General'); ?>
                                    </span>
                                </td>
                                <td class="text-center p-1">
                                    <input type="number" min="1" step="1"
                                        class="form-control form-control-sm text-center font-weight-bold row-qty-input"
                                        value="<?php echo (int)$nos; ?>"
                                        style="max-width: 90px; margin: 0 auto;">
                                </td>
                                <td class="text-right font-weight-bold text-dark">
                                    <span class="row-amount-display"><?php echo number_format($amount, 2, '.', ''); ?></span>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-item" title="Remove Treatment">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php
                        endforeach;
                    else:
                        ?>
                        <tr id="empty_sales_row">
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fas fa-inbox fa-3x mb-3 text-muted d-block" style="opacity: 0.5;"></i>
                                <h6 class="font-weight-bold">No treatments recorded for this date</h6>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="bg-light font-weight-bold">
                    <tr>
                        <th colspan="3" class="text-right text-uppercase" style="font-size: 0.9rem;">Total:</th>
                        <th class="text-center" id="footer_total_qty" style="font-size: 1rem; color: #3b5de7;">
                            <?php echo (int)$total_qty; ?>
                        </th>
                        <th class="text-right text-success" id="footer_total_amount" style="font-size: 1.05rem;">
                            ₹ <?php echo number_format($total_amount, 2, '.', ''); ?>
                        </th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3 border-top">
        <span class="text-muted small">
        </span>
        <button type="button" class="btn btn-success px-4 font-weight-bold" id="btn_save_daily_sales">
            <i class="fas fa-save mr-1"></i> Save Counter Sales
        </button>
    </div>
</div>
