<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Admin_modal extends CI_Model
{

	function __construct()
	{
		parent::__construct();
		//$this->load->library('Numbertowords');
		$this->load->helper('path');
	}

	/*Date Change Format*/
	public function date_change_1($date_val)
	{
		$date_val = str_replace('/', '-', $date_val);
		$datea = strtotime($date_val);
		$date = date('Y-m-d', $datea);
		return $date;
	}

	public function date_change_2($date_val)
	{
		$date_val = str_replace('/', '-', $date_val);
		$datea = strtotime($date_val);
		$date = date('d-m-Y', $datea);
		return $date;
	}

	public function date_change_time($date_val)
	{
		$date_val = str_replace('/', '-', $date_val);
		$datea = strtotime($date_val);
		$date = date('d-m-Y h:i A', $datea);
		return $date;
	}

	public function date_change_time_month($date_val)
	{
		$date_val = str_replace('/', '-', $date_val);
		$datea = strtotime($date_val);
		$date = date('d-M-Y h:i A', $datea);
		return $date;
	}

	public function date_change_month($date_val)
	{
		$date_val = str_replace('/', '-', $date_val);
		$datea = strtotime($date_val);
		$date = date('d-M-Y', $datea);
		return $date;
	}

	public function date_change_only_time($date_val)
	{

		$date_val = str_replace('/', '-', $date_val);
		$datea = strtotime($date_val);
		$date = date('h:i A', $datea);
		return $date;
	}

	public function date_MMtomm($date_val)
	{
		//$date_val=str_replace('/', '-', $date_val);
		$datea = strtotime($date_val);
		$date = date('Y-m-d', $datea);
		return $date;
	}

	public function days_week($date_val, $type)
	{

		$unixTimestamp = strtotime($date_val);
		if ($type == "Short") {
			$dayOfWeek = date("D", $unixTimestamp);
		} else {
			$dayOfWeek = date("l", $unixTimestamp);
		}
		return $dayOfWeek;
	}

	public function date_change_default($date_val)
	{
		//$date_val=str_replace('/', '-', $date_val);
		$datea = strtotime($date_val);
		$date = date('Y-m-d H:i:s', $datea);
		return $date;
	}

	public function list_city($branch_id = '')
	{
		$this->db->select('t1.city_name,t1.city_code');
		$this->db->from('city_master as t1');
		$this->db->order_by("t1.city_name", "ASC");
		$this->db->group_by('t1.city_name');
		$this->db->where(array("t1.city_name !=" => ""));
		$query = $this->db->get();
		return $query->result_array();
		//return $query->result_array();

	}

	public function list_district($branch_id = '')
	{
		$this->db->select('t1.dist_name,t1.dist_code');
		$this->db->from('district_master as t1');
		$this->db->order_by("t1.dist_name", "ASC");
		$this->db->group_by('t1.dist_name');
		$this->db->where(array("t1.dist_name !=" => ""));
		$query = $this->db->get();
		return $query->result_array();
		//return $query->result_array();

	}

	public function list_state($branch_id = '')
	{
		$this->db->select('t1.state_name,t1.state_code');
		$this->db->from('state_master as t1');
		$this->db->order_by("t1.state_name", "ASC");
		$this->db->group_by('t1.state_name');
		$this->db->where(array("t1.state_name !=" => ""));
		$query = $this->db->get();
		return $query->result_array();
		//return $query->result_array();

	}



	public function list_employee($branch_id = '')
	{
		$this->db->select('t1.*,t2.user_id,t2.role,t2.org_pwd,t2.user_name');
		$this->db->from('employee_master as t1');
		$this->db->join('login_master as t2', "t2.emp_id = t1.emp_id");

		$this->db->where(array("t1.status !=" => 2));
		$query = $this->db->get();
		return $query->result_array();
		//return $query->result_array();

	}

	public function emp_details($emp_id = '')
	{
		$this->db->select('t1.*,t2.user_id,t2.role,t2.org_pwd,t2.user_name');
		$this->db->from('employee_master as t1');
		$this->db->join('login_master as t2', "t2.emp_id = t1.emp_id");
		$this->db->where(array("t1.emp_id" => $emp_id));
		$query = $this->db->get();
		return $query->row_array();
		//return $query->result_array();

	}

	public function list_filteremployee($filter = array())
	{
		$this->db->select('t1.*,t2.user_id,t2.role,t2.org_pwd,t2.user_name');
		$this->db->from('employee_master as t1');
		$this->db->join('login_master as t2', "t2.emp_id = t1.emp_id");
		if (count($filter) > 0 && $filter['site_id'] != "all") {
			$this->db->where(array("t1.site_id" => $filter['site_id']));
		}

		//$this->db->where(array("t1.emp_code"=>"HHH0009"));
		$this->db->where(array("t1.status" => 0, "t2.role!=" => "admin"));
		$this->db->order_by("t1.emp_code", "ASC");
		//$this->db->limit(15);
		$list_emp = $this->db->get()->result_array();
		return $list_emp;
	}

	public function list_allemployee($filter = array())
	{
		$this->db->select('t1.emp_id,t1.name,t1.emp_code,t1.pf_status,t1.gross,t1.gross_pf_esi,t2.user_id,t2.role,t2.org_pwd,t2.user_name');
		$this->db->from('employee_master as t1');
		$this->db->join('login_master as t2', "t2.emp_id = t1.emp_id");

		if (count($filter) > 0 && isset($filter['site_id']) && $filter['site_id'] != "") {
			$site_id_val = trim($filter['site_id']);
			$this->db->where("FIND_IN_SET('{$site_id_val}', t1.site_id) > 0");
		}

		if (count($filter) > 0 && isset($filter['emp']) && $filter['emp'] != "") {
			$this->db->where(array("t1.emp_id" => $filter['emp']));
		}

		if (count($filter) > 0 && isset($filter['dep']) && $filter['dep'] != "") {
			$this->db->where(array("t1.department" => $filter['dep']));
		}

		if (count($filter) > 0 && isset($filter['pf_esi']) && $filter['pf_esi'] == 1) {
			$this->db->where(array("t1.pf_status" => 1));
		}

		$this->db->where(array("t1.status !=" => 2));
		//$this->db->where(array("t1.emp_code"=>"HHH0009"));
		//$this->db->limit(5);
		$this->db->order_by("t1.emp_code", "ASC");

		$list_emp = $this->db->get()->result_array();
		return $list_emp;
	}


	public function attendance_details($emp_id = '', $date = "")
	{
		$this->db->select('t1.*');
		$this->db->from('attendance as t1');
		$this->db->where(array("t1.emp_id" => $emp_id, "DATE(t1.date)" => $date));
		$attendance = $this->db->get()->row_array();
		return $attendance;
	}

	public function cus_details($cus_id = '')
	{


		$this->db->select('t1.*,t2.city_name,t3.dist_name,t4.state_name,t5.zone_name');
		$this->db->from('customer_master as t1');
		$this->db->join('city_master as t2', "t2.city_code = t1.city", 'left');
		$this->db->join('district_master as t3', "t3.dist_code = t1.district", 'left');
		$this->db->join('state_master as t4', "t4.state_code = t1.state", 'left');
		$this->db->join('zone_master as t5', "t5.id = t1.zone", 'left');
		$this->db->where(array("t1.cus_id" => $cus_id));
		$query = $this->db->get();
		return $query->row_array();
		//return $query->result_array();

	}



	public function list_permission()
	{
		$this->db->select('t1.*,t2.name,t2.emp_code');
		$this->db->from('permission_master as t1');
		$this->db->join('employee_master as t2', "t2.emp_id = t1.emp_id");
		$this->db->where(array("t1.status" => 0));
		$this->db->order_by('t1.sno', 'desc');
		$permission_lists = $this->db->get()->result_array();
		return $permission_lists;
		//return $query->result_array();

	}

	public function list_site_incharges($branch_id = '')
	{
		$this->db->select('t1.*');
		$this->db->from('employee_master as t1');
		$this->db->join('login_master as t2', "t2.emp_id = t1.emp_id");
		//$this->db->where(array("t1.status" => 0, "t2.role" => "siteincharge"));
		$this->db->where(array("t1.status" => 0));
		$this->db->where_in("t2.role",array("siteincharge","areamanager"));
		$employee_lists = $this->db->get()->result_array();
		return $employee_lists;
		//return $query->result_array();

	}

	public function site_details($site_id = '')
	{
		$this->db->select('t1.*');
		$this->db->from('site_master as t1');

		$this->db->where(array("t1.site_id" => $site_id));
		$query = $this->db->get();
		return $query->row_array();
		//return $query->result_array();

	}


	public function operations($id, $oper_type, $other_key)
	{
		$other_key = explode('~', base64_decode($other_key));
		$up_values = array("status" => $oper_type);
		if ($oper_type == 1) {
			$notify = "In-Active Successfully";
		} else if ($oper_type == 0) {
			$notify = "Active Successfully";
		} else {
			$notify = "Deleted Successfully";
		}
		$result = $this->crud_operations->updateCommon($other_key[0], $up_values, array($other_key[1] => $id));
		return json_encode(array("status" => true, "notify" => $notify));
	}

	public function list_status()
	{
		$this->db->select('t1.*');
		$this->db->from('status_master as t1');
		$this->db->where(array("t1.status" => 0));
		$this->db->order_by("t1.sno", "ASC");
		$query = $this->db->get();
		return $query->result_array();
		// echo $this->db->last_query();

	}



	public function dashboard_count()
	{



		$querys = $this->db->query("select SUM(CASE WHEN role='siteincharge' THEN 1 END) AS 'MARCOUNT',SUM(CASE WHEN role='employee' THEN 1 END) AS 'OMCOUNT' from login_master where status=0 ");
		$employee_datas = $querys->row_array();
		return $employee_datas;
	}

	public function getDatesFromRange($start, $end, $format = 'd M Y')
	{

		// Declare an empty array 
		$array = array();

		// Variable that store the date interval 
		// of period 1 day 
		$interval = new DateInterval('P1D');

		$realEnd = new DateTime($end);
		$realEnd->add($interval);

		$period = new DatePeriod(new DateTime($start), $interval, $realEnd);

		// Use loop to store date into array 
		foreach ($period as $date) {
			$array[] = $date->format($format);
		}

		// Return the array elements 
		return $array;
	}


	public function list_holiday()
	{
		$this->db->select('t1.*');
		$this->db->from('holiday_settings as t1');
		$this->db->where(array("t1.status" => "0"));
		$this->db->order_by("t1.sno", "ASC");
		$list_holiday = $this->db->get()->result_array();
		return $list_holiday;
	}

	public function get_holiday($date)
	{
		$this->db->select('t1.short');
		$this->db->from('holiday_settings as t1');
		$this->db->where(array("t1.status" => "0", "t1.date" => $date));
		$this->db->order_by("t1.sno", "ASC");
		$holiday = $this->db->get()->row_array();
		if (isset($holiday)) {
			$holiday_det = $holiday['short'];
		} else {
			$holiday_det = "";
		}

		return $holiday_det;
	}

	public function list_products()
	{
		$this->db->select('t1.*');
		$this->db->from('product_master as t1');
		$this->db->where(array("t1.status" => "0"));
		$this->db->order_by("t1.sno", "DESC");
		$list_products = $this->db->get()->result_array();
		return $list_products;
	}


	public function list_requests()
	{
		$this->db->select('t1.*,t2.site_name,t3.name as created_name');
		$this->db->from('pro_request as t1');
		$this->db->join('site_master as t2', "t2.site_id = t1.site_id");
		$this->db->join('employee_master as t3', "t3.emp_id = t1.created_by");
		$this->db->where(array("t1.status" => "0"));
		$this->db->order_by("t1.sno", "DESC");
		$list_requests = $this->db->get()->result_array();
		return $list_requests;
	}

	public function site_master()
	{
		$this->db->select('t1.*');
		$this->db->from('site_master as t1');
		$this->db->where(array("t1.status" => 0));
		$this->db->order_by('t1.site_id', 'ASC');
		$query = $this->db->get();
		return $query->result_array();
	}

	public function request_detail($req_id = "")
	{
		$this->db->select('t1.*,t2.site_name,t3.name as created_name');
		$this->db->from('pro_request as t1');
		$this->db->join('site_master as t2', "t2.site_id = t1.site_id");
		$this->db->join('employee_master as t3', "t3.emp_id = t1.created_by");
		$this->db->where(array("t1.status" => "0", "t1.sno" => $req_id));

		$list_requests = $this->db->get()->row_array();
		return $list_requests;
	}


	public function list_expenses($filter = array())
	{
		$this->db->select('t1.*,t2.type_name,t4.name as emp_name');
		$this->db->from('expense_master as t1');
		$this->db->join('expense_type as t2', 't2.type_id=t1.expense_type');
		$this->db->join('employee_master as t4', 't4.emp_id=t1.emp_id');
		//$this->db->join('site_master as t5', 't5.site_id=t1.site_id');
		$this->db->where(array("t1.status" => 0));
		$this->db->where(array("DATE(t1.date) >= " => $filter['from_date'], "DATE(t1.date) <= " => $filter['to_date']));

		if (isset($filter['category']) && count($filter['category']) > 0) {
			$this->db->where_in("t1.expense_type", $filter['category']);
		}

		if (isset($filter['f_emp_id']) && $filter['f_emp_id'] != "") {
			$this->db->where("t1.emp_id", $filter['f_emp_id']);
		}

		if (isset($filter['site_id']) && $filter['site_id'] != "") {
			$this->db->where("t1.site_id", $filter['site_id']);
		}

		if (isset($filter['paid_status']) && $filter['paid_status'] != "") {
			$this->db->where('t1.paid_status', $filter['paid_status']);
		}

		$ret_data = $this->db->get()->result_array();
		return $ret_data;
	}

	public function list_advances()
	{
		$this->db->select('t1.*,t2.name,t2.emp_code');
		$this->db->from('advance_master as t1');
		$this->db->join('employee_master as t2', "t2.emp_id = t1.emp_id");
		$this->db->where(array("t1.status" => 0));
		$this->db->order_by('t1.sno', 'desc');
		$permission_lists = $this->db->get()->result_array();
		return $permission_lists;
		//return $query->result_array();

	}

	public function get_ot_details($filter = array())
	{
		$query_date = $filter['year'] . '-' . $filter['month'] . '-01';
		$from_date = date('Y-m-01', strtotime($query_date));
		$to_date = date('Y-m-t', strtotime($query_date));
		$date_list = $this->Admin_modal->getDatesFromRange($from_date, $to_date);

		$ot_details_array = array();

		$total_ot = $total_ot_days = 0;
		foreach ($date_list as $date_list_1) :

			$date_no = explode(' ', $date_list_1);
			$unixTimestamp = strtotime($date_list_1);
			$dayOfWeek = date("D", $unixTimestamp);
			$f_date = $this->Admin_modal->date_MMtomm($date_list_1);

			$this->db->select('t1.in_time,t1.out_time');
			$this->db->from('attendance as t1');
			$this->db->where(array("DATE(t1.date)" => $f_date, "t1.emp_id" => $filter['emp_id'], "t1.status" => 0));
			$emp_attendance = $this->db->get()->row_array();

			if ($emp_attendance != "") {
				$in_time = $emp_attendance['in_time'];
				$out_time = $emp_attendance['out_time'];

				if ($emp_attendance['in_time'] != "" && $emp_attendance['out_time'] != "") {
					$diff = (strtotime($emp_attendance['out_time']) - strtotime($emp_attendance['in_time']));
					$total  = $diff / 60;
					$total_hours        = floor($diff / (60 * 60));

					$minutes = $diff % (60 * 60);
					$total_minutes = floor($minutes / 60);
					$total_hours_worked = sprintf('%02dh%02dm', $total_hours, $total_minutes);


					$ot_cal_hrs = 9;

					if ($total_hours > $ot_cal_hrs) {

						$ot_hrs = $total_hours - $ot_cal_hrs;

						$total_ot += $ot_hrs;

						$total_ot_days++;

						$ot_details_array['detail'][] = array("ot_hrs" => $ot_hrs, "date" => $f_date, "total_hours_worked" => $total_hours_worked);
					}
				}
			}
		endforeach;
		$ot_details_array['total_ot_hrs'] = $total_ot;
		$ot_details_array['total_ot_days'] = $total_ot_days;

		return $ot_details_array;
	}
	public function getSunday($startDt, $endDt, $weekNum)
	{
		$startDt = strtotime($startDt);
		$endDt = strtotime($endDt);
		$dateSun = array();
		do {
			if (date("w", $startDt) != $weekNum) {
				$startDt += (24 * 3600); // add 1 day
			}
		} while (date("w", $startDt) != $weekNum);
		while ($startDt <= $endDt) {
			$dateSun[] = date('Y-m-d', $startDt);
			$startDt += (7 * 24 * 3600); // add 7 days
		}
		return ($dateSun);
	}

	public function list_orbs()
	{
		$this->db->select('t1.*,t2.name,t2.emp_code');
		$this->db->from('orb_master as t1');
		$this->db->join('employee_master as t2', "t2.emp_id = t1.emp_id");
		$this->db->where(array("t1.status" => 0));
		$this->db->order_by('t1.sno', 'desc');
		$permission_lists = $this->db->get()->result_array();
		return $permission_lists;
		//return $query->result_array();

	}
	public function cal_advance($emp_id, $month, $year)
	{
		$this->db->select('SUM(amount) as adv_amount');
		$this->db->from('advance_master as t1');

		$this->db->where(array("t1.status" => 1, "t1.emp_id" => $emp_id, "MONTH(t1.adv_date)" => $month, "YEAR(t1.adv_date)" => $year));
		$this->db->order_by('t1.sno', 'desc');
		$advance = $this->db->get()->row_array();
		return $advance;
		//return $query->result_array();

	}
	public function check_sat_mon_salary($days = array(), $emp_id, $type)
	{

		//print_r($days);
		$salary_cut_days = array();
		foreach ($days as $day) :

			$this->db->select('t1.date');
			$this->db->from('holiday_settings as t1');
			$this->db->where(array("DATE(t1.date)" => $day));
			$holidays = $this->db->get()->result_array();
			//echo $this->db->last_query();
			if (count($holidays) == 0) {


				$this->db->select('t1.sno');
				$this->db->from('attendance as t1');

				$this->db->where(array("t1.emp_id" => $emp_id, "DATE(t1.date)" => $day));
				$is_working_days = $this->db->get()->row_array();

				if ($is_working_days == "") {

					if ($type == "sat") {
						$next_day = date('Y-m-d', strtotime('+1 day', strtotime($day)));
					} else {
						$next_day = date('Y-m-d', strtotime('-1 day', strtotime($day)));

						//echo $next_day.'<br/>';
					}



					$this->db->select('t1.sno');
					$this->db->from('attendance as t1');
					$this->db->where(array("t1.emp_id" => $emp_id, "DATE(t1.date)" => $next_day));
					$is_sun_working = $this->db->get()->row_array();

					//echo $this->db->last_query();

					if ($is_sun_working == "") {

						$salary_cut_days[]  = $next_day;
					}
				}
			} //holiday_check
		endforeach;



		return $salary_cut_days;
	}

	public function cal_orb($emp_id, $month, $year)
	{
		$this->db->select('SUM(amount) as orr');
		$this->db->from('orb_master as t1');

		$this->db->where(array("t1.status" => 0, "t1.emp_id" => $emp_id, "MONTH(t1.orb_date)" => $month, "YEAR(t1.orb_date)" => $year));
		$this->db->order_by('t1.sno', 'desc');
		$advance = $this->db->get()->row_array();
		return $advance;
		//return $query->result_array();

	}

	// public function calculate_inc($emp_id, $month, $year)
	// {

	// 	$query = $this->db->query("
    //     SELECT amount
    //     FROM increment_master
    //     WHERE
    //         ('$year' > start_year OR ('$year' = start_year AND '$month' >= start_month))
    //         AND ('$year' < end_year OR ('$year' = end_year AND '$month' <= end_month)) AND  emp_id = '$emp_id'
	// 		ORDER BY id DESC
	// 		LIMIT 1
   	// 	 ");

	// 	 echo $this->db->last_query();

	// 	if ($query->num_rows() > 0) {
	// 		// Custom date falls within one of the ranges
	// 		//return $query->result(); // Return matching records
	// 		return $query->row_array(); // Return matching records
	// 	} else {
	// 		// Custom date doesn't fall within any range
	// 		return false;
	// 	}
	// }

	public function calculate_inc($emp_id, $month, $year) 
{ 
    $query = $this->db->query("
        SELECT amount 
        FROM increment_master 
        WHERE status = 0
			AND emp_id = '$emp_id'
			AND (
					(CAST('$year' AS UNSIGNED) > CAST(start_year AS UNSIGNED)
					OR (CAST('$year' AS UNSIGNED) = CAST(start_year AS UNSIGNED)
						AND CAST('$month' AS UNSIGNED) >= CAST(start_month AS UNSIGNED)))
				)
			AND (
					(CAST('$year' AS UNSIGNED) < CAST(end_year AS UNSIGNED)
					OR (CAST('$year' AS UNSIGNED) = CAST(end_year AS UNSIGNED)
						AND CAST('$month' AS UNSIGNED) <= CAST(end_month AS UNSIGNED)))
				)
        ORDER BY id DESC
        LIMIT 1
    ");

    if ($query->num_rows() > 0) { 
        return $query->row_array(); 
    } else { 
        return false; 
    } 
}

	public function get_active_employees()
	{
		$this->db->select('em.*, d.des_name as designation_name');
		$this->db->from('employee_master em');
		$this->db->join('designation d', 'd.des_id = em.designation', 'left');
		$this->db->where('em.status', 0);
		$query = $this->db->get();
		return $query->result_array();
	}
}
