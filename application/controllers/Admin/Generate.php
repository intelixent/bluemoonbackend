<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Generate extends CI_Controller
{
    private $python_api_url;

    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Generate_modal');
        $this->load->model('Admin_modal');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
        $this->config->load('salary_config');
        $this->python_api_url = $this->config->item('python_api_url');
    }

    // ==================== Salary Generate Form ====================
    public function salary()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']   = 'Generate Salary';
        $page_data['page_title']  = 'Generate Salary';
        $page_data['active_menu'] = 'Salary';
        $page_data['role']        = ucfirst($this->session->userdata('role'));
        $page_data['years']       = $this->Common_modal->get_years();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Generate/generate_salary', $page_data);
    }

    // ==================== Salary Generation Master List ====================
    public function salary_master()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']   = 'Salary Master';
        $page_data['page_title']  = 'Salary Generation Master';
        $page_data['active_menu'] = 'Salary';
        $page_data['role']        = ucfirst($this->session->userdata('role'));
        $page_data['generates']   = $this->Generate_modal->get_generates();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Generate/generate_master', $page_data);
    }

    // ==================== View Salary Details ====================
    public function view_salary($month = null, $year = null)
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        if (!$month || !$year) {
            redirect(base_url('Admin/Generate/salary'), 'refresh');
        }

        $this->db->where('month', $month);
        $this->db->where('year', $year);
        $this->db->where('status', 0);
        $generation = $this->db->get('generate_salary_master')->row_array();

        if (!$generation) {
            redirect(base_url('Admin/Generate/salary'), 'refresh');
        }

        $this->db->select('esd.*, em.name as emp_name, em.emp_code as emp_code_current, em.pf_status');
        $this->db->from('employee_salary_details esd');
        $this->db->join('employee_master em', 'em.emp_id = esd.emp_id', 'left');
        $this->db->where('esd.generation_id', $generation['id']);
        $this->db->order_by('esd.emp_id', 'ASC');
        $salary_details = $this->db->get()->result_array();

        $page_data['page_name']      = 'View Salary';
        $page_data['page_title']     = 'View Salary - ' . $this->month_name($month) . ' ' . $year;
        $page_data['active_menu']    = 'Salary';
        $page_data['role']           = ucfirst($this->session->userdata('role'));
        $page_data['month']          = $month;
        $page_data['year']           = $year;
        $page_data['generation_id']  = $generation['id'];
        $page_data['salary_details'] = $salary_details;
        $page_data['generation']     = $generation;

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Generate/view_salary', $page_data);
    }

    // ==================== Download Generation Log ====================
    public function download_log($generate_id = null)
    {
        if ($this->session->userdata('role') != 'admin') {
            show_error('Unauthorized', 403);
            return;
        }

        $generate_id = (int)$generate_id;
        if (!$generate_id) {
            show_error('Invalid generation ID', 400);
            return;
        }

        // Verify the record exists in our own DB before hitting Python
        $this->db->where('id', $generate_id);
        $record = $this->db->get('generate_salary_master')->row_array();

        if (!$record) {
            show_error('Generation record not found', 404);
            return;
        }

        $python_url = $this->python_api_url . '/api/download-salary-log/' . $generate_id;

        $ch = curl_init($python_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $response  = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_errno = curl_errno($ch);
        curl_close($ch);

        if ($curl_errno || $http_code !== 200) {
            // Show a user-friendly JSON error (AJAX callers) or redirect
            if ($this->input->is_ajax_request()) {
                echo json_encode([
                    'success' => false,
                    'message' => ($http_code === 404)
                        ? 'Log file not found. The generation may not have produced a log yet.'
                        : 'Failed to retrieve log from generation service.',
                ]);
            } else {
                $this->session->set_flashdata(
                    'error',
                    ($http_code === 404)
                        ? 'Log file not found for this generation.'
                        : 'Could not connect to the generation service to download the log.'
                );
                redirect(base_url('Admin/Generate/salary_master'), 'refresh');
            }
            return;
        }

        // Build a descriptive filename: salary_log_January_2025_gen12.log
        $months = [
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
            12 => 'December',
        ];
        $month_name = $months[(int)$record['month']] ?? $record['month'];
        $filename   = 'salary_log_' . $month_name . '_' . $record['year'] . '_gen' . $generate_id . '.log';

        // Stream the file to the browser
        $this->output
            ->set_status_header(200)
            ->set_header('Content-Type: text/plain; charset=utf-8')
            ->set_header('Content-Disposition: attachment; filename="' . $filename . '"')
            ->set_header('Content-Length: ' . strlen($response))
            ->set_output($response);
    }

    // ==================== Check if ANY generation is currently running ====================
    public function check_any_processing()
    {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $this->db->where('status', 1);
        $processing = $this->db->get('generate_salary_master')->row_array();

        if ($processing) {
            $months = [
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
                12 => 'December',
            ];
            $month_num = (int)$processing['month'];
            echo json_encode([
                'processing'   => true,
                'generate_id'  => (int)$processing['id'],
                'month'        => $month_num,
                'year'         => (int)$processing['year'],
                'month_name'   => $months[$month_num] ?? $processing['month'],
                'record_count' => (int)($processing['record_count'] ?? 0),
            ]);
        } else {
            echo json_encode(['processing' => false]);
        }
    }

    // ==================== Get Python Log Lines ====================
    public function get_logs()
    {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $paths = [
            FCPATH . '../salary_service/logs/salary_generation.log',
            FCPATH . '../logs/salary_generation.log',
            dirname(FCPATH) . '/salary_service/logs/salary_generation.log',
            '/var/www/salary_service/logs/salary_generation.log',
        ];

        $log_file    = null;
        $log_content = null;

        foreach ($paths as $path) {
            if (file_exists($path) && is_readable($path)) {
                $log_file    = $path;
                $log_content = $this->_tail($path, 200);
                break;
            }
        }

        if ($log_content === null) {
            echo json_encode([
                'success' => false,
                'message' => 'Log file not found. Checked: ' . implode(', ', $paths),
                'lines'   => [],
            ]);
            return;
        }

        $lines = array_values(array_filter($log_content, function ($l) {
            return trim($l) !== '';
        }));

        $lines = array_reverse($lines);

        echo json_encode([
            'success' => true,
            'lines'   => array_slice($lines, 0, 200),
            'path'    => $log_file,
        ]);
    }

    // Read last N lines efficiently
    private function _tail($filepath, $lines = 200)
    {
        $file = new SplFileObject($filepath, 'r');
        $file->seek(PHP_INT_MAX);
        $total = $file->key();
        $start = max(0, $total - $lines);
        $file->seek($start);
        $result = [];
        while (!$file->eof()) {
            $result[] = rtrim($file->current());
            $file->next();
        }
        return $result;
    }

    // ==================== Check Salary Exists ====================
    public function check_salary_exists()
    {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $month = (int)$this->input->post('month');
        $year  = (int)$this->input->post('year');

        // Check complete record
        $this->db->where('month', $month);
        $this->db->where('year', $year);
        $this->db->where('status', 0);
        $existing = $this->db->get('generate_salary_master')->row_array();

        if ($existing) {
            echo json_encode([
                'exists'            => true,
                'generate_id'       => (int)$existing['id'],
                'status'            => (int)$existing['status'],
                'record_count'      => (int)$existing['record_count'],
                'total_salary'      => (float)$existing['total_salary'],
                'total_expenditure' => (float)$existing['total_expenditure'],
            ]);
            return;
        }

        // Check if processing
        $this->db->where('month', $month);
        $this->db->where('year', $year);
        $this->db->where('status', 1);
        $processing = $this->db->get('generate_salary_master')->row_array();

        if ($processing) {
            echo json_encode([
                'exists'      => false,
                'status'      => 'processing',
                'generate_id' => (int)$processing['id'],
            ]);
            return;
        }

        echo json_encode(['exists' => false, 'status' => 'new']);
    }

    // ==================== Trigger Generation (Fire-and-Forget) ====================
    public function trigger_generation()
    {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $data          = $this->input->post();
        $month         = (int)$data['month'];
        $year          = (int)$data['year'];
        $generate_id   = null;
        $is_regenerate = false;

        // Check if record already exists
        $this->db->where('month', $month);
        $this->db->where('year', $year);
        $existing = $this->db->get('generate_salary_master')->row_array();

        if ($existing) {
            $generate_id   = $existing['id'];
            $is_regenerate = true;

            $this->db->where('id', $generate_id);
            $this->db->update('generate_salary_master', [
                'status'            => 1,
                'record_count'      => 0,
                'total_salary'      => 0,
                'total_expenditure' => 0,
                'updated_at'        => date('Y-m-d H:i:s'),
            ]);
        } else {
            $this->db->insert('generate_salary_master', [
                'month'             => $month,
                'year'              => $year,
                'created_by'        => (int)$this->session->userdata('user_id'),
                'created_at'        => date('Y-m-d H:i:s'),
                'status'            => 1,
                'record_count'      => 0,
                'total_salary'      => 0,
                'total_expenditure' => 0,
            ]);
            $generate_id = $this->db->insert_id();
        }

        // Fire-and-forget: send to Python, don't wait for completion
        $request_data = json_encode([
            'generate_id' => $generate_id,
            'month'       => $month,
            'year'        => $year,
            'dep'         => isset($data['dep']) ? $data['dep'] : '',
            'emp'         => isset($data['emp']) ? $data['emp'] : '',
            'created_by'  => (int)$this->session->userdata('user_id'),
        ]);

        $ch = curl_init($this->python_api_url . '/api/generate-salary');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $request_data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_exec($ch);
        $http_code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_errno = curl_errno($ch);
        $curl_error = curl_error($ch);
        curl_close($ch);

        if ($curl_errno === 0 || $curl_errno === 28) {
            echo json_encode([
                'success'       => true,
                'message'       => $is_regenerate ? 'Salary regeneration started' : 'Salary generation started',
                'generate_id'   => $generate_id,
                'is_regenerate' => $is_regenerate,
            ]);
        } else {
            $this->db->where('id', $generate_id);
            $this->db->update('generate_salary_master', ['status' => 2]);

            echo json_encode([
                'success' => false,
                'message' => 'Failed to connect to salary generation service: ' . $curl_error,
            ]);
        }
    }

    // ==================== Check Status (Polls DB directly) ====================
    public function check_status($generate_id)
    {
        $this->db->where('id', (int)$generate_id);
        $record = $this->db->get('generate_salary_master')->row_array();

        if (!$record) {
            echo json_encode(['success' => false, 'message' => 'Record not found']);
            return;
        }

        $status_map = [0 => 'Complete', 1 => 'Processing', 2 => 'Failed'];

        echo json_encode([
            'success'           => true,
            'id'                => (int)$record['id'],
            'month'             => (int)$record['month'],
            'year'              => (int)$record['year'],
            'status'            => $status_map[$record['status']] ?? 'Unknown',
            'status_code'       => (int)$record['status'],
            'record_count'      => (int)$record['record_count'],
            'total_salary'      => (float)$record['total_salary'],
            'total_expenditure' => (float)$record['total_expenditure'],
            'updated_at'        => $record['updated_at'],
        ]);
    }

    // ==================== Get All Statuses (for master page live refresh) ====================
    public function get_all_statuses()
    {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(50);
        $rows = $this->db->get('generate_salary_master')->result_array();

        $status_map = [
            0 => ['label' => 'Complete',   'class' => 'badge bg-success text-white'],
            1 => ['label' => 'Processing', 'class' => 'badge bg-warning text-dark'],
            2 => ['label' => 'Failed',     'class' => 'badge bg-danger text-white'],
        ];

        $months = [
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
            12 => 'December',
        ];

        $result = [];
        foreach ($rows as $r) {
            $status    = (int)($r['status'] ?? 0);
            $month_num = (int)($r['month']  ?? 0);

            $result[] = [
                'id'                => (int)$r['id'],
                'month'             => $month_num,
                'month_name'        => $months[$month_num] ?? $r['month'],
                'year'              => (int)$r['year'],
                'status_code'       => $status,
                'status_label'      => $status_map[$status]['label'] ?? 'Unknown',
                'status_class'      => $status_map[$status]['class'] ?? 'badge bg-secondary',
                'record_count'      => (int)($r['record_count']        ?? 0),
                'total_salary'      => (float)($r['total_salary']      ?? 0),
                'total_expenditure' => (float)($r['total_expenditure'] ?? 0),
                'updated_at'        => $r['updated_at'] ?? '-',
            ];
        }

        echo json_encode(['success' => true, 'data' => $result]);
    }

    // ==================== Regenerate ====================
    public function regenerate($generate_id)
    {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $this->db->where('id', (int)$generate_id);
        $record = $this->db->get('generate_salary_master')->row_array();

        if (!$record) {
            echo json_encode(['success' => false, 'message' => 'Record not found']);
            return;
        }

        // Reset to processing
        $this->db->where('id', $generate_id);
        $this->db->update('generate_salary_master', [
            'status'            => 1,
            'record_count'      => 0,
            'total_salary'      => 0,
            'total_expenditure' => 0,
            'updated_at'        => date('Y-m-d H:i:s'),
        ]);

        $request_data = json_encode([
            'generate_id' => (int)$generate_id,
            'month'       => (int)$record['month'],
            'year'        => (int)$record['year'],
            'dep'         => '',
            'emp'         => '',
            'created_by'  => (int)$this->session->userdata('user_id'),
        ]);

        // Fire-and-forget
        $ch = curl_init($this->python_api_url . '/api/generate-salary');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $request_data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_exec($ch);
        $curl_errno = curl_errno($ch);
        $curl_error = curl_error($ch);
        curl_close($ch);

        if ($curl_errno === 0 || $curl_errno === 28) {
            echo json_encode([
                'success'     => true,
                'message'     => 'Salary regeneration started',
                'generate_id' => (int)$generate_id,
            ]);
        } else {
            $this->db->where('id', $generate_id);
            $this->db->update('generate_salary_master', ['status' => 2]);

            echo json_encode([
                'success' => false,
                'message' => 'Failed to connect: ' . $curl_error,
            ]);
        }
    }

    // ==================== Helper ====================
    private function month_name($month_num)
    {
        $months = [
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
            12 => 'December',
        ];
        return $months[(int)$month_num] ?? 'Unknown';
    }
}
