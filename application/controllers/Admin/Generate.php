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
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
        $this->config->load('salary_config');
        $this->python_api_url = $this->config->item('python_api_url');
    }

    public function salary()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']  = 'Generate Salary';
        $page_data['page_title'] = 'Generate Salary';
        $page_data['active_menu'] = 'Customer';
        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['years'] = $this->Common_modal->get_years();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Generate/generate_salary', $page_data);
    }

    public function view_salary($month = null, $year = null)
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        if (!$month || !$year) {
            redirect(base_url('Admin/Generate/salary'), 'refresh');
        }

        // Check if salary exists for this month/year
        $this->db->where('month', $month);
        $this->db->where('year', $year);
        $this->db->where('status', 0);
        $generation = $this->db->get('generate_salary_master')->row_array();

        if (!$generation) {
            redirect(base_url('Admin/Generate/salary'), 'refresh');
        }

        // Get salary details with employee information joined
        $this->db->select('esd.*, em.name as emp_name, em.emp_code as emp_code_current, em.pf_status');
        $this->db->from('employee_salary_details esd');
        $this->db->join('employee_master em', 'em.emp_id = esd.emp_id', 'left');
        $this->db->where('esd.generation_id', $generation['id']);
        $this->db->order_by('esd.emp_id', 'ASC');
        $salary_details = $this->db->get()->result_array();

        $page_data['page_name']  = 'View Salary';
        $page_data['page_title'] = 'View Salary - ' . $this->month_name($month) . ' ' . $year;
        $page_data['active_menu'] = 'Customer';
        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['month'] = $month;
        $page_data['year'] = $year;
        $page_data['generation_id'] = $generation['id'];
        $page_data['salary_details'] = $salary_details;
        $page_data['generation'] = $generation;

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Generate/view_salary', $page_data);
    }

    private function month_name($month_num)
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
        return $months[(int)$month_num] ?? 'Unknown';
    }

    public function check_salary_exists()
    {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $month = (int)$this->input->post('month');
        $year = (int)$this->input->post('year');

        // Check if a complete record exists for this month and year
        $this->db->where('month', $month);
        $this->db->where('year', $year);
        $this->db->where('status', 0);  // Only complete records
        $existing = $this->db->get('generate_salary_master')->row_array();

        if ($existing) {
            echo json_encode([
                'exists' => true,
                'generate_id' => (int)$existing['id'],
                'status' => (int)$existing['status'],
                'record_count' => (int)$existing['record_count'],
                'total_salary' => (float)$existing['total_salary'],
                'total_expenditure' => (float)$existing['total_expenditure']
            ]);
        } else {
            // Check if generation is in progress
            $this->db->where('month', $month);
            $this->db->where('year', $year);
            $this->db->where('status', 1);  // Processing
            $processing = $this->db->get('generate_salary_master')->row_array();

            if ($processing) {
                echo json_encode([
                    'exists' => false,
                    'status' => 'processing',
                    'generate_id' => (int)$processing['id']
                ]);
            } else {
                echo json_encode(['exists' => false, 'status' => 'new']);
            }
        }
    }

    public function trigger_generation()
    {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $data = $this->input->post();
        $month = (int)$data['month'];
        $year = (int)$data['year'];
        $generate_id = null;
        $is_regenerate = false;

        // Check if record already exists for this month/year
        $this->db->where('month', $month);
        $this->db->where('year', $year);
        $existing = $this->db->get('generate_salary_master')->row_array();

        if ($existing) {
            $generate_id = $existing['id'];
            $is_regenerate = true;

            // Update the existing record status to processing
            // Note: salary details deletion will be handled by Python API
            $update_data = array(
                'status' => 1,
                'record_count' => 0,
                'total_salary' => 0,
                'total_expenditure' => 0,
                'updated_at' => date('Y-m-d H:i:s')
            );

            $this->db->where('id', $generate_id);
            $this->db->update('generate_salary_master', $update_data);
        } else {
            // Create new record
            $insert_data = array(
                'month' => $month,
                'year' => $year,
                'created_by' => (int)$this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s'),
                'status' => 1,
                'record_count' => 0,
                'total_salary' => 0,
                'total_expenditure' => 0
            );

            $this->db->insert('generate_salary_master', $insert_data);
            $generate_id = $this->db->insert_id();
        }

        // Prepare request data for Python API
        $request_data = array(
            'generate_id' => $generate_id,
            'month' => $month,
            'year' => $year,
            'dep' => isset($data['dep']) ? $data['dep'] : '',
            'emp' => isset($data['emp']) ? $data['emp'] : '',
            'created_by' => (int)$this->session->userdata('user_id')
        );

        // Call Python API
        $ch = curl_init($this->python_api_url . '/api/generate-salary');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request_data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);

        if ($response && $http_code == 200) {
            $result = json_decode($response, true);
            if ($result && isset($result['success']) && $result['success']) {
                echo json_encode(array(
                    'success' => true,
                    'message' => $is_regenerate ? 'Salary regeneration started successfully' : 'Salary generation started successfully',
                    'generate_id' => $generate_id,
                    'is_regenerate' => $is_regenerate
                ));
            } else {
                $this->db->where('id', $generate_id);
                $this->db->update('generate_salary_master', array('status' => 2));

                $error_msg = isset($result['message']) ? $result['message'] : 'Unknown error from Python API';
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Failed to start salary generation: ' . $error_msg
                ));
            }
        } else {
            $this->db->where('id', $generate_id);
            $this->db->update('generate_salary_master', array('status' => 2));

            $error_msg = $curl_error ? $curl_error : 'HTTP Error: ' . $http_code;
            echo json_encode(array(
                'success' => false,
                'message' => 'Failed to connect to salary generation service: ' . $error_msg
            ));
        }
    }

    public function check_status($generate_id)
    {
        // Call Python API to check status
        $ch = curl_init($this->python_api_url . '/api/salary-status/' . $generate_id);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code == 200) {
            echo $response;
        } else {
            echo json_encode(array('success' => false, 'message' => 'Failed to fetch status'));
        }
    }

    public function regenerate($generate_id)
    {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(array('success' => false, 'message' => 'Unauthorized'));
            return;
        }

        // Get the generation record
        $this->db->where('id', $generate_id);
        $record = $this->db->get('generate_salary_master')->row_array();

        if (!$record) {
            echo json_encode(array('success' => false, 'message' => 'Record not found'));
            return;
        }

        // Reset the record to processing status
        // Note: salary details deletion will be handled by Python API
        $update_data = array(
            'status' => 1,  // Processing
            'record_count' => 0,
            'total_salary' => 0,
            'total_expenditure' => 0,
            'updated_at' => date('Y-m-d H:i:s')
        );

        $this->db->where('id', $generate_id);
        $this->db->update('generate_salary_master', $update_data);

        // Prepare request data for Python API
        $request_data = array(
            'generate_id' => $generate_id,
            'month' => (int)$record['month'],
            'year' => (int)$record['year'],
            'dep' => '',
            'emp' => '',
            'created_by' => (int)$this->session->userdata('user_id')
        );

        // Call Python API to regenerate
        $ch = curl_init($this->python_api_url . '/api/generate-salary');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request_data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);

        if ($response && $http_code == 200) {
            $result = json_decode($response, true);
            if ($result && isset($result['success']) && $result['success']) {
                echo json_encode(array(
                    'success' => true,
                    'message' => 'Salary regeneration started successfully',
                    'generate_id' => $generate_id
                ));
            } else {
                $this->db->where('id', $generate_id);
                $this->db->update('generate_salary_master', array('status' => 2));

                $error_msg = isset($result['message']) ? $result['message'] : 'Unknown error';
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Failed to start salary regeneration: ' . $error_msg
                ));
            }
        } else {
            $this->db->where('id', $generate_id);
            $this->db->update('generate_salary_master', array('status' => 2));

            $error_msg = $curl_error ? $curl_error : 'HTTP Error: ' . $http_code;
            echo json_encode(array(
                'success' => false,
                'message' => 'Failed to start salary regeneration: ' . $error_msg
            ));
        }
    }
}