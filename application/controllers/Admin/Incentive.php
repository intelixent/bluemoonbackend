<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Incentive extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Incentive_model');
        $this->load->model('Common_modal');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }


    public function index()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');


        $page_data['page_name']  = 'Incentive Master';
        $page_data['page_title'] = 'Incentive Master';
        $page_data['active_menu'] = 'Customer';

        $page_data['employees'] = $this->Incentive_model->get_assign_users();
        $page_data['sites'] = $this->Common_modal->site_master();

        $months = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ];
        $page_data['months'] = $months;
        $page_data['years'] = $this->Common_modal->get_years();

        $page_data['role'] = ucfirst($this->session->userdata('role'));

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Incentive/master', $page_data);
    }

    public function get_incentive()
    {
        $data = $_POST;
        $page_data['emp_id'] = $data['emp_id'];
        $page_data['site_id'] = $data['site_id'];
        $page_data['month'] = $data['month'];
        $page_data['year'] = $data['year'];

        $page_data['incentives'] = $this->Incentive_model->get_incentives($page_data['emp_id'], $page_data['site_id'], $page_data['month'], $page_data['year']);

        $html_content = $this->load->view('Admin/Incentive/list', $page_data, true);
        echo $html_content;
    }

    public function add_incentive()
    {
        $page_data['employees'] = $this->Incentive_model->get_assign_users();

        $html_c = $this->load->view(ucfirst($this->session->userdata('role')) . '/Incentive/add', $page_data, true);

        echo $html_c;
    }

    public function get_employee_sites()
    {
        $emp_id = $this->input->post('emp_id');
        $sites = $this->Incentive_model->get_employee_sites($emp_id);
        echo json_encode($sites);
    }

    public function save_incentive()
    {
        $incentives = $this->input->post('incentives');
        $response = ['status' => false, 'message' => 'Failed to save incentives'];

        if (!empty($incentives)) {
            $saved = true;
            $alreadyExists = [];
            foreach ($incentives as $incentive) {
                $exists = $this->Incentive_model->check_incentive_exists($incentive['emp_id'], $incentive['site_id'], $incentive['target_month'], $incentive['target_year']);

                if ($exists) {
                    $siteInfo = $this->db->select('t2.site_name, t3.name as employee_name')
                        ->from('site_master t2')
                        ->join('employee_master t3', 't3.emp_id = ' . $incentive['emp_id'], 'left')
                        ->where('t2.site_id', $incentive['site_id'])
                        ->get()
                        ->row_array();

                    $alreadyExists[] = [
                        'emp_id' => $incentive['emp_id'],
                        'site_id' => $incentive['site_id'],
                        'site_name' => $siteInfo['site_name'] ?? 'Unknown Site',
                        'employee_name' => $siteInfo['employee_name'] ?? 'Unknown Employee',
                        'target_month' => $incentive['target_month'],
                        'month_name' => date('F', mktime(0, 0, 0, $incentive['target_month'], 10)),
                        'target_year' => $incentive['target_year']
                    ];
                    continue;
                }

                $data = [
                    'emp_id' => $incentive['emp_id'],
                    'site_id' => $incentive['site_id'],
                    'target_amount' => $incentive['target_amount'],
                    'target_month' => $incentive['target_month'],
                    'target_year' => $incentive['target_year'],
                    'attained_target_percentage' => $incentive['attained_target_percentage'],
                    'incentive_value_percentage' => $incentive['incentive_value_percentage'],
                    'created_by' => $this->session->userdata('emp_id'),
                    'created_at' => date('Y-m-d H:i:s'),
                    'status' => 0
                ];

                $result = $this->Incentive_model->save_incentive($data);
                if (!$result) {
                    $saved = false;
                    break;
                }
            }

            if ($saved) {
                $response = [
                    'status' => true,
                    'message' => 'Incentives saved successfully'
                ];
                if (!empty($alreadyExists)) {
                    $response['message'] .= ' Some incentives were not saved as they already exist.';
                    $response['duplicates'] = $alreadyExists;
                }
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Failed to save all incentives'
                ];
            }
        }

        echo json_encode($response);
    }

    public function edit_incentive()
    {
        $page_data['id'] = $this->input->post('id');

        $page_data['incentive'] = $this->Incentive_model->get_incentive_details($page_data['id']);

        $page_data['years'] = $this->Common_modal->get_years();

        $html_c = $this->load->view(ucfirst($this->session->userdata('role')) . '/Incentive/update', $page_data, true);

        echo $html_c;
    }

    public function update_incentive()
    {
        $incentive_id = $this->input->post('incentive_id');
        $emp_id = $this->input->post('emp_id');
        $site_id = $this->input->post('site_id');
        $target_month = $this->input->post('target_month');
        $target_year = $this->input->post('target_year');

        $exists = $this->Incentive_model->check_incentive_exists($emp_id, $site_id, $target_month, $target_year, $incentive_id);
        if ($exists) {
            $response = [
                'status' => false,
                'message' => 'Incentive already exists with the same employee, site, month, and year.'
            ];
            echo json_encode($response);
            return;
        }

        $data = [
            'target_amount' => $this->input->post('target_amount'),
            'target_month' => $target_month,
            'target_year' => $target_year,
            'attained_target_percentage' => $this->input->post('attained_target_percentage'),
            'incentive_value_percentage' => $this->input->post('incentive_value_percentage')
        ];

        $result = $this->Incentive_model->update_incentive($incentive_id, $data);

        $response = [
            'status' => $result,
            'message' => $result ? 'Incentive updated successfully' : 'Failed to update incentive'
        ];

        echo json_encode($response);
    }

    public function incentive_delete()
    {
        $data = $_POST;

        $this->db->where('id', $data['id']);
        $table_name = "incentive_master";

        $this->db->delete($table_name);

        $this->session->set_flashdata('not', 'Deleted Succesfully');
        echo json_encode(array("status" => "true"));
    }
}
