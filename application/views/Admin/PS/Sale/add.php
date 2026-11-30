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
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Bluemoon</a></li>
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
                        <h4 class="card-title mb-4"><b>Add Sale</b></h4>
                        <form id="add_sale_form" action="<?php echo base_url('Admin/Sale/store_sale'); ?>" method="post">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Customer <span class="text-danger">*</span></label>
                                        <select class="form-control select_common" name="customer_id" id="customer_id" required>
                                            <option value="">Select Customer</option>
                                            <?php foreach ($customers as $customer) : ?>
                                                <option value="<?php echo $customer['id']; ?>" data-state="<?php echo $customer['state']; ?>">
                                                    <?php echo $customer['name']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="sale_date">Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="sale_date" name="sale_date" value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label>Tax Type</label>
                                        <input type="text" class="form-control" id="tax_type_display" readonly>
                                        <input type="hidden" name="tax_type" id="tax_type" value="GST">
                                        <small class="form-text text-muted" id="tax_info"></small>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="invoice_no">Invoice No <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="invoice_no" name="invoice_no" placeholder="Enter invoice number" required>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="remarks">Remarks</label>
                                        <textarea class="form-control" id="remarks" name="remarks" rows="2" placeholder="Enter remarks (optional)"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Select Product <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <select class="form-control select_common" id="product_dropdown" style="width:80%">
                                                <option value="">Select Product</option>
                                                <?php foreach ($products as $product) : ?>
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
                                                <button type="button" class="btn btn-primary" id="select_product_btn">Select</button>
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
                                                    <th width="20%">Product</th>
                                                    <th width="12%">Batch</th>
                                                    <th width="10%">Price</th>
                                                    <th width="8%">Tax %</th>
                                                    <th width="10%">Incentive</th>
                                                    <th width="10%">Quantity</th>
                                                    <th width="15%">Total</th>
                                                    <th width="5%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="product_tbody">
                                                <!-- Products will be added here dynamically -->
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
                                            <tbody id="tax_breakdown_tbody">
                                                <!-- Tax breakdown will be added here -->
                                            </tbody>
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
                                                    <input type="number" step="0.01" class="form-control text-right" id="shipping_charge_input" name="shipping_charge" value="0" style="max-width: 150px; margin-left: auto;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-right"><strong>Discount:</strong></td>
                                                <td class="text-right">
                                                    <input type="number" step="0.01" class="form-control text-right" id="discount_input" name="discount" value="0" style="max-width: 150px; margin-left: auto;">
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
                                                        <input type="number" step="0.01" min="0" class="form-control text-right" id="round_off_input" name="round_off_input" value="0" placeholder="0.00">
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
                            <input type="hidden" name="discount" id="hidden_discount">

                            <div class="form-group text-right mt-4">
                                <a href="<?php echo base_url('Admin/Sale'); ?>" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary" id="save_sale_btn">Save Sale</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Batch Selection Modal -->
<div class="modal fade" id="batchModal" tabindex="-1" role="dialog" aria-labelledby="batchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="batchModalLabel">Select Batch</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p><strong>Product:</strong> <span id="modal_product_name"></span></p>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Batch No</th>
                                <th>Purchase Date</th>
                                <th>Available Qty</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="batch_tbody">
                            <!-- Batches will be loaded here -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
    var companyState = '<?php echo $business_settings['company_state'] ?? ''; ?>';
    var isSameState = true;
    var selectedProduct = null;

    $(document).ready(function(e) {
        $(".select_common").select2();

        <?php if ($this->session->flashdata('not')) { ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>

        <?php if ($this->session->flashdata('error')) { ?>
            toastr.error('<?php echo $this->session->flashdata('error'); ?>');
        <?php } ?>

        // Customer change to determine tax type
        $('#customer_id').on('change', function() {
            var customerState = $(this).find(':selected').data('state');

            if (customerState && companyState) {
                isSameState = (customerState == companyState);

                if (isSameState) {
                    $('#tax_type').val('GST');
                    $('#tax_type_display').val('GST (CGST + SGST)');
                    $('#tax_info').text('Intra-state transaction - CGST and SGST will be applied');
                } else {
                    $('#tax_type').val('IGST');
                    $('#tax_type_display').val('IGST');
                    $('#tax_info').text('Inter-state transaction - IGST will be applied');
                }

                // Recalculate if products exist
                if (productsArray.length > 0) {
                    calculateTotals();
                }
            }
        });

        // Select product button - show batch modal
        $('#select_product_btn').on('click', function() {
            var selectedOption = $('#product_dropdown option:selected');

            if (!selectedOption.val()) {
                toastr.error('Please select a product');
                return;
            }

            if (!$('#customer_id').val()) {
                toastr.error('Please select a customer first');
                return;
            }

            selectedProduct = {
                id: selectedOption.val(),
                name: selectedOption.data('name'),
                uom: selectedOption.data('uom'),
                price: parseFloat(selectedOption.data('price')),
                tax: parseFloat(selectedOption.data('tax'))
            };

            // Load batches for this product
            loadBatches(selectedProduct.id, selectedProduct.name);
        });

        // Remove product
        $(document).on('click', '.remove-product', function() {
            var rowId = $(this).data('row-id');

            // Remove from array
            productsArray = productsArray.filter(p => p.rowId !== rowId);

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
            var product = productsArray.find(p => p.rowId === rowId);
            if (product) {
                product.price = newPrice;
                product.total = newPrice * product.quantity;

                // Update row total
                $(`tr[data-row-id="${rowId}"] .total-amount`).text(product.total.toFixed(2));

                // Recalculate
                calculateTotals();
            }
        });

        // Incentive change
        $(document).on('input', '.incentive-input', function() {
            var rowId = $(this).data('row-id');
            var newIncentive = parseFloat($(this).val()) || 0;

            // Update array
            var product = productsArray.find(p => p.rowId === rowId);
            if (product) {
                product.incentive = newIncentive;
            }
        });

        // Quantity change
        $(document).on('input', '.quantity-input', function() {
            var rowId = $(this).data('row-id');
            var newQuantity = parseFloat($(this).val()) || 0;
            var maxQuantity = parseFloat($(this).attr('max')) || 0;

            if (newQuantity > maxQuantity) {
                toastr.error('Quantity exceeds available stock (' + maxQuantity + ')');
                $(this).val(maxQuantity);
                newQuantity = maxQuantity;
            }

            // Update array
            var product = productsArray.find(p => p.rowId === rowId);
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
        $('#add_sale_form').on('submit', function(e) {
            if (productsArray.length === 0) {
                e.preventDefault();
                toastr.error('Please add at least one product');
                return false;
            }

            if (!$('#customer_id').val()) {
                e.preventDefault();
                toastr.error('Please select a customer');
                return false;
            }

            // Show loader and disable button
            var $submitBtn = $('#save_sale_btn');
            $submitBtn.prop('disabled', true);
            $submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Saving...');

            $('#products_data').val(JSON.stringify(productsArray));
        });
    });

    function loadBatches(productId, productName) {
        $('#modal_product_name').text(productName);
        $('#batch_tbody').html('<tr><td colspan="4" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>');

        $.ajax({
            url: '<?php echo base_url('Admin/Sale/get_product_batches'); ?>',
            type: 'POST',
            data: {
                product_id: productId
            },
            dataType: 'json',
            success: function(response) {
                if (response.length > 0) {
                    var html = '';
                    response.forEach(function(batch) {
                        html += `
                            <tr>
                                <td>${batch.batch_no}</td>
                                <td>${batch.purchase_date}</td>
                                <td>${parseFloat(batch.available_quantity).toFixed(2)}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary select-batch-btn" 
                                        data-batch-id="${batch.purchase_id}"
                                        data-batch-no="${batch.batch_no}"
                                        data-available-qty="${batch.available_quantity}">
                                        Select
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                    $('#batch_tbody').html(html);
                } else {
                    $('#batch_tbody').html('<tr><td colspan="4" class="text-center text-danger">No batches available with stock</td></tr>');
                }

                $('#batchModal').modal('show');
            },
            error: function() {
                toastr.error('Failed to load batches');
            }
        });
    }

    $(document).on('click', '.select-batch-btn', function() {
        var batchId = $(this).data('batch-id');
        var batchNo = $(this).data('batch-no');
        var availableQty = parseFloat($(this).data('available-qty'));

        // Check if this product-batch combination already exists
        var existingProduct = productsArray.find(p =>
            p.id === selectedProduct.id && p.batch_id === batchId
        );

        if (existingProduct) {
            // Close modal
            $('#batchModal').modal('hide');

            // Show simple alert
            Swal.fire({
                title: 'Already Added',
                text: 'This batch is already added for this product.',
                type: 'warning',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6'
            });

            return;
        }

        // If not exists, add new row
        productCounter++;

        var row = `
            <tr data-product-id="${selectedProduct.id}" data-batch-id="${batchId}" data-row-id="${productCounter}">
                <td class="text-center serial-number">${productCounter}</td>
                <td>${selectedProduct.name} (${selectedProduct.uom})</td>
                <td>${batchNo}</td>
                <td>
                    <input type="number" step="0.01" class="form-control price-input" value="${selectedProduct.price.toFixed(2)}" data-row-id="${productCounter}">
                </td>
                <td class="text-center tax-display" data-tax="${selectedProduct.tax}">${selectedProduct.tax}%</td>
                <td>
                    <input type="number" step="0.01" class="form-control incentive-input" value="0" data-row-id="${productCounter}">
                </td>
                <td>
                    <input type="number" step="0.01" min="0.01" max="${availableQty}" class="form-control quantity-input" value="1" data-row-id="${productCounter}" required>
                </td>
                <td class="text-right total-amount">${selectedProduct.price.toFixed(2)}</td>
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
            id: selectedProduct.id,
            batch_id: batchId,
            batch_no: batchNo,
            rowId: productCounter,
            name: selectedProduct.name,
            uom: selectedProduct.uom,
            price: selectedProduct.price,
            tax: selectedProduct.tax,
            incentive: 0,
            quantity: 1,
            available_qty: availableQty,
            total: selectedProduct.price
        });

        // Reset dropdown
        $('#product_dropdown').val('').trigger('change');

        // Close modal
        $('#batchModal').modal('hide');

        // Show success message
        toastr.success('Product added successfully');

        // Recalculate
        calculateTotals();
    });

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
        var roundOffSign = $('#round_off_sign').val();
        var roundOff = (roundOffSign === '-') ? -Math.abs(roundOffValue) : Math.abs(roundOffValue);

        // Grand total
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
        $('#hidden_discount').val(discount.toFixed(2));
    }
</script>

<?php
$this->load->view($role . '/temp_footer');
?>