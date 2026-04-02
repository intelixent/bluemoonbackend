<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Generate_modal extends CI_Model
{
    function __construct()
    {
        parent::__construct();
        $this->config->load('salary_config');
    }

    public function get_generates()
    {
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(50);
        $query = $this->db->get('generate_salary_master');
        $rows = $query->result_array();

        $result = [];
        foreach ($rows as $r) {
            // Month name conversion
            $month_raw = isset($r['month']) ? trim($r['month']) : '';
            $month_num = intval($month_raw);

            if ($month_num >= 1 && $month_num <= 12) {
                $month_name = date('F', mktime(0, 0, 0, $month_num, 10));
            } else {
                $month_name = $month_raw !== '' ? $month_raw : '-';
            }

            // Status mapping
            $status = isset($r['status']) ? intval($r['status']) : 0;
            switch ($status) {
                case 1:
                    $status_label = 'Processing';
                    $status_class = 'badge bg-warning text-dark';
                    break;
                case 2:
                    $status_label = 'Failed';
                    $status_class = 'badge bg-danger text-white';
                    break;
                case 0:
                default:
                    $status_label = 'Complete';
                    $status_class = 'badge bg-success text-white';
                    break;
            }

            $r['month_name'] = $month_name;
            $r['status_label'] = $status_label;
            $r['status_class'] = $status_class;
            $r['record_count'] = isset($r['record_count']) ? $r['record_count'] : 0;
            $r['total_salary'] = isset($r['total_salary']) ? $r['total_salary'] : 0;
            $r['total_expenditure'] = isset($r['total_expenditure']) ? $r['total_expenditure'] : 0;

            // View link
            $r['view_link'] = base_url('Admin/Generate/view_salary/' . $r['month'] . '/' . $r['year']);

            $result[] = $r;
        }

        return $result;
    }

    public function get_salary_details($generation_id, $limit = 100, $offset = 0)
    {
        $this->db->select('*');
        $this->db->from('employee_salary_details');
        $this->db->where('generation_id', $generation_id);
        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->order_by('emp_id', 'ASC');
        
        return $this->db->get()->result_array();
    }

    public function count_salary_details($generation_id)
    {
        $this->db->where('generation_id', $generation_id);
        return $this->db->count_all_results('employee_salary_details');
    }
}