<?php
$this->load->view($role . '/temp_top');
?>

<div class="modal fade" id="purchase_modal"></div>
<div class="modal fade" id="sale_modal"></div>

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
                        <h4 class="card-title mb-4"><b>Product Stock Report</b></h4>
                        <div class="table-responsive">
                            <table class="table table-bordered myTable">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="20%">Product Name</th>
                                        <th width="20%">HSN Code</th>
                                        <th width="15%">Opening Stock</th>
                                        <th width="20%">Current Stock</th>
                                        <th width="20%">Total Sold</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($stocks as $stock):
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $stock['name']; ?></td>
                                            <td><?php echo $stock['hsn_code'] . '-'. $stock['uom']; ?></td>
                                            <td class="text-center">
                                                <?php echo number_format($stock['opening_stock'] ?: 0, 2); ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="javascript:void(0)"
                                                    class="view_purchases text-primary font-weight-bold"
                                                    data-id="<?php echo $stock['id']; ?>"
                                                    data-name="<?php echo htmlspecialchars($stock['name']); ?>"
                                                    title="View Purchase Details">
                                                    <?php echo number_format($stock['current_stock'] ?: 0, 2); ?>
                                                    <i class="fas fa-eye ml-1"></i>
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <a href="javascript:void(0)"
                                                    class="view_sales text-danger font-weight-bold"
                                                    data-id="<?php echo $stock['id']; ?>"
                                                    data-name="<?php echo htmlspecialchars($stock['name']); ?>"
                                                    title="View Sale Details">
                                                    <?php echo number_format($stock['total_sold'], 2); ?>
                                                    <i class="fas fa-dollar-sign ml-1"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                        $i++;
                                    endforeach;
                                    ?>
                                </tbody>
                            </table>
                        </div>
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
    $(document).ready(function(e) {
        <?php if ($this->session->flashdata('not')) { ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>

        // View purchase details
        $(document).on('click', '.view_purchases', function(e) {
            var productId = $(this).data('id');
            var productName = $(this).data('name');

            $.ajax({
                type: 'POST',
                url: '<?php echo base_url('Admin/PS_Report/get_purchase_details'); ?>',
                data: {
                    product_id: productId
                },
                cache: false,
                beforeSend: function() {
                    loadera_show('Loading Purchase Details...');
                },
                success: function(result) {
                    $("#purchase_modal").html(result);
                    $("#purchase_modal").modal('show');
                    loadera_hide();
                },
                error: function(err, sts, xh) {
                    loadera_hide();
                    toastr.error('Failed to load purchase details');
                    console.log(err.responseText);
                }
            });
        });

        // View sale details
        $(document).on('click', '.view_sales', function(e) {
            var productId = $(this).data('id');
            var productName = $(this).data('name');

            $.ajax({
                type: 'POST',
                url: '<?php echo base_url('Admin/PS_Report/get_sale_details'); ?>',
                data: {
                    product_id: productId
                },
                cache: false,
                beforeSend: function() {
                    loadera_show('Loading Sale Details...');
                },
                success: function(result) {
                    $("#sale_modal").html(result);
                    $("#sale_modal").modal('show');
                    loadera_hide();
                },
                error: function(err, sts, xh) {
                    loadera_hide();
                    toastr.error('Failed to load sale details');
                    console.log(err.responseText);
                }
            });
        });
    });
</script>

<?php
$this->load->view($role . '/temp_footer');
?>