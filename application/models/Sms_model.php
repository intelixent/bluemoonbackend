<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Sms_model extends CI_Model {
	
	function __construct()
    {
        parent::__construct();
		$this->load->model('Common_modal');
		//$this->load->library('Numbertowords');
    }

	public function sms_send($details,$cus_id,$exe_id)
{
	//echo 'asasasa';
	
		$cus_out = $this->Common_modal->outstanding($cus_id);
		$cus_det = $this->Common_modal->customer_details($cus_id);
		$emp_det = $this->Common_modal->emp_details($exe_id);
		
		$sms_details=explode('|',$details);
		if($sms_details[0]=="Cash")
		{
		$rec_amount = $sms_details[1];
		$payment_type=$sms_details[0];
		}
		else
		{
			$rec_amount = $sms_details[1];
			$payment_type=$sms_details[0].' Rs.';
		}
		$o_s_amount = $cus_out['balance'];
		$rep_name = $emp_det['name'];
		$mobile_number=$cus_det['phone1'];
		
		$content='Recd. with thanks of '.$payment_type.' '.$rec_amount.' against your O/S Rs.'.$o_s_amount.' through our Rep. '.$rep_name.'. Any Queries call +91 9245036528';

	
	$ch = curl_init();
	$baseURL="http://bhashsms.com/api/sendmsg.php?user=dharshini123&pass=123456&sender=VEGRIP&phone=".$mobile_number."&text=".urlencode($content)."&priority=ndnd&stype=normal";
    $URI = $baseURL;
	curl_setopt($ch, CURLOPT_URL,$URI); // Set header supression
	curl_setopt($ch, CURLOPT_HEADER,0); // Disable SSL peer verification
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $content = curl_exec($ch); //print responses
// print($content);
    curl_close($ch);
	$ch = curl_init();
}


public function url_sms_send($url,$cus_id,$mobile_number)
{
	//echo 'asasasa';
	
		
		$cus_det = $this->Common_modal->customer_details($cus_id);
		
		$mobile_number="9994895463";
		
		$content='Kindly Confirm your O/S Using below Url '.$url.' Any Queries call +91 9245036528';

	
	$ch = curl_init();
	$baseURL="http://bhashsms.com/api/sendmsg.php?user=dharshini123&pass=123456&sender=VEGRIP&phone=".$mobile_number."&text=".urlencode($content)."&priority=ndnd&stype=normal";
    $URI = $baseURL;
	curl_setopt($ch, CURLOPT_URL,$URI); // Set header supression
	curl_setopt($ch, CURLOPT_HEADER,0); // Disable SSL peer verification
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $content = curl_exec($ch); //print responses
// print($content);
    curl_close($ch);
	$ch = curl_init();
}
}

