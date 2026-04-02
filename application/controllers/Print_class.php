<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class print_class extends CI_Controller {

    function __construct()
	{
		parent::__construct();
		$this->load->database();
	   $this->load->model('Admin_modal');
	  
	 
	 $this->load->library('Crud_operations');
	  $this->load->model('pagination_model');
       /*cache control*/
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		$this->output->set_header('Pragma: no-cache');
    }
	
public function attendance_report()
{
		$data=$_GET;
		$page_data['from_date']=$data['from_date'];
		//$page_data['to_date']=$data['to_date'];
		$page_data['site_id']=$data['site_id'];
       $page_data['site_details']=$this->Admin_modal->site_details($data['site_id']);
		$html_content=$this->load->view('print/attendance',$page_data,true);
		echo $html_content;
}


public function attendance_report_marketing()
{
		$data=$_GET;
		$page_data['from_date']=$data['from_date'];
		//$page_data['to_date']=$data['to_date'];
		//$page_data['site_id']=$data['site_id'];
       //$page_data['site_details']=$this->Admin_modal->site_details($data['site_id']);
		$html_content=$this->load->view('print/attendance_marketing',$page_data,true);
		echo $html_content;
}
}