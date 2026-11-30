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
                        <h4 class="card-title mb-4"><b>Edit Sale - <?php echo $sale['sale_no']; ?></b></h4>
                        <form id="edit_sale_form" action="<?php echo base_url('Admin/Sale/update_sale'); ?>" method="post">
                            <input type="hidden" name="sale_id" value="<?php echo $sale['id']; ?>">

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Customer <span class="text-danger">*</span></label>
                                        <select class="form-control select_common" name="customer_id" id="customer_id" required>
                                            <option value="">Select Customer</option>
                                            <?php foreach ($customers as $customer) : ?>
                                                <option value="<?php echo $customer['id']; ?>"
                                                    data-state="<?php echo $customer['state']; ?>"
                                                    <?php echo ($customer['id'] == $sale['customer_id']) ? 'selected' : ''; ?>>
                                                    <?php echo $customer['name']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="sale_date">Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="sale_date" name="sale_date" value="<?php echo $sale['sale_date']; ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label>Tax Type</label>
                                        <input type="text" class="form-control" id="tax_type_display" readonly>
                                        <input type="hidden" name="tax_type" id="tax_type" value="<?php echo $sale['tax_type']; ?>">
                                        <small class="form-text text-muted" id="tax_info"></small>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="invoice_no">Invoice No <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="invoice_no" name="invoice_no" value="<?php echo $sale['invoice_no']; ?>" placeholder="Enter invoice number" required>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="remarks">Remarks</label>
                                        <textarea class="form-control" id="remarks" name="remarks" rows="2"
                                            placeholder="Enter remarks (optional)"><?php echo $sale['remarks']; ?></textarea>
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
                                                <button type="button" class="btn btn-primary" id="select_product_btn">Add Product</button>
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
                                                    <input type="number" step="0.01" class="form-control text-right" id="shipping_charge_input" name="shipping_charge" value="<?php echo $sale['shipping_charge']; ?>" style="max-width: 150px; margin-left: auto;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-right"><strong>Discount:</strong></td>
                                                <td class="text-right">
                                                    <input type="number" step="0.01" class="form-control text-right" id="discount_input" name="discount" value="<?php echo isset($sale['discount']) ? $sale['discount'] : 0; ?>" style="max-width: 150px; margin-left: auto;">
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
                            <input type="hidden" name="discount" id="hidden_discount">

                            <div class="form-group text-right mt-4">
                                <a href="<?php echo base_url('Admin/Sale'); ?>" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary" id="update_sale_btn">Update Sale</button>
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

<!-- Change Batch Modal -->
<div class="modal fade" id="changeBatchModal" tabindex="-1" role="dialog" aria-labelledby="changeBatchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changeBatchModalLabel">Change Batch</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p><strong>Product:</strong> <span id="change_modal_product_name"></span></p>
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
                        <tbody id="change_batch_tbody">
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
    var changingRowId = null;

    $(document).ready(function(e) {
        $(".select_common").select2();

        <?php if ($this->session->flashdata('not')) { ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>

        <?php if ($this->session->flashdata('error')) { ?>
            toastr.error('<?php echo $this->session->flashdata('error'); ?>');
        <?php } ?>

        // Initialize customer state and tax type
        var initialCustomerState = $('#customer_id').find(':selected').data('state');
        if (initialCustomerState) {
            isSameState = (initialCustomerState == companyState);
            updateTaxTypeDisplay();
        }

        var savedRoundOff = parseFloat('<?php echo $sale['round_off']; ?>') || 0;
        if (savedRoundOff < 0) {
            $('#round_off_sign').val('-');
            $('#round_off_input').val(Math.abs(savedRoundOff));
        } else {
            $('#round_off_sign').val('+');
            $('#round_off_input').val(Math.abs(savedRoundOff));
        }

        // Load existing sale details
        loadExistingSaleDetails();

        // Trigger customer change to set tax type
        $('#customer_id').trigger('change');

        // Customer change to determine tax type
        $('#customer_id').on('change', function() {
            var customerState = $(this).find(':selected').data('state');
            if (customerState) {
                isSameState = (customerState == companyState);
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

            changingRowId = null; // Reset changing row ID
            loadBatches(selectedProduct.id, selectedProduct.name);
        });

        // Remove product
        $(document).on('click', '.remove-product', function() {
            var rowId = $(this).data('row-id');
            productsArray = productsArray.filter(p => p.rowId !== rowId);
            $(`tr[data-row-id="${rowId}"]`).remove();
            renumberRows();
            calculateTotals();
        });

        // Change batch
        $(document).on('click', '.change-batch', function() {
            changingRowId = $(this).data('row-id');
            var product = productsArray.find(p => p.rowId === changingRowId);

            if (product) {
                selectedProduct = {
                    id: product.id,
                    name: product.name,
                    uom: product.uom,
                    price: product.price,
                    tax: product.tax
                };

                loadBatchesForChange(product.id, product.name);
            }
        });

        // Price change
        $(document).on('input', '.price-input', function() {
            var rowId = $(this).data('row-id');
            var newPrice = parseFloat($(this).val()) || 0;
            var product = productsArray.find(p => p.rowId === rowId);
            if (product) {
                product.price = newPrice;
                product.total = newPrice * product.quantity;
                $(`tr[data-row-id="${rowId}"] .total-amount`).text(product.total.toFixed(2));
                calculateTotals();
            }
        });

        // Incentive change
        $(document).on('input', '.incentive-input', function() {
            var rowId = $(this).data('row-id');
            var newIncentive = parseFloat($(this).val()) || 0;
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

            var product = productsArray.find(p => p.rowId === rowId);
            if (product) {
                product.quantity = newQuantity;
                product.total = product.price * newQuantity;
                $(`tr[data-row-id="${rowId}"] .total-amount`).text(product.total.toFixed(2));
                calculateTotals();
            }
        });

        // Shipping charge and discount changes
        $('#shipping_charge_input, #discount_input, #round_off_input, #round_off_sign').on('input change', function() {
            calculateTotals();
        });

        // Form submission
        $('#edit_sale_form').on('submit', function(e) {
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

            var $submitBtn = $('#update_sale_btn');
            $submitBtn.prop('disabled', true);
            $submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Updating...');

            $('#products_data').val(JSON.stringify(productsArray));
        });
    });

    function loadExistingSaleDetails() {
        <?php foreach ($sale_details as $index => $detail) : ?>
            productCounter++;

            var availableQty = <?php echo $detail['quantity']; ?>; // Will be validated on server

            var row = `
                <tr data-product-id="<?php echo $detail['product_id']; ?>" data-batch-id="<?php echo $detail['batch_id']; ?>" data-row-id="${productCounter}">
                    <td class="text-center serial-number">${productCounter}</td>
                    <td><?php echo $detail['pro_name']; ?> (<?php echo $detail['uom']; ?>)</td>
                    <td>
                        <?php echo $detail['batch_no']; ?>
                        <button type="button" class="btn btn-sm btn-link change-batch" data-row-id="${productCounter}" title="Change Batch">
                            <i class="fas fa-exchange-alt"></i>
                        </button>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control price-input" value="<?php echo $detail['amount']; ?>" data-row-id="${productCounter}">
                    </td>
                    <td class="text-center tax-display" data-tax="<?php echo $detail['tax_percentage']; ?>"><?php echo $detail['tax_percentage']; ?>%</td>
                    <td>
                        <input type="number" step="0.01" class="form-control incentive-input" value="<?php echo $detail['employee_incentive_amount']; ?>" data-row-id="${productCounter}">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0.01" max="${availableQty}" class="form-control quantity-input" value="<?php echo $detail['quantity']; ?>" data-row-id="${productCounter}" required>
                    </td>
                    <td class="text-right total-amount"><?php echo $detail['line_total']; ?></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm remove-product" data-row-id="${productCounter}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            $('#product_tbody').append(row);

            productsArray.push({
                id: '<?php echo $detail['product_id']; ?>',
                batch_id: '<?php echo $detail['batch_id']; ?>',
                batch_no: '<?php echo $detail['batch_no']; ?>',
                rowId: productCounter,
                name: '<?php echo addslashes($detail['pro_name']); ?>',
                uom: '<?php echo $detail['uom']; ?>',
                price: parseFloat('<?php echo $detail['amount']; ?>'),
                tax: parseFloat('<?php echo $detail['tax_percentage']; ?>'),
                incentive: parseFloat('<?php echo $detail['employee_incentive_amount']; ?>'),
                quantity: parseFloat('<?php echo $detail['quantity']; ?>'),
                available_qty: availableQty,
                total: parseFloat('<?php echo $detail['line_total']; ?>')
            });
        <?php endforeach; ?>

        calculateTotals();
    }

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

    function loadBatchesForChange(productId, productName) {
        $('#change_modal_product_name').text(productName);
        $('#change_batch_tbody').html('<tr><td colspan="4" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>');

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
                                    <button type="button" class="btn btn-sm btn-success change-to-batch-btn" 
                                        data-batch-id="${batch.purchase_id}"
                                        data-batch-no="${batch.batch_no}"
                                        data-available-qty="${batch.available_quantity}">
                                        Change to This
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                    $('#change_batch_tbody').html(html);
                } else {
                    $('#change_batch_tbody').html('<tr><td colspan="4" class="text-center text-danger">No batches available with stock</td></tr>');
                }

                $('#changeBatchModal').modal('show');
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
            $('#batchModal').modal('hide');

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
                <td>
                    ${batchNo}
                    <button type="button" class="btn btn-sm btn-link change-batch" data-row-id="${productCounter}" title="Change Batch">
                        <i class="fas fa-exchange-alt"></i>
                    </button>
                </td>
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

        $('#product_dropdown').val('').trigger('change');
        $('#batchModal').modal('hide');
        toastr.success('Product added successfully');
        renumberRows();
        calculateTotals();
    });

    $(document).on('click', '.change-to-batch-btn', function() {
        var batchId = $(this).data('batch-id');
        var batchNo = $(this).data('batch-no');
        var availableQty = parseFloat($(this).data('available-qty'));

        var product = productsArray.find(p => p.rowId === changingRowId);

        if (product) {
            // Update product in array
            product.batch_id = batchId;
            product.batch_no = batchNo;
            product.available_qty = availableQty;

            // Update the row
            var $row = $(`tr[data-row-id="${changingRowId}"]`);
            $row.attr('data-batch-id', batchId);
            $row.find('td:eq(2)').html(`
                ${batchNo}
                <button type="button" class="btn btn-sm btn-link change-batch" data-row-id="${changingRowId}" title="Change Batch">
                    <i class="fas fa-exchange-alt"></i>
                </button>
            `);
            $row.find('.quantity-input').attr('max', availableQty);

            // Check if quantity needs adjustment
            if (product.quantity > availableQty) {
                product.quantity = availableQty;
                $row.find('.quantity-input').val(availableQty);
                product.total = product.price * availableQty;
                $row.find('.total-amount').text(product.total.toFixed(2));
                calculateTotals();
            }

            toastr.success('Batch changed successfully');
        }

        $('#changeBatchModal').modal('hide');
    });

    function renumberRows() {
        $('#product_tbody tr').each(function(index) {
            $(this).find('.serial-number').text(index + 1);
        });
    }

    function calculateTotals() {
        var taxableAmount = 0;
        var taxBreakdown = {};

        productsArray.forEach(function(product) {
            taxableAmount += product.total;

            if (!taxBreakdown[product.tax]) {
                taxBreakdown[product.tax] = 0;
            }
            taxBreakdown[product.tax] += product.total;
        });

        var totalTax = 0;
        var taxHtml = '';

        Object.keys(taxBreakdown).sort().forEach(function(taxPercent) {
            var taxableForThisRate = taxBreakdown[taxPercent];
            var taxAmount = (taxableForThisRate * taxPercent) / 100;
            totalTax += taxAmount;

            if (isSameState) {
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
                taxHtml += `
                    <tr>
                        <td class="text-right">IGST @ ${taxPercent}%:</td>
                        <td class="text-right">${taxAmount.toFixed(2)}</td>
                    </tr>
                `;
            }
        });

        var subtotal = taxableAmount + totalTax;

        // Get shipping charge and discount
        var shippingCharge = parseFloat($('#shipping_charge_input').val()) || 0;
        var discount = parseFloat($('#discount_input').val()) || 0;

        // Calculate total after shipping and discount
        var totalAfterAdditions = subtotal + shippingCharge - discount;

        // Calculate round off
        var roundOffValue = parseFloat($('#round_off_input').val()) || 0;
        var roundOffSign = $('#round_off_sign').val();
        var roundOff = (roundOffSign === '-') ? -Math.abs(roundOffValue) : Math.abs(roundOffValue);

        var grandTotal = totalAfterAdditions + roundOff;

        $('#taxable_amount').text(taxableAmount.toFixed(2));
        $('#tax_breakdown_tbody').html(taxHtml);
        $('#total_tax_amount').text(totalTax.toFixed(2));
        $('#subtotal_amount').text(subtotal.toFixed(2));
        $('#grand_total').text(grandTotal.toFixed(2));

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