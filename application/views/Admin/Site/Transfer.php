<?php
$this->load->view($role . '/temp_top');
?>

<div class="modal  fade" id="view_modal">
</div>


<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0"><?php echo $page_title; ?></h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);"><?php echo appname; ?></a></li>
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

                        <form method="post" class="get_transfer_list" name="get_transfer_list">
                            <div class="row">


                                <div class="col-lg-4">

                                    <div class="form-group">
                                        <label class="control-label">Choose From Site </label>
                                        <select class="select_common " name="from_site_id" id="from_site_id" style="width:100%">
                                            <option value="">Choose From Site</option>
                                            <?php
                                            foreach ($list_active_sites as $site_master_1) :
                                            ?>
                                                <option value="<?php echo $site_master_1['site_id']; ?>"><?php echo $site_master_1['site_name'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-4">

                                    <div class="form-group">
                                        <label class="control-label ">Choose To Site </label>
                                        <select class="select_common" name="to_site_id" id="to_site_id" style="width:100%">
                                            <option value="">Choose To Site</option>
                                            <?php
                                            foreach ($list_active_sites as $site_master_1) :
                                            ?>
                                                <option value="<?php echo $site_master_1['site_id']; ?>"><?php echo $site_master_1['site_name'] ?></option>
                                            <?php endforeach; ?>
                                            <option value="0">WAREHOUSE</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label class="control-label ">Transfer Date</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" id="transfer_date" name="transfer_date" placeholder="Transfer Date" value="<?php echo date('Y-m-d'); ?>" style="border-color:black">
                                        </div>
                                    </div>
                                </div>




                                <div class="col-lg-2 ">
                                    <div class="mt-4">
                                        <button type="submit" class="btn btn-block btn-info" style="float:right">GO</button>
                                    </div>
                                </div>


                            </div>
                        </form>



                    </div>
                </div>
            </div>
        </div>


        <div class="row ">
            <div class="col-sm-12 view_html_div">
            </div>



        </div>


    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->




<?php
$this->load->view($role . '/temp_bottom');
?>
<script type="text/javascript">
    $(document).ready(function(e) {

        $(".select_common").select2();

        $('.datepicker').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });

        <?php
        if ($this->session->flashdata('not')) {
        ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>


        $(document).on('submit', '.get_transfer_list', function(e) {
            e.preventDefault();
            var data = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>Admin/Site/get_transfer_list",
                cache: false,
                data: data,
                //dataType:"json",
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {
                    $(".view_html_div").html(result);
                    $(".select_common_1").select2();
                    //$(".myTable_1").dataTable();
                    loadera_hide();
                },
                error: function(err, sts, xh) {
                    console.log(err.responseText);
                }
            });
        });



        $(document).on('click', '.add_to_transfer_list', function(e) {

            var pro_id = $("#choose_product").val();

            if (pro_id != "")
                add_product_row(pro_id);

        });

        $(document).on('submit', '.put_transfer_list', function(e) {
            e.preventDefault();
            var data = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>Admin/Site/put_transfer_list",
                cache: false,
                data: data,
                dataType: "json",
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {

                    loadera_hide();

                    location.reload(-1);


                },
                error: function(err, sts, xh) {
                    console.log(err.responseText);
                }
            });
        });


    });


    function add_product_row(pro_id) {

        //Get item addition method
        var item_addtn_method = 0;
        var add_via_ajax = true;

        if ($('#item_addition_method').length) {
            item_addtn_method = $('#item_addition_method').val();
        }

        if (item_addtn_method == 0) {
            add_via_ajax = true;
        } else {

            //Search for variation id in each row of pos table
            $('#purchase_table tbody').find('tr').each(function() {

                var row_v_id = $(this).find('.transfer_pro_id').val();


                if (row_v_id == pro_id) {
                    alert("Selected Product Already in Transfer List");
                    add_via_ajax = false;
                    /* qty_element = $(this).find('.transfer_qunatity');
			   var qty = parseInt(qty_element.val());
               qty_element.val(qty + 1);
			   qty_element.change();*/

                }
            });
        }

        if (add_via_ajax) {

            var product_row = $('input#product_row_count').val();

            var transfer_from_site_id = $("#transfer_from_site_id").val();

            $.ajax({
                method: "GET",
                url: "<?php echo base_url(); ?>Admin/Site/add_transfer_product?pro_id=" + pro_id,
                data: {
                    product_row: product_row,
                    transfer_from_site_id: transfer_from_site_id
                },
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {

                    $('table#purchase_table tbody').append(result).find('.transfer_qunatity').focus();
                    //increment row count
                    $('input#product_row_count').val(parseInt(product_row) + 1);
                    enable_transfer_btn();
                    //var this_row = $('table#pos_table tbody').find("tr").last();
                    //purchase_each_row(this_row);
                    //purchase_total_row();
                    //$('input#search_product').focus().select();
                    loadera_hide();


                }
            });



        }

    }

    $(document).on('click', '.remove_pro', function(e) {
        var product_row = $('input#product_row_count').val();
        $(this).parents('tr').remove();
        if (product_row > 0) {
            $('input#product_row_count').val(parseInt(product_row) - 1);


        }

        enable_transfer_btn()
    });

    function enable_transfer_btn() {
        var up_product_row = $('input#product_row_count').val()

        if (up_product_row > 0) {
            $(".transfer_btn").removeClass('d-none');
        } else {
            $(".transfer_btn").addClass('d-none');
        }
    }
</script>
<?php
$this->load->view($role . '/temp_footer');
?>