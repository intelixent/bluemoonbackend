<?php
$this->load->view($role . '/temp_top');
?>

<!-- Dynamic Modal Container for Add Treatment -->
<div class="modal fade" id="add_treatment_modal" tabindex="-1" role="dialog" aria-hidden="true"></div>

<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0"><?php echo $page_title; ?></h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Bluemoon</a></li>
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Site</a></li>
                            <li class="breadcrumb-item active"><?php echo $page_title; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <form id="daily_sales_filter_form" class="row align-items-end">
                            <div class="col-md-5 mb-3 mb-md-0">
                                <div class="form-group mb-0">
                                    <label class="control-label font-weight-bold">Site / Counter <span class="text-danger">*</span></label>
                                    <select class="form-control select_common" name="site_id" id="site_id" required style="width: 100%;">
                                        <option value="">Choose Site</option>
                                        <?php foreach ($list_active_sites as $site): ?>
                                            <option value="<?php echo $site['site_id']; ?>"><?php echo htmlspecialchars($site['site_name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-5 mb-3 mb-md-0">
                                <div class="form-group mb-0">
                                    <label class="control-label font-weight-bold">Date <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker" id="sales_date" name="sales_date" placeholder="Select Date" value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                                    <i class="fas fa-search mr-1"></i> Load Sales
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales Table Container -->
        <div class="row">
            <div class="col-12">
                <div id="sales_table_container">
                </div>
            </div>
        </div>
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

<?php
$this->load->view($role . '/temp_bottom');
?>

<script type="text/javascript">
    $(document).ready(function() {
        $(".select_common").select2();

        $('.datepicker').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false,
            format: 'YYYY-MM-DD'
        });

        // ── 1. Load Sales Table via AJAX ──────────────────────────────────────
        $('#daily_sales_filter_form').on('submit', function(e) {
            e.preventDefault();
            var site_id = $('#site_id').val();
            var date    = $('#sales_date').val();

            if (!site_id || !date) {
                toastr.warning('Please select both Site and Date.');
                return;
            }

            $.ajax({
                type: 'POST',
                url: '<?php echo base_url(); ?>Admin/Counter_Sales/get_daily_sales_table',
                data: {
                    site_id: site_id,
                    date: date
                },
                beforeSend: function() {
                    loadera_show('Loading Daily Counter Sales...');
                },
                success: function(html) {
                    loadera_hide();
                    $('#sales_table_container').html(html);
                },
                error: function() {
                    loadera_hide();
                    toastr.error('Failed to load daily counter sales.');
                }
            });
        });

        // ── 2. Open Add Treatment Modal via AJAX ──────────────────────────────
        $(document).on('click', '#btn_open_add_modal', function() {
            var site_id = $('#current_site_id').val() || $('#site_id').val();

            if (!site_id) {
                toastr.warning('Please select a site first.');
                return;
            }

            $.ajax({
                type: 'POST',
                url: '<?php echo base_url(); ?>Admin/Counter_Sales/add_treatment_modal',
                data: {
                    site_id: site_id
                },
                beforeSend: function() {
                    loadera_show('Loading treatments...');
                },
                success: function(response) {
                    loadera_hide();
                    if (response) {
                        $('#add_treatment_modal').html(response);
                        $('#add_treatment_modal .select_treatment').select2({
                            dropdownParent: $('#add_treatment_modal')
                        });
                        $('#add_treatment_modal').modal('show');
                    } else {
                        toastr.error('Failed to load treatment modal.');
                    }
                },
                error: function() {
                    loadera_hide();
                    toastr.error('Error fetching treatment modal.');
                }
            });
        });

        // ── 3. Add to Table from Modal (Client-side only) ──────────────────────
        $(document).on('click', '#btn_modal_add_treatment', function() {
            var $selected = $('#modal_treatment_select option:selected');
            var treatmentId = $selected.val();

            if (!treatmentId) {
                toastr.warning('Please select a treatment.');
                return;
            }

            var treatmentName = $selected.data('treatment-name');
            var categoryId    = $selected.data('category-id') || 0;
            var categoryName  = $selected.data('category-name') || 'General';
            var unitPrice     = parseFloat($selected.data('unit-price')) || 0;
            var addQty        = parseInt($('#modal_qty').val()) || 1;
            if (addQty < 1) addQty = 1;

            // Remove empty placeholder row if present
            $('#empty_sales_row').remove();

            // Check if treatment already exists in table
            var $existingRow = $('#daily_sales_tbody tr.sales-item-row[data-treatment-id="' + treatmentId + '"]');

            if ($existingRow.length > 0) {
                // Increment existing quantity
                var $qtyInput = $existingRow.find('.row-qty-input');
                var currentQty = parseInt($qtyInput.val()) || 0;
                var newQty = currentQty + addQty;
                $qtyInput.val(newQty);
                var newAmount = newQty * unitPrice;
                $existingRow.find('.row-amount-display').text(newAmount.toFixed(2));
                $existingRow.addClass('table-warning');
                setTimeout(function() {
                    $existingRow.removeClass('table-warning');
                }, 1000);
            } else {
                // Append new row
                var rowCount = $('#daily_sales_tbody tr.sales-item-row').length + 1;
                var rowAmount = (addQty * unitPrice).toFixed(2);
                var rowHtml = `
                    <tr class="sales-item-row table-success"
                        data-treatment-id="${treatmentId}"
                        data-treatment-name="${treatmentName}"
                        data-category-id="${categoryId}"
                        data-category-name="${categoryName}"
                        data-unit-price="${unitPrice}">
                        <td class="text-center row-num">${rowCount}</td>
                        <td class="font-weight-bold text-dark treatment-name-cell">${treatmentName}</td>
                        <td>
                            <span class="badge badge-soft-info" style="font-size: 0.85rem;">${categoryName}</span>
                        </td>
                        <td class="text-center p-1">
                            <input type="number" min="1" step="1"
                                class="form-control form-control-sm text-center font-weight-bold row-qty-input"
                                value="${addQty}"
                                style="max-width: 90px; margin: 0 auto;">
                        </td>
                        <td class="text-right font-weight-bold text-dark">
                            <span class="row-amount-display">${rowAmount}</span>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-item" title="Remove Treatment">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                `;
                $('#daily_sales_tbody').append(rowHtml);
                setTimeout(function() {
                    $('#daily_sales_tbody tr.table-success').removeClass('table-success');
                }, 1000);
            }

            recalculateTableTotals();
            $('#add_treatment_modal').modal('hide');
            toastr.info(treatmentName + ' added to table. Click "Save Counter Sales" when done.');
        });

        // ── 4. Inline Quantity Change ─────────────────────────────────────────
        $(document).on('input', '.row-qty-input', function() {
            var $input = $(this);
            var $row = $input.closest('tr');
            var val = $input.val().trim();
            var qty = parseInt(val);
            if (isNaN(qty) || qty < 0) {
                qty = 0;
            }
            var unitPrice = parseFloat($row.data('unit-price')) || 0;
            var amount = qty * unitPrice;
            $row.find('.row-amount-display').text(amount.toFixed(2));

            recalculateTableTotals();
        });

        $(document).on('blur', '.row-qty-input', function() {
            var $input = $(this);
            var val = parseInt($input.val());
            if (isNaN(val) || val < 1) {
                $input.val(1);
                var $row = $input.closest('tr');
                var unitPrice = parseFloat($row.data('unit-price')) || 0;
                $row.find('.row-amount-display').text(unitPrice.toFixed(2));
                recalculateTableTotals();
            }
        });

        // ── 5. Remove Row Action ──────────────────────────────────────────────
        $(document).on('click', '.btn-remove-item', function() {
            var $row = $(this).closest('tr');
            var name = $row.data('treatment-name');

            $row.fadeOut(200, function() {
                $(this).remove();
                if ($('#daily_sales_tbody tr.sales-item-row').length === 0) {
                    $('#daily_sales_tbody').append(`
                        <tr id="empty_sales_row">
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fas fa-inbox fa-3x mb-3 text-muted d-block" style="opacity: 0.5;"></i>
                                <h6 class="font-weight-bold">No treatments recorded for this date</h6>
                                <p class="text-muted mb-0">Click the <strong>+ Add Treatment</strong> button above to add treatments one by one.</p>
                            </td>
                        </tr>
                    `);
                }
                recalculateTableTotals();
            });
        });

        // ── 6. Recalculate Table Numbers & Footer Totals ───────────────────────
        function recalculateTableTotals() {
            var totalQty = 0;
            var totalAmount = 0;
            var num = 1;

            $('#daily_sales_tbody tr.sales-item-row').each(function() {
                var $row = $(this);
                $row.find('.row-num').text(num++);

                var qty = parseInt($row.find('.row-qty-input').val()) || 0;
                var amount = parseFloat($row.find('.row-amount-display').text()) || 0;

                totalQty += qty;
                totalAmount += amount;
            });

            $('#footer_total_qty').text(totalQty);
            $('#footer_total_amount').text('₹ ' + totalAmount.toFixed(2));
        }

        // ── 7. Total Save to Database (AJAX) ──────────────────────────────────
        $(document).on('click', '#btn_save_daily_sales', function() {
            var site_id = $('#current_site_id').val();
            var date    = $('#current_date').val();

            if (!site_id || !date) {
                toastr.error('Missing site or date information.');
                return;
            }

            var items = [];
            $('#daily_sales_tbody tr.sales-item-row').each(function() {
                var $row = $(this);
                items.push({
                    treatment_id: $row.data('treatment-id'),
                    treatment_category_id: $row.data('category-id'),
                    unit_price: parseFloat($row.data('unit-price')) || 0,
                    nos: parseInt($row.find('.row-qty-input').val()) || 0,
                    amount: parseFloat($row.find('.row-amount-display').text()) || 0
                });
            });

            var payload = {
                site_id: site_id,
                date: date,
                items: items
            };

            $.ajax({
                url: '<?php echo base_url(); ?>Admin/Counter_Sales/save_daily_sales',
                type: 'POST',
                data: JSON.stringify(payload),
                contentType: 'application/json; charset=utf-8',
                beforeSend: function() {
                    loadera_show('Saving daily counter sales to database...');
                },
                success: function(response) {
                    loadera_hide();
                    try {
                        var res = typeof response === 'string' ? JSON.parse(response) : response;
                        if (res.status === 'success') {
                            toastr.success(res.message);
                            // Refresh table data
                            $('#daily_sales_filter_form').trigger('submit');
                        } else {
                            toastr.error(res.message || 'Failed to save sales.');
                        }
                    } catch (e) {
                        toastr.error('Error processing server response.');
                    }
                },
                error: function() {
                    loadera_hide();
                    toastr.error('Network error. Failed to save daily counter sales.');
                }
            });
        });
    });
</script>

<?php $this->load->view($role . '/temp_footer'); ?>
