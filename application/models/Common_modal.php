<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Common_modal extends CI_Model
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


	public function designation()
	{
		$this->db->select('t1.*');
		$this->db->from('designation as t1');
		$this->db->where(array("t1.status" => 0));
		$this->db->order_by('t1.des_id', 'ASC');
		$query = $this->db->get();
		return $query->result_array();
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

	public function department_master()
	{
		$this->db->select('t1.*');
		$this->db->from('department as t1');
		$this->db->where(array("t1.status" => 0));
		$this->db->order_by('t1.sno', 'ASC');
		$query = $this->db->get();
		return $query->result_array();
	}

	public function settings_site_master()
	{
		$this->db->select('t1.*');
		$this->db->from('site_master as t1');
		$this->db->where(array("t1.status !=" => 2));
		$this->db->order_by('t1.site_id', 'ASC');
		$query = $this->db->get();
		return $query->result_array();
	}

	public function site_details($site_id = "")
	{
		$this->db->select('t1.*');
		$this->db->from('site_master as t1');
		$this->db->where(array("t1.site_id" => $site_id));
		$this->db->order_by('t1.site_id', 'ASC');
		$query = $this->db->get();
		return $query->row_array();
	}

	public function zone_details($zone_id = "")
	{
		$this->db->select('t1.*');
		$this->db->from('zone_master as t1');
		$this->db->where(array("t1.id" => $zone_id));
		$this->db->order_by('t1.id', 'ASC');
		$query = $this->db->get();
		return $query->row_array();
	}

	public function settings_zone_master()
	{
		$this->db->select('t1.*');
		$this->db->from('zone_master as t1');
		$this->db->where(array("t1.status !=" => 2));
		$this->db->order_by('t1.id', 'ASC');
		$query = $this->db->get();
		return $query->result_array();
	}

	public function settings_designation_master()
	{
		$this->db->select('t1.*');
		$this->db->from('designation as t1');
		$this->db->where(array("t1.status !=" => 2));
		$this->db->order_by('t1.des_id', 'ASC');
		$query = $this->db->get();
		return $query->result_array();
	}

	public function des_details($des_id = "")
	{
		$this->db->select('t1.*');
		$this->db->from('designation as t1');
		$this->db->where(array("t1.des_id" => $des_id));
		$this->db->order_by('t1.des_id', 'ASC');
		$query = $this->db->get();
		return $query->row_array();
	}


	public function settings_department_master()
	{
		$this->db->select('t1.*');
		$this->db->from('department as t1');
		$this->db->where(array("t1.status !=" => 2));
		$this->db->order_by('t1.sno', 'ASC');
		$query = $this->db->get();
		return $query->result_array();
	}

	public function dep_details($dep_id = "")
	{
		$this->db->select('t1.*');
		$this->db->from('department as t1');
		$this->db->where(array("t1.sno" => $dep_id));
		$this->db->order_by('t1.sno', 'ASC');
		$query = $this->db->get();
		return $query->row_array();
	}

	public function settings_city_master()
	{
		$this->db->select('t1.*');
		$this->db->from('city_master as t1');
		$this->db->where(array("t1.status !=" => 2));
		$this->db->order_by('t1.city_code', 'ASC');
		$query = $this->db->get();
		return $query->result_array();
	}

	public function city_details($city_id = "")
	{
		$this->db->select('t1.*');
		$this->db->from('city_master as t1');
		$this->db->where(array("t1.city_code" => $city_id));
		$this->db->order_by('t1.city_code', 'ASC');
		$query = $this->db->get();
		return $query->row_array();
	}

	public function settings_district_master()
	{
		$this->db->select('t1.*');
		$this->db->from('district_master as t1');
		$this->db->where(array("t1.status !=" => 2));
		$this->db->order_by('t1.dist_code', 'ASC');
		$query = $this->db->get();
		return $query->result_array();
	}

	public function district_details($dis_id = "")
	{
		$this->db->select('t1.*');
		$this->db->from('district_master as t1');
		$this->db->where(array("t1.dist_code" => $dis_id));
		$this->db->order_by('t1.dist_code', 'ASC');
		$query = $this->db->get();
		return $query->row_array();
	}


	public function settings_state_master()
	{
		$this->db->select('t1.*');
		$this->db->from('state_master as t1');
		$this->db->where(array("t1.status !=" => 2));
		$this->db->order_by('t1.state_code', 'ASC');
		$query = $this->db->get();
		return $query->result_array();
	}

	public function state_details($state_id = "")
	{
		$this->db->select('t1.*');
		$this->db->from('state_master as t1');
		$this->db->where(array("t1.state_code" => $state_id));
		$this->db->order_by('t1.state_code', 'ASC');
		$query = $this->db->get();
		return $query->row_array();
	}


	public function expense_category()
	{
		$this->db->select('t1.*');
		$this->db->from('expense_type as t1');
		$this->db->where(array("t1.status" => 0));
		$this->db->order_by('t1.type_id', 'ASC');
		$query = $this->db->get();
		return $query->result_array();
	}

	public function expense_category_details($cat_id = "")
	{
		$this->db->select('t1.*');
		$this->db->from('expense_type as t1');
		$this->db->where(array("t1.type_id" => $cat_id));
		$this->db->order_by('t1.type_id', 'ASC');
		$query = $this->db->get();
		return $query->row_array();
	}

	public function product_details($pro_id = "")
	{
		$this->db->select('t1.*');
		$this->db->from('product_master as t1');
		$this->db->where(array("t1.sno" => $pro_id));

		$query = $this->db->get();
		return $query->row_array();
	}

	public static function geolocationaddress($lat, $long)
	{

		$geocode = "https://maps.googleapis.com/maps/api/geocode/json?latlng=$lat,$long&sensor=false&key=AIzaSyBqGJvBTC92L9kJMDFk5RaeyNA5xCFyjys";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $geocode);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_PROXYPORT, 3128);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		$response = curl_exec($ch);
		//print_r($response);
		curl_close($ch);
		$output = json_decode($response);
		$dataarray = get_object_vars($output);
		if ($dataarray['status'] != 'ZERO_RESULTS' && $dataarray['status'] != 'INVALID_REQUEST') {
			if (isset($dataarray['results'][0]->formatted_address)) {

				$address = $dataarray['results'][0]->formatted_address;
			} else {
				$address = 'Not Found';
			}
		} else {
			$address = 'Not Found';
		}

		return $address;
	}

	public function time_ago($datetime, $full = false)
	{
		$now = new DateTime;
		$ago = new DateTime($datetime);
		$diff = $now->diff($ago);

		$diff->w = floor($diff->d / 7);
		$diff->d -= $diff->w * 7;

		$string = array(
			'y' => 'year',
			'm' => 'month',
			'w' => 'week',
			'd' => 'day',
			'h' => 'hour',
			'i' => 'minute',
			's' => 'second',
		);
		foreach ($string as $k => &$v) {
			if ($diff->$k) {
				$v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
			} else {
				unset($string[$k]);
			}
		}

		if (!$full) $string = array_slice($string, 0, 1);
		return $string ? implode(', ', $string) . ' ago' : 'just now';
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

	public function get_resellers_by_city($dep)
	{
		$this->db->select('*');
		$this->db->from('employee_master');
		$this->db->where('department', $dep);
		$this->db->where(array("status !=" => 2));
		$query = $this->db->get();

		return $query->result();
	}

	public function get_employees_by_filter($site_id = '', $dep = '')
	{
		$this->db->select('t1.*');
		$this->db->from('employee_master as t1');
		$this->db->join('login_master as t2', "t2.emp_id = t1.emp_id");

		if (!empty($site_id)) {
			$this->db->where("FIND_IN_SET('" . trim($site_id) . "', t1.site_id) > 0");
		}
		if (!empty($dep)) {
			$this->db->where('t1.department', trim($dep));
		}

		$this->db->where(array("t1.status !=" => 2));
		$this->db->order_by("t1.name", "ASC");
		$query = $this->db->get();
		return $query->result();
	}

	public function list_employee()
	{
		$this->db->select('t1.*');
		$this->db->from('employee_master as t1');
		$this->db->where(array("t1.status !=" => 2));
		$query = $this->db->get();
		return $query->result_array();
	}

	public function get_all_warehouse_transfers($from_date = null, $to_date = null)
	{
		$this->db->select('*');
		$this->db->from('warehouse_transfer');

		if ($from_date && $to_date) {
			$this->db->where('transfer_date >=', $from_date);
			$this->db->where('transfer_date <=', $to_date);
		}

		$query = $this->db->get();
		return $query->result_array();
	}

	public function get_site_name($site_id)
	{
		$this->db->select('site_name');
		$this->db->from('site_master');
		$this->db->where('site_id', $site_id);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->row();
			return $row->site_name;
		} else {
			return 'Unknown';
		}
	}

	public function get_product_details($transfer_id)
	{
		$this->db->select('transfer_list');
		$this->db->where('sno', $transfer_id);
		$query = $this->db->get('warehouse_transfer');
		$result = $query->row_array();

		$transfer_list = json_decode($result['transfer_list'], true);

		foreach ($transfer_list['transfer_list'] as &$item) {
			$product_id = $item['pro_id'];
			$this->db->select('pro_name');
			$this->db->where('sno', $product_id);
			$query = $this->db->get('product_master');
			$product = $query->row_array();
			$item['pro_name'] = $product['pro_name'];
		}

		return $transfer_list;
	}

	public function settings_treatments()
	{
		$this->db->select('t1.sno, t1.name as treatment_name, t2.name as treatment_category_name, t1.status');
		$this->db->from('treatments as t1');
		$this->db->join('treatments_category as t2', "t2.sno = t1.category");
		$this->db->where(array("t1.status !=" => 2));
		$this->db->order_by('t1.sno', 'ASC');
		$query = $this->db->get();
		return $query->result_array();
	}

	public function settings_treatments_categories()
    {
        $this->db->select('*');
        $this->db->from('treatments_category');
        $this->db->where('status', 0);
		$this->db->order_by('sno', 'ASC');
        return $this->db->get()->result_array();
    }

	public function treatment_details($treatment_id = "")
	{
		$this->db->select('t1.*');
		$this->db->from('treatments as t1');
		$this->db->where(array("t1.sno" => $treatment_id));
		$this->db->order_by('t1.sno', 'ASC');
		$query = $this->db->get();
		return $query->row_array();
	}

	public function settings_treatments_categories_1()
    {
        $this->db->select('*');
        $this->db->from('treatments_category');
		$this->db->where(array("status !=" => 2));
		$this->db->order_by('sno', 'ASC');
        return $this->db->get()->result_array();
    }

	public function treatment_category_details($category_id = "")
	{
		$this->db->select('t1.*');
		$this->db->from('treatments_category as t1');
		$this->db->where(array("t1.sno" => $category_id));
		$this->db->order_by('t1.sno', 'ASC');
		$query = $this->db->get();
		return $query->row_array();
	}

	public function get_years()
    {
        return $this->db->order_by('year', 'ASC')->get('year')->result_array();
    }

	public function get_salary_settings()
	{
		$defaults = array(
			'id'                   => null,
			'basic_percent'        => 75,
			'employee_pf_percent'  => 12,
			'employee_esi_percent' => 0.75,
			'employer_pf_percent'  => 13,
			'employer_esi_percent' => 3.24,
			'updated_at'           => null,
		);

		if (!$this->db->table_exists('salary_settings')) {
			return $defaults;
		}

		$row = $this->db->order_by('id', 'ASC')->limit(1)->get('salary_settings')->row_array();
		if (empty($row)) {
			return $defaults;
		}

		return array(
			'id'                   => $row['id'],
			'basic_percent'        => ($row['basic_percent'] !== null && $row['basic_percent'] !== '') ? (float) $row['basic_percent'] : $defaults['basic_percent'],
			'employee_pf_percent'  => ($row['employee_pf_percent'] !== null && $row['employee_pf_percent'] !== '') ? (float) $row['employee_pf_percent'] : $defaults['employee_pf_percent'],
			'employee_esi_percent' => ($row['employee_esi_percent'] !== null && $row['employee_esi_percent'] !== '') ? (float) $row['employee_esi_percent'] : $defaults['employee_esi_percent'],
			'employer_pf_percent'  => ($row['employer_pf_percent'] !== null && $row['employer_pf_percent'] !== '') ? (float) $row['employer_pf_percent'] : $defaults['employer_pf_percent'],
			'employer_esi_percent' => ($row['employer_esi_percent'] !== null && $row['employer_esi_percent'] !== '') ? (float) $row['employer_esi_percent'] : $defaults['employer_esi_percent'],
			'updated_at'           => $row['updated_at'],
		);
	}

	public function calculate_pf_esi($salary_settings = null, $pf_esi_gross = 0)
	{
		if ($salary_settings === null) {
			$salary_settings = $this->get_salary_settings();
		}

		$pf_esi_gross = ($pf_esi_gross !== null && $pf_esi_gross !== '') ? (float) $pf_esi_gross : 0.0;
		$basic        = ($salary_settings['basic_percent'] / 100) * $pf_esi_gross;
		$employee_pf  = ($salary_settings['employee_pf_percent'] / 100) * $basic;
		$employer_pf  = ($salary_settings['employer_pf_percent'] / 100) * $basic;
		$employee_esi = ($salary_settings['employee_esi_percent'] / 100) * $pf_esi_gross;
		$employer_esi = ($salary_settings['employer_esi_percent'] / 100) * $pf_esi_gross;

		return array(
			'pf_esi_gross' => $pf_esi_gross,
			'basic'        => $basic,
			'employee_pf'  => $employee_pf,
			'employer_pf'  => $employer_pf,
			'employee_esi' => $employee_esi,
			'employer_esi' => $employer_esi,
		);
	}
}
