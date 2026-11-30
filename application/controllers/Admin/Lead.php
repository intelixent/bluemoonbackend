<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lead extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Admin_modal');
        $this->load->model('Lead_model');
        $this->load->library('Crud_operations');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }


    public function index()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');


        $page_data['page_name']  = 'Lead Master';
        $page_data['page_title'] = 'Lead Master';
        $page_data['active_menu'] = 'Lead';

        $page_data['role'] = ucfirst($this->session->userdata('role'));

        $page_data['list_employee'] = $this->Admin_modal->list_employee();
        $page_data['lead_status'] = $this->Lead_model->get_lead_status_list();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Lead/master', $page_data);
    }

    public function add_lead()
    {
        $page_data['companies'] = $this->Lead_model->get_companies();
        $page_data['sources'] = $this->Lead_model->get_sources();
        $page_data['assign_users'] = $this->Lead_model->get_assign_users();
        $page_data['all_users'] = $this->Lead_model->get_all_users();
        $page_data['cities'] = $this->Lead_model->get_city();
        $page_data['districts'] = $this->Lead_model->get_district();
        $page_data['states'] = $this->Lead_model->get_state();


        $html_c = $this->load->view(ucfirst($this->session->userdata('role')) . '/Lead/add', $page_data, true);

        echo $html_c;
    }

    public function lead_store()
    {
        $attachment_filename = null;
        if (!empty($_FILES['attachment']['name'])) {
            $config['upload_path'] = './assets/lead/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
            $config['max_size'] = 2048;
            $config['file_name'] = 'lead_' . uniqid() . '_' . time();

            $this->load->library('upload', $config);

            if (!is_dir('./assets/lead/')) {
                mkdir('./assets/lead/', 0777, true);
            }

            if (!$this->upload->do_upload('attachment')) {
                $response = [
                    'status' => false,
                    'message' => $this->upload->display_errors()
                ];
                echo json_encode($response);
                return;
            }

            $upload_data = $this->upload->data();
            $attachment_filename = $upload_data['file_name'];
        }

        $format = $this->db->get_where('prefix_setting', array('prefix_id' => '3'))->row()->format;
        $number = $this->db->get_where('prefix_setting', array('prefix_id' => '3'))->row()->number;
        $lead_no = $format . str_pad($number, 4, "0", STR_PAD_LEFT);

        $data = [
            'lead_no'        => $lead_no,
            'company_id'     => 2,
            'name'           => $this->input->post('name'),
            'mobile_number'  => $this->input->post('mobile_number'),
            'email'          => $this->input->post('email'),
            'address'        => $this->input->post('address'),
            'contact_person' => $this->input->post('contact_person'),
            'designation'    => $this->input->post('designation'),
            'city_id'        => $this->input->post('city_id'),
            'district_id'    => $this->input->post('district_id'),
            'state_id'       => $this->input->post('state_id'),
            'intro_by'       => $this->input->post('intro_by'),
            'assigned_to'    => $this->input->post('assigned_to'),
            'source_id'      => $this->input->post('source_id'),
            'attachment'     => $attachment_filename,
            'notes'          => $this->input->post('notes'),
            'created_by'     => $this->session->userdata('emp_id'),
            'created_at'     => date('Y-m-d H:i:s'),
        ];

        $insert_id = $this->Lead_model->store_lead($data);

        if ($insert_id) {
            $up_ser_values = array("number" => $number + 1);
            $this->crud_operations->updateCommon("prefix_setting", $up_ser_values, array("prefix_id" => "3"));

            $response = [
                'status' => true,
                'message' => 'Lead stored successfully',
                'lead_id' => $insert_id
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Failed to store lead'
            ];
        }

        echo json_encode($response);
    }

    public function get_lead_status()
    {
        $page_data['lead_statuses'] = $this->Lead_model->get_lead_statuses();

        $page_data['id'] = $this->input->post('lead_id');

        print_r($this->input->post('id'));

        $html_c = $this->load->view(ucfirst($this->session->userdata('role')) . '/Lead/lead_status', $page_data, true);

        echo $html_c;
    }

    public function update_lead_status()
    {
        $data = [
            'lead_id'        => $this->input->post('lead_id'),
            'type'           => 'web',
            'follow_up_date' => $this->input->post('follow_up_date') ?: null,
            'lead_status'    => $this->input->post('lead_status'),
            'notes'          => $this->input->post('notes') ?: null,
            'created_by'     => $this->session->userdata('emp_id'),
            'created_at'     => date('Y-m-d H:i:s'),
            'status'         => 1
        ];

        $insert_id = $this->Lead_model->update_lead_log($data);

        if ($insert_id) {
            $response = [
                'status' => true,
                'message' => 'Lead status updated and log created successfully'
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Failed to update lead status'
            ];
        }

        echo json_encode($response);
    }

    public function edit_lead()
    {
        $lead_id = $this->input->post('lead_id');

        $page_data['lead'] = $this->Lead_model->get_lead_by_id($lead_id);

        $page_data['companies'] = $this->Lead_model->get_companies();
        $page_data['sources'] = $this->Lead_model->get_sources();
        $page_data['assign_users'] = $this->Lead_model->get_assign_users();
        $page_data['all_users'] = $this->Lead_model->get_all_users();
        $page_data['cities'] = $this->Lead_model->get_city();
        $page_data['districts'] = $this->Lead_model->get_district();
        $page_data['states'] = $this->Lead_model->get_state();

        $html_c = $this->load->view(ucfirst($this->session->userdata('role')) . '/Lead/edit', $page_data, true);

        echo $html_c;
    }

    public function update_lead()
    {
        $lead_id = $this->input->post('lead_id');
        $lead_data = [
            'company_id'     => 2,
            'name'           => $this->input->post('name'),
            'mobile_number'  => $this->input->post('mobile_number'),
            'address'        => $this->input->post('address'),
            'contact_person' => $this->input->post('contact_person'),
            'designation'    => $this->input->post('designation'),
            'city_id'        => $this->input->post('city_id'),
            'district_id'    => $this->input->post('district_id'),
            'state_id'       => $this->input->post('state_id'),
            'assigned_to'    => $this->input->post('assigned_to'),
            'notes'          => $this->input->post('notes'),
        ];

        if (!empty($_FILES['attachment']['name'])) {
            $config['upload_path'] = './assets/lead/';
            $config['allowed_types'] = 'gif|jpg|png|pdf|doc|docx';
            $config['max_size'] = 2048;
            $config['file_name'] = 'lead_' . uniqid() . '_' . time();

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('attachment')) {
                echo json_encode([
                    'status' => false,
                    'message' => $this->upload->display_errors()
                ]);
                return;
            } else {
                $upload_data = $this->upload->data();
                $lead_data['attachment'] = $upload_data['file_name'];
            }
        }

        $result = $this->Lead_model->update_lead($lead_id, $lead_data);

        if ($result) {
            echo json_encode([
                'status' => true,
                'message' => 'Lead updated successfully'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Failed to update lead'
            ]);
        }
    }

    public function get_leads()
    {
        $page_data['emp_id'] = $this->input->post('emp_id');
        $page_data['lead_status_id'] = $this->input->post('lead_status_id');
        $page_data['from_date'] = $this->input->post('from_date');
        $page_data['to_date'] = $this->input->post('to_date');

        $page_data['leads'] = $this->Lead_model->get_leads($page_data['emp_id'], $page_data['lead_status_id'], $page_data['from_date'], $page_data['to_date']);

        $html_content = $this->load->view('Admin/Lead/table', $page_data, true);
        echo $html_content;
    }

    public function get_lead_details()
    {
        $lead_id = $this->input->post('lead_id');

        $page_data['lead_details'] = $this->Lead_model->get_lead_details($lead_id);
        $page_data['lead_id'] = $lead_id;

        $html_c = $this->load->view(ucfirst($this->session->userdata('role')) . '/Lead/view', $page_data, true);

        echo $html_c;
    }

    public function get_lead_log()
    {
        $lead_id = $this->input->post('lead_id');

        $page_data['lead_details'] = $this->Lead_model->get_lead_details($lead_id);
        $page_data['lead_logs'] = $this->Lead_model->get_lead_log($lead_id);
        $page_data['lead_id'] = $lead_id;

        $html_c = $this->load->view(ucfirst($this->session->userdata('role')) . '/Lead/history', $page_data, true);

        echo $html_c;
    }

    public function lead_delete()
    {
        $lead_id = $this->input->post('lead_id');
        $status = $this->input->post('status') !== null ? $this->input->post('status') : 1;

        $up_values = array(
            "status" => $status,
        );

        $result = $this->crud_operations->updateCommon("lead_master", $up_values, array("id" => $lead_id));

        echo json_encode(array("status" => "true"));
    }

    public function download_lead_attachment($filename)
    {
        $file_path = './assets/lead/' . $filename;

        if (file_exists($file_path)) {
            $this->load->helper('download');

            $data = file_get_contents($file_path);

            force_download($filename, $data);
        } else {
            show_404();
        }
    }
}
