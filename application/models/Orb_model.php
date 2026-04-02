<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Orb_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
    }

    function clear_cache()
    {
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    public function get_orbs($emp_id = null, $from_date, $to_date)
    {
        $this->db->select('t1.*,t2.name,t2.emp_code');
        $this->db->from('orb_master as t1');
        $this->db->join('employee_master as t2', "t2.emp_id = t1.emp_id");
        $this->db->where("t1.status", 0);

        $this->db->where('t1.orb_date >=', $from_date);
        $this->db->where('t1.orb_date <=', $to_date);

        if (!empty($emp_id)) {
            $this->db->where('t1.emp_id', $emp_id);
        }

        $query = $this->db->get()->result_array();
        return $query;
    }

    public function list_employee()
    {
        $this->db->select('t1.*');
        $this->db->from('employee_master as t1');
        $this->db->where(array("t1.status !=" => 2));
        $query = $this->db->get();
        return $query->result_array();
    }

    public function orb_details($sno = '')
    {
        $this->db->select('t1.*');
        $this->db->from('orb_master as t1');
        $this->db->where(array("t1.sno" => $sno));
        $query = $this->db->get();
        return $query->row_array();
    }

    public function list_holiday()
	{
		$this->db->select('t1.*');
		$this->db->from('holiday_settings as t1');
		$this->db->where(array("t1.status"=>"0"));
		$this->db->order_by("t1.sno","ASC");
		$list_holiday = $this->db->get()->result_array();
		return $list_holiday;
	}
}
