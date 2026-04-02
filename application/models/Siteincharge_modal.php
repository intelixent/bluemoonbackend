<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Siteincharge_modal extends CI_Model {
	
	function __construct()
    {
        parent::__construct();
		//$this->load->library('Numbertowords');
		$this->load->helper('path');

    }


    public function list_sites($site_ids = array())
	{
			$this->db->select('t1.*,');
			$this->db->from('site_master as t1');
			
			$this->db->where(array("t1.status"=>0));
            $this->db->where_in("t1.site_id",$site_ids);
			$query = $this->db->get();
			
            return $query->result_array();
        
	}

    public function list_filteremployee($filter=array())
	{
		$this->db->select('t1.*,t2.user_id,t2.role,t2.org_pwd,t2.user_name');
		$this->db->from('employee_master as t1');
		$this->db->join('login_master as t2',"t2.emp_id = t1.emp_id");
			if(count($filter)>0 && $filter['site_id']!="all")
			{
				//$this->db->where(array("t1.site_id"=>$filter['site_id']));
                $this->db->where_in("t1.site_id",$filter['site_id']);
			}
			
			//$this->db->where(array("t1.ess_id_no"=>"C0007"));
			$this->db->where(array("t1.status"=>0,"t2.role!="=>"admin"));
			$this->db->order_by("t1.emp_code","ASC");
			//$this->db->limit(15);
			$list_emp = $this->db->get()->result_array();
			return $list_emp;
	}
}