!(function (s) {
    "use strict";
	
	
toastr.options = {
  "closeButton": false,
  "debug": false,
  "newestOnTop": false,
  "progressBar": true,
  "positionClass": "toast-top-right",
  "preventDuplicates": false,
  "onclick": null,
  "showDuration": 300,
  "hideDuration": 1000,
  "timeOut": 5000,
  "extendedTimeOut": 1000,
  "showEasing": "swing",
  "hideEasing": "linear",
  "showMethod": "fadeIn",
  "hideMethod": "fadeOut"
}

$(".myTable").dataTable();

})(jQuery);

function loadera_show(text)
{
  
  $.blockUI({ 
            //message: '<i class="icon-spinner4 spinner"></i>',
      message: '<span class="text-semibold"><i class="fa fa-spinner fa-spin spinner position-left"></i>&nbsp;'+text+'</span>',
            overlayCSS: {
                backgroundColor: '#1b2024',
                opacity: 0.8,
                cursor: 'wait'
            },
            css: {
        border: 0,
                padding: '10px 15px',
                color: '#fff',
                '-webkit-border-radius': 2,
                '-moz-border-radius': 2,
                backgroundColor: '#333'
            },
      baseZ: 10000, 
        });
}
function loadera_hide()
{
  $.unblockUI();
}
var baseUrl=$("#baseUrl").val();
var current_url=$("#current_url").val();	

$(document).on('click','.operation',function(e){
	
	var id=$(this).data('id');
	var oper_type=$(this).data('oper_type');
	var other_key=$(this).data('key');
	
	$.ajax({
				type :'POST',
				url:baseUrl+"Common_controller/operations",
				data:{"id":id,"oper_type":oper_type,"other_key":other_key}, 
				cache:false,
				dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(data)
				{
					//console.log(data)
					
					toastr.info(data['notify']);
					//loadera_hide();
					location.reload(false);
					
					
				},
				error:function(err,sts,xh)
				{
					console.log(err.responseText);
				}
			});
	
	
	});