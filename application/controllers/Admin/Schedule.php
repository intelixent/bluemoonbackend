<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Schedule extends CI_Controller {

    function __construct()
	{
		parent::__construct();
		$this->load->database();
	   $this->load->model('Admin_modal');
	   $this->load->model('Common_modal');
	 $this->load->library('Crud_operations');
	  $this->load->model('pagination_model');
       /*cache control*/
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		$this->output->set_header('Pragma: no-cache');
    }
	
	
	
	
	
	public function Create()
	{
		$page_data['page_name']  = 'Products';
        $page_data['page_title'] = 'Products';
		$page_data['active_menu'] = 'Customer';
		$page_data['mid'] = $this->uri->segment(3);
		$page_data['sid'] = $this->uri->segment(4);
		$page_data['role'] =ucfirst($this->session->userdata('role'));
		$page_data['city_master'] =$this->Common_modal->city_master();
		$page_data['product_master'] =$this->Common_modal->product_master();
		
		$this->load->view(ucfirst($this->session->userdata('role')).'/Schedule/Create',$page_data);
	}
	
	
	
	
	
	
	
	
	
	
	
	
}
