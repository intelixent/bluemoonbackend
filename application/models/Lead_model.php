<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Lead_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
    }

    function clear_cache()
    {
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    public function get_companies()
    {
        $this->db->select('id, name, location');
        $this->db->from('company_master');
        $this->db->where('status', 0);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_sources()
    {
        $this->db->select('id, name');
        $this->db->from('source_master');
        $this->db->where('status', 0);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_lead_statuses()
    {
        $this->db->select('id, name');
        $this->db->from('lead_status_master');
        $this->db->where('status', 0);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_assign_users()
    {
        $this->db->select('t2.emp_id, t2.name, t2.emp_code');
        $this->db->from('login_master t1');
        $this->db->join('employee_master t2', 't1.emp_id = t2.emp_id');
        $this->db->where('t1.role', 'siteincharge');
        $this->db->where('t2.status', 0);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_all_users()
    {
        $this->db->select('t1.name, t1.emp_code, t1.emp_id');
        $this->db->from('employee_master t1');
        $this->db->where('t1.status', 0);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_city()
    {
        $this->db->select('city_code, city_name');
        $this->db->from('city_master');
        $this->db->where('status', 0);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_district()
    {
        $this->db->select('dist_code, dist_name');
        $this->db->from('district_master');
        $this->db->where('status', 0);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_state()
    {
        $this->db->select('state_code, state_name');
        $this->db->from('state_master');
        $this->db->where('status', 0);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function store_lead($data)
    {
        $this->db->insert('lead_master', $data);
        return $this->db->insert_id();
    }

    public function update_lead_log($data)
    {
        $this->db->insert('lead_log', $data);
        return $this->db->insert_id();
    }

    public function get_lead_by_id($lead_id)
    {
        return $this->db->get_where('lead_master', ['id' => $lead_id])->row_array();
    }

    public function update_lead($lead_id, $lead_data)
    {
        $this->db->where('id', $lead_id);
        return $this->db->update('lead_master', $lead_data);
    }

    public function get_employee_list()
    {
        $this->db->select('t2.emp_id, t2.name, t2.emp_code');
        $this->db->from('login_master t1');
        $this->db->join('employee_master t2', 't1.emp_id = t2.emp_id');
        $this->db->where('t1.role', 'siteincharge');
        $this->db->where('t2.status', 0);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_lead_status_list()
    {
        $this->db->select('id, name');
        $this->db->from('lead_status_master');
        $this->db->where('status', 0);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_leads($emp_id = null, $lead_status_id = null, $from_date = null, $to_date = null)
    {
        $this->db->select('
            t1.id as lead_id,
            t1.lead_no,
            t1.name as lead_name,
            t1.mobile_number,
            t1.contact_person,
            t1.created_at,
            t3.name as lead_status,
            t1.email,
            t4.city_name,
            t5.name as created_by_name,
            t6.name as company_name
        ');

        $this->db->from('lead_master t1');

        $this->db->join(
            '(SELECT 
                ll.lead_id, 
                ll.lead_status, 
                ll.created_at as latest_log_date 
            FROM lead_log ll 
            WHERE ll.id IN (SELECT MAX(id) FROM lead_log WHERE status = 1 GROUP BY lead_id)
            ) t2',
            't1.id = t2.lead_id',
            'left'
        );

        $this->db->join('lead_status_master t3', 't2.lead_status = t3.id', 'left');
        $this->db->join('city_master t4', 't1.city_id = t4.city_code', 'left');
        $this->db->join('employee_master t5', 't1.created_by = t5.emp_id', 'left');
        $this->db->join('company_master t6', 't1.company_id = t6.id', 'left');

        $this->db->where('t1.status', 0);

        if (!empty($emp_id)) {
            $this->db->where('t1.created_by', $emp_id);
        }

        if (!empty($lead_status_id)) {
            if ($lead_status_id == 'New') {
                $this->db->where('t2.lead_id IS NULL');
            } else {
                $this->db->where('t2.lead_status', $lead_status_id);
            }
        }

        if (!empty($from_date) && !empty($to_date)) {
            $this->db->where('DATE(t1.created_at) >=', date('Y-m-d', strtotime($from_date)));
            $this->db->where('DATE(t1.created_at) <=', date('Y-m-d', strtotime($to_date)));
        }

        $this->db->order_by('t1.id', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_lead_details($lead_id)
    {
        $this->db->select('
        t1.id as lead_id, 
        t1.lead_no, 
        t1.name as lead_name, 
        t1.mobile_number, 
        t1.email, 
        t1.address, 
        t1.created_at, 
        t1.notes, 
        t1.attachment,
        DATE_FORMAT(t1.created_at, "%d-%m-%Y %h:%i %p") as formatted_created_at,
        t2.name as company_name,
        t3.name as source_name,
        t4.city_name as city_name,
        t5.dist_name as district_name,
        t6.state_name as state_name,
        intro_emp.name as intro_by_name,
        assigned_emp.name as assigned_to_name,
        created_name.name as created_by_name
    ');
        $this->db->from('lead_master t1');
        $this->db->join('company_master t2', 't1.company_id = t2.id', 'left');
        $this->db->join('source_master t3', 't1.source_id = t3.id', 'left');
        $this->db->join('city_master t4', 't1.city_id = t4.city_code', 'left');
        $this->db->join('district_master t5', 't1.district_id = t5.dist_code', 'left');
        $this->db->join('state_master t6', 't1.state_id = t6.state_code', 'left');
        $this->db->join('employee_master intro_emp', 't1.intro_by = intro_emp.emp_id', 'left');
        $this->db->join('employee_master assigned_emp', 't1.assigned_to = assigned_emp.emp_id', 'left');
        $this->db->join('employee_master created_name', 't1.created_by = created_name.emp_id', 'left');

        $this->db->where('t1.id', $lead_id);

        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_lead_log($lead_id)
    {
        $this->db->select('
			t1.id, 
			t1.type,
			t1.image,
			t1.lat,
			t1.long,
			COALESCE(t1.follow_up_date, "N/A") as follow_up_date, 
			COALESCE(t1.notes, "N/A") as notes, 
			DATE_FORMAT(t1.created_at, "%d-%m-%Y %h:%i %p") as created_at,
			t2.name as lead_status,
			t3.name as created_by,
            t4.lead_no
		');
        $this->db->from('lead_log t1');
        $this->db->join('lead_status_master t2', 't1.lead_status = t2.id', 'left');
        $this->db->join('employee_master t3', 't1.created_by = t3.emp_id', 'left');
        $this->db->join('lead_master t4', 't1.lead_id = t4.id', 'left');
        $this->db->where('t1.lead_id', $lead_id);
        $this->db->where('t1.status', 1);
        $this->db->order_by('t1.created_at', 'DESC');
        $lead_logs = $this->db->get()->result_array();

        $this->db->select('
			DATE_FORMAT(created_at, "%d-%m-%Y %h:%i %p") as created_at, 
			"New" as lead_status, 
			"N/A" as notes, 
			"N/A" as follow_up_date,
			t2.name as created_by
		');
        $this->db->from('lead_master t1');
        $this->db->join('employee_master t2', 't1.created_by = t2.emp_id', 'left');
        $this->db->where('t1.id', $lead_id);
        $lead_creation = $this->db->get()->row_array();

        if ($lead_creation) {
            $lead_logs[] = [
                'id' => 'New',
                'type' => 'created',
                'image' => null,
                'lat' => null,
                'long' => null,
                'follow_up_date' => 'N/A',
                'notes' => 'Lead Created',
                'created_at' => $lead_creation['created_at'],
                'lead_status' => 'New',
                'created_by' => $lead_creation['created_by']
            ];
        }

        return $lead_logs;
    }

    // public function get_leads_excel($emp_id = null, $lead_status_id = null, $from_date = null, $to_date = null)
    // {
    //     $this->db->select('
    //     lm.id as lead_id,
    //     lm.lead_no,
    //     lm.name as lead_name,
    //     lm.mobile_number,
    //     lm.email,
    //     lm.contact_person,
    //     lm.designation,
    //     lm.notes,
    //     lm.created_at,
    //     cm.name as company_name,
    //     ct.city_name,
    //     dt.dist_name as district_name,
    //     st.state_name,
    //     intro.name as intro_by_name,
    //     assigned.name as assigned_to_name,
    //     src.name as source_name,
    //     creator.name as created_by_name,
    //     latest_log.status_name as latest_log_status,
    //     latest_creator.name as latest_log_created_by,
    //     latest_log.created_at as latest_log_created_at,
    //     latest_log.notes as latest_log_notes
    // ');

    //     $this->db->from('lead_master lm');

    //     $this->db->join('company_master cm', 'lm.company_id = cm.id', 'left');
    //     $this->db->join('city_master ct', 'lm.city_id = ct.city_code', 'left');
    //     $this->db->join('district_master dt', 'lm.district_id = dt.dist_code', 'left');
    //     $this->db->join('state_master st', 'lm.state_id = st.state_code', 'left');
    //     $this->db->join('employee_master intro', 'lm.intro_by = intro.emp_id', 'left');
    //     $this->db->join('employee_master assigned', 'lm.assigned_to = assigned.emp_id', 'left');
    //     $this->db->join('source_master src', 'lm.source_id = src.id', 'left');
    //     $this->db->join('employee_master creator', 'lm.created_by = creator.emp_id', 'left');

    //     $this->db->join(
    //         '(SELECT ll.lead_id, lsm.name as status_name, ll.created_at, ll.notes, ll.created_by 
    //      FROM lead_log ll 
    //      LEFT JOIN lead_status_master lsm ON ll.lead_status = lsm.id 
    //      WHERE ll.id IN (SELECT MAX(id) FROM lead_log GROUP BY lead_id)
    //     ) latest_log',
    //         'lm.id = latest_log.lead_id',
    //         'left'
    //     );
    //     $this->db->join('employee_master latest_creator', 'latest_log.created_by = latest_creator.emp_id', 'left');

    //     if (!empty($emp_id)) {
    //         $this->db->where('lm.created_by', $emp_id);
    //     }

    //     if (!empty($lead_status_id)) {
    //         if ($lead_status_id == 'New') {
    //             $this->db->where('latest_log.lead_id IS NULL');
    //         } else {
    //             $this->db->where('latest_log.status_name', $lead_status_id);
    //         }
    //     }

    //     if (!empty($from_date) && !empty($to_date)) {
    //         $this->db->where('DATE(lm.created_at) >=', date('Y-m-d', strtotime($from_date)));
    //         $this->db->where('DATE(lm.created_at) <=', date('Y-m-d', strtotime($to_date)));
    //     }

    //     $this->db->order_by('latest_log.created_at', 'DESC');

    //     $query = $this->db->get();

    //     return $query->result_array();
    // }

    public function get_leads_excel($emp_id = null, $lead_status_id = null, $from_date = null, $to_date = null)
    {
        $this->db->select('
        t1.id as lead_id,
        t1.lead_no,
        t1.name as lead_name,
        t1.mobile_number,
        t1.contact_person,
        t1.created_at,
        t1.designation,
        t1.email,
        t1.notes,
        t4.city_name,
        dt.dist_name as district_name,
        st.state_name,
        t5.name as created_by_name,
        t6.name as company_name,
        intro.name as intro_by_name,
        assigned.name as assigned_to_name,
        src.name as source_name,
        
        COALESCE(lead_log_details.lead_status_name, "NEW") as lead_status_name,
        COALESCE(lead_log_details.log_created_by, "-") as log_created_by_name,
        COALESCE(lead_log_details.log_created_at, "-") as log_created_at,
        COALESCE(lead_log_details.log_notes, "-") as log_notes,
        COALESCE(lead_log_details.log_follow_up_date, "-") as log_follow_up_date
    ');

        $this->db->from('lead_master t1');
        $this->db->join('city_master t4', 't1.city_id = t4.city_code', 'left');
        $this->db->join('employee_master t5', 't1.created_by = t5.emp_id', 'left');
        $this->db->join('company_master t6', 't1.company_id = t6.id', 'left');
        $this->db->join('district_master dt', 't1.district_id = dt.dist_code', 'left');
        $this->db->join('state_master st', 't1.state_id = st.state_code', 'left');
        $this->db->join('employee_master intro', 't1.intro_by = intro.emp_id', 'left');
        $this->db->join('employee_master assigned', 't1.assigned_to = assigned.emp_id', 'left');
        $this->db->join('source_master src', 't1.source_id = src.id', 'left');

        $this->db->join(
            '(SELECT 
            ll.lead_id, 
            ls.name as lead_status_name, 
            e.name as log_created_by, 
            ll.created_at as log_created_at,
            ll.notes as log_notes,
            ll.follow_up_date as log_follow_up_date
        FROM 
            lead_log ll
        LEFT JOIN 
            lead_status_master ls ON ll.lead_status = ls.id
        LEFT JOIN 
            employee_master e ON ll.created_by = e.emp_id
        WHERE 
            ll.id IN (SELECT MAX(id) FROM lead_log WHERE status = 1 GROUP BY lead_id)
        ) lead_log_details',
            't1.id = lead_log_details.lead_id',
            'left'
        );

        $this->db->where('t1.status', 0);

        if (!empty($emp_id)) {
            $this->db->where('t1.created_by', $emp_id);
        }

        if (!empty($lead_status_id)) {
            if ($lead_status_id == 'New') {
                $this->db->where('lead_log_details.lead_id IS NULL');
            } else {
                $this->db->where('lead_log_details.lead_status_name', $lead_status_id);
            }
        }

        if (!empty($from_date) && !empty($to_date)) {
            $this->db->where('DATE(t1.created_at) >=', date('Y-m-d', strtotime($from_date)));
            $this->db->where('DATE(t1.created_at) <=', date('Y-m-d', strtotime($to_date)));
        }

        $this->db->order_by('t1.id', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }
}
