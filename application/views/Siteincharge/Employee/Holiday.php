
<?php 
$asset_url=base_url('assets/');
	$this->load->view($role.'/temp_top');
	?>
    

<style type="text/css">
.pagination {
	display: inline-flex;
	padding-left: 0;/* margin: auto 0px; */
    /* text-align: center; */
}
.hidden
{
	display:none;
}




</style>
<!-- Page wrapper  -->
<!-- ============================================================== -->
<div class="page-content"> 
  <!-- ============================================================== --> 
  <!-- Container fluid  --> 
  <!-- ============================================================== -->
  <div class="container-fluid"> 
    <!-- ============================================================== --> 
    <!-- Bread crumb and right sidebar toggle --> 
    <!-- ============================================================== -->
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
    
    
     <div class="modal  fade" id="view_modal">
            
            </div>
            
    <form method="get" class="holiday_form"> 
            <div class="row">
      <div class="col-lg-12">
                <div class="card">
          <div class="card-header"> Add Holiday</div>
          <div class="my_style card-body">
                   
              
              <div class="row">
              <div class="col-sm-12">
              <table class="table table-bordered holy_div" style="width:100%">
              <thead>
              <tr>
                <th>Date</th>
                <th>Holiday Description</th>
                <th>Short</th>
                <th>
                <a class="btn btn-xs btn-rounded btn-success text-white add_fam_btn" href="javascript:void(0)"><i class="fas fa-plus"></i></a>
                </th>
              </tr>
              </thead>
              <tbody>
              <tr>
              <td>
              <input type="text" class="form-control datepicker" name="holiday[date][]" style="border:1px solid #000" >
              </td>
              <td>
              <input type="text" class="form-control" name="holiday[desc][]" >
              </td>
              <td>
              <input type="text" class="form-control" name="holiday[shrt_desc][]" >
              </td>
              <td></td>
              </tr>
              </tbody>
              </table>
              </div>
              </div>
           
                  </div>
          <div class="card-footer text-muted">
                    <button type="submit" class="btn btn-info" style="float:right">Add</button>
                  </div>
        </div>
              </div>
    </div>
     </form>
    
    <div class="row">
      <div class="col-lg-12">
         <div class="show_html"></div>
      </div>
      </div>
      
  </div>
  <!-- ============================================================== --> 
  <!-- End Container fluid  --> 
  <!-- ============================================================== --> 
</div>
<!-- ============================================================== --> 
<!-- End Page wrapper  -->
<?php 
		$this->load->view($role.'/temp_bottom');
	?>
   
 <script type="text/javascript">
 $(document).ready(function(e) {
	 
   
	
 
    //new $.fn.dataTable.FixedHeader( table );
	
	  $('.datepicker').bootstrapMaterialDatePicker({ weekStart: 0, time: false });
	$(".select_common").select2();
	
	
	
	$(document).on("click",".add_fam_btn",function(e)
{
	
	
	var html='<tr><td><input type="text" class="form-control datepicker" name="holiday[date][]" style="border:1px solid #000"></td><td><input type="text" class="form-control" name="holiday[desc][]" ></td><td><input type="text" class="form-control" name="holiday[shrt_desc][]" ></td><td><a class="btn btn-xs btn-rounded btn-danger text-white remove_fam_row" href="javascript:void(0)"><i class="fas fa-times"></i></a></td></tr>'
	
	 
	 
	 
	$(".holy_div tbody").append(html);
	$('.datepicker').bootstrapMaterialDatePicker({ weekStart: 0, time: false });
});


$('.holy_div tbody').on('click', '.remove_fam_row', function(){
		
				 $(this).parents('tr').remove();
				
	});
 

	$(document).on("submit",".holiday_form",function(e)
	{
		e.preventDefault();
		var data=$(this).serialize();
		$.ajax({
			type :'POST',
			url:"<?php echo base_url();?>Attendance_controller/add_holiday",
			cache:false,
			data:data,
			//dataType:"json",
			beforeSend: function()
			{
				loadera_show('Loading...');
			},
			success: function(data)
			{
				loadera_hide();

				toastr.info('Holiday Added');
				
			
			setInterval(location.reload(-1),3000);
				
				
			},
			error:function(err,sts,xh)
			{
				console.log(err.responseText);
			}
		});
	});
	
	
	
	
	
});
</script>   
<?php 
$this->load->view($role.'/temp_footer');
	?>
