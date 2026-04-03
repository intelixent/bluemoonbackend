<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Generate_modal extends CI_Model
{
    function __construct()
    {
        parent::__construct();
        $this->config->load('salary_config');
    }

    // ==================== Get All Generation Records ====================
    public function get_generates()
    {
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(50);
        $rows = $this->db->get('generate_salary_master')->result_array();

        $months = [
            1  => 'January',
            2  => 'February',
            3  => 'March',
            4  => 'April',
            5  => 'May',
            6  => 'June',
            7  => 'July',
            8  => 'August',
            9  => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];

        $result = [];
        foreach ($rows as $r) {
            $month_num  = (int)trim($r['month'] ?? 0);
            $status     = (int)($r['status'] ?? 0);

            // Month name
            $r['month_name'] = ($month_num >= 1 && $month_num <= 12)
                ? $months[$month_num]
                : ($r['month'] ?? '-');

            // Status label + badge class
            switch ($status) {
                case 1:
                    $r['status_label'] = 'Processing';
                    $r['status_class'] = 'badge bg-warning text-dark';
                    break;
                case 2:
                    $r['status_label'] = 'Failed';
                    $r['status_class'] = 'badge bg-danger text-white';
                    break;
                case 0:
                default:
                    $r['status_label'] = 'Complete';
                    $r['status_class'] = 'badge bg-success text-white';
                    break;
            }

            $r['record_count']      = (int)($r['record_count']      ?? 0);
            $r['total_salary']      = (float)($r['total_salary']    ?? 0);
            $r['total_expenditure'] = (float)($r['total_expenditure'] ?? 0);

            // View + download links
            $r['view_link']     = base_url('Admin/Generate/view_salary/' . $r['month'] . '/' . $r['year']);
            $r['download_link'] = base_url('Excel_class/download_salary_excel/' . $r['id']);

            $result[] = $r;
        }

        return $result;
    }

    // ==================== Get Salary Details for a Generation ====================
    public function get_salary_details($generation_id, $limit = 100, $offset = 0)
    {
        $this->db->select('*');
        $this->db->from('employee_salary_details');
        $this->db->where('generation_id', (int)$generation_id);
        $this->db->order_by('emp_id', 'ASC');
        $this->db->limit($limit);
        $this->db->offset($offset);

        return $this->db->get()->result_array();
    }

    // ==================== Count Salary Details ====================
    public function count_salary_details($generation_id)
    {
        $this->db->where('generation_id', (int)$generation_id);
        return $this->db->count_all_results('employee_salary_details');
    }
}
