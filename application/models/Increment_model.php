<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Increment_model extends CI_Model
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

    public function get_increments($emp_id = null)
    {
        $this->db->select('t1.*, t2.name, t2.emp_code');
        $this->db->from('increment_master as t1');
        $this->db->join('employee_master as t2', "t2.emp_id = t1.emp_id");
        $this->db->where("t1.status", 0);

        if (!empty($emp_id)) {
            $this->db->where('t1.emp_id', $emp_id);
        }

        $this->db->order_by('t1.id', 'DESC');

        $query = $this->db->get()->result_array();
        return $query;
    }

    public function get_increment_by_id($increment_id)
    {
        $this->db->where('id', $increment_id);
        $query = $this->db->get('increment_master');
        return $query->row_array();
    }

    public function list_employee()
    {
        $this->db->select('t1.*');
        $this->db->from('employee_master as t1');
        $this->db->where(array("t1.status !=" => 2));
        $query = $this->db->get();
        return $query->result_array();
    }

    public function insert_increment($insert_values)
    {
        $this->db->insert('increment_master', $insert_values);
        return $this->db->insert_id();
    }

    public function update_increment($increment_id, $update_values)
    {
        $this->db->where('id', $increment_id);
        $this->db->update('increment_master', $update_values);
        return $this->db->affected_rows() > 0;
    }

    public function delete_increment($increment_id)
    {
        $this->db->where('id', $increment_id);
        $this->db->update('increment_master', array('status' => 1));
        return $this->db->affected_rows() > 0;
    }

    public function get_increment_years()
    {
        return $this->db->order_by('year', 'ASC')->get('increment_year')->result_array();
    }
}
