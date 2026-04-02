<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Office_model extends CI_Model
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

    public function expense_category()
    {
        $this->db->select('t1.*');
        $this->db->from('office_expense_type as t1');
        $this->db->where(array("t1.status" => 0));
        $this->db->order_by('t1.id', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function expense_category_details($cat_id = "")
    {
        $this->db->select('t1.*');
        $this->db->from('office_expense_type as t1');
        $this->db->where(array("t1.id" => $cat_id));
        $this->db->order_by('t1.id', 'ASC');
        $query = $this->db->get();
        return $query->row_array();
    }

    public function list_expenses($filter = array())
    {
        $this->db->select('t1.*,t2.name as cat_name');
        $this->db->from('office_expense as t1');
        $this->db->join('office_expense_type as t2', 't2.id=t1.expense_cat');
        $this->db->where("t1.status", 0);
        $this->db->where("DATE(t1.date) >=", $filter['from_date']);
        $this->db->where("DATE(t1.date) <=", $filter['to_date']);

        if (!empty($filter['category'])) {
            if (!is_array($filter['category'])) {
                $filter['category'] = [$filter['category']];
            }
            $this->db->where_in("t1.expense_cat", $filter['category']);
        }

        $query = $this->db->get();

        return $query->result_array();
    }


    public function addexpense($data)
    {
        $this->db->insert('office_expense', $data);
    }

    public function orb_details($id = '')
    {
        $this->db->select('t1.*');
        $this->db->from('office_expense as t1');
        $this->db->where(array("t1.id" => $id));
        $query = $this->db->get();
        return $query->row_array();
    }
}
