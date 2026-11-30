<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Api_model extends CI_Model {
function __construct() {
parent::__construct();
}





public function record_count($search_key=array()) 
{
	
if(isset($search_key['key']) && $search_key['key']!="")
{
	$this->db->like('company_name',$search_key['key']);
	
	$this->db->or_like('mobile_no',$search_key['key']);
	
}

if($search_key['zone_id']!="" && $search_key['zone_id']!="0")
{
	$this->db->where(array("zone"=>$search_key['zone_id']));
}

 $this->db->where(array("t1.status"=>"0"));
$query = $this->db->count_all_results("customer_master as t1");
return $query;

}

// Fetch data according to per_page limit.
public function customer_master($limit,$id,$search_key=array()) {


$this->db->select("t1.*");
    $this->db->from("customer_master as t1");
	$this->db->limit($limit,$id);
    $this->db->where(array("t1.status"=>"0")); 
	
	if($search_key['zone_id']!="" && $search_key['zone_id']!="0")
	{
		$this->db->where(array("zone"=>$search_key['zone_id']));
	}

	if(isset($search_key['key']) && $search_key['key']!="")
{
	$this->db->like('company_name',$search_key['key']);
	$this->db->or_like('mobile_no',$search_key['key']);

	
}
    $this->db->order_by("t1.cus_id","ASC");
    $ret_data = $this->db->get()->result_array();

//echo $this->db->last_query();
return $ret_data;
}
public function get_leads($emp_id, $search = '', $limit = 10, $offset = 0)
	{
		$this->db->select('
			t1.id as lead_id, 
			t1.lead_no, 
			t1.name as lead_name, 
			t1.mobile_number, 
			t1.email, 
			t1.address, 
			t1.created_at, 
			DATE_FORMAT(t1.created_at, "%d-%m-%Y %h:%i %p") as formatted_created_at,
			t2.name as company_name,
			t3.name as source_name,
			t4.city_name as city_name,
			t5.dist_name as district_name,
			t6.state_name as state_name,
			intro_emp.name as intro_by_name,
			assigned_emp.name as assigned_to_name
		');
		$this->db->from('lead_master t1');
		$this->db->join('company_master t2', 't1.company_id = t2.id', 'left');
		$this->db->join('source_master t3', 't1.source_id = t3.id', 'left');
		$this->db->join('city_master t4', 't1.city_id = t4.city_code', 'left');
		$this->db->join('district_master t5', 't1.district_id = t5.dist_code', 'left');
		$this->db->join('state_master t6', 't1.state_id = t6.state_code', 'left');
		$this->db->join('employee_master intro_emp', 't1.intro_by = intro_emp.emp_id', 'left');
		$this->db->join('employee_master assigned_emp', 't1.assigned_to = assigned_emp.emp_id', 'left');

		$this->db->where('t1.created_by', $emp_id);
		$this->db->where('t1.status', 0);

		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('t1.lead_no', $search);
			$this->db->or_like('t1.name', $search);
			$this->db->or_like('t1.mobile_number', $search);
			$this->db->group_end();
		}

		$this->db->order_by('t1.id', 'DESC');

		$this->db->limit($limit, $offset);

		$query = $this->db->get();
		return $query->result_array();
	}

	public function store_lead($data)
	{
		$this->db->insert('lead_master', $data);
		return $this->db->insert_id();
	}

	public function update_lead_log($data)
	{
		$this->db->insert('lead_log', $data);
		return $this->db->insert_id();
	}

	public function get_lead_details($lead_id)
	{
		$this->db->select('
        t1.id as lead_id, 
        t1.lead_no, 
        t1.name as lead_name, 
        t1.mobile_number, 
        t1.email, 
        t1.address, 
        t1.created_at, 
        t1.notes, 
        t1.attachment,
        DATE_FORMAT(t1.created_at, "%d-%m-%Y %h:%i %p") as formatted_created_at,
        t2.name as company_name,
        t3.name as source_name,
        t4.city_name as city_name,
        t5.dist_name as district_name,
        t6.state_name as state_name,
        intro_emp.name as intro_by_name,
        assigned_emp.name as assigned_to_name,
        created_name.name as created_by_name
    ');
		$this->db->from('lead_master t1');
		$this->db->join('company_master t2', 't1.company_id = t2.id', 'left');
		$this->db->join('source_master t3', 't1.source_id = t3.id', 'left');
		$this->db->join('city_master t4', 't1.city_id = t4.city_code', 'left');
		$this->db->join('district_master t5', 't1.district_id = t5.dist_code', 'left');
		$this->db->join('state_master t6', 't1.state_id = t6.state_code', 'left');
		$this->db->join('employee_master intro_emp', 't1.intro_by = intro_emp.emp_id', 'left');
		$this->db->join('employee_master assigned_emp', 't1.assigned_to = assigned_emp.emp_id', 'left');
		$this->db->join('employee_master created_name', 't1.created_by = created_name.emp_id', 'left');

		$this->db->where('t1.id', $lead_id);

		$query = $this->db->get();
		$result = $query->row_array();

		if (!empty($result['attachment'])) {
			$result['attachment_path'] = base_url('assets/lead/' . $result['attachment']);
		} else {
			$result['attachment_path'] = null;
		}

		return $result;
	}

	public function get_lead_logs($lead_id)
	{
		$this->db->select('
			t1.id, 
			COALESCE(t1.follow_up_date, "N/A") as follow_up_date, 
			COALESCE(t1.notes, "N/A") as notes, 
			DATE_FORMAT(t1.created_at, "%d-%m-%Y %h:%i %p") as created_at,
			t2.name as lead_status,
			emp.name as created_by
		');
		$this->db->from('lead_log t1');
		$this->db->join('lead_status_master t2', 't1.lead_status = t2.id', 'left');
		$this->db->join('employee_master emp', 't1.created_by = emp.emp_id', 'left');
		$this->db->where('t1.lead_id', $lead_id);
		$this->db->where('t1.status', 1);
		$this->db->order_by('t1.created_at', 'DESC');
		$lead_logs = $this->db->get()->result_array();

		$this->db->select('
			DATE_FORMAT(created_at, "%d-%m-%Y %h:%i %p") as created_at, 
			"New" as lead_status, 
			"N/A" as notes, 
			"N/A" as follow_up_date,
			emp.name as created_by
		');
		$this->db->from('lead_master t1');
		$this->db->join('employee_master emp', 't1.created_by = emp.emp_id', 'left');
		$this->db->where('t1.id', $lead_id);
		$lead_creation = $this->db->get()->row_array();

		if ($lead_creation) {
			$lead_logs[] = [
				'id' => 'New',
				'follow_up_date' => 'N/A',
				'notes' => 'N/A',
				'created_at' => $lead_creation['created_at'],
				'lead_status' => 'New',
				'created_by' => $lead_creation['created_by']
			];
		}

		return $lead_logs;
	}

	public function get_emp_lead_count($emp_id)
	{
		$this->db->select('COUNT(*) as total_leads');
		$this->db->from('lead_master');
		$this->db->where('created_by', $emp_id);
		$this->db->where('status', 0);

		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row()->total_leads;
		} else {
			return false;
		}
	}

	public function get_emp_lead_schedule($emp_id)
	{
		$this->db->select('
			t1.id as lead_id,
			t1.name as lead_name,
			t1.mobile_number,
			t1.email,
			t1.address,
			t1.contact_person,
			DATE_FORMAT(t1.created_at, "%d-%m-%Y %h:%i %p") as lead_created_at,
			DATE_FORMAT(t2.follow_up_date, "%d-%m-%Y") as follow_up_date,
			COALESCE(t2.notes, "N/A") as notes,
			t3.name as lead_status,
			DATE_FORMAT(t2.created_at, "%d-%m-%Y %h:%i %p") as log_created_at,
			emp.name as created_by
		');
		$this->db->from('lead_master t1');
		$this->db->join('lead_log t2', 't1.id = t2.lead_id', 'inner');
		$this->db->join('lead_status_master t3', 't2.lead_status = t3.id', 'left');
		$this->db->join('employee_master emp', 't1.created_by = emp.emp_id', 'left');
		$this->db->where('t1.created_by', $emp_id);
		$this->db->where('t2.follow_up_date IS NOT NULL');
		$this->db->where('t2.follow_up_date >=', date('Y-m-d'));
		$this->db->where('t1.status', 0);
		$this->db->order_by('t2.follow_up_date', 'ASC');

		$query = $this->db->get();
		return $query->result_array();
	}


	public function get_companies()
	{
		$this->db->select('id, name, location');
		$this->db->from('company_master');
		$this->db->where('status', 0);

		$query = $this->db->get();
		return $query->result_array();
	}

	public function get_sources()
	{
		$this->db->select('id, name');
		$this->db->from('source_master');
		$this->db->where('status', 0);

		$query = $this->db->get();
		return $query->result_array();
	}

	public function get_lead_statuses()
	{
		$this->db->select('id, name');
		$this->db->from('lead_status_master');
		$this->db->where('status', 0);

		$query = $this->db->get();
		return $query->result_array();
	}

	public function get_assign_users()
	{
		$this->db->select('t2.emp_id, t2.name, t2.emp_code');
		$this->db->from('login_master t1');
		$this->db->join('employee_master t2', 't1.emp_id = t2.emp_id');
		$this->db->where('t1.role', 'siteincharge');
		$this->db->where('t2.status', 0);

		$query = $this->db->get();
		return $query->result_array();
	}

	public function get_all_users()
	{
		$this->db->select('t1.name, t1.emp_code');
		$this->db->from('employee_master t1');
		$this->db->where('t1.status', 0);

		$query = $this->db->get();
		return $query->result_array();
	}

	public function get_city()
	{
		$this->db->select('city_code, city_name');
		$this->db->from('city_master');
		$this->db->where('status', 0);

		$query = $this->db->get();
		return $query->result_array();
	}

	public function get_district()
	{
		$this->db->select('dist_code, dist_name');
		$this->db->from('district_master');
		$this->db->where('status', 0);

		$query = $this->db->get();
		return $query->result_array();
	}

	public function get_state()
	{
		$this->db->select('state_code, state_name');
		$this->db->from('state_master');
		$this->db->where('status', 0);

		$query = $this->db->get();
		return $query->result_array();
	}

	public function get_leads_count($emp_id, $search)
	{
		$this->db->from('lead_master t1');
		$this->db->where('t1.created_by', $emp_id);
		if (!empty($search)) {
			$this->db->like('t1.lead_no', $search);
			$this->db->or_like('t1.name', $search);
			$this->db->or_like('t1.mobile_number', $search);
		}
		return $this->db->count_all_results();
	}

	public function get_counter_sales_treatments($site_id)
	{
		$this->db->select('t1.site_id, t1.site_name, t2.id as treatment_id, t2.name as treatment_name, t2.treatment_category_id');
		$this->db->from('counter_sales_treatment_mapping t3');
		$this->db->join('site_master t1', 't1.site_id = t3.site_id', 'left');
		$this->db->join('counter_sales_treatment_mapping_details t4', 't4.mapping_id = t3.id', 'left');
		$this->db->join('counter_sales_treatment t2', 't2.id = t4.treatment_id', 'left');
		$this->db->where('t3.site_id', $site_id);

		$query = $this->db->get();
		return $query->result_array();
	}

	public function get_treatment_amount($site_id, $treatment_id)
	{
		$this->db->select('t1.id as mapping_id, t2.amount');
		$this->db->from('counter_sales_treatment_mapping t1');
		$this->db->join('counter_sales_treatment_mapping_details t2', 't1.id = t2.mapping_id');
		$this->db->where('t1.site_id', $site_id);
		$this->db->where('t2.treatment_id', $treatment_id);
		$this->db->where('t1.status', 0);
		$this->db->where('t2.status', 0);

		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->row_array();
		}

		return null;
	}

	public function get_site_name($site_id)
	{
		$this->db->select('site_name as site_name');
		$this->db->from('site_master as t1');
		$this->db->where('t1.site_id', $site_id);
		$query = $this->db->get();

		return ($query->num_rows() > 0) ? $query->row()->site_name : '';
	}

	public function get_counter_sales_sold($site_id, $date)
	{
		$this->db->select('*');
		$this->db->from('counter_sales_sold as t1');
		$this->db->where('t1.site_id', $site_id);
		$this->db->where('t1.date', $date);
		$this->db->order_by('t1.id', 'desc');
		$query = $this->db->get();

		return ($query->num_rows() > 0) ? $query->row_array() : null;
	}

	public function get_counter_sales_details_by_sold_id($sold_id)
	{
		$this->db->select('t1.*, t2.name as treatment_name, t3.name as category_name');
		$this->db->from('counter_sales_sold_details as t1');
		$this->db->join('counter_sales_treatment as t2', 't2.id = t1.treatment_id', 'left');
		$this->db->join('counter_sales_treatment_category as t3', 't3.id = t1.treatment_category_id', 'left');
		$this->db->where('t1.sold_id', $sold_id);
		$query = $this->db->get();

		return $query->result_array();
	}


}
?>