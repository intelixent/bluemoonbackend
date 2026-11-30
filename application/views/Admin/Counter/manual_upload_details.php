<style type="text/css">
    .site-accordion .card-header {
        cursor: pointer;
        user-select: none;
    }

    .site-accordion .card-header:hover {
        background-color: #e9ecef;
    }

    .site-accordion .accordion-toggle-icon {
        transition: transform 0.2s;
    }

    .site-accordion .collapsed .accordion-toggle-icon {
        transform: rotate(-90deg);
    }

    .site-accordion .card {
        margin-bottom: 8px;
        border: 1px solid #dee2e6;
        border-radius: 6px !important;
        overflow: hidden;
    }

    .header-stat {
        display: inline-block;
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 2px 10px;
        font-size: 0.85rem;
        margin-left: 6px;
    }

    .header-stat .stat-label {
        color: #6c757d;
        font-weight: normal;
    }

    .header-stat .stat-value {
        font-weight: bold;
        color: #343a40;
    }

    .treatment-inline-table th,
    .treatment-inline-table td {
        vertical-align: middle;
        white-space: nowrap;
    }

    .treatment-inline-table .emp-count-input {
        width: 70px;
        min-width: 60px;
        text-align: center;
    }

    .treatment-inline-table tfoot td {
        font-weight: bold;
        background: #f8f9fa;
    }

    .site-no-employees {
        color: #6c757d;
        font-style: italic;
    }

    .treatment-inline-table th.emp-col {
        background: #e8f4fd;
        color: #0c5460;
        text-align: center;
    }

    .treatment-inline-table td.row-total {
        background: #fff3cd;
        font-weight: bold;
        text-align: center;
    }

    .recalc-checkbox-bar {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 6px 12px;
        margin-bottom: 10px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
</style>

<form id="manualUploadForm" method="post">
    <input type="hidden" name="month" value="<?php echo $month; ?>">
    <input type="hidden" name="year" value="<?php echo $year; ?>">

    <?php
    /*
     * Hidden inputs for already-saved treatment counts AND unit amounts.
     *
     * treatment_counts[site_id][treatment_id][employee_id] = count
     * treatment_unit_amounts[site_id][treatment_id]        = unit_price_used_at_save
     *
     * JS overwrites treatment_unit_amounts when the recalc checkbox is toggled,
     * so save_manual_upload always stores the correct unit price alongside each count row.
     */
    foreach ($active_sites as $site):
        $sid         = $site['site_id'];
        $site_counts = isset($existing_treatment_counts[$sid]) ? $existing_treatment_counts[$sid] : [];
        foreach ($site_counts as $tid => $emp_map):
            foreach ($emp_map as $eid => $cnt):
                if ($eid === 'total' || $eid === 'amount') continue;
    ?>
                <input type="hidden"
                    class="tc-hidden"
                    id="tc_<?php echo $sid; ?>_<?php echo $tid; ?>_<?php echo $eid; ?>"
                    name="treatment_counts[<?php echo $sid; ?>][<?php echo $tid; ?>][<?php echo $eid; ?>]"
                    value="<?php echo (int)$cnt; ?>">
    <?php endforeach;
        endforeach;
    endforeach; ?>

    <!-- ── Accordion: one card per site ─────────────────────────────────────── -->
    <div class="accordion site-accordion" id="siteAccordion">
        <?php
        $i = 1;
        foreach ($active_sites as $site):
            $sid          = $site['site_id'];
            $existing     = isset($existing_sales[$sid]) ? $existing_sales[$sid] : [];
            $vas_val        = isset($existing['vas'])             ? number_format((float)$existing['vas'],        2, '.', '') : '0.00';
            $additive_val   = isset($existing['additives'])       ? number_format((float)$existing['additives'],  2, '.', '') : '0.00';
            $bodyshop_val   = isset($existing['bodyshop'])        ? number_format((float)$existing['bodyshop'],   2, '.', '') : '0.00';
            $water_wash_val = isset($existing['water_wash'])       ? number_format((float)$existing['water_wash'], 2, '.', '') : '0.00';
            $treat_count    = isset($existing['treatment_count']) ? (int)$existing['treatment_count']              : 0;

            $sa_employees = isset($site_sa_employees[$sid]) ? $site_sa_employees[$sid] : [];
            $treatments   = isset($site_treatments[$sid])   ? $site_treatments[$sid]   : [];
            $site_counts  = isset($existing_treatment_counts[$sid]) ? $existing_treatment_counts[$sid] : [];

            $collapse_id  = 'siteCollapse_' . $sid;
        ?>
            <div class="card" data-site-id="<?php echo $sid; ?>">

                <!-- ── Accordion header ─────────────────────────────────────────── -->
                <div class="card-header d-flex align-items-center justify-content-between py-2"
                    id="heading_<?php echo $sid; ?>"
                    data-toggle="collapse"
                    data-target="#<?php echo $collapse_id; ?>"
                    aria-expanded="<?php echo ($i === 1) ? 'true' : 'false'; ?>"
                    aria-controls="<?php echo $collapse_id; ?>">

                    <div class="d-flex align-items-center">
                        <i class="fas fa-chevron-down accordion-toggle-icon mr-2 text-muted" style="font-size:0.8rem;"></i>
                        <span class="font-weight-bold mr-2"><?php echo $i; ?>.</span>
                        <span class="font-weight-bold"><?php echo htmlspecialchars($site['site_name']); ?></span>
                    </div>

                    <div class="d-flex align-items-center flex-wrap" onclick="event.stopPropagation();">
                        <span class="header-stat">
                            <span class="stat-label">VAS ₹</span>
                            <span class="stat-value display-vas" id="hvas_<?php echo $sid; ?>"><?php echo $vas_val; ?></span>
                        </span>
                        <span class="header-stat">
                            <span class="stat-label">Additives ₹</span>
                            <span class="stat-value display-additives" id="hadd_<?php echo $sid; ?>"><?php echo $additive_val; ?></span>
                        </span>
                        <span class="header-stat">
                            <span class="stat-label">Body Shop ₹</span>
                            <span class="stat-value display-bodyshop" id="hbs_<?php echo $sid; ?>"><?php echo $bodyshop_val; ?></span>
                        </span>
                        <span class="header-stat">
                            <span class="stat-label">Water Wash ₹</span>
                            <span class="stat-value display-water-wash" id="hww_<?php echo $sid; ?>"><?php echo $water_wash_val; ?></span>
                        </span>
                        <span class="header-stat">
                            <span class="stat-label">Treatments</span>
                            <span class="stat-value display-treatment-count" id="htc_<?php echo $sid; ?>"><?php echo $treat_count; ?></span>
                        </span>

                        <!-- Hidden sales inputs for form submission -->
                        <input type="hidden" name="sales[<?php echo $sid; ?>][vas]" id="vas_<?php echo $sid; ?>" value="<?php echo $vas_val; ?>">
                        <input type="hidden" name="sales[<?php echo $sid; ?>][additives]" id="additives_<?php echo $sid; ?>" value="<?php echo $additive_val; ?>">
                        <input type="hidden" name="sales[<?php echo $sid; ?>][bodyshop]" id="bodyshop_<?php echo $sid; ?>" value="<?php echo $bodyshop_val; ?>">
                        <input type="hidden" name="sales[<?php echo $sid; ?>][water_wash]" id="water_wash_<?php echo $sid; ?>" value="<?php echo $water_wash_val; ?>">
                        <input type="hidden" name="sales[<?php echo $sid; ?>][treatment_count]" id="treatment_total_<?php echo $sid; ?>" value="<?php echo $treat_count; ?>">
                    </div>
                </div><!-- /card-header -->

                <!-- ── Accordion body ───────────────────────────────────────────── -->
                <div id="<?php echo $collapse_id; ?>"
                    class="collapse <?php echo ($i === 1) ? 'show' : ''; ?>"
                    aria-labelledby="heading_<?php echo $sid; ?>"
                    data-parent="#siteAccordion">

                    <div class="card-body p-2">

                        <?php if (empty($treatments)): ?>
                            <p class="site-no-employees mb-0 p-2">
                                No treatment mapping found for this site. Please set up a counter treatment mapping with amounts first.
                            </p>

                        <?php elseif (empty($sa_employees)): ?>
                            <p class="site-no-employees mb-0 p-2">
                                No SA employees found for this site.
                            </p>

                        <?php else: ?>

                            <!-- ── Per-treatment hidden unit-amount inputs ────────────
                             Initialised to the saved unit amount (what was used at last save).
                             JS switches these to mapping_amount when checkbox is checked,
                             and back to saved_unit_amount when unchecked.
                             save_manual_upload reads these to know which price to persist.
                        ─────────────────────────────────────────────────────────── -->
                            <?php foreach ($treatments as $t):
                                $tid              = $t['treatment_id'];
                                $mapping_amount   = (float)$t['amount'];
                                // Saved unit amount from counter_manual_sales_treatments
                                $saved_unit_amount = isset($existing_saved_unit_amounts[$sid][$tid])
                                    ? (float)$existing_saved_unit_amounts[$sid][$tid]
                                    : $mapping_amount; // fall back to mapping if never saved
                            ?>
                                <input type="hidden"
                                    class="tua-hidden"
                                    id="tua_<?php echo $sid; ?>_<?php echo $tid; ?>"
                                    name="treatment_unit_amounts[<?php echo $sid; ?>][<?php echo $tid; ?>]"
                                    data-mapping-amount="<?php echo $mapping_amount; ?>"
                                    data-saved-unit-amount="<?php echo $saved_unit_amount; ?>"
                                    value="<?php echo $saved_unit_amount; ?>">
                            <?php endforeach; ?>

                            <!-- ── Recalculate checkbox + Royalty input ─────────── -->
                            <div class="d-flex align-items-center flex-wrap mb-2" style="gap: 12px;">
                                <div class="recalc-checkbox-bar mb-0">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox"
                                            class="custom-control-input chk-recalc"
                                            id="chkRecalc_<?php echo $sid; ?>"
                                            data-site-id="<?php echo $sid; ?>">
                                        <label class="custom-control-label font-weight-bold"
                                            for="chkRecalc_<?php echo $sid; ?>">
                                            Recalculate using latest mapped amounts
                                        </label>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center" style="gap: 6px;">
                                    <label class="mb-0 font-weight-bold text-nowrap" for="royalty_<?php echo $sid; ?>">
                                        Royalty (₹)
                                    </label>
                                    <input type="number"
                                        min="0"
                                        step="0.01"
                                        class="form-control form-control-sm royalty-input"
                                        id="royalty_<?php echo $sid; ?>"
                                        name="sales[<?php echo $sid; ?>][royalty]"
                                        data-site-id="<?php echo $sid; ?>"
                                        value="<?php echo isset($existing['royalty']) ? number_format((float)$existing['royalty'], 2, '.', '') : '0.00'; ?>"
                                        style="width: 120px;">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-sm table-hover treatment-inline-table mb-0"
                                    id="treatTable_<?php echo $sid; ?>"
                                    data-site-id="<?php echo $sid; ?>">
                                    <thead class="thead-light">
                                        <tr>
                                            <th width="35">#</th>
                                            <th>Treatment</th>
                                            <th>Category</th>
                                            <?php foreach ($sa_employees as $emp): ?>
                                                <th class="emp-col text-center" width="90">
                                                    <?php echo htmlspecialchars($emp['name']); ?>
                                                </th>
                                            <?php endforeach; ?>
                                            <th class="text-center" width="80">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $ti = 1;
                                        foreach ($treatments as $t):
                                            $tid              = $t['treatment_id'];
                                            $mapping_amount   = (float)$t['amount'];
                                            $saved_unit_amount = isset($existing_saved_unit_amounts[$sid][$tid])
                                                ? (float)$existing_saved_unit_amounts[$sid][$tid]
                                                : $mapping_amount;
                                            $saved_emp_map    = isset($site_counts[$tid]) ? $site_counts[$tid] : [];

                                            $row_total_saved = 0;
                                            foreach ($sa_employees as $emp) {
                                                $row_total_saved += isset($saved_emp_map[$emp['id']]) ? (int)$saved_emp_map[$emp['id']] : 0;
                                            }
                                        ?>
                                            <tr data-treatment-id="<?php echo $tid; ?>"
                                                data-mapping-amount="<?php echo $mapping_amount; ?>"
                                                data-saved-unit-amount="<?php echo $saved_unit_amount; ?>"
                                                data-category-id="<?php echo (int)($t['category_id'] ?? 0); ?>">
                                                <td class="text-center"><?php echo $ti++; ?></td>
                                                <td><?php echo htmlspecialchars($t['treatment_name']); ?></td>
                                                <td><?php echo htmlspecialchars($t['category_name']); ?></td>
                                                <?php foreach ($sa_employees as $emp):
                                                    $eid       = $emp['id'];
                                                    $saved_cnt = isset($saved_emp_map[$eid]) ? (int)$saved_emp_map[$eid] : 0;
                                                ?>
                                                    <td class="text-center p-1">
                                                        <input type="number" min="0" step="1"
                                                            class="form-control form-control-sm emp-count-input text-center"
                                                            data-site-id="<?php echo $sid; ?>"
                                                            data-treatment-id="<?php echo $tid; ?>"
                                                            data-employee-id="<?php echo $eid; ?>"
                                                            data-category-id="<?php echo (int)($t['category_id'] ?? 0); ?>"
                                                            name="treatment_counts[<?php echo $sid; ?>][<?php echo $tid; ?>][<?php echo $eid; ?>]"
                                                            value="<?php echo $saved_cnt; ?>"
                                                            placeholder="0">
                                                    </td>
                                                <?php endforeach; ?>
                                                <td class="row-total" id="rt_<?php echo $sid; ?>_<?php echo $tid; ?>">
                                                    <?php echo $row_total_saved; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="text-right pr-2">Column Total:</td>
                                            <?php foreach ($sa_employees as $emp): ?>
                                                <td class="text-center col-total" id="ct_<?php echo $sid; ?>_<?php echo $emp['id']; ?>">
                                                    <?php
                                                    $col_sum = 0;
                                                    foreach ($treatments as $t) {
                                                        $sc = isset($existing_treatment_counts[$sid][$t['treatment_id']][$emp['id']])
                                                            ? (int)$existing_treatment_counts[$sid][$t['treatment_id']][$emp['id']] : 0;
                                                        $col_sum += $sc;
                                                    }
                                                    echo $col_sum;
                                                    ?>
                                                </td>
                                            <?php endforeach; ?>
                                            <td class="text-center grand-total" id="gt_<?php echo $sid; ?>">
                                                <?php echo $treat_count; ?>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div><!-- /table-responsive -->
                        <?php endif; ?>

                    </div><!-- /card-body -->
                </div><!-- /collapse -->
            </div><!-- /card -->
        <?php $i++;
        endforeach; ?>
    </div><!-- /accordion -->

    <div class="mt-4 text-right">
        <button type="submit" class="btn btn-primary px-5">
            <i class="fas fa-save mr-1"></i> Save All
        </button>
    </div>
</form>