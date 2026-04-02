<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee extends CI_Controller {

    function __construct()
	{
		parent::__construct();
		$this->load->database();
	   $this->load->model('Admin_modal');
	   $this->load->model('Siteincharge_modal');
	   $this->load->model('Common_modal');
	 $this->load->library('Crud_operations');
	  $this->load->model('pagination_model');
       /*cache control*/
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		$this->output->set_header('Pragma: no-cache');
    }
	

    

	
	public function attendance()
	{
		if ($this->session->userdata('role') != 'siteincharge')
		redirect(base_url(), 'refresh');
		
		$page_data['page_name']  = 'Attendance Master';
        $page_data['page_title'] = 'Attendance Master';
		$page_data['active_menu'] = 'Attendance Master';
		
		$page_data['role'] =ucfirst($this->session->userdata('role'));
		
		$page_data['emp_id'] = $this->session->userdata('emp_id');
		$emp_details=$this->Admin_modal->emp_details($this->session->userdata('emp_id'));
		$sites = explode(',',$emp_details['site_id']);
	   $page_data['list_sites']=$this->Siteincharge_modal->list_sites($sites);
		
		//print_r($page_data['list_attendance']);
		
		$this->load->view(ucfirst($this->session->userdata('role')).'/Employee/Attendance',$page_data);
		
		
	}


	
	
	
}
