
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
                                    <h4 class="mb-0">Dashboard</h4> 

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">HHH Car Wash</a></li>
                                            <li class="breadcrumb-item active">Dashboard</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                                
                                
                                <div class="col-md-4 col-lg-4 col-xlg-4">
                                        <div class="card">
                                            <div class="card-body  bg-dark">
                                               <div class="d-flex no-block">
                                    <div class="round align-self-center round-secondary "></div>
                                    <div class="m-l-10 align-self-center  ">
                                        <h3 class="m-b-0 text-white"><?php echo $dashboard_count['OMCOUNT']+$dashboard_count['MARCOUNT'];?></h3>
                                        <h5 class="m-b-0 text-white">Total Employee </h5></div>
                                </div>
                                            </div>
                                        </div>
                                    </div>

									<div class="col-md-4 col-lg-4 col-xlg-4">
                                        <div class="card">
                                            <div class="card-body  bg_bb">
                                               <div class="d-flex no-block">
                                    <div class="round align-self-center round-secondary "></div>
                                    <div class="m-l-10 align-self-center  ">
                                        <h3 class="m-b-0 text-white"><?php echo $dashboard_count['OMCOUNT'];?></h3>
                                        <h5 class="m-b-0 text-white">Employee </h5></div>
                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-lg-4 col-xlg-4">
                                        <div class="card">
                                            <div class="card-body  bg-dark">
                                               <div class="d-flex no-block">
                                    <div class="round align-self-center round-secondary "></div>
                                    <div class="m-l-10 align-self-center  ">
                                        <h3 class="m-b-0 text-white"><?php echo $dashboard_count['MARCOUNT'];?></h3>
                                        <h5 class="m-b-0 text-white">Site Managers </h5></div>
                                </div>
                                            </div>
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

<script src="<?php echo base_url('assets/Highcharts/');?>code/highcharts.js"></script>
<script src="<?php echo base_url('assets/Highcharts/');?>code/modules/exporting.js"></script>
<script src="<?php echo base_url('assets/Highcharts/');?>code/highcharts-more.js"></script>

<script src="<?php echo base_url('assets/Highcharts/');?>code/modules/export-data.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.13/moment-timezone-with-data-2012-2022.min.js"></script>  

<script type="text/javascript">



$(function () {
$(".report_1,.report_2,.report_3").trigger("click");
});
    $(document).on("click",".report_1",function(e)
	{
 
	var Datos= Datos_no =Array();
    var month = $("#month").val();
    var month_n = $("#month").find('option:selected').text();
    var xaxis_n =Array();

   
        $.ajax({
                    url: "<?php echo base_url('Admin/Dashboard/Graph/marketing');?>", 
                    dataType:"json",
                    type: 'get',
                    data:{"month":month},
                    cache: false,
                    success: function(response) {
                    
                    $.each(response.marketing, function(i,o){
                    
                        xaxis_n [i] = o.x;
                        
                        Datos[i] = {
                name: o.x,
                y: o.y
            };
        
        });

        
		
		
    var options = {
        
	    chart: {
	       // polar: true,
		    type: 'column',
			
	    },
        xAxis: {
        categories: xaxis_n
    },
	    title: {
	        text: 'Client Visit For Marketing - '+ month_n + ' 2022'
	    },
	    //series : Datos,
        series: [{
        data: Datos,
        name: 'Marketing Visited',
        }]
	    
	};
	
	 $('#container').highcharts(options);
	
	}
				
				});
});


$(document).on("click",".report_2",function(e)
	{
 
	var Datos= Datos_no =Array();
    var month = $("#month_2").val();
    var month_n = $("#month_2").find('option:selected').text();
    var xaxis_n =Array();

   
	$.ajax({
                url: "<?php echo base_url('Admin/Dashboard/Graph/order');?>",
				dataType:"json",
                type: 'get',
				data:{"month":month},
				 cache: false,
                success: function(response) {
				
                $.each(response.marketing, function(i,o){
				
					xaxis_n [i] = o.x;
					
                    Datos[i] = {
            name: o.x,
            y: o.y
        };
        Datos_no[i] = {
            name: o.x,
            y: o.n
        };
    });

        
		
		
    var options = {
        
	    chart: {
	       // polar: true,
		    type: 'column',
			
	    },
        xAxis: {
        categories: xaxis_n
    },
	    title: {
	        text: 'Client Visit For Ordering - '+ month_n + ' 2022'
	    },
	    //series : Datos,
        series: [{
        data: Datos_no,
        name: 'Order Visited',
        },{
        data: Datos,
        name: 'Order Converted',
        }]
	    
	};
	
	 $('#container_1').highcharts(options);
	
	}
				
				});
});



$(document).on("click",".report_3",function(e)
	{
 
	var Datos= Datos_no =Array();
    var month = $("#month_3").val();
    var month_n = $("#month_3").find('option:selected').text();
    var xaxis_n =Array();

   
	$.ajax({
                url: "<?php echo base_url('Admin/Dashboard/Graph/payment');?>",
				dataType:"json",
                type: 'get',
				data:{"month":month},
				 cache: false,
                success: function(response) {
				
                $.each(response.marketing, function(i,o){
				
					xaxis_n [i] = o.x;
					
                    Datos[i] = {
            name: o.x,
            y: o.y
        };
        
    });

        
		
		
    var options = {
        
	    chart: {
	       // polar: true,
		    type: 'column',
			
	    },
        xAxis: {
        categories: xaxis_n
    },
	    title: {
	        text: 'Payment Collection - '+ month_n + ' 2022'
	    },
	    //series : Datos,
        series: [{
        data: Datos,
        name: 'Payment Collected',
        }]
	    
	};
	
	 $('#container_3').highcharts(options);
	
	}
				
				});
});



    
        



		</script>    
    <?php 
	$this->load->view($role.'/temp_footer');
	?>