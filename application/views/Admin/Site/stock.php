<style type="text/css">
  .atn_table th:nth-child(2),
.atn_table td:nth-child(2) {
  position: sticky;
  left: 0;
  background-color: #ad6c80;
  color: #fff;
}
.table-bordered td, .table-bordered th {
    border: 1px solid #000000 !important;
}
 </style>
<?php 
	$this->load->view($role.'/temp_top');
	?>
     
      <div class="modal  fade" id="view_modal">
     </div>

     <div class="modal  fade" id="add_modal">
  
            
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
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Bluemoon</a></li>
                                            <li class="breadcrumb-item active"><?php echo $page_title;?></li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        

                        <form method="get" class="get_atn_reports" method="post"> 
            <div class="row">
      <div class="col-lg-12">
                  <div class="card">
          
            <div class="my_style card-body">
                   <h4 class="card-title mb-4"><b>Stock Report</b></h4>
              <div class="row">
              
             
                <div class="col-sm-6 ">
                  <div class="form-group">
                    <label>Choose Site</label>
                    <select class="select_common site" name="site_id" id="site_id" style="width:100%">
                    <option value="">Choose Site</option>
                      <?php 
		  foreach($list_active_sites as $site_master_1):
		  ?>
                      <option value="<?php echo $site_master_1['site_id'];?>"><?php echo $site_master_1['site_name'];?></option>
                      <?php endforeach;?>
                    </select>
                  </div>
                </div>
                        
                        
                        
                        
                      </div>
           
                  </div>
          <div class="card-footer text-muted">
                    <button type="submit" class="btn btn-info sub_rep" name="sub_rep" style="float:right">GO</button>
                  </div>
        </div>
              </div>
    </div>
     </form>


     <div class="view_html_div">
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
    $('.date_timepicker').bootstrapMaterialDatePicker({ format : 'YYYY-MM-DD HH:mm',weekStart: 0, time: true });
	<?php 
if($this->session->flashdata('not'))
{
?>
toastr.info('<?php echo $this->session->flashdata('not');?>');
<?php }?> 

});




$(document).on('change','.site',function(e)
{
  
	 var site_id=$(this).val();
	 
	 $.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Site/product_stock_list",
				cache:false,
				data:{"site_id":site_id},
				//dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(result)
				{
					
          $(".view_html_div").html(result);

		  $(".myTable_2").DataTable({ paging: false,});
				    loadera_hide();
          
				
				},
				error:function(err,sts,xh)
				{
					console.log(err.responseText);
				}
			});
});


$(document).on('click','.stock_update',function(e)
{
	 var pro_id=$(this).data('pro_id');
     var stock_operation=$(this).data('stock_operation');
     var pro_detail=$(this).data('pro_detail');
     var site_id=$(this).data('site_id');
     
	 $.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Site/stock_update",
				cache:false,
				data:{"pro_id":pro_id,"stock_operation":stock_operation,"pro_detail":pro_detail,"site_id":site_id},
				//dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(result)
				{
					$("#view_modal").html(result);
					
					$("#view_modal").modal('show');
					loadera_hide();
				
				},
				error:function(err,sts,xh)
				{
					console.log(err.responseText);
				}
			});
});


$(document).on('submit','.site_stock_add_forms',function(e)
{
    e.preventDefault();
var data=$(this).serialize();	
	$.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Site/stock_update_add",
				cache:false,
				data:data,
				//dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(result)
				{
					$(".site").trigger("change");
          $("#view_modal").modal('hide');
					loadera_hide();
          toastr.info('Counter Stock Updated');
				},
				error:function(err,sts,xh)
				{
					console.log(err.responseText);
				}
			});
});

$(document).on('submit','.site_stock_remove_forms',function(e)
{
    e.preventDefault();
 var data=$(this).serialize();	
	$.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Site/stock_update_remove",
				cache:false,
				data:data,
				//dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(result)
				{
					$(".site").trigger("change");
          $("#view_modal").modal('hide');
					loadera_hide();
          toastr.info('Counter Stock Updated');
				},
				error:function(err,sts,xh)
				{
					console.log(err.responseText);
				}
			});
});


$(document).on('click','.stock_history',function(e)
{
	 var pro_id=$(this).data('pro_id');
     
     var pro_detail=$(this).data('pro_detail');
	 var site_id=$(this).data('site_id');
	 $.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Site/stock_history",
				cache:false,
				data:{"pro_id":pro_id,"pro_detail":pro_detail,"site_id":site_id},
				//dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(result)
				{
					$("#view_modal").html(result);
					
					$("#view_modal").modal('show');
					loadera_hide();
				
				},
				error:function(err,sts,xh)
				{
					console.log(err.responseText);
				}
			});
});
</script>
    <?php 
	$this->load->view($role.'/temp_footer');
	?>