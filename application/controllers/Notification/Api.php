<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Notification_model');
        $this->load->library('crud_operations');
        $this->output->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_content_type('application/json');
    }

    public function login()
    {
        $data = $_POST;
        $credential = array('user_name' => $data['uname'], 'password' => md5($data['password']));
        $query = $this->db->get_where('login_master', $credential);

        if ($query->num_rows() > 0) {
            $row = $query->row();

            if ($row->role !== 'md') {
                echo json_encode(array("data" => "NULL", "message" => "Access Denied: Only MD can login", "status" => "false"));
                return;
            }

            $up_values = array(
                "firebase_id" => $data['firebase_id'],
            );
            $result = $this->crud_operations->updateCommon("login_master", $up_values, array('emp_id' => $row->emp_id));

            $code = 1234;

            echo json_encode(array("emp_id" => $row->emp_id, "message" => "Successfully Logged In", "status" => "true", "security_code" => $code, "role" => $row->role));
        } else {
            echo json_encode(array("data" => "NULL", "message" => "Login Invalid", "status" => "false"));
        }
    }

    public function attendance_site_summary()
    {
        $data = $_POST;
        $date = isset($data['date']) ? $data['date'] : date('Y-m-d');

        $this->db->select('site_id, site_name, site_location');
        $this->db->where('status', 0);
        $sites = $this->db->get('site_master')->result_array();

        $site_summary = [];
        foreach ($sites as $site) {
            $this->db->where("FIND_IN_SET('" . $site['site_id'] . "', site_id) >", 0);
            $this->db->where('status', 0);
            $total_employees = $this->db->count_all_results('employee_master');

            if ($total_employees > 0) {
                $this->db->select('t1.emp_id');
                $this->db->from('attendance t1');
                $this->db->join('employee_master t2', 't1.emp_id = t2.emp_id');
                $this->db->where("FIND_IN_SET('" . $site['site_id'] . "', t2.site_id) >", 0);
                $this->db->where('t1.date', $date);
                $present_employees = $this->db->count_all_results();

                $absent_employees = $total_employees - $present_employees;

                $site_summary[] = [
                    'site_id' => $site['site_id'],
                    'site_name' => $site['site_name'],
                    'total_employees' => $total_employees,
                    'present_employees' => $present_employees,
                    'absent_employees' => $absent_employees
                ];
            }
        }

        echo json_encode([
            'date' => $date,
            'sites' => $site_summary,
            'status' => 'true'
        ]);
    }

    public function present_employees()
    {
        $data = $_POST;

        $site_id = isset($data['site_id']) ? $data['site_id'] : null;
        $date = isset($data['date']) ? $data['date'] : date('Y-m-d');

        if (!$site_id) {
            echo json_encode(['message' => 'Site ID is required', 'status' => 'false']);
            return;
        }

        $this->db->select('t2.emp_id, t2.name, t1.in_time, t1.out_time, t1.in_address, t1.out_address');
        $this->db->from('attendance t1');
        $this->db->join('employee_master t2', 't1.emp_id = t2.emp_id');
        $this->db->where("FIND_IN_SET('" . $site_id . "', t2.site_id) >", 0);
        $this->db->where('t1.date', $date);
        $query = $this->db->get();

        $present_employees = $query->result_array();

        echo json_encode([
            'site_id' => $site_id,
            'date' => $date,
            'present_employees' => $present_employees,
            'count' => count($present_employees),
            'status' => 'true'
        ]);
    }

    public function absent_employees()
    {
        $data = $_POST;

        $site_id = isset($data['site_id']) ? $data['site_id'] : null;
        $date = isset($data['date']) ? $data['date'] : date('Y-m-d');

        if (!$site_id) {
            echo json_encode(['message' => 'Site ID is required', 'status' => 'false']);
            return;
        }

        $this->db->select('emp_id, name');
        $this->db->where("FIND_IN_SET('" . $site_id . "', site_id) >", 0);
        $this->db->where('status', 0);
        $all_employees = $this->db->get('employee_master')->result_array();

        $this->db->select('t1.emp_id');
        $this->db->from('attendance t1');
        $this->db->where('t1.date', $date);
        $present_emp_ids = array_column($this->db->get()->result_array(), 'emp_id');

        $absent_employees = array_filter($all_employees, function ($employee) use ($present_emp_ids) {
            return !in_array($employee['emp_id'], $present_emp_ids);
        });

        echo json_encode([
            'site_id' => $site_id,
            'date' => $date,
            'absent_employees' => array_values($absent_employees),
            'count' => count($absent_employees),
            'status' => 'true'
        ]);
    }

    public function notification_list()
    {
        $data = $_POST;

        $read_status = isset($data['read_status']) && $data['read_status'] !== '' ? $data['read_status'] : null;
        $type = isset($data['type']) && $data['type'] !== '' ? $data['type'] : null;

        $this->db->select('t1.id, t1.date, t1.type, t2.type as type_name, t1.message, t1.read_status, t1.created_at');
        $this->db->from('notification_log t1');
        $this->db->join('notification_master t2', 't1.type = t2.id', 'left');
        $this->db->where('t1.status', 0);

        if ($read_status !== null) {
            $this->db->where('t1.read_status', $read_status);
        }

        if ($type !== null) {
            $this->db->where('t1.type', $type);
        }

        if ($type === 'null') {
            $this->db->where('t1.type IS NULL');
        }

        $this->db->order_by('t1.created_at', 'DESC');
        $notifications = $this->db->get()->result_array();

        echo json_encode([
            'notifications' => $notifications,
            'count' => count($notifications),
            'status' => 'true'
        ]);
    }

    public function mark_notification_read()
    {
        $data = $_POST;

        $notification_id = isset($data['notification_id']) ? $data['notification_id'] : null;

        if (!$notification_id) {
            echo json_encode(['message' => 'Notification ID is required', 'status' => 'false']);
            return;
        }

        $result = $this->crud_operations->updateCommon(
            "notification_log",
            ['read_status' => 1],
            ['id' => $notification_id]
        );

        if ($result) {
            echo json_encode(['message' => 'Notification marked as read', 'status' => 'true']);
        } else {
            echo json_encode(['message' => 'Failed to update notification', 'status' => 'false']);
        }
    }

    public function notification_types()
    {
        $this->db->select('id, type, content');
        $this->db->where('status', 0);
        $types = $this->db->get('notification_master')->result_array();

        echo json_encode([
            'notification_types' => $types,
            'count' => count($types),
            'status' => 'true'
        ]);
    }

    public function test_notify()
    {
        $data = $_POST;

        $test_data = [
            'type_id' => $data['type'],
            'vars' => []
        ];

        if ($data['type'] == 1) {
            $test_data['vars'] = [
                '1' => 'Bluemoon',
                '2' => '03-04-2024'
            ];
        } elseif ($data['type'] == 2) {
            $test_data['vars'] = [
                '1' => 'Test Name',
                '2' => '04-04-2024 2:30 PM'
            ];
        }

        $result = $this->Notification_model->processNotification($test_data);

        echo json_encode(['message' => $result]);
    }
}
