<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends CI_Controller {

    function __construct()
	{
		parent::__construct();
		$this->load->database();
	   $this->load->model('Admin_modal');
	 $this->load->library('Crud_operations');
       /*cache control*/
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		$this->output->set_header('Pragma: no-cache');
    }
	
	public function index($city="")
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
		redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Order';
        $page_data['page_title'] = 'Order';
		$page_data['active_menu'] = 'Order';
		$page_data['role'] =ucfirst($this->session->userdata('role'));
		$page_data['city_master'] =$this->Common_modal->city_master();
		//$page_data['menu'] =$this->Menu_model->topMenuList($this->session->userdata('role'));
		$this->load->view(ucfirst($this->session->userdata('role')).'/Orders/list',$page_data);
	}
	
	
	
	
	
	
	
	
	
	
}
