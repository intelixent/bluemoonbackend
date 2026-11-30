

<?php 

	$this->load->view($role.'/temp_top');

	?>

    

     <div class="modal  fade" id="view_modal">

     </div>

    

            

                <div class="page-content">

                    <div class="container-fluid">



                        <!-- start page title -->

                        <div class="row">

                            <div class="col-12">

                                <div class="page-title-box d-flex align-items-center justify-content-between">

                                    <h4 class="mb-0"><?php echo $page_title;?></h4>



                                    <div class="page-title-right">

                                        <ol class="breadcrumb m-0">

                                            <li class="breadcrumb-item"><a href="javascript: void(0);"><?php echo appname;?></a></li>

                                            <li class="breadcrumb-item active"><?php echo $page_title;?></li>

                                        </ol>

                                    </div>





                                </div>

                            </div>

                        </div>

                        

                        

                        <div class="row">

                            <div class="col-12">

                                <div class="card">

                                    <div class="card-body">

                                        

            <form method="post" class="get_consumption" name="get_consumption">

                                    <div class="row">

                        <div class="col-lg-2" id="custom_div">

                  <label class="control-label mt-3">Month</label>

                  

                <?php

				$months = array(1 => 'Jan.', 2 => 'Feb.', 3 => 'Mar.', 4 => 'Apr.', 5 => 'May', 6 => 'Jun.', 7 => 'Jul.', 8 => 'Aug.', 9 => 'Sep.', 10 => 'Oct.', 11 => 'Nov.', 12 => 'Dec.');



?>  

                  <select class="form-control select_common" name="month" id="month" >

                  <?php foreach($months as $key=>$month) : ?>

                            <option value="<?php echo $key;?>"><?php echo $month;?></option>

                        <?php endforeach;?>  

                          </select>

                </div>

                        

                        <div class="col-lg-2">

                  <label class="control-label mt-3">Year</label>

                           <select class="form-select select_common" id="year" name="year">
                                        <option value="">Select Year</option>
                                        <?php foreach ($years as $year): ?>
                                            <option value="<?= $year['year'] ?>"><?= $year['year'] ?></option>
                                        <?php endforeach; ?>
                                    </select>

                </div>



                <div class="col-lg-5">



                <div class="form-group">

                    <label class="control-label mt-3">Choose Site</label>

                    <select class="select_common site" name="site_id" id="site_id" style="width:100%">

                    <option value="">Choose Site</option>

                      <?php 

		  foreach($list_active_sites as $site_master_1):

		  ?>

                      <option value="<?php echo $site_master_1['site_id'];?>"><?php echo $site_master_1['site_name']?></option>

                      <?php endforeach;?>

                    </select>

                  </div>

                </div>

                

             

                

              

                <div class="col-lg-2 ">

                <div  class="mt-5">

                <button type="submit" class="btn btn-info" style="float:right">GO</button>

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

	$this->load->view($role.'/temp_bottom');

	?>

<script type="text/javascript">

$(document).ready(function(e) {

	

	$(".select_common").select2();

	

	 $('.datepicker').bootstrapMaterialDatePicker({ weekStart: 0, time: false });



	<?php 

if($this->session->flashdata('not'))

{

?>

toastr.info('<?php echo $this->session->flashdata('not');?>');

<?php }?> 





$(document).on('submit','.get_consumption',function(e)

{

    e.preventDefault();

var data=$(this).serialize();	

	$.ajax({

				type :'POST',

				url:"<?php echo base_url();?>Admin/Site/get_consumption",

				cache:false,

				data:data,

				//dataType:"json",

				beforeSend: function()

				{

					loadera_show('Loading...');

				},

				success: function(result)

				{

					$(".view_html_div").html(result);

					//$(".myTable_1").dataTable();

					loadera_hide();

				},

				error:function(err,sts,xh)

				{

					console.log(err.responseText);

				}

			});

});



$(document).on('click','.print_div',function(e)

{



$('.view_html_div').printThis({

//header: "<h1 align='center'>Hi-Tech Arai Private Limited</h1>",



});

});





$(document).on('click','.consumption_delete',function(e)

 {

	

	 var consu_id=$(this).data('consu_id');

     var pro_id=$(this).data('pro_id');

	  

	  Swal.fire({

          title: "Are you sure ? You Want to Delete",

		  type: "warning",

		  showCancelButton: !0,

		  reverseButtons: !0,

        }).then((willDelete) => {

			

			 if (willDelete.value==true) {

				 $.ajax({

				type :'POST',

				url:"<?php echo base_url();?>Admin/Site/consumption_delete",

				cache:false,

				data:{"consu_id":consu_id,"pro_id":pro_id},

				dataType:"json",

				beforeSend: function()

				{

					loadera_show('Loading...');

				},

				success: function(data)

				{

                    toastr.info(data.message);

                    $(".get_consumption").submit();

				},

				error:function(err,sts,xh)

				{

					console.log(err.responseText);

				}

			});

			

			 }

			 

            });

 });





 



 $(document).on('click', '.consumption_update', function(e) {
    var consu_id = $(this).data('consu_id');
    var pro_id   = $(this).data('pro_id');
    var qty      = $(".c_qty_" + consu_id + "_" + pro_id).val();

    // ── Read treatment from the treatment input field, not data-attribute ──
    var treatment = $(".c_treatment_" + consu_id + "_" + pro_id).val();

    Swal.fire({
        title: "Are you sure ? You Want to Update Quantity",
        type: "success",
        showCancelButton: !0,
        reverseButtons: !0,
    }).then((willDelete) => {
        if (willDelete.value == true) {
            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>Admin/Site/consumption_update",
                cache: false,
                data: {"consu_id": consu_id, "pro_id": pro_id, "qty": qty, "treatment": treatment},
                dataType: "json",
                beforeSend: function() { loadera_show('Loading...'); },
                success: function(data) {
                    toastr.info(data.message);
                    $(".get_consumption").submit();
                },
                error: function(err, sts, xh) { console.log(err.responseText); }
            });
        }
    });
});





 



 $(document).on('submit','.cons_close',function(e)

{

    e.preventDefault();

var data=$(this).serialize();	

	$.ajax({

				type :'POST',

				url:"<?php echo base_url();?>Admin/Site/close_consumption",

				cache:false,

				data:data,

				dataType:"json",

				beforeSend: function()

				{

					loadera_show('Loading...');

				},

				success: function(result)

				{

					toastr.info("Consumption Approved and Closed");

                    $(".get_consumption").submit(); // reload table

					loadera_hide();

				},

				error:function(err,sts,xh)

				{

					console.log(err.responseText);

				}

			});

});



$(document).on('click', '.reopen_consumption', function(e) {
    var site_id = $(this).data('site_id');
    var month = $(this).data('month');
    var year = $(this).data('year');

    Swal.fire({
        title: "Are you sure ? You want to Reopen this Consumption",
		text: "This will allow editing again for Site (" + month + "/" + year + ")",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, Reopen",
        cancelButtonText: "Cancel",
        reverseButtons: true
    }).then((result) => {
        if (result.value === true) {
            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>Admin/Site/reopen_consumption",
                data: {site_id: site_id, con_month: month, con_year: year},
                dataType: "json",
                beforeSend: function() {
                    loadera_show('Reopening...');
                },
                success: function(data) {
                    toastr.success(data.message);
                    $(".get_consumption").submit(); // reload table
                    loadera_hide();
                },
                error: function(err) {
                    console.log(err.responseText);
                    loadera_hide();
                }
            });
        }
    });
});




	

});

</script>

    <?php 

	$this->load->view($role.'/temp_footer');

	?>