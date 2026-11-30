<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller {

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
	

    public function index()
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
		redirect(base_url(), 'refresh');
		

		$page_data['page_name']  = 'Product Master';
        $page_data['page_title'] = 'Product Master';
		$page_data['active_menu'] = 'Customer';
	
		$page_data['role'] =ucfirst($this->session->userdata('role'));
	
		$page_data['list_products'] =$this->Admin_modal->list_products($this->session->userdata('branch_id'));
		$this->load->view(ucfirst($this->session->userdata('role')).'/Product/master',$page_data);
	}



	public function insert()
	{
		//print_r($_POST);
		$data=$_POST;

        $emp_id=$this->session->userdata('emp_id');
		
		$insert_values = array(
			"pro_name" =>$data['pro_name'],
			"uom" =>$data['uom'],
			"price"=>$data['price'],
			"tax"=>$data['tax'],
			"opening_stock"=>$data['stock'],
		);
		$result = $this->crud_operations->insertCommon("product_master",$insert_values);

        $pro_id=$result[0]['lastInsertID'];
		
		$login_values = array(
			"pro_id" =>$pro_id,
			"quantity" =>$data['stock'],
			"type"=>"Opening",
			"created_at"=>date('Y-m-d H:i:s'),
			"created_by"=>$emp_id,
			);
			$result = $this->crud_operations->insertCommon("stock_in",$login_values);


		
        redirect("Admin/Products/");
	}

	public function Stock()
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
		redirect(base_url(), 'refresh');
		

		$page_data['page_name']  = 'Product Stock Master';
        $page_data['page_title'] = 'Product  Stock Master';
		$page_data['active_menu'] = 'Customer';
	
		$page_data['role'] =ucfirst($this->session->userdata('role'));
	
		$page_data['list_products'] =$this->Admin_modal->list_products($this->session->userdata('branch_id'));
		$this->load->view(ucfirst($this->session->userdata('role')).'/Product/Stock',$page_data);
	}

	

	public function stock_update()
	{
		$data=$_POST;
	   $page_data['pro_id']=$data['pro_id'];
	   $page_data['stock_operation']=$data['stock_operation'];
	   $page_data['pro_detail']=$data['pro_detail'];
	  

	   if($data['stock_operation']=="add")
	   {
	  
		$html_content=$this->load->view('Ajax_page/stock_update_add',$page_data,true);
	   }
	   else{
		$html_content=$this->load->view('Ajax_page/stock_update_remove',$page_data,true);
	   }
		//print_r($page_data['site_details']);
		echo $html_content;
	}

	

	public function stock_update_add()
	{
		//print_r($_POST);
		$data=$_POST;

        $emp_id=$this->session->userdata('emp_id');
		
		$login_values = array(
			"pro_id" =>$data['pro_id'],
			"quantity" =>$data['quantity'],
			"type"=>"Add",
			"notes"=>isset($data['notes']) ? trim($data['notes']) : null,
			"created_at"=>date('Y-m-d H:i:s'),
			"created_by"=>$emp_id,
			);
			$result = $this->crud_operations->insertCommon("stock_in",$login_values);

			$this->session->set_flashdata('not', 'Stock Add Succesfully');
		
			redirect_back();
	}

	public function stock_update_remove()
	{
		//print_r($_POST);
		$data=$_POST;

        $emp_id=$this->session->userdata('emp_id');
		
		$login_values = array(
			"pro_id" =>$data['pro_id'],
			"quantity" =>'-'.$data['quantity'],
			"type"=>"Remove",
			"notes"=>isset($data['notes']) ? trim($data['notes']) : null,
			"created_at"=>date('Y-m-d H:i:s'),
			"created_by"=>$emp_id,
			);
			$result = $this->crud_operations->insertCommon("stock_in",$login_values);

			$this->session->set_flashdata('not', 'Stock Remove Succesfully');
		
			redirect_back();
	}

	
public function product_update_form()
{
	$data=$_POST;
   $page_data['pro_id']=$data['pro_id'];

   $page_data['product_detail'] =$this->Common_modal->product_details($data['pro_id']);
	$html_content=$this->load->view('Ajax_page/up_pro_form',$page_data,true);
	//print_r($page_data['site_details']);
	echo $html_content;
}



public function update()
{
	$data=$_POST;
	

		$update_values = array(
			"pro_name" =>$data['pro_name'],
			"uom" =>$data['uom'],
			"price"=>$data['price'],
			"tax"=>$data['tax'],
			//"opening_stock"=>$data['stock'],
		);

		$result = $this->crud_operations->updateCommon("product_master",$update_values,array("sno"=>$data['pro_id']));
		$this->session->set_flashdata('not', 'Product Update Succesfully');
		redirect_back();
}

	
public function stock_history()
	{
		$data=$_POST;
	   $page_data['pro_id']=$data['pro_id'];
	  
	   $page_data['pro_detail']=$data['pro_detail'];
	  

	 
		$html_content=$this->load->view('Ajax_page/stock_history',$page_data,true);
	   
	   
		//print_r($page_data['site_details']);
		echo $html_content;
	}
	
public function increase_all_prices()
{
    if ($this->session->userdata('role') != 'admin')
        redirect(base_url(), 'refresh');

    $products = $this->db->get('product_master')->result_array();

    foreach ($products as $product) {

        $current_price = (float) $product['price'];

        $new_price = round($current_price * 1.10, 2);

        $update_values = array(
            "old_price" => $current_price,
            "price"     => $new_price,
        );

        $this->crud_operations->updateCommon(
            "product_master",
            $update_values,
            array("sno" => $product['sno'])
        );
    }

    $this->session->set_flashdata('not', 'All product prices increased by 10% successfully');
    redirect_back();
}
}
