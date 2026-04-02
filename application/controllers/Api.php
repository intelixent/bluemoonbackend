<?php
/*header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods: GET, OPTIONS");
header('Access-Control-Allow-Headers: X-Requested-With, content-type, X-Token, x-token');*/

defined('BASEPATH') OR exit('No direct script access allowed');
class api extends CI_Controller {
	
	function __construct()
	{
		parent::__construct();
		$this->load->model('crud_model');
		$this->load->model('Api_model');
		
		$this->load->model('Admin_modal');
		
		$this->load->library('crud_operations');
		/*cache control*/
		$this->output->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT');
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		$this->output->set_header('Pragma: no-cache');
	}
	
	public function login()
		{
			$data=$_POST;
			$credential	=	array('user_name' => $data['uname'],'password' => md5($data['password']),'status'=>0);
			$query = $this->db->get_where('login_master' , $credential);
			if ($query->num_rows() > 0)
			{
				$row = $query->row();
				$up_values = array(
				"firebase_id" => $data['firebase_id'],
				);
				$result = $this->crud_operations->updateCommon("login_master",$up_values,array('emp_id' => $row->emp_id));
				
				//$code = rand(1000,9999);
				$code=1234;
				//$this->Sms_model->sms_security($code,$row->emp_id); 
				  
				echo json_encode(array("emp_id"=>$row->emp_id,"message"=>"Successfully Logged In","status"=>"true","security_code"=>$code,"role"=>$row->role ));
				
			}
	
			else
			{
				 echo json_encode(array("data"=>"NULL","message"=>"Login Invalid","status"=>"false"));
			}
		}

		public function emp_details()
		{
			$data=$_POST;

			$this->db->select('t1.*,t2.role');
			$this->db->from('employee_master as t1');
			$this->db->join('login_master as t2','t2.emp_id=t1.emp_id');
			$this->db->where(array("t1.emp_id"=>$data['emp_id']));
			$emp_details = $this->db->get()->row_array();
			//$data_array=array();

			if($emp_details['site_id']!="" && $emp_details['site_id']!=null)
			{
				$this->db->select('site_name , site_location');
				$this->db->from('site_master');
				$this->db->where(array("site_id"=>$emp_details['site_id']));
				$site  = $this->db->get()->row_array();
				$site_name=$site['site_name'];
			}
			else{
				$site_name = "NA";
			}
			

			$data_array=array("emp_name"=>$emp_details['name'],"emp_mobile"=>$emp_details['mobile'],"site_name"=>$site_name);
			header('Content-Type: application/json');
			echo json_encode($data_array);


		}


        public function attendance()
	{
		$data=$_POST;
		$currentTime=date('H:i');

		$check_in_entry = True;

		if (strtotime($currentTime) >= strtotime("10:31") && $data['type']=="in") {


			$permission_status = 1 ;

			

			/*$this->db->select('t1.*');
			$this->db->from('permission_master as t1');
			$this->db->where(array("t1.emp_id"=>$data['emp_id'],"DATE(t1.permission_date)"=>date('Y-m-d')));
			$this->db->order_by('t1.sno','DESC');
			$permission_check = $this->db->get()->row_array();

			if($permission_check=="")
			{

			$message = "Your Check In Time Exist - Contact Administrator";
			$check_in_entry=False;
			}
			else if(strtotime($permission_check['permission_time']) <= strtotime($currentTime)){

				$check_in_entry=True;
				//$message = "Your Check In Time & Permission Time  Match - Contact Administrator";
			}
			else
			{
				$check_in_entry=True;
				//$message = "Your Check In Time & Permission Time Not Match - Contact Administrator";
			}*/

			
			}
			else
			{
				$permission_status = 0 ;
			}
			


		
	
			
			if ($check_in_entry==True) {

		
		$this->db->select('t1.*');
		$this->db->from('attendance as t1');
		$this->db->where(array("t1.emp_id"=>$data['emp_id'],"t1.date"=>date('Y-m-d')));
		$attendance = $this->db->get()->result_array();
		
		$message="";
		$diff=0;
		if(count($attendance)>0)
		{

			$checkTime = strtotime($attendance[0]['in_time']);
			//$checkTime =strtotime('15:00:00');
			$loginTime = strtotime(date('H:i'));
			$diff = abs($checkTime - $loginTime);
			
		
		if($diff > 1200) 
		{

			


			if($data['type']=="in")
			{
				$up_values = array(
				"in_time" => date('H:i'),
				"in_address" => $data['post_adr'],
				);
				
				$message="Check In";

				log_message('error', "Check In Two Date : " .date('Y-m-d')." Emp Id: ".$data['emp_id']);

			log_message('error', print_r($up_values,TRUE));
			}
			else
			{
				$up_values = array(
				"out_time" => date('H:i'),
				"out_address" => $data['post_adr'],
				"out_lat" => $data['lat'],
				"out_lon" => $data['lon'],
				);
				
				$message="Check Out";

				log_message('error', "Check out Date : " .date('Y-m-d')." Emp Id: ".$data['emp_id']);

				log_message('error', print_r($up_values,TRUE));
			}
			$result = $this->crud_operations->updateCommon("attendance",$up_values,array("emp_id" => $data['emp_id'],"date"=>date('Y-m-d')));
		}
		else{
			$message="Already Check In Try after Some Times";
		}
		}
		
		else
		{
			
			if(isset($data['lon']))
			{
				$lon=$data['lon'];
			}
			else
			{
				$lon="";
			}
			
			if(isset($data['lat']))
			{
				$lat=$data['lat'];
			}
			else
			{
				$lat="";
			}
			$insert_values = array(
							"emp_id" => $data['emp_id'],
							"date" => date('Y-m-d'),
							"in_time" => date('H:i'),
							"lat" => $lat,
							"lon" => $lon,
							"in_address" => $data['post_adr'],
							"permission"=>$permission_status,
							"date_log"=>date('Y-m-d H:i:s'),
							);


			log_message('error', "Check In One Date : " .date('Y-m-d')." Emp Id: ".$data['emp_id']);

			log_message('error', print_r($insert_values,TRUE));
							
			$result = $this->crud_operations->insertCommon("attendance",$insert_values);
			$message="Check In";

			
		}

		}//End Time Checking
		
		header('Content-Type: application/json');
			
		
		echo json_encode(array( "message"=>$message,"status"=>"true"),JSON_PRETTY_PRINT);
		
		
	}
	
	public function attendance_check()
	{
		$data=$_POST;
		
		$this->db->select('t1.*');
		$this->db->from('attendance as t1');
		$this->db->where(array("t1.emp_id"=>$data['emp_id'],"t1.date"=>date('Y-m-d')));
		$attendance = $this->db->get()->result_array();
		
		if(count($attendance)>0)
		{
			$status="yes";
			if($attendance[0]['in_time']=="")
			{
				$in="no";
			}
			else
			{
				$in="yes";
				
			}
			
			if($attendance[0]['out_time']=="")
			{
				$out="no";
			}
			else
			{
				$out="yes";
				
			}
			
			
		}
		else
		{
			$status="no";
			$in=$out="no";
		}
		
		header('Content-Type: application/json');
		echo json_encode(array( "attendance"=>$status,"status"=>"true","in"=>$in,"out"=>$out),JSON_PRETTY_PRINT);
	}

	public function customer_master()
	{
			$data=$_POST;
			
			
			
			//$search_key=array();
			$search_key['key']=$data['key'];
			$user_id =(isset($data['user_id']) ? $data['user_id'] : "");

			if($user_id != "")
			{
				$this->db->select('t1.zone_id');
				$this->db->from('employee_master as t1');
				$this->db->where(array("t1.emp_id"=>$user_id));
				$emp_zone = $this->db->get()->row_array();

				//$zone_id = $emp_zone['zone_id'];
				if($emp_zone['zone_id']!="")
				{
					$search_key['zone_id'] = $emp_zone['zone_id'];
				}
				else{
					$search_key['zone_id'] = "0";
				}
				
			}
			else{
				$search_key['zone_id'] = "0";
			}

			$config = array();
			//$config["base_url"] = base_url() . "User_api/city_fetch_1/";
			$total_row = $this->Api_model->record_count($search_key);
			$config["total_rows"] = $total_row;
			$config["per_page"] = 30;
			$config['enable_query_strings'] = FALSE;
			$config['page_query_string'] = TRUE;
			$config['num_links'] = 10;
			$this->pagination->initialize($config);
			if(isset($data['page']) && $data['page']!=0 )
			{
				//$page = ($data['page']*2) ;
				$page_resu = ($config["per_page"]*$data['page']) ;
			}
			else
			{
				$page_resu = 0 ;
			}
			$cus_master= $this->Api_model->customer_master($config["per_page"],$page_resu,$search_key);
			
			$str_links = $this->pagination->create_links();
			
			if($str_links != "")
			{
			$num_pages = ceil($total_row / $config["per_page"]);
			
			}
			else
			{
				$num_pages = 0;
			}
			$cus_data=array();
			foreach($cus_master as $cus_master_1)
			{
				$cus_details= $this->Admin_modal->cus_details($cus_master_1['cus_id']);
			
				
				$this->db->select('t1.date_log, t1.reason_status,t2.name_status as name,t1.sno');
				$this->db->from('customer_log as t1');
				$this->db->join('status_master as t2','t2.sno=t1.reason_status');
				$this->db->where(array("t1.cus_id"=>$cus_master_1['cus_id'],"t1.status"=>"0"));
				$this->db->order_by('t1.sno','DESC');
				$query = $this->db->get();
				$last_records=$query->row_array();
				if(isset($last_records))
				{
					$last_record=$last_records['name'];
					$last_record_statusno=$last_records['reason_status'];
					$last_record_id=$last_records['sno'];
				}
				else
				{
					$last_record="No Last Update";
					$last_record_statusno=0;
					$last_record_id="0";
				}
			
				$cus_data[]=array(
									"cus_id"=>$cus_master_1['cus_id'],
									"name"=>$cus_master_1['company_name'],
									"contact_person"=>$cus_master_1['contact_person'],
									"city"=>$cus_details['city_name'],
									"district"=>$cus_details['dist_name'],
									"state"=>$cus_details['state_name'],
									"mobile_no"=>$cus_master_1['mobile_no'],
									"last_status"=>$last_record,
									"last_status_no"=>$last_record_statusno,
									"last_status_id"=>$last_record_id,
									);
			}
			
			header('Content-Type: application/json');
		echo json_encode(array( "page"=>$data['page'],"customer"=>$cus_data,"total_results"=>$total_row,"total_pages"=>$num_pages),JSON_PRETTY_PRINT);
	}


	public function list_status()
		{
			$this->db->select('t1.*');
			$this->db->from('status_master as t1');
			$this->db->where(array("t1.status"=>0));
			$this->db->order_by("t1.sno","ASC");
			$query = $this->db->get();
			$list_status= $query->result_array();
			
		// echo $this->db->last_query();
		$status_array=array();
		foreach($list_status as $list_status_1):
		 $status_array[]=array("status_id"=>$list_status_1['sno'],"status_name"=>$list_status_1['name_status']);
		endforeach;
		echo json_encode(array( "data"=>$status_array,"status"=>"true"),JSON_PRETTY_PRINT);
		
		}

		public function status_update()
		{
			$data=$_POST;
			//print_r($data); 
			$emp_id=$data['user_id'];
			$branch_id=1;
			/*if($data['status_change']==1)
			{
			$order_details=array();
			$i=0;
			foreach($data['part_no'] as $part_no):
			$order_details[]=$part_no.'~'.$data['pro_quantity'][$i];
			$i++;
			endforeach;
			}*/
			//print_r($order_details);

			if(isset($data['amount']) && $data['amount'] != "" && $data['amount'] != 0)
			{
				$amount = $data['amount'];
			}
			else
			{
				$amount = 0;
			}

			//$amount = $data['amount'];

			if(isset($data['confirm_status']))
			{
				$confirm_status = $data['confirm_status'];
			}
			else{
				$confirm_status = "No";
			}
			
			
			$insert_values = array(
						"cus_id" =>$data['cus_id'],
						"reason_status" =>$data['status_change'],
						"reason" => $data['status_remarks'] ,
						"amount" => $amount,
						"confirm_status" => $confirm_status ,
						"created_by" => $emp_id ,
						"location_id" => $branch_id ,
						"sales_lat" => $data['sales_lat'] ,
						"sales_lon" => $data['sales_lon'] ,
						"address"=>$data['sales_loc_adr'] ,
						"date_log" => date('Y-m-d H:i:s'),
						);
			
			
			$result = $this->crud_operations->insertCommon("customer_log",$insert_values);
			echo json_encode(array( "status"=>"true","message"=>"Updated Successfully"),JSON_PRETTY_PRINT);
		}


		public function status_details()
	{
			$data=$_POST;
			$this->db->select('t1.*,t2.name_status , t3.name as created_person');
			$this->db->from('customer_log as t1');
			$this->db->join('status_master as t2','t2.sno=t1.reason_status');
			$this->db->join('employee_master as t3','t3.emp_id=t1.created_by');
			$this->db->where(array("t1.sno"=>$data['log_id']));
			$details_log = $this->db->get()->row_array();
			
			
			
			$details_array=array("log_status"=>$details_log['name_status'],
									"log_date"=>$this->Admin_modal->date_change_2($details_log['date_log']),
									"created_by"=>$details_log['created_person'],
									"reason"=>$details_log['reason'],
									"reason_status"=>$details_log['reason_status'],
								    // "remarks" => $details_log['reason'],
									);
			echo json_encode(array( "data"=>$details_array,"status"=>"true"),JSON_PRETTY_PRINT);
		
	}

	public function user_activities()
	{
		
		   $data=$_POST;
		   
		  
		   
		   if(isset($data['from_date']) &&  $data['to_date'])
			{
				$from_date=$data['from_date'];
				$to_date=$data['to_date'];
			}
			else
			{
				$from_date=date('Y-m-d');
				$to_date=date('Y-m-d');
			}
		   
			$this->db->select('t1.*,t2.name_status , t3.name as created_person , t4.company_name as cus_name , t4.city , t4.district');
			$this->db->from('customer_log as t1');
			$this->db->join('status_master as t2','t2.sno=t1.reason_status');
			$this->db->join('customer_master as t4','t4.cus_id=t1.cus_id');
			$this->db->join('employee_master as t3','t3.emp_id=t1.created_by');
			$this->db->where(array("t1.created_by"=>$data['user_id']));
			$this->db->where(array("DATE(t1.date_log) >= " =>$from_date , "DATE(t1.date_log) <= " =>$to_date));
			$details_activities = $this->db->get()->result_array();
			$details_array=array();
			foreach($details_activities as $details_log)
			{
			$details_array[]=array(
									"cus_name"=>$details_log['cus_name'],
									"city_code"=>$details_log['city'],
									"district"=>$details_log['district'],
									"log_status"=>$details_log['name_status'],
									"reason_status"=>$details_log['reason_status'],
									"log_date"=>$this->Admin_modal->date_change_2($details_log['date_log']),
									"log_id"=>$details_log['sno'],
									"remarks"=>$details_log['reason'],
									"created_by"=>$details_log['created_person'],
									);
			}
			echo json_encode(array( "data"=>$details_array,"status"=>"true"),JSON_PRETTY_PRINT);
		
	}


	public function customer_history()
	{
		$data=$_POST;
		
		//$list_customer_history =$this->Tele_modal->list_customer_history($data['cus_id']);

		$this->db->select('t1.*,t2.name_status, t3.name as created_person');
		$this->db->from('customer_log as t1');
		$this->db->join('status_master as t2','t2.sno=t1.reason_status');
		$this->db->join('employee_master as t3','t3.emp_id=t1.created_by');
		$this->db->where(array("t1.cus_id"=>$data['cus_id'],"t1.status"=>'0'));
		$this->db->order_by("t1.date_log","DESC");
		$list_customer_history = $this->db->get()->result_array();
			//return $query->result_array();

		
		$cus_data=array();
		foreach($list_customer_history as $list_customer_history_1)
		{
			$cus_data[]=array(
							"date"=>$this->Admin_modal->date_change_2($list_customer_history_1['date_log']),
							"status"=>$list_customer_history_1['name_status'],
							"remarks"=>$list_customer_history_1['reason'],
							"created_by"=>$list_customer_history_1['created_person'],
							);
		}
		
		header('Content-Type: application/json');
		echo json_encode(array( "data"=>$cus_data,"status"=>"true"),JSON_PRETTY_PRINT);
	}

	public function list_city()
	{
		$list_citys =$this->Admin_modal->list_city();
	
        
		$city_array = array();

		foreach($list_citys as $list_city)
		{
                 $city_array[] = array("id"=>$list_city['city_code'],"name"=>$list_city['city_name']);
		}

		header('Content-Type: application/json');
		echo json_encode(array( "data"=>$city_array,"status"=>"true"),JSON_PRETTY_PRINT);
	}

	public function list_district()
	{
		$list_districts =$this->Admin_modal->list_district();
		
		$district_array = array();

		foreach($list_districts as $list_district)
		{
                 $district_array[] = array("id"=>$list_district['dist_code'],"name"=>$list_district['dist_name']);
		}

		header('Content-Type: application/json');
		echo json_encode(array( "data"=>$district_array,"status"=>"true"),JSON_PRETTY_PRINT);
	}

	public function list_state()
	{
		$list_states =$this->Admin_modal->list_state();
		
		$state_array = array();

		foreach($list_states as $list_state)
		{
                 $state_array[] = array("id"=>$list_state['state_code'],"name"=>$list_state['state_name']);
		}

		header('Content-Type: application/json');
		echo json_encode(array( "data"=>$state_array,"status"=>"true"),JSON_PRETTY_PRINT);
	}

	public  function customer_add()
	{
		//print_r($_POST);
		$data=$_POST;

			$this->db->select('t1.cus_id');
			$this->db->from('customer_master as t1');
			$this->db->where(array("t1.status"=>0,"t1.mobile_no"=>$data['cus_mobile']));
			$this->db->order_by("t1.cus_id","ASC");
			$query = $this->db->get();
			$check_existing= $query->result_array();

	if(count($check_existing) == 0)
	{

		$user_id =(isset($data['user_id']) ? $data['user_id'] : "");

			if($user_id != "")
			{
				$this->db->select('t1.zone_id');
				$this->db->from('employee_master as t1');
				$this->db->where(array("t1.emp_id"=>$user_id));
				$emp_zone = $this->db->get()->row_array();

				//$zone_id = $emp_zone['zone_id'];
				if($emp_zone['zone_id']!="")
				{
					$zone_id = $emp_zone['zone_id'];
				}
				else{
					$zone_id = "0";
				}
				
			}
			else{
				$zone_id = "0";
			}

		$insert_values = array(
			"contact_person" => $data['cus_person'],
			"company_name"=>$data['cus_name'],
			"address"=>$data['cus_adr'],
			"city"=>$data['cus_city'],
			"district"=>$data['cus_district'],
			"state"=>$data['cus_state'],
			"zone"=>$zone_id,
			"cus_type"=>$data['cus_type'],
			"industry_type"=>$data['ind_type'],
			"mobile_no"=>$data['cus_mobile'],
			"mail_id"=>$data['cus_email'],
			"contact_value"=>$data['con_value'],
			"date_log"=>date('Y-m-d H:i:s'),
		
		);
		$result = $this->crud_operations->insertCommon("customer_master",$insert_values);

		$cus_id=$result[0]['lastInsertID'];	
	      
		   header('Content-Type: application/json');

		echo json_encode(array("status"=>"true","inserted_cus_id"=>$cus_id,"message"=>"Customer Created Succesfully"),JSON_PRETTY_PRINT);
	}
	else{

		header('Content-Type: application/json');

		echo json_encode(array("status"=>"false","inserted_cus_id"=>0,"message"=>"Customer Already Exist"),JSON_PRETTY_PRINT);
	}
	}

	public function customer_details()
		{
			$data=$_POST;
			
			$cus_details= $this->Admin_modal->cus_details($data['cus_id']);
			//$cus_data=array();
			
			$cus_master_1=$cus_details;
			/*foreach($cus_master as $cus_master_1)
			{*/

			
				$cus_data=array(
									"cus_id"=>$cus_master_1['cus_id'],
									"name"=>$cus_master_1['company_name'],
									"contact_person"=>$cus_master_1['contact_person'],
									"mail_id"=>$cus_master_1['mail_id'],
									"mobile"=>$cus_master_1['mobile_no'],
									"address"=>$cus_master_1['address'],
									
									"city"=>$cus_master_1['city_name'],
									"district"=>$cus_master_1['dist_name'],
									"state"=>$cus_master_1['state_name'],
									);
			/*}*/
			header('Content-Type: application/json');
		
			//echo json_encode(array( "data"=>$cus_data,"status"=>"true"),JSON_PRETTY_PRINT);
			echo json_encode($cus_data);
		}

		


		public function list_employee()
		{

			$data = $_POST;

			$this->db->select('t1.site_id');
			$this->db->from('employee_master as t1');
			$this->db->where(array("t1.status"=>0,"t1.emp_id"=>$data['emp_id']));
			$this->db->order_by("t1.emp_id","ASC");
			$query = $this->db->get();
			$get_site_id= $query->row_array();

			$this->db->select('t1.*');
			$this->db->from('employee_master as t1');
			$this->db->where(array("t1.status"=>0,"t1.site_id"=>$get_site_id['site_id']));
			//$this->db->where(array("t1.status"=>0,"t1.emp_id"=>$data['emp_id']));

			$this->db->order_by("t1.emp_id","ASC");
			$query = $this->db->get();
			$list_emp= $query->result_array();

			//echo $this->db->last_query();
			
		// echo $this->db->last_query();
		$status_array=array();
		foreach($list_emp as $list_emp_1):
		 $status_array[]=array("emp_id"=>$list_emp_1['emp_id'],"emp_name"=>$list_emp_1['name']);
		endforeach;
		echo json_encode(array( "data"=>$status_array,"status"=>"true"),JSON_PRETTY_PRINT);
		
		}


		public function year_list()
		{
			$years = array("2022","2023","2024","2025");
			$year_array = array();
			foreach($years as $year)
			{
				$year_array[] = array("year"=>$year);
			}
			
			echo json_encode(array("data"=>$year_array),JSON_PRETTY_PRINT);

		}


		public function attendance_view()
		{
			$data=$_POST;
			$month = $data['month'];
			$year = $data['year'];
			$user_id = $data['user_id'];

			$query_date = $year.'-'.$month.'-01';
			$from_date=date('Y-m-01', strtotime($query_date));
			$cur_month = date('m');
			$cur_day = date('d');
			if($month==$cur_month)
			{
				$to_date= date('Y-m-d');
			}
			else{
				$to_date= date('Y-m-t', strtotime($query_date));
			}

			$date_list=$this->Admin_modal->getDatesFromRange($from_date,$to_date);

			$data_array=array();

			foreach($date_list as $date_list_1):

				$date_no=explode(' ',$date_list_1);
				$unixTimestamp = strtotime($date_list_1);
				$dayOfWeek = date("d-D", $unixTimestamp);
				$dayOfWeek1 = date("D", $unixTimestamp);
				$f_date=$this->Admin_modal->date_MMtomm($date_list_1);

				$this->db->select('t1.*');
				$this->db->from('attendance as t1');
				$this->db->where(array("DATE(t1.date)"=>$f_date,"t1.emp_id"=>$user_id,"t1.status"=>0));
				$emp_attendance = $this->db->get()->row_array();

				if($emp_attendance!="")
                {
                    $in_time = $emp_attendance['in_time'];
                    $out_time = $emp_attendance['out_time'];

					

                    if($emp_attendance['in_time']!="" && $emp_attendance['out_time'] !="")
                    {
                        $diff= (strtotime($emp_attendance['out_time']) - strtotime($emp_attendance['in_time']));
                        $total  = $diff / 60;
                        $total_hours        = floor ($diff / (60 * 60));
                        $minutes = $diff % (60 * 60);
                        $total_minutes = floor ($minutes / 60);
                        $total_hours_worked = sprintf('%02dh%02dm', $total_hours, $total_minutes);

						if($total_hours>9)
						{
						$ot="OT";
						}
						else{
						$ot="";
						}

                        
                    }
                    else{
                        $total_hours_worked="Er.";
						$ot="";
                    }
                    $attendance = $total_hours_worked;

					
                }
                else{

				$get_holiday=$this->Admin_modal->get_holiday($f_date);
				$in_time=$out_time="";
				$ot="";

                if($get_holiday=="")
                {

                    if($dayOfWeek1=="Sun")
                    {
                        $attendance = "HL";      
                    }
                    else{
                    $attendance = "AB";
                   
                    }
                }
                else{
                    $attendance = $get_holiday;
                
                }
                }



				$data_array[]=array("date"=>$dayOfWeek,"in_time"=>$in_time,"out_time"=>$out_time,"attendance"=>$attendance,"ot"=>$ot);


			endforeach;

			echo json_encode(array( "data"=>$data_array,"status"=>"true"),JSON_PRETTY_PRINT);

		}

		public function list_product()
		{

			$data = $_POST;

			$this->db->select('t1.*');
			$this->db->from('product_master as t1');
			$this->db->where(array("t1.status"=>0));
			//$this->db->order_by("t1.emp_id","ASC");
			$query = $this->db->get();
			$list_products= $query->result_array();

			
			//echo $this->db->last_query();
			
		// echo $this->db->last_query();
		$status_array=array();
		foreach($list_products as $list_product):

			$this->db->select('SUM(t1.quantity) as stock_count');
			$this->db->from('stock_in as t1');
			$this->db->where(array("t1.pro_id"=>trim($list_product['sno'])));
			$stock_list = $this->db->get()->row_array();

			if($stock_list['stock_count']>0)
			{

			
		 $status_array[]=array("pro_id"=>$list_product['sno'],"pro_name"=>$list_product['pro_name'],"uom"=>$list_product['uom']);
			}
		endforeach;
		echo json_encode(array( "data"=>$status_array,"status"=>"true"),JSON_PRETTY_PRINT);
		
		}

		public function product_request()
		{

			$data = $_POST;

			$format	=	$this->db->get_where('prefix_setting' , array('prefix_id'=>'2'))->row()->format;
			$number	=	$this->db->get_where('prefix_setting' , array('prefix_id'=>'2'))->row()->number;
			
			$req_code=$format.str_pad($number, 4 , "0", STR_PAD_LEFT);

			$request_datas = array(
				"site_id" => $data['site_id'] ,
				"request_no" => $req_code ,
				"product_list" => $data['request_list'] ,
				"created_at" => date('Y-m-d H:i:s') ,
				"created_by" => $data['user_id'] ,
				);
				
				$result = $this->crud_operations->insertCommon("pro_request",$request_datas);

				$up_ser_values = array("number" => $number+1);
			$resultsss = $this->crud_operations->updateCommon("prefix_setting",$up_ser_values,array("prefix_id" =>"2"));

		echo json_encode(array( "message"=>"Request Insert Succesfully","status"=>"true"),JSON_PRETTY_PRINT);
		
		}

		public function consumption_insert()
		{

			$data = $_POST;

			$request_datas = array(
				"site_id" => $data['site_id'] ,
				"consumption_list" => $data['consumption_list'] ,
				"month" => $data['month'] ,
				"year" => $data['year'] ,
				"created_at" => date('Y-m-d H:i:s') ,
				"created_by" => $data['user_id'] ,
				);
				
				$result = $this->crud_operations->insertCommon("site_consumption",$request_datas);

		echo json_encode(array( "message"=>"Consumption Insert Succesfully","status"=>"true"),JSON_PRETTY_PRINT);
		
		}

		public function list_site()
		{
			$data = $_POST;
			$this->db->select('t1.site_id');
			$this->db->from('employee_master as t1');
			$this->db->where(array("t1.status"=>0,"t1.emp_id"=>$data['user_id']));
			$this->db->order_by("t1.emp_id","ASC");
			$query = $this->db->get();
			$get_site_id= $query->row_array();

			if($get_site_id['site_id']!="")
			{
				$exp_site_id = explode(',',$get_site_id['site_id']);

				$this->db->select('t1.*');
			$this->db->from('site_master as t1');
			$this->db->where(array("t1.status"=>0));
			$this->db->where_in("t1.site_id",$exp_site_id);
			$query = $this->db->get();
			$list_sites= $query->result_array();

			$status_array=array();
				foreach($list_sites as $list_site):
							$status_array[]=array("site_id"=>$list_site['site_id'],"site_name"=>$list_site['site_name']);
				endforeach;

		     echo json_encode(array( "data"=>$status_array,"site_count"=>count($exp_site_id),"status"=>True),JSON_PRETTY_PRINT);


			}
			else{
				echo json_encode(array( "message"=>"No Site Assigned","status"=>False),JSON_PRETTY_PRINT);
			}

		}

		public function list_product_for_consumption()
		{

			$data = $_POST;
			
			$this->db->select('t1.*');
			$this->db->from('site_consumption as t1');
			$this->db->where(array("t1.status"=>0,"t1.month"=>date('m'),"t1.year"=>date('Y'),"t1.site_id"=>$data['site_id']));
			$query = $this->db->get();
			$consumption_check= $query->result_array();

			//if(count($consumption_check)==0)
			//{

			$this->db->select('t1.*');
			$this->db->from('product_master as t1');
			$this->db->where(array("t1.status"=>0));
			//$this->db->order_by("t1.emp_id","ASC");
			$query = $this->db->get();
			$list_products= $query->result_array();

			
			//echo $this->db->last_query();
			
		// echo $this->db->last_query();
		$status_array=array();
		foreach($list_products as $list_product):
		 $status_array[]=array("pro_id"=>$list_product['sno'],"pro_name"=>$list_product['pro_name'],"uom"=>$list_product['uom']);
		endforeach;
		 echo json_encode(array( "data"=>$status_array,"status"=>"true","message"=>"Consumption Product List"),JSON_PRETTY_PRINT);
	/*}
	else{
		 echo json_encode(array( "data"=>array(),"status"=>"false","message"=>"Consumption Entry Already Available For This Month "),JSON_PRETTY_PRINT);
	}*/
		
		}


		public function insert_expense()
	{
			$data=$_POST;
			
			if(isset($data['site_id']) && $data['site_id']!="")
			{
				$site_id=$data['site_id'];
			}
			else
			{
				$site_id="";
			}
			
			
			$insert_values = array(
							"emp_id" => $data['emp_id'],
							"date" => $this->Admin_modal->date_change_1($data['date']), 
							"expense_type" => $data['expense_type'],
							"amount"=>$data['amount'], 
							"site_id" => $site_id,   
							"descrp" => $data['descrp'],
							"date_log" => date('Y-m-d H:i:s'),
							);
			$result = $this->crud_operations->insertCommon("expense_master",$insert_values);
			$exp_id=$result[0]['lastInsertID'];
			echo json_encode(array("status"=>true,"message"=>"Expense Insert Successfuly","exp_id"=>$exp_id));
			
			
	}
	
	
	public function list_expense()
	{
			$data=$_POST;
			
			$this->db->select('t1.*');
			$this->db->from('expense_master as t1');
			$this->db->where(array("t1.status"=>0,"t1.emp_id"=>$data['emp_id']));
			
			if(isset($data['from_date']) &&  $data['to_date'])
			{
				$from_date=$this->Admin_modal->date_change_1($data['from_date']);
				$to_date=$this->Admin_modal->date_change_1($data['to_date']);
			}
			else
			{
				$from_date=date('Y-m-d');
				$to_date=date('Y-m-d');
			}
		   
			$this->db->where(array("DATE(t1.date) >= " =>$from_date , "DATE(t1.date) <= " =>$to_date)); 
			
			$this->db->order_by('t1.date_log','DESC');
			$ret_datas = $this->db->get()->result_array();
			 $arrays=array();
			 foreach($ret_datas as $ret_datas_1)
			 {
				 $array_atc=array();
				 if($ret_datas_1['attachment']!="")
				 {
					 $attach_ment=explode(',',$ret_datas_1['attachment']);
					 foreach($attach_ment as $attach_ment_1)
					 {
						 //$array_atc[]=array("image"=>base_url()."assets/expense_image/".$attach_ment_1); 
						 $array_atc[]=base_url()."assets/expense_image/".$attach_ment_1;
					 }
				 }
				 else
				 {
					 $attach_ment=array();
				 }
				 
				 $this->db->select('t1.type_name,t1.type_id');
			$this->db->from('expense_type as t1');
			$this->db->where(array("t1.type_id"=>$ret_datas_1['expense_type']));
			$exp_type = $this->db->get()->row_array();
					 
				
				 $arrays[]=array(
				 		"exp_date"=>$ret_datas_1['date'],
						"exp_type"=>$exp_type['type_name'],
						"exp_id"=>$ret_datas_1['exp_id'],
						"amount"=>$ret_datas_1['amount'],
						//"descrp"=>$ret_datas_1['descrp'],
						//"attachment"=>implode(',',$array_atc),
						);
			 }
			echo json_encode(array("data"=>$arrays,"status"=>true));
	}
	
	public function exp_type_drop()
	{
			$data=$_POST;
			
			
			$this->db->select('t1.type_name,t1.type_id');
			$this->db->from('expense_type as t1');
			$this->db->where(array("t1.status"=>0));
			$ret_datas = $this->db->get()->result_array();
			 $arrays=array();
			 foreach($ret_datas as $ret_datas_1)
			 {
				 
				 $arrays[]=array(
				 		"type_name"=>$ret_datas_1['type_name'],
						 "type_id"=>$ret_datas_1['type_id'],
						);
			 }
			 
			echo json_encode(array("data"=>$arrays,"status"=>true),JSON_PRETTY_PRINT);
			
			
	}
	
	
	
	
	public function expense_details()
	{
			$data=$_POST;
			
			
			$this->db->select('t1.*');
			$this->db->from('expense_master as t1');
			$this->db->where(array("t1.status"=>0,"t1.exp_id"=>$data['exp_id']));
			$ret_datas = $this->db->get()->row_array();
			
			//if($array_atc)
			$array_atc=array();
			$attach_ment=explode(',',$ret_datas['attachment']);
			if($ret_datas['attachment']=="")
			{
				$array_atc=array();
			}
			else
			{
			foreach($attach_ment as $attach_ment_1)
			{
			 //$array_atc[]=array("image"=>base_url()."assets/expense_image/".$attach_ment_1); 
			 $array_atc[]=array('image'=>base_url()."assets/expense_image/".$attach_ment_1);
			}
			}
			
			 
			echo json_encode(array("descrp"=>$ret_datas['descrp'],"attachment"=>$array_atc),JSON_PRETTY_PRINT);
			
			
	}
	
	
	
	
	public function expense_img_upload()
	{
		
		$data=$_POST;
		define('UPLOAD_DIR', 'assets/expense_image/');
		$exp_image=explode('~~',$data['attach']);
		$attachment_1=array();
		foreach($exp_image as $exp_image_1)
		{
			if($exp_image_1!="")
			{
				$image_base64 = base64_decode($exp_image_1);
				$file_names=md5(uniqid(rand(), true));
				$file = UPLOAD_DIR . $file_names . '.png';
				$file_name = $file_names . '.png';
				file_put_contents($file, $image_base64);
				$attachment_1[]=$file_name;
			}
		}
		$attachment=implode(',',$attachment_1);
		
		$insert_values = array(
							"attachment" => $attachment,
							);
							
		$result = $this->crud_operations->updateCommon("expense_master",$insert_values,array("exp_id"=>$data['exp_id']));
		
		echo json_encode(array("status"=>true),JSON_PRETTY_PRINT);   
	}
		
		public function test()
		{
		    	$data=$_GET;
		    	
            log_message('error', "PANELL DATA " .date('Y-m-d'));

		}
		
		
		public function consumption_year_list()
		{
		    $data = $_POST;
			$years = array("2023","2024","2025");
			$year_array = array();
			foreach($years as $year)
			{
				$year_array[] = array("year"=>$year);
			}
			
			echo json_encode(array("data"=>$year_array),JSON_PRETTY_PRINT);

		}
		
		public function consumption_month_list()
		{
		    $data = $_POST;
			$months = array(1 => 'Jan.', 2 => 'Feb.', 3 => 'Mar.', 4 => 'Apr.', 5 => 'May', 6 => 'Jun.', 7 => 'Jul.', 8 => 'Aug.', 9 => 'Sep.', 10 => 'Oct.', 11 => 'Nov.', 12 => 'Dec.');
			$month_array = array();
			foreach($months as $key=>$month)
			{
				$month_array[] = array("month_id"=>$key,"month_name"=>$month);
			}
			
			echo json_encode(array("data"=>$month_array),JSON_PRETTY_PRINT);

		}

// From 15-08-2023

public function list_assigned_employees()
		{

			$data = $_POST;

			$this->db->select('t1.*');
			$this->db->from('employee_master as t1');
			$this->db->where(array("t1.status"=>0,"t1.site_id"=>$data['site_id']));
			//$this->db->where(array("t1.status"=>0,"t1.emp_id"=>$data['emp_id']));

			$this->db->order_by("t1.emp_id","ASC");
			$query = $this->db->get();
			$list_emp= $query->result_array();

			//echo $this->db->last_query();
			
		// echo $this->db->last_query();
		$status_array=array();
		foreach($list_emp as $list_emp_1):
		 $status_array[]=array("emp_id"=>$list_emp_1['emp_id'],"emp_name"=>$list_emp_1['name']);
		endforeach;
		echo json_encode(array( "data"=>$status_array,"status"=>"true"),JSON_PRETTY_PRINT);
		
		}

		public function counter_stock()
		{

			$data = $_POST;

			$list_products =$this->Admin_modal->list_products();

				$this->db->select('site_name , site_location');
				$this->db->from('site_master');
				$this->db->where(array("site_id"=>$data['site_id']));
				$site  = $this->db->get()->row_array();
				$site_name=$site['site_name'];

			//echo $this->db->last_query();
			
		// echo $this->db->last_query();
		$stock_array=array();
		foreach($list_products as $list_product):

			$this->db->select('SUM(t1.quantity) as stock_count');
			$this->db->from('counter_stock as t1');
			$this->db->where(array("t1.pro_id"=>trim($list_product['sno']),"t1.site_id"=>trim($data['site_id'])));
			$stock_list = $this->db->get()->row_array();

			if($stock_list['stock_count'] > 0 )
			{
				 $stock_array[]=array("pro_id"=>$list_product['sno'],"pro_name"=>$list_product['pro_name'],"stock_quantity"=>round($stock_list['stock_count'],2),"uom"=>$list_product['uom']);
			}
		endforeach;
		echo json_encode(array( "data"=>$stock_array,"site_name"=>$site_name,"as_on_date"=>date('d-m-y'),"status"=>"true"),JSON_PRETTY_PRINT);
		
		}
// From 16-09-2023

public function advance_insert()
		{

			$data = $_POST;

			$request_datas = array(
				"emp_id" => $data['user_id'] ,
				"amount" => $data['amount'] ,
				"remarks" => $data['notes'] ,
				"adv_date" => $data['adv_date'] ,
				"date_log" => date('Y-m-d H:i:s') ,
				"status" => 0 ,
				"created_by" => $data['user_id'] ,
				);
				
				$result = $this->crud_operations->insertCommon("advance_master",$request_datas);

		echo json_encode(array( "message"=>"Advance Created Succesfully","status"=>"true"),JSON_PRETTY_PRINT);
		
		}

		public function list_advance()
		{

			$data = $_POST;

			$this->db->select('t1.*');
			$this->db->from('advance_master as t1');
			$this->db->where(array("t1.status"=>0,"t1.emp_id"=>$data['user_id']));
			//$this->db->where(array("t1.status"=>0,"t1.emp_id"=>$data['emp_id']));

			$this->db->order_by("t1.sno","DESC");
			$query = $this->db->get();
			$list_advances= $query->result_array();

			//echo $this->db->last_query();
			
		// echo $this->db->last_query();
		$advance_array=array();
		foreach($list_advances as $list_advance):
		 $advance_array[]=array("advance_date"=>$list_advance['adv_date'],
		 							"advance_amount"=>$list_advance['amount'],
									 "notes"=>$list_advance['remarks'],
									 "status"=>"Requested",
								);
		endforeach;
		echo json_encode(array( "data"=>$advance_array,"status"=>"true"),JSON_PRETTY_PRINT);
		
		}

		public function salary_view()
		{

			$data = $_POST;
			$months = array(1 => 'Jan.', 2 => 'Feb.', 3 => 'Mar.', 4 => 'Apr.', 5 => 'May', 6 => 'Jun.', 7 => 'Jul.', 8 => 'Aug.', 9 => 'Sep.', 10 => 'Oct.', 11 => 'Nov.', 12 => 'Dec.');
			$year = $data['year']; 
$f_data = array();
			foreach($months as $month):
$f_data[]=array(
	"month"=>$month,
	"year"=>$year,
	"per_day_salary"=>100,
	"gross_salary"=>10000,
	"working_days"=>24,
	"lop"=>0,
	"extra_working_days"=>1,
	"actual_gross"=>9000,
	"employee_pf"=>150,
	"employee_esi"=>125,
	"employer_pf"=>140,
	"employer_esi"=>110,
	"ctc_amount"=>8500,
	"extra_working_amount"=>500,
	"advance"=>350,
	"ot_hrs"=>"5 hrs",
	"ot_amount"=>"500",
	"orb"=>50,
	"f_salary"=>9100,

);

			endforeach;
			
		echo json_encode(array( "data"=>$f_data,"status"=>"true"),JSON_PRETTY_PRINT);
		
		}

		public function request_view()
		{
			$data = $_POST;
			$emp_id = $data['user_id'];
			$site_id = $data['site_id'];
		
			$this->db->select('t1.*,t2.site_name,t3.name as created_name');
			$this->db->from('pro_request as t1');
			$this->db->join('site_master as t2',"t2.site_id = t1.site_id");
			$this->db->join('employee_master as t3',"t3.emp_id = t1.created_by");
			$this->db->where(array("t1.status"=>"0","t1.site_id" => $site_id));
			$this->db->order_by("t1.sno","DESC");
			$list_requests = $this->db->get()->result_array();
            $f_data = array();
			foreach($list_requests as $list_request):
				$f_data[]=array(
			"request_id"=>$list_request['sno'],
			"request_no"=>$list_request['request_no'], 
			"request_date"=>$list_request['created_by'],
			"request_by"=>$list_request['created_name'],
			"site_name"=>$list_request['site_name'],
			"request_status"=>"Requested"
				);
		    endforeach;

			echo json_encode(array( "data"=>$f_data,"status"=>"true"),JSON_PRETTY_PRINT);

		}

		public function request_view_detail()
		{
			$data = $_POST;
			$request_id = $data['request_id'];
			$request_detail =$this->Admin_modal->request_detail($data['request_id']);
		
			$request_lists = json_decode($request_detail['product_list'],true);
			$f_data = array();

			
			foreach($request_lists['request_list'] as $request_list):

				$this->db->select('t1.*');
				$this->db->from('product_master as t1');
				$this->db->where(array("t1.sno"=>$request_list['pro_id']));
				$this->db->order_by("t1.sno","DESC");
				$product_detail = $this->db->get()->row_array();

				$f_data[]=array(
			"product_name"=>$product_detail['pro_name'],
			"uom"=>$product_detail['uom'], 
			"quantity"=>$request_list['quantity'],
			
				);
		    endforeach;

			echo json_encode(array( "request_no"=>$request_detail['request_no'],"request_detail"=>$f_data,"status"=>"true"),JSON_PRETTY_PRINT);

		}

		public function consumption_view()
		{
			$data = $_POST;
			$emp_id = $data['user_id'];
			$month=$data['month'];
			$year=$data['year'];
			$site_id=$data['site_id'];
		
			$this->db->select('t1.site_name');
			$this->db->from('site_master as t1');
			$this->db->where(array("t1.site_id"=>$site_id));
			$this->db->where(array("t1.status"=>"0"));
			$site_details = $this->db->get()->row_array();


			$this->db->select('t1.*,t2.site_name,t3.name as emp_name');
			$this->db->from('site_consumption as t1');
			$this->db->join('site_master as t2',"t2.site_id = t1.site_id");
			$this->db->join('employee_master as t3','t3.emp_id=t1.created_by');
			$this->db->where(array("t1.month "=>$month,"t1.year"=>$year,"t1.site_id"=>$site_id));
			$this->db->where(array("t1.status"=>"0"));
			$consumption_lists = $this->db->get()->result_array();

			$consum_products = array();
			$consum_productss = array();
			foreach($consumption_lists  as $consumption_list):


			$ex_cons_pro = json_decode($consumption_list['consumption_list'],true);

			foreach($ex_cons_pro['consumption_list'] as $key=>$consumpitons)
			{
			$consum_products[] = array("pro_id"=>$consumpitons['pro_id'],"quantity"=>$consumpitons['quantity'],"cons_id"=>$consumption_list['sno'],"treatment"=>$consumpitons['treatment']);
			}

			endforeach;

			//echo "<pre>".print_r($consum_products,true)."</pre>";

			$consum_products =  array_map("unserialize", array_unique(array_map("serialize", $consum_products)));




			//$consum_products_1 = array_reduce($consum_products, 'array_merge', array());


			$this->db->select('t1.*');
			$this->db->from('consumption_status as t1');
			$this->db->where(array("t1.site_id"=>$site_id,"t1.month "=>$month,"t1.year"=>$year));
			$consumption_status = $this->db->get()->row_array();

			if($consumption_status=="")
			{
			$entry = true;
			}
			else
			{
			$entry = false;
			}
			$f_data = array();

			if(isset($consum_products) && count($consum_products)>0)
    {
			$i=1;

			

			foreach($consum_products  as $consum_product):

				
				$this->db->select('t1.*,');
				$this->db->from('product_master as t1');
				$this->db->where(array("t1.sno"=>$consum_product['pro_id']));
				$pro_detail = $this->db->get()->row_array();

				$f_data[]=array(
					"pro_name"=>$pro_detail['pro_name'],
					"uom"=>$pro_detail['uom'],
					"quantity"=>$consum_product['quantity'],
					"treatment"=>(isset($consum_product['treatment']) ? $consum_product['treatment'] : "0"),
				);


			endforeach;

				
	}
	else{
		$f_data[]=array(
			"pro_name"=>"No Result Found",
			"uom"=>"",
			"quantity"=>"",
			"treatment"=>"",
		);
	}

			echo json_encode(array( "data"=>$f_data,"status"=>"true"),JSON_PRETTY_PRINT);

		}

    }
