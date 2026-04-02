<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer extends CI_Controller {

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
	
	public function index()
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
		redirect(base_url(), 'refresh');
		
$data=$_GET;
$config = array();
if(isset($data['search_key']))
{
	$search_key=$data['search_key'];
}
else
{
	$search_key='';
}
$config["base_url"] = base_url() . "Admin/Customer";
$total_row = $this->pagination_model->record_count($search_key);
$config["total_rows"] = $total_row;
$config["per_page"] = 30;
$config['enable_query_strings'] = TRUE;
$config['num_links'] = 10;
$config['full_tag_open'] = '<ul class="pagination">';
$config['full_tag_close'] = '</ul>';
$config['prev_link'] = '<i class="fa fa-chevron-left"></i>';
$config['prev_tag_open'] = '<li class="page-item page-link">';
$config['prev_tag_close'] = '</li>';
$config['next_link'] = '<i class="fa fa-chevron-right"></i>';
$config['next_tag_open'] = '<li class="page-item page-link">';
$config['next_tag_close'] = '</li>';
$config['cur_tag_open'] = '<li class="page-item  active"><a href="#" class="page-link">';
$config['cur_tag_close'] = '<span class="sr-only">(current)</span> </a></li>';
$config['num_tag_open'] = '<li class="page-item page-link">';
$config['num_tag_close'] = '</li>';
$config['uri_segment'] = 3;
$config['first_tag_open'] = '<li class="page-item page-link">';
$config['first_tag_close'] = '</li>';
$config['last_tag_open'] = '<li class="page-item page-link">';
$config['last_tag_close'] = '</li>';
$config['first_link'] = '<i class="fa fa-chevron-left"></i> <i class="fa fa-chevron-left"></i>';

$config['last_link'] = '<i class="fa fa-chevron-right"></i><i class="fa fa-chevron-right"></i>';

if (count($_GET) > 0) $config['suffix'] = '?' . http_build_query($_GET, '', "&");
$config['first_url'] = $config['base_url'].'?'.http_build_query($_GET);

$this->pagination->initialize($config);
if($this->uri->segment(3)){
$page = ($this->uri->segment(3)) ;
}
else{
$page = 0;
}
$page_data["customer_master"] = $this->pagination_model->customer_master(2,'!=',$config["per_page"],$page,$search_key);

$str_links = $this->pagination->create_links();
if($str_links != "")
{
$num_pages = ceil($total_row / $config["per_page"]);
$page_data['total_row_dis'] = '<p>&nbsp;' . $total_row . ' Records in ' . $num_pages . ' pages </p>';

}
else
{
$page_data['total_row_dis'] = '<p>&nbsp;' . $total_row . '&nbsp;Records Found </p>';
}
$page_data["links"] = explode('&nbsp;',$str_links );

		$page_data['page_name']  = 'Customer Master';
        $page_data['page_title'] = 'Customer Master';
		$page_data['active_menu'] = 'Customer';
		
		$page_data['role'] =ucfirst($this->session->userdata('role'));
		
		$this->load->view(ucfirst($this->session->userdata('role')).'/customer/master',$page_data);
	}
	
	
	
	public function add()
	{
		$page_data['page_name']  = 'Customer Add';
        $page_data['page_title'] = 'Customer Add';
		$page_data['active_menu'] = 'Customer';
		
		$page_data['role'] =ucfirst($this->session->userdata('role'));
		
		
		$page_data['list_city'] =$this->Admin_modal->list_city();
		$page_data['list_district'] =$this->Admin_modal->list_district();
        $page_data['list_state'] =$this->Admin_modal->list_state();
        
		$this->load->view(ucfirst($this->session->userdata('role')).'/customer/add',$page_data);
	}
	
	
	public function insert()
	{
		//print_r($_POST);
		$data=$_POST;
		$emp_id=$this->session->userdata('emp_id');
	//$branch_id=$this->session->userdata('branch_id');
		$insert_values = array(
			"contact_person" => $data['cus_person'],
			"company_name"=>$data['cus_name'],
			"address"=>$data['cus_adr'],
			"city"=>$data['cus_city'],
			"district"=>$data['cus_district'],
			"state"=>$data['cus_state'],
			"cus_type"=>$data['cus_type'],
			"industry_type"=>$data['ind_type'],
			"mobile_no"=>$data['cus_mobile'],
			"mail_id"=>$data['cus_email'],
			"contact_value"=>$data['con_value'],
			"date_log"=>date('Y-m-d H:i:s'),
		
		);
		$result = $this->crud_operations->insertCommon("customer_master",$insert_values);
	       redirect("Admin/customer");
	}
	
	public function update()
	{
		$page_data['page_name']  = 'Customer Update';
        $page_data['page_title'] = 'Customer Update';
		$page_data['active_menu'] = 'Customer';
	
		$page_data['role'] =ucfirst($this->session->userdata('role'));
	
		$page_data['list_city'] =$this->Admin_modal->list_city();
		$page_data['list_district'] =$this->Admin_modal->list_district();
        $page_data['list_state'] =$this->Admin_modal->list_state();
		$page_data['zone_master'] = $this->Common_modal->settings_zone_master();
		$page_data['customer_details'] =$this->Admin_modal->cus_details($_GET['id']);
		$this->load->view(ucfirst($this->session->userdata('role')).'/customer/update',$page_data);
	}
	
	
	public function edit()
	{
		//print_r($_POST);
		
		
		$data=$_POST;
		//$emp_id=$this->session->userdata('emp_id');
	//$branch_id=$this->session->userdata('branch_id');
	$insert_values = array(
		"contact_person" => $data['cus_person'],
		"company_name"=>$data['cus_name'],
		"address"=>$data['cus_adr'],
		"city"=>$data['cus_city'],
		"district"=>$data['cus_district'],
		"state"=>$data['cus_state'],
		"zone"=>$data['cus_zone'],
		"cus_type"=>$data['cus_type'],
		"industry_type"=>$data['ind_type'],
		"mobile_no"=>$data['cus_mobile'],
		"mail_id"=>$data['cus_email'],
		"contact_value"=>$data['con_value'],
		//"date_log"=>date('Y-m-d H:i:s'),
	
	);
		$result = $this->crud_operations->updateCommon("customer_master",$insert_values,array("cus_id"=>$data['id']));
		redirect("Admin/customer/");
	}
	
	
	
	
	
	
	
	
	
}
