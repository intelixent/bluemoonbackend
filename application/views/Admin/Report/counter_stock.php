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
                        

                        <form method="get" class="get_counter_stock_reports" method="post"> 
            <div class="row">
      <div class="col-lg-12">
                  <div class="card">
          
            <div class="my_style card-body">
                   <h4 class="card-title mb-4"><b>Stock Report</b></h4>
              <div class="row">

              <div class="col-lg-2" id="custom_div">
                  <label class="control-label mt-3">Month</label>
                  
                <?php
				$months = array(1 => 'Jan.', 2 => 'Feb.', 3 => 'Mar.', 4 => 'Apr.', 5 => 'May', 6 => 'Jun.', 7 => 'Jul.', 8 => 'Aug.', 9 => 'Sep.', 10 => 'Oct.', 11 => 'Nov.', 12 => 'Dec.');

?>  
                  <select class="form-control select_common" name="month" id="month" >
                  <?php foreach($months as $key=>$month) : 
                    
                    ?>
                            <option value="<?php echo str_pad($key, 2 , "0", STR_PAD_LEFT);?>"><?php echo $month;?></option>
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
              
             
                <div class="col-sm-6 ">
                  <div class="form-group mt-3">
                    <label>Choose Site</label>
                    <select class="select_common " name="site_id" id="site_id" style="width:100%">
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







$(document).on('submit','.get_counter_stock_reports',function(e)
{
    e.preventDefault();
var data=$(this).serialize();	
	$.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Site/report",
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

                    var table = $(".myTable_2").DataTable({
                            paging: false,
                            responsive: true,
                            //fixedHeader: true,
                            fixedHeader: {
                                    headerOffset: $('#page-topbar').outerHeight()
                            }
                    });


                  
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