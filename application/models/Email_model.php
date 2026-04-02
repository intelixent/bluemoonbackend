<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Email_model extends CI_Model {
	
	function __construct()
    {
        parent::__construct();
		//$this->load->library('Numbertowords');
		$this->load->helper('path');

    }
function registration($user_id='',$trasn='',$amount='',$file='')
	{
		//$verf_code	=	$this->db->get_where('blackbox_secure' , array('uid' => $user_id))->row()->ver_code;
	//	$name	=	$this->db->get_where('user_master' , array('user_id' => $user_id))->row()->name;
		//$email	=	$this->db->get_where('user_master' , array('user_id' => $user_id))->row()->email;
	//
		
		$email_sub	=	"REGISTRATION SUCCESSFULLY | AGFI FOUNDATION ";
		$email_to	=	"activation@konmorecom.com";
		
		$file="EVE101_156.pdf";
		//$data['name'] = $name;
		//$data['verf_code'] = $verf_code;
		
		//echo 'cccccccccccccc'.$verf_code;
		$email_msg = "Thanks For Registered With Us";
		
		$this->attach_do_email($email_msg , $email_sub , $email_to,$file);
		return true;
		
	} 
	
	function attach_do_email($msg=NULL, $sub=NULL, $to=NULL,$attach=NULL)
	{
		
		$config = array();
        /* $config['useragent']	= "CodeIgniter";
        $config['mailpath']		= "/usr/bin/sendmail"; // or "/usr/sbin/sendmail"*/
       $config['protocol']		= "smtp";
        $config['smtp_host']	= "sg2plcpnl0048.prod.sin2.secureserver.net";
		$config['smtp_user'] = 'info@myasiangame.com';
		$config['smtp_pass'] = 'info@123';
        $config['smtp_port']	= "465";
        $config['mailtype']		= 'html';
        $config['charset']		= 'utf-8';
        $config['newline']		= "\r\n";
		$config['crlf'] = "\r\n";
        $config['wordwrap']		= TRUE;

        $this->load->library('email');

        $this->email->initialize($config);

		
		
		
		$this->email->from("info@myasiangame.com", "My Asian Games");
		$this->email->reply_to("info@myasiangame.com","My Asian Games");
		//$this->email->from($from, $system_name);
		$this->email->to("vigneshniceboy@gmail.com");
		$this->email->BCC("vigneshniceboy@gmail.com");
		$this->email->subject($sub);
		$path = set_realpath('assets/reg_from/');
		$this->email->attach($path.$attach); 
		
		$msg	=	$msg;
		$this->email->message($msg);
		
		$this->email->send();
		
		//echo $this->email->print_debugger();
	}
}
	?>