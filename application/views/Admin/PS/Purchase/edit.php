<?php
$this->load->view($role . '/temp_top');
?>

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0"><?php echo $page_title; ?></h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Bluemoon</a></li>
                            <li class="breadcrumb-item active"><?php echo $page_title; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4"><b>Edit Purchase - <?php echo $purchase['purchase_no']; ?></b></h4>

                        <form id="edit_purchase_form" action="<?php echo base_url('Admin/Purchase/update_purchase'); ?>" method="post">
                            <input type="hidden" name="purchase_id" value="<?php echo $purchase['id']; ?>">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Vendor <span class="text-danger">*</span></label>
                                        <select class="form-control select_common" name="vendor_id" id="vendor_id" required>
                                            <option value="">Select Vendor</option>
                                            <?php foreach ($vendors as $vendor): ?>
                                                <option value="<?php echo $vendor['id']; ?>"
                                                    data-state="<?php echo $vendor['state']; ?>"
                                                    <?php echo ($vendor['id'] == $purchase['vendor_id']) ? 'selected' : ''; ?>>
                                                    <?php echo $vendor['name']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="purchase_date">Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="purchase_date" name="purchase_date"
                                            value="<?php echo $purchase['purchase_date']; ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label>Tax Type</label>
                                        <input type="text" class="form-control" id="tax_type_display" readonly>
                                        <input type="hidden" name="tax_type" id="tax_type" value="<?php echo $purchase['tax_type']; ?>">
                                        <small class="form-text text-muted" id="tax_info"></small>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="invoice_no">Invoice No <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="invoice_no" name="invoice_no"
                                            value="<?php echo $purchase['invoice_no']; ?>" placeholder="Enter invoice number" required>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="remarks">Remarks</label>
                                        <textarea class="form-control" id="remarks" name="remarks" rows="2" 
                                            placeholder="Enter remarks (optional)"><?php echo $purchase['remarks']; ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Select Product <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <select class="form-control select_common" id="product_dropdown" style="width:80%;">
                                                <option value="">Select Product</option>
                                                <?php foreach ($products as $product): ?>
                                                    <option value="<?php echo $product['id']; ?>"
                                                        data-name="<?php echo $product['name']; ?>"
                                                        data-uom="<?php echo $product['uom']; ?>"
                                                        data-price="<?php echo $product['amount']; ?>"
                                                        data-tax="<?php echo $product['tax_percentage']; ?>">
                                                        <?php echo $product['name']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-primary" id="add_product_btn">Add</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="table-responsive mt-3">
                                        <table class="table table-bordered" id="product_table">
                                            <thead>
                                                <tr>
                                                    <th width="5%">#</th>
                                                    <th width="30%">Product</th>
                                                    <th width="15%">Price</th>
                                                    <th width="10%">Tax %</th>
                                                    <th width="15%">Quantity</th>
                                                    <th width="20%">Total</th>
                                                    <th width="5%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="product_tbody">
                                                <!-- Products will be loaded here -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Summary Table -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <td class="text-right" width="80%"><strong>Taxable Amount:</strong></td>
                                                    <td class="text-right" width="20%"><span id="taxable_amount">0.00</span></td>
                                                </tr>
                                            </tbody>
                                            <tbody id="tax_breakdown_tbody">
                                                <!-- Tax breakdown will be added here -->
                                            </tbody>
                                            <tbody>
                                                <tr>
                                                    <td class="text-right"><strong>Total Tax:</strong></td>
                                                    <td class="text-right"><span id="total_tax_amount">0.00</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right"><strong>Subtotal:</strong></td>
                                                    <td class="text-right"><span id="subtotal_amount">0.00</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right"><strong>Shipping Charge:</strong></td>
                                                    <td class="text-right">
                                                        <input type="number" step="0.01" class="form-control text-right"
                                                            id="shipping_charge_input" name="shipping_charge"
                                                            value="<?php echo $purchase['shipping_charge']; ?>"
                                                            style="max-width: 150px; margin-left: auto;">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right"><strong>Discount:</strong></td>
                                                    <td class="text-right">
                                                        <input type="number" step="0.01" class="form-control text-right"
                                                            id="discount_input" name="discount"
                                                            value="<?php echo $purchase['discount']; ?>"
                                                            style="max-width: 150px; margin-left: auto;">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right"><strong>Round Off:</strong></td>
                                                    <td class="text-right">
                                                        <div class="input-group" style="max-width: 200px; margin-left: auto;">
                                                            <div class="input-group-prepend">
                                                                <select class="form-control" id="round_off_sign" style="width:70px; border-radius:4px 0 0 4px;">
                                                                    <option value="+">+</option>
                                                                    <option value="-">-</option>
                                                                </select>
                                                            </div>
                                                            <input type="number" step="0.01" min="0" class="form-control text-right" id="round_off_input" value="0" placeholder="0.00">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="table-active">
                                                    <td class="text-right"><strong>Grand Total:</strong></td>
                                                    <td class="text-right"><strong><span id="grand_total">0.00</span></strong></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden fields for submission -->
                            <input type="hidden" name="products_data" id="products_data">
                            <input type="hidden" name="taxable_amount" id="hidden_taxable_amount">
                            <input type="hidden" name="total_tax" id="hidden_total_tax">
                            <input type="hidden" name="grand_total" id="hidden_grand_total">
                            <input type="hidden" name="round_off" id="hidden_round_off">

                            <div class="form-group text-right mt-4">
                                <a href="<?php echo base_url('Admin/Purchase'); ?>" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary" id="update_purchase_btn">Update Purchase</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->load->view($role . '/temp_bottom');
?>

<script type="text/javascript">
    var productCounter = 0;
    var productsArray = [];
    var companyState = <?php echo json_encode($business_settings['company_state'] ?? ''); ?>;
    var isSameState = true;

    $(document).ready(function(e) {
        $('.select_common').select2();

        <?php if ($this->session->flashdata('not')): ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            toastr.error('<?php echo $this->session->flashdata('error'); ?>');
        <?php endif; ?>

        // Initialize vendor state and tax type
        var initialVendorState = $('#vendor_id').find(':selected').data('state');
        if (initialVendorState) {
            isSameState = (initialVendorState == companyState);
            updateTaxTypeDisplay();
        }

        // Load existing products
        loadExistingProducts();
    });

    // Vendor change to determine tax type
    $('#vendor_id').on('change', function() {
        var vendorState = $(this).find(':selected').data('state');
        if (vendorState) {
            isSameState = (vendorState == companyState);
            updateTaxTypeDisplay();

            // Recalculate if products exist
            if (productsArray.length > 0) {
                calculateTotals();
            }
        }
    });

    function updateTaxTypeDisplay() {
        if (isSameState) {
            $('#tax_type').val('GST');
            $('#tax_type_display').val('GST (CGST + SGST)');
            $('#tax_info').text('Intra-state transaction - CGST and SGST will be applied');
        } else {
            $('#tax_type').val('IGST');
            $('#tax_type_display').val('IGST');
            $('#tax_info').text('Inter-state transaction - IGST will be applied');
        }
    }

    // Add product button click
    $('#add_product_btn').on('click', function() {
        var selectedOption = $('#product_dropdown option:selected');

        if (!selectedOption.val()) {
            toastr.error('Please select a product');
            return;
        }

        if (!$('#vendor_id').val()) {
            toastr.error('Please select a vendor first');
            return;
        }

        var productId = selectedOption.val();
        var productName = selectedOption.data('name');
        var uom = selectedOption.data('uom');
        var tax = parseFloat(selectedOption.data('tax'));
        var price = '';

        // Check if product already added
        if (productsArray.find(p => p.id == productId)) {
            toastr.warning('Product already added');
            return;
        }

        productCounter++;

        var row = `
            <tr data-product-id="${productId}" data-row-id="${productCounter}">
                <td class="text-center serial-number">${productCounter}</td>
                <td>${productName} (${uom})</td>
                <td>
                    <input type="number" step="0.01" class="form-control price-input" value="" placeholder="Enter price" data-row-id="${productCounter}">
                </td>
                <td class="text-center">${tax}%</td>
                <td>
                    <input type="number" step="0.01" min="0.01" class="form-control quantity-input" value="1" data-row-id="${productCounter}" required>
                </td>
                <td class="text-right total-amount">0.00</td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm remove-product" data-row-id="${productCounter}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;

        $('#product_tbody').append(row);

        // Add to products array
        productsArray.push({
            id: productId,
            rowId: productCounter,
            name: productName,
            uom: uom,
            price: 0,
            tax: tax,
            quantity: 1,
            total: 0
        });

        $('#product_dropdown').val('').trigger('change');
        calculateTotals();
    });

    // Remove product
    $(document).on('click', '.remove-product', function() {
        var rowId = $(this).data('row-id');

        // Remove from array
        productsArray = productsArray.filter(p => p.rowId != rowId);

        // Remove row
        $(`tr[data-row-id="${rowId}"]`).remove();

        // Renumber rows
        renumberRows();

        // Recalculate
        calculateTotals();
    });

    // Price change
    $(document).on('input', '.price-input', function() {
        var rowId = $(this).data('row-id');
        var newPrice = parseFloat($(this).val()) || 0;

        // Update array
        var product = productsArray.find(p => p.rowId == rowId);
        if (product) {
            product.price = newPrice;
            product.total = newPrice * product.quantity;

            // Update row total
            $(`tr[data-row-id="${rowId}"] .total-amount`).text(product.total.toFixed(2));

            // Recalculate
            calculateTotals();
        }
    });

    // Quantity change
    $(document).on('input', '.quantity-input', function() {
        var rowId = $(this).data('row-id');
        var newQuantity = parseFloat($(this).val()) || 0;

        // Update array
        var product = productsArray.find(p => p.rowId == rowId);
        if (product) {
            product.quantity = newQuantity;
            product.total = product.price * newQuantity;

            // Update row total
            $(`tr[data-row-id="${rowId}"] .total-amount`).text(product.total.toFixed(2));

            // Recalculate
            calculateTotals();
        }
    });

    // Shipping charge and discount changes
    $('#shipping_charge_input, #discount_input, #round_off_input, #round_off_sign').on('input change', function() {
        calculateTotals();
    });

    // Form submission with loader
    $('#edit_purchase_form').on('submit', function(e) {
        if (productsArray.length == 0) {
            e.preventDefault();
            toastr.error('Please add at least one product');
            return false;
        }

        if (!$('#vendor_id').val()) {
            e.preventDefault();
            toastr.error('Please select a vendor');
            return false;
        }

        if (!$('#invoice_no').val()) {
            e.preventDefault();
            toastr.error('Please enter invoice number');
            return false;
        }

        // Show loader and disable button
        var $submitBtn = $('#update_purchase_btn');
        $submitBtn.prop('disabled', true);
        $submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Updating...');

        $('#products_data').val(JSON.stringify(productsArray));
    });

    function loadExistingProducts() {
        <?php foreach ($purchase_details as $index => $detail): ?>
            productCounter++;

            var row = `
                <tr data-product-id="<?php echo $detail['product_id']; ?>" data-row-id="${productCounter}">
                    <td class="text-center serial-number">${productCounter}</td>
                    <td><?php echo $detail['pro_name'] . ' (' . $detail['uom'] . ')'; ?></td>
                    <td>
                        <input type="number" step="0.01" class="form-control price-input" value="<?php echo $detail['amount']; ?>" data-row-id="${productCounter}">
                    </td>
                    <td class="text-center"><?php echo $detail['tax_percentage']; ?>%</td>
                    <td>
                        <input type="number" step="0.01" min="0.01" class="form-control quantity-input" value="<?php echo $detail['quantity']; ?>" data-row-id="${productCounter}" required>
                    </td>
                    <td class="text-right total-amount"><?php echo number_format($detail['line_total'], 2); ?></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm remove-product" data-row-id="${productCounter}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            $('#product_tbody').append(row);

            productsArray.push({
                id: <?php echo $detail['product_id']; ?>,
                rowId: productCounter,
                name: '<?php echo $detail['pro_name']; ?>',
                uom: '<?php echo $detail['uom']; ?>',
                price: parseFloat(<?php echo $detail['amount']; ?>),
                tax: parseFloat(<?php echo $detail['tax_percentage']; ?>),
                quantity: parseFloat(<?php echo $detail['quantity']; ?>),
                total: parseFloat(<?php echo $detail['line_total']; ?>)
            });
        <?php endforeach; ?>

        calculateTotals();
    }

    // Pre-fill round off sign and value from saved data
    var savedRoundOff = parseFloat('<?php echo $purchase['round_off']; ?>') || 0;
    if (savedRoundOff < 0) {
        $('#round_off_sign').val('-');
        $('#round_off_input').val(Math.abs(savedRoundOff));
    } else {
        $('#round_off_sign').val('+');
        $('#round_off_input').val(Math.abs(savedRoundOff));
    }

    function renumberRows() {
        $('#product_tbody tr').each(function(index) {
            $(this).find('.serial-number').text(index + 1);
        });
    }

    function calculateTotals() {
        var taxableAmount = 0;
        var taxBreakdown = {};

        // Calculate taxable amount and group by tax percentage
        productsArray.forEach(function(product) {
            taxableAmount += product.total;

            if (!taxBreakdown[product.tax]) {
                taxBreakdown[product.tax] = 0;
            }
            taxBreakdown[product.tax] += product.total;
        });

        // Calculate tax amounts
        var totalTax = 0;
        var taxHtml = '';

        Object.keys(taxBreakdown).sort().forEach(function(taxPercent) {
            var taxableForThisRate = taxBreakdown[taxPercent];
            var taxAmount = (taxableForThisRate * taxPercent) / 100;
            totalTax += taxAmount;

            if (isSameState) {
                // Show CGST and SGST
                var cgstPercent = taxPercent / 2;
                var cgstAmount = taxAmount / 2;
                var sgstAmount = taxAmount / 2;

                taxHtml += `
                    <tr>
                        <td class="text-right">CGST @ ${cgstPercent}%:</td>
                        <td class="text-right">${cgstAmount.toFixed(2)}</td>
                    </tr>
                    <tr>
                        <td class="text-right">SGST @ ${cgstPercent}%:</td>
                        <td class="text-right">${sgstAmount.toFixed(2)}</td>
                    </tr>
                `;
            } else {
                // Show IGST
                taxHtml += `
                    <tr>
                        <td class="text-right">IGST @ ${taxPercent}%:</td>
                        <td class="text-right">${taxAmount.toFixed(2)}</td>
                    </tr>
                `;
            }
        });

        // Calculate subtotal
        var subtotal = taxableAmount + totalTax;

        // Get shipping charge and discount
        var shippingCharge = parseFloat($('#shipping_charge_input').val()) || 0;
        var discount = parseFloat($('#discount_input').val()) || 0;

        // Calculate total after shipping and discount
        var totalAfterAdditions = subtotal + shippingCharge - discount;

        // Manual round off: read sign and value from inputs
        var roundOffValue = parseFloat($('#round_off_input').val()) || 0;
        var roundOffSign  = $('#round_off_sign').val();
        var roundOff = (roundOffSign === '-') ? -Math.abs(roundOffValue) : Math.abs(roundOffValue);

        // Grand total = subtotal + shipping - discount + roundOff
        var grandTotal = totalAfterAdditions + roundOff;

        // Update display
        $('#taxable_amount').text(taxableAmount.toFixed(2));
        $('#tax_breakdown_tbody').html(taxHtml);
        $('#total_tax_amount').text(totalTax.toFixed(2));
        $('#subtotal_amount').text(subtotal.toFixed(2));
        $('#grand_total').text(grandTotal.toFixed(2));

        // Update hidden fields
        $('#hidden_taxable_amount').val(taxableAmount.toFixed(2));
        $('#hidden_total_tax').val(totalTax.toFixed(2));
        $('#hidden_grand_total').val(grandTotal.toFixed(2));
        $('#hidden_round_off').val(roundOff.toFixed(2));
    }
</script>

<?php
$this->load->view($role . '/temp_footer');
?>