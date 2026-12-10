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

$(document).on('show.bs.modal', '#changePasswordModal', function() {
	var $form = $('#changePasswordForm');
	if ($form.length) {
		$form[0].reset();
	}
	$('#cp_error_msg').addClass('d-none').text('');
});

$(document).on('submit', '#changePasswordForm', function(e) {
	e.preventDefault();
	var $form = $(this);
	var newPassword = $('#cp_new_password').val();
	var confirmPassword = $('#cp_confirm_password').val();
	var $err = $('#cp_error_msg');

	$err.addClass('d-none').text('');

	if (!newPassword.trim() || !confirmPassword.trim()) {
		$err.removeClass('d-none').text('Please enter both New Password and Confirm Password.');
		return;
	}

	if (newPassword !== confirmPassword) {
		$err.removeClass('d-none').text('New Password and Confirm Password do not match.');
		return;
	}

	$('#cp_submit_btn').prop('disabled', true).text('Updating...');

	$.ajax({
		url: $form.attr('action'),
		type: 'POST',
		dataType: 'json',
		data: {
			new_password: newPassword,
			confirm_password: confirmPassword
		},
		success: function(response) {
			$('#cp_submit_btn').prop('disabled', false).text('Update Password');
			if (response && response.status === 'success') {
				$('#changePasswordModal').modal('hide');
				$form[0].reset();
				if (typeof Swal !== 'undefined') {
					Swal.fire('Success', response.message, 'success');
				} else if (typeof toastr !== 'undefined') {
					toastr.success(response.message);
				} else {
					alert(response.message);
				}
			} else {
				$err.removeClass('d-none').text((response && response.message) ? response.message : 'Failed to update password.');
			}
		},
		error: function() {
			$('#cp_submit_btn').prop('disabled', false).text('Update Password');
			$err.removeClass('d-none').text('An error occurred while updating the password.');
		}
	});
});