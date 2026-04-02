<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Holiday_model extends CI_Model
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

    public function holiday_details($sno = '')
    {
        $this->db->select('t1.*');
        $this->db->from('holiday_settings as t1');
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
