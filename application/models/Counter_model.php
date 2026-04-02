<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Counter_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        //$this->load->library('Numbertowords');
        $this->load->helper('path');
    }

    public function get_counter_mappings()
    {
        $months = array(
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December'
        );

        $this->db->select('t2.site_name, t1.site_id, t1.month, t1.year');
        $this->db->from('counter_invoice_mapping t1');
        $this->db->join('site_master t2', 't2.site_id = t1.site_id');
        $this->db->group_by('t1.site_id, t1.month, t1.year');
        $this->db->order_by('t2.site_name, t1.month, t1.year');
        $result = $this->db->get()->result_array();

        foreach ($result as &$row) {
            $row['month_name'] = isset($months[$row['month']]) ? $months[$row['month']] : 'Unknown';
        }

        return $result;
    }

    public function get_treatments()
    {
        $this->db->select('t1.sno, t1.name, t2.name as category, t2.sno as category_sno');
        $this->db->from('treatments as t1');
        $this->db->join('treatments_category as t2', "t2.sno = t1.category");
        $this->db->where("t1.status", 0);

        $query = $this->db->get()->result_array();
        return $query;
    }

    public function get_departments()
    {
        $this->db->select('*');
        $this->db->from('counter_invoice_department');
        $this->db->where('status', 0);
        $this->db->where('name !=', 'SA');
        return $this->db->get()->result_array();
    }

    public function get_departments_with_sa()
    {
        $this->db->select('*');
        $this->db->from('counter_invoice_department');
        $this->db->where('status', 0);
        return $this->db->get()->result_array();
    }

    public function get_categories()
    {
        $this->db->select('*');
        $this->db->from('counter_invoice_category');
        $this->db->where('status', 0);
        return $this->db->get()->result_array();
    }

    public function get_treatment_category($treatmentId)
    {
        $this->db->select('category');
        $this->db->from('treatments');
        $this->db->where('sno', $treatmentId);
        $result = $this->db->get()->row_array();

        return $result ? $result['category'] : null;
    }

    public function get_counter_mapping_details($site_id, $month, $year)
    {
        $months = array(
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December'
        );

        $this->db->select('t1.*, t2.name as treatment_name, t3.name as category_name');
        $this->db->from('counter_invoice_mapping t1');
        $this->db->join('treatments t2', 't2.sno = t1.treatment_id', 'left');
        $this->db->join('treatments_category t3', 't3.sno = t1.treatment_category_id', 'left');
        $this->db->where('t1.site_id', $site_id);
        $this->db->where('t1.month', $month);
        $this->db->where('t1.year', $year);
        $this->db->where('t1.status', 0);

        $result = $this->db->get()->result_array();

        foreach ($result as &$row) {
            $row['month_name'] = isset($months[$row['month']]) ? $months[$row['month']] : 'Unknown';
        }

        return $result;
    }


    public function update_counter_mapping($site_id, $year, $data)
    {
        $this->db->where('site_id', $site_id);
        $this->db->where('year', $year);
        $this->db->delete('counter_invoice_mapping');

        if (!empty($data)) {
            $this->db->insert_batch('counter_invoice_mapping', $data);
        }
        return true;
    }

    public function get_counter_employees()
    {
        $this->db->select('t1.*, t2.site_name, t3.name as department_name');
        $this->db->from('counter_employee_master as t1');
        $this->db->join('site_master as t2', "t2.site_id = t1.site_id");
        $this->db->join('counter_invoice_department as t3', "t3.id = t1.department_id");
        $this->db->where("t1.status", 0);

        $query = $this->db->get()->result_array();
        return $query;
    }

    public function counter_emp_details($counter_id = "")
    {
        $this->db->select('t1.*');
        $this->db->from('counter_employee_master as t1');
        $this->db->where(array("t1.id" => $counter_id));
        $this->db->order_by('t1.id', 'ASC');
        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_grouped_counter_sales()
    {
        $months = array(
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December'
        );

        $this->db->select('
            counter_sales.site_id,
            site_master.site_name,
            counter_sales.sales_month,
            counter_sales.sales_year,
            COUNT(*) as total_sales,
            SUM(counter_sales.amount) as total_amount
        ');
        $this->db->from('counter_sales');
        $this->db->join('site_master', 'site_master.site_id = counter_sales.site_id', 'left');
        $this->db->group_by(['counter_sales.site_id', 'counter_sales.sales_month', 'counter_sales.sales_year']);
        $this->db->order_by('counter_sales.sales_year', 'DESC');
        $this->db->order_by('counter_sales.sales_month', 'DESC');
        $this->db->order_by('counter_sales.site_id', 'ASC');

        $result = $this->db->get()->result_array();

        foreach ($result as &$row) {
            $row['month_name'] = isset($months[$row['sales_month']]) ? $months[$row['sales_month']] : 'Unknown';
        }

        return $result;
    }

    public function get_counter_details($site_id, $sales_month, $sales_year)
    {
        $this->db->select('counter_sales.*');
        $this->db->from('counter_sales');
        $this->db->where('counter_sales.site_id', $site_id);
        $this->db->where('counter_sales.sales_month', $sales_month);
        $this->db->where('counter_sales.sales_year', $sales_year);
        $query = $this->db->get();

        $result = $query->result_array();
        return $result;
    }
}
