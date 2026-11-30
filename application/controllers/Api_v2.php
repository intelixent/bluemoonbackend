<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api_v2 extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Api_model');
        $this->load->library('crud_operations');
        $this->output->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    public function lead_master()
    {
        $emp_id = $this->input->post('emp_id');
        $page = $this->input->post('page');
        $search = $this->input->post('search');

        $limit = 10;
        $offset = ($page - 1) * $limit;

        $leads = $this->Api_model->get_leads($emp_id, $search, $limit, $offset);
        $total_leads = $this->Api_model->get_leads_count($emp_id, $search);
        $total_pages = ceil($total_leads / $limit);

        if ($leads) {
            $response = [
                'status' => true,
                'data' => $leads,
                'total_pages' => $total_pages,
                'current_page' => $page,
                'message' => 'Leads fetched successfully'
            ];
        } else {
            $response = [
                'status' => false,
                'data' => [],
                'total_pages' => $total_pages,
                'current_page' => $page,
                'message' => 'No leads found'
            ];
        }

        echo json_encode($response);
    }

    public function lead_store()
    {
        $format = $this->db->get_where('prefix_setting', array('prefix_id' => '3'))->row()->format;
        $number = $this->db->get_where('prefix_setting', array('prefix_id' => '3'))->row()->number;
        $lead_no = $format . str_pad($number, 4, "0", STR_PAD_LEFT);

        $attachment_filename = null;

        if (!empty($_FILES['attachment']['name'])) {

            $upload_path = './assets/lead/';

            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            $new_filename = 'lead_' . uniqid() . '_' . time();

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
            $config['max_size']      = 5120;
            $config['file_name']     = $new_filename;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('attachment')) {
                $upload_data = $this->upload->data();
                $attachment_filename = $upload_data['file_name'];
            } else {
                $upload_error = $this->upload->display_errors('', '');
            }
        }

        $data = [
            'lead_no'        => $lead_no,
            'company_id'     => $this->input->post('company_id'),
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
            'created_by'     => $this->input->post('emp_id'),
            'created_at'     => date('Y-m-d H:i:s'),
        ];

        $insert_id = $this->Api_model->store_lead($data);

        if ($insert_id) {
            $response = [
                'status' => true,
                'message' => 'Lead stored successfully',
                'lead_id' => $insert_id
            ];

            $up_ser_values = array("number" => $number + 1);
            $resultsss = $this->crud_operations->updateCommon("prefix_setting", $up_ser_values, array("prefix_id" => "3"));
        } else {
            $response = [
                'status' => false,
                'message' => 'Failed to store lead'
            ];
        }

        echo json_encode($response);
    }

    public function update_lead_status()
    {
        $data = [
            'lead_id'        => $this->input->post('lead_id'),
            'follow_up_date' => $this->input->post('follow_up_date') ?: null,
            'lead_status'    => $this->input->post('lead_status'),
            'notes'          => $this->input->post('notes') ?: null,
            'created_by'     => $this->input->post('emp_id'),
            'created_at'     => date('Y-m-d H:i:s'),
            'status'         => 1
        ];

        $insert_id = $this->Api_model->update_lead_log($data);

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

    public function get_lead_details()
    {
        $lead_id = $this->input->post('lead_id');

        $lead_details = $this->Api_model->get_lead_details($lead_id);

        if ($lead_details) {
            $response = [
                'status' => true,
                'data' => $lead_details,
                'message' => 'Lead details fetched successfully'
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Lead not found'
            ];
        }

        echo json_encode($response);
    }

    public function get_lead_log()
    {
        $lead_id = $this->input->post('lead_id');

        $lead_logs = $this->Api_model->get_lead_logs($lead_id);

        if ($lead_logs) {
            $response = [
                'status' => true,
                'data' => $lead_logs,
                'message' => 'Lead log fetched successfully'
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'No lead logs found'
            ];
        }

        echo json_encode($response);
    }

    public function get_emp_lead_count()
    {
        $emp_id = $this->input->post('emp_id');

        $lead_count = $this->Api_model->get_emp_lead_count($emp_id);

        if ($lead_count !== false) {
            $response = [
                'status' => true,
                'total_leads' => $lead_count,
                'message' => 'Lead count fetched successfully'
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Failed to fetch lead count'
            ];
        }

        echo json_encode($response);
    }

    public function get_emp_lead_schedule()
    {
        $emp_id = $this->input->post('emp_id');

        $lead_schedule = $this->Api_model->get_emp_lead_schedule($emp_id);

        if (!empty($lead_schedule)) {
            $response = [
                'status' => true,
                'data' => $lead_schedule,
                'message' => 'Lead schedule fetched successfully'
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'No scheduled leads found'
            ];
        }

        echo json_encode($response);
    }

    public function get_company()
    {
        $companies = $this->Api_model->get_companies();

        $response = $companies ?
            ['status' => true, 'data' => $companies, 'message' => 'Companies fetched successfully'] :
            ['status' => false, 'message' => 'No companies found'];

        echo json_encode($response);
    }

    public function get_source()
    {
        $sources = $this->Api_model->get_sources();

        $response = $sources ?
            ['status' => true, 'data' => $sources, 'message' => 'Sources fetched successfully'] :
            ['status' => false, 'message' => 'No sources found'];

        echo json_encode($response);
    }

    public function get_lead_status()
    {
        $lead_statuses = $this->Api_model->get_lead_statuses();

        $response = $lead_statuses ?
            ['status' => true, 'data' => $lead_statuses, 'message' => 'Lead statuses fetched successfully'] :
            ['status' => false, 'message' => 'No lead statuses found'];

        echo json_encode($response);
    }

    public function get_assign_user()
    {
        $assign_users = $this->Api_model->get_assign_users();

        $response = $assign_users ?
            ['status' => true, 'data' => $assign_users, 'message' => 'Assigned users fetched successfully'] :
            ['status' => false, 'message' => 'No assigned users found'];

        echo json_encode($response);
    }

    public function get_all_users()
    {
        $users = $this->Api_model->get_all_users();

        $response = $users ?
            ['status' => true, 'data' => $users, 'message' => 'Users fetched successfully'] :
            ['status' => false, 'message' => 'No users found'];

        echo json_encode($response);
    }

    public function get_city()
    {
        $cities = $this->Api_model->get_city();

        $response = $cities ?
            ['status' => true, 'data' => $cities, 'message' => 'Cities fetched successfully'] :
            ['status' => false, 'message' => 'No City found'];

        echo json_encode($response);
    }

    public function get_district()
    {
        $districts = $this->Api_model->get_district();

        $response = $districts ?
            ['status' => true, 'data' => $districts, 'message' => 'Districts fetched successfully'] :
            ['status' => false, 'message' => 'No District found'];

        echo json_encode($response);
    }

    public function get_state()
    {
        $states = $this->Api_model->get_state();

        $response = $states ?
            ['status' => true, 'data' => $states, 'message' => 'States fetched successfully'] :
            ['status' => false, 'message' => 'No State found'];

        echo json_encode($response);
    }
    public function get_counter_sales_treatments()
    {
        $site_id = $this->input->post('site_id');

        if (!$site_id) {
            echo json_encode(['status' => false, 'message' => 'Site ID is required']);
            return;
        }

        $this->load->model('Api_model');
        $treatments = $this->Api_model->get_counter_sales_treatments($site_id);

        if ($treatments) {
            $site_info = [
                'site_id' => $treatments[0]['site_id'],
                'site_name' => $treatments[0]['site_name'],
            ];

            //print_r($treatments); 

            foreach($treatments as $treatment)
            {
                if($treatment['treatment_id']!=null)
                {
                $treatment_list[]= array(
                    'treatment_id' => $treatment['treatment_id'],
                   'treatment_category_id' => $treatment['treatment_category_id'],
                    'treatment_name' => $treatment['treatment_name']
                );}
            }

            // $treatment_list = array_map(function ($t) {
            //     return [
            //         'treatment_id' => $t['treatment_id'],
            //         'treatment_category_id' => $t['treatment_category_id'],
            //         'treatment_name' => $t['treatment_name']
            //     ];
            // }, $treatments);

            $response = [
                'status' => true,
                'site' => $site_info,
                'treatments' => $treatment_list,
                'message' => 'Treatments fetched successfully for this counter'
            ];
        } else {
            $response = ['status' => false, 'message' => 'No Treatments found for this site'];
        }

        echo json_encode($response);
    }

    public function save_counter_sales()
    {
        $site_id = $this->input->post('site_id');
        $date = $this->input->post('date');
        $treatment_ids = $this->input->post('treatment_id');
        $nos_values = $this->input->post('nos');

        if (!$site_id || !$date || !$treatment_ids || !$nos_values) {
            echo json_encode(['status' => false, 'message' => 'Site ID, date, and treatments are required']);
            return;
        }

        $this->load->model('Api_model');

        $treatment_ids_array = explode(',', $treatment_ids);
        $nos_array = explode(',', $nos_values);

        if (count($treatment_ids_array) !== count($nos_array)) {
            echo json_encode(['status' => false, 'message' => 'Mismatch in treatments and quantity count']);
            return;
        }

        $sold_data = [
            'date' => $date,
            'site_id' => $site_id,
            'created_by' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'status' => 0
        ];

        $this->db->insert('counter_sales_sold', $sold_data);
        $sold_id = $this->db->insert_id();

        $details = [];
        $total_amount = 0;

        foreach ($treatment_ids_array as $index => $treatment_id) {
            $treatment_id = trim($treatment_id);
            $nos = (int) trim($nos_array[$index]);

            $this->db->select('id, treatment_category_id');
            $this->db->where('id', $treatment_id);
            $query = $this->db->get('counter_sales_treatment');

            if ($query->num_rows() == 0) {
                log_message('error', 'Invalid treatment ID: ' . $treatment_id);
                continue;
            }

            $treatment_info = $query->row();
            $treatment_category_id = $treatment_info->treatment_category_id;

            $amount_info = $this->Api_model->get_treatment_amount($site_id, $treatment_id);
            $amount = $amount_info ? $amount_info['amount'] : 0;
            $total = $nos * $amount;

            $detail_data = [
                'sold_id' => $sold_id,
                'treatment_id' => $treatment_id,
                'treatment_category_id' => $treatment_category_id,
                'nos' => $nos,
                'amount' => $total,
                'created_by' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'status' => 0
            ];

            $this->db->insert('counter_sales_sold_details', $detail_data);

            $details[] = [
                'treatment_id' => $treatment_id,
                'treatment_category_id' => $treatment_category_id,
                'nos' => $nos,
                'amount' => $amount,
                'total' => $total
            ];

            $total_amount += $total;
        }

        $response = [
            'status' => true,
            'sold_id' => $sold_id,
            'details' => $details,
            'total_amount' => $total_amount,
            'message' => 'Counter sales saved successfully'
        ];

        echo json_encode($response);
    }

    public function get_counter_sales_details()
    {
        $site_id = $this->input->post('site_id');
        $date = $this->input->post('date');

        if (!$site_id || !$date) {
            echo json_encode(['status' => false, 'message' => 'Site ID and date are required']);
            return;
        }

        $this->load->model('Api_model');

        $site_name = $this->Api_model->get_site_name($site_id);

        $sold_data = $this->Api_model->get_counter_sales_sold($site_id, $date);

        if (empty($sold_data)) {
            echo json_encode(['status' => false, 'message' => 'No counter sales found for the selected date and site']);
            return;
        }

        $sold_id = $sold_data['id'];

        $details_data = $this->Api_model->get_counter_sales_details_by_sold_id($sold_id);

        $details = [];
        $total_amount = 0;

        foreach ($details_data as $row) {
            $per_unit = $row['nos'] > 0 ? round($row['amount'] / $row['nos'], 2) : 0;

            $detail = [
                'id' => $row['id'],
                'treatment_id' => $row['treatment_id'],
                'treatment_name' => $row['treatment_name'],
                'treatment_category_id' => $row['treatment_category_id'],
                'category_name' => $row['category_name'],
                'nos' => $row['nos'],
                'per_unit' => $per_unit,
                'total' => $row['amount']
            ];

            $details[] = $detail;
            $total_amount += $row['amount'];
        }

        $response = [
            'status' => true,
            'sold_id' => $sold_id,
            'date' => $sold_data['date'],
            'site_id' => $sold_data['site_id'],
            'site_name' => $site_name,
            'details' => $details,
            'total_amount' => $total_amount
        ];

        echo json_encode($response);
    }

}
