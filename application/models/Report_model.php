<?php
class Report_model extends CI_Model
{

    public function get_existing_report($month, $year)
    {
        $this->db->select('id');
        $this->db->from('report_master');
        $this->db->where('month', $month);
        $this->db->where('year', $year);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        return false;
    }

    public function create_report($data)
    {
        $this->db->insert('report_master', $data);
        return $this->db->insert_id();
    }

    public function get_recent_reports()
    {
        $this->db->select('report_master.*, employee_master.name as emp_name');
        $this->db->from('report_master');
        $this->db->join('employee_master', 'employee_master.emp_id = report_master.created_by');
        $this->db->order_by('report_master.created_at', 'DESC');
        $reports = $this->db->get()->result_array();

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

        foreach ($reports as &$report) {
            $report['month_name'] = $months[$report['month']];

            $report['formatted_date'] = date('d F Y h:i A', strtotime($report['created_at']));

            $file_path = FCPATH . $report['file_path'];
            if (file_exists($file_path)) {
                $this->db->where('id', $report['id']);
                $this->db->update('report_master', ['status' => 2, 'updated_at' => date('Y-m-d H:i:s')]);

                $report['status'] = 2;
            }

            switch ($report['status']) {
                case 1:
                    $report['status_text'] = '<span class="badge badge-warning">Processing</span>';
                    break;
                case 2:
                    $report['status_text'] = '<span class="badge badge-success">Completed</span>';
                    break;
                case 3:
                    $report['status_text'] = '<span class="badge badge-danger">Failed</span>';
                    break;
            }

            if ($report['status'] == 2) {
                $report['action'] = '<a href="' . base_url($report['file_path']) . '" class="btn btn-sm btn-success" target="_blank"><i class="fa fa-download"></i> Download</a>';
            } else {
                $report['action'] = '-';
            }
        }

        return $reports;
    }

    public function update_report_status($report_id, $data)
    {
        $this->db->where('id', $report_id);
        return $this->db->update('report_master', $data);
    }

    public function get_report($report_id)
    {
        return $this->db->get_where('report_master', ['id' => $report_id])->row();
    }

    public function get_report_emp($user_id)
    {
        $this->db->where('created_by', $user_id);
        $this->db->order_by('id', 'DESC');
        return $this->db->get('report_master')->row();
    }
}
