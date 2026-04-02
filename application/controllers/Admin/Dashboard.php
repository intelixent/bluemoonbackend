<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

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
	
	public function index($id="")
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
		redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Dashboard';
        $page_data['page_title'] = 'Dashboard';
		$page_data['active_menu'] = 'Dashboard';
		$page_data['role'] =ucfirst($this->session->userdata('role'));
	   $page_data['dashboard_count'] =$this->Admin_modal->dashboard_count();
		//$page_data['menu'] =$this->Menu_model->topMenuList($this->session->userdata('role'));
		$this->load->view(ucfirst($this->session->userdata('role')).'/dashboard',$page_data);
	}
	

	public function Graph($type="")
	{

		$type  = $type;
        $month = $_GET['month'];


		$list_marketing_employee = $this->Admin_modal->list_marketing_employee(); 
		
		$graph_value=array();
		//$graph_value="";
		$i=1;
		foreach($list_marketing_employee as $list_marketing_employee_1)
		{
			
			if($type == "marketing")
			{
			$this->db->select("COUNT(t1.cus_id) as count");
			$this->db->from("customer_log as t1");
			$this->db->where(array("MONTH(t1.date_log) " =>$month, "t1.created_by" => $list_marketing_employee_1['emp_id'],"t1.reason_status"=>"1"));
			$this->db->order_by('sno','ASC');
			//$this->db->limit("10");
			$ret_data = $this->db->get()->row_array();

			/*$this->db->select("COUNT(t1.cus_id) as count");
			$this->db->from("customer_log as t1");
			$this->db->where(array("MONTH(t1.date_log) " =>$month, "t1.created_by" => $list_marketing_employee_1['emp_id'],"t1.reason_status"=>"1","t1.confirm_status"=>"yes"));
			$this->db->order_by('sno','ASC');
			//$this->db->limit("10");
			$ret_data_n = $this->db->get()->row_array();*/


			$graph_value[]=array("x"=>$list_marketing_employee_1['name'],"y"=>$ret_data['count'],"n"=>$ret_data['count']);
			
			$i++;
			}
			else if($type == "order"){


				$this->db->select("COUNT(t1.cus_id) as count");
			$this->db->from("customer_log as t1");
			$this->db->where(array("MONTH(t1.date_log) " =>$month, "t1.created_by" => $list_marketing_employee_1['emp_id'],"t1.reason_status"=>"2"));
			$this->db->order_by('sno','ASC');
			//$this->db->limit("10");
			$ret_data = $this->db->get()->row_array();

			$this->db->select("COUNT(t1.cus_id) as count");
			$this->db->from("customer_log as t1");
			$this->db->where(array("MONTH(t1.date_log) " =>$month, "t1.created_by" => $list_marketing_employee_1['emp_id'],"t1.reason_status"=>"2","t1.confirm_status"=>"yes"));
			$this->db->order_by('sno','ASC');
			//$this->db->limit("10");
			$ret_data_n = $this->db->get()->row_array();

			$graph_value[]=array("x"=>$list_marketing_employee_1['name'],"y"=>$ret_data_n['count'],"n"=>$ret_data['count']);
			
			$i++;

			}
			else if($type == "payment"){


				$this->db->select("SUM(t1.amount) as count");
			$this->db->from("customer_log as t1");
			$this->db->where(array("MONTH(t1.date_log) " =>$month, "t1.created_by" => $list_marketing_employee_1['emp_id'],"t1.reason_status"=>"9"));
			$this->db->order_by('sno','ASC');
			//$this->db->limit("10");
			$ret_data = $this->db->get()->row_array();

			$graph_value[]=array("x"=>$list_marketing_employee_1['name'],"y"=>$ret_data['count'],"n"=>$ret_data['count']);
			
			$i++;

			}

		}

		echo json_encode(array("marketing"=>$graph_value),JSON_NUMERIC_CHECK);

	}
	
	
	
	
	
	
	
	
	
}
