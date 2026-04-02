    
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
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Bluemoon</a></li>
                                            <li class="breadcrumb-item active"><?php echo $page_title;?></li>
                                        </ol>
                                        <a href="<?php echo base_url($role.'/Employee/holiday');?>" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Add</a>
                                    </div>

                                </div>
                            </div>
                        </div>
                        
                         <div class="row">
                          
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Holiday Master</h4>
            
            
            <div class="modal  fade" id="view_modal">
            
            </div>
            
            
            
            
            
            
            <div class="row">
              <div class="col-sm-12">
                
              </div>
            </div>
            
          
           
              <table  id="myTable" class="myTable display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%" >
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Holiday Date</th>
                        <th>Short</th>
                        <th>Desc</th>
                        
                    </tr>
                    </thead>
                    <tbody>
                    <?php 
					$i=1;
					foreach($list_holiday as $list_holiday_1):
					
				
					?>
                    <tr>
                    <td><?php echo $i;?></td>
                    <td><?php echo $list_holiday_1['date'];?></td>
                    <td><?php echo $list_holiday_1['short'];?></td>
                    <td><?php echo $list_holiday_1['desc'];?></td>
                    </tr>
                    <?php 
					$i++;endforeach;
					?>
                    </tbody>
                    
                    </table>
           
            
            
            
          </div>
        </div>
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
	 
    $(".myTable").DataTable();
	  $('.datepicker').bootstrapMaterialDatePicker({ weekStart: 0, time: false });
	$(".select_common").select2();
});
</script>   
    <?php 
	$this->load->view($role.'/temp_footer');
	?>