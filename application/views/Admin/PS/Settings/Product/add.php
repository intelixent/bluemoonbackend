<style>
    .is-invalid {
        border-color: #dc3545;
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    .select2-container.is-invalid .select2-selection {
        border-color: #dc3545;
    }
</style>
<div class="modal-dialog modal-xl" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Add Product</b></h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form id="add_product_form" class="form-horizontal" method="post" enctype="multipart/form-data">
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="name" placeholder="Name">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>HSN Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="hsn_code" id="hsn_code" placeholder="HSN Code">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Amount <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" name="amount" id="amount" placeholder="Amount">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Tax % <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" name="tax_percentage" id="tax_percentage" placeholder="Tax %">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>UOM <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="uom" id="uom" placeholder="UOM">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Opening Stock <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="opening_stock" id="opening_stock" placeholder="Opening Stock">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Description</label>
                            <textarea class="form-control" name="description" id="description" placeholder="Description" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="add_product_btn" class="btn btn-primary">Add</button>
                <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
            </div>
        </form>
    </div>
</div>