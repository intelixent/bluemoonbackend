<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Login extends CI_Controller {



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

	

	public function index()

	{

		$page_data['page_name']  = 'Login';

        $page_data['page_title'] = 'Login';

		$page_data['active_menu'] = 'Login';

		

			

		$this->load->view('login',$page_data);

	}

	

	

	function check()

    {

		$data=$_POST;

		 $credential	=	array(	'user_name' => $data['us_name'] , 'password' => md5($data['password']));

		 

		 // Checking login credential for admin

        $query = $this->db->get_where('login_master' , $credential);

        if ($query->num_rows() > 0) {

			

            $row = $query->row();

			

			//if($row->login_status==0)

			//{

			

				$this->session->set_userdata('role', $row->role);

				$this->session->set_userdata('is_sysadmin', $row->is_sysadmin);

				$this->session->set_userdata('user_name', $row->user_name);

				if($row->is_sysadmin==1)

				{

					$this->session->set_userdata('emp_id', '0');

					$this->session->set_userdata('branch_id', '0');

				

				}

				else

				{

					$this->session->set_userdata('emp_id', $row->emp_id);

				$query2 = $this->db->get_where('employee_master' , array("emp_id"=>$row->emp_id));

				$row2 = $query2->row();

				

				$this->session->set_userdata('branch_id', $row2->branch_id);

				

				}

				

			  

			  $up_values = array("login_status" => "1");

			  $result = $this->crud_operations->updateCommon("login_master",$up_values,array("emp_id" =>$row->emp_id));

			  $this->session->set_flashdata('notify', 'Login Succesfully');

			  

			  

			  redirect(base_url(ucfirst($row->role).'/Dashboard'));

			/*}

			else

			{

				 $this->session->set_flashdata('notify', 'Already Logged in another System');

			  redirect(base_url('login'));

			}*/

			

			

		}

		else

		{

		     $this->session->set_flashdata('notify', 'Invalid Username or Password');

			  redirect(base_url('login'));

		}

    }

	

	

	

	/*******LOGOUT FUNCTION *******/

    function logout()

    {

        //$this->session->unset_userdata();

		$created_by =$this->session->userdata('emp_id');

		

		$up_values = array("login_status" => "0");

			  $result = $this->crud_operations->updateCommon("login_master",$up_values,array("emp_id" =>$created_by));

			  

        $this->session->sess_destroy();

        $this->session->set_flashdata('logout_notification', 'logged_out');

        redirect(base_url() , 'refresh');

    }

	

	

	

	

	

	

}



