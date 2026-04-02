<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Incentive_model extends CI_Model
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

    public function get_incentives($emp_id = null, $site_id = null, $month = null, $year = null)
    {
        $this->db->select('t1.*, t2.site_name, t3.name as employee_name');
        $this->db->from('incentive_master t1');
        $this->db->join('site_master t2', 't1.site_id = t2.site_id', 'left');
        $this->db->join('employee_master t3', 't1.emp_id = t3.emp_id', 'left');
        $this->db->where('t1.status', 0);

        if (!empty($emp_id)) {
            $this->db->where('t1.emp_id', $emp_id);
        }

        if (!empty($site_id)) {
            $this->db->where('t1.site_id', $site_id);
        }

        if (!empty($month)) {
            $this->db->where('t1.target_month', $month);
        }

        if (!empty($year)) {
            $this->db->where('t1.target_year', $year);
        }
        $this->db->order_by('t1.created_at', 'DESC');
        return $this->db->get()->result_array();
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

    public function get_employee_sites($emp_id)
    {
        $this->db->select('site_id');
        $this->db->from('employee_master');
        $this->db->where('emp_id', $emp_id);
        $query = $this->db->get();
        $result = $query->row_array();

        if (!empty($result['site_id'])) {
            $site_ids = explode(',', $result['site_id']);

            $this->db->select('site_id, site_name');
            $this->db->from('site_master');
            $this->db->where_in('site_id', $site_ids);
            $sites_query = $this->db->get();
            return $sites_query->result_array();
        }

        return [];
    }

    public function check_incentive_exists($emp_id, $site_id, $target_month, $target_year, $exclude_id = null)
    {
        $this->db->where('emp_id', $emp_id);
        $this->db->where('site_id', $site_id);
        $this->db->where('target_month', $target_month);
        $this->db->where('target_year', $target_year);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $query = $this->db->get('incentive_master');
        return $query->num_rows() > 0;
    }

    public function save_incentive($data)
    {
        return $this->db->insert('incentive_master', $data);
    }

    public function get_incentive_details()
    {
        $id = $this->input->post('id');

        $this->db->select('t1.*, t2.site_name, t3.name as employee_name');
        $this->db->from('incentive_master t1');
        $this->db->join('site_master t2', 't1.site_id = t2.site_id', 'left');
        $this->db->join('employee_master t3', 't1.emp_id = t3.emp_id', 'left');
        $this->db->where('t1.id', $id);

        $incentive = $this->db->get()->row_array();
        return $incentive;
    }

    public function update_incentive($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('incentive_master', $data);
    }

    public function incentive_report_details($month, $year, $site_id = null)
    {
        $this->db->select('
        incentive_master.site_id,
        site_master.site_name,
        incentive_master.emp_id,
        employee_master.name as emp_name,
        COALESCE(SUM(counter_sales.amount), 0) AS total_amount,
        incentive_master.target_amount,
        incentive_master.attained_target_percentage,
        incentive_master.incentive_value_percentage
    ');

        $this->db->from('incentive_master');
        $this->db->join('site_master', 'incentive_master.site_id = site_master.site_id', 'left');
        $this->db->join('employee_master', 'incentive_master.emp_id = employee_master.emp_id', 'left');

        $this->db->join(
            'counter_sales',
            'counter_sales.site_id = incentive_master.site_id AND ' .
                'counter_sales.sales_month = ' . $this->db->escape($month) . ' AND ' .
                'counter_sales.sales_year = ' . $this->db->escape($year),
            'left'
        );

        $this->db->where('incentive_master.target_month', $month);
        $this->db->where('incentive_master.target_year', $year);

        if (!empty($site_id)) {
            $this->db->where('incentive_master.site_id', $site_id);
        }

        $this->db->group_by('incentive_master.site_id, incentive_master.emp_id, site_master.site_name, employee_master.name, incentive_master.target_amount, incentive_master.attained_target_percentage, incentive_master.incentive_value_percentage');
        $this->db->order_by('site_master.site_name', 'ASC');

        $query = $this->db->get();
        return $query->result_array();
    }
}
