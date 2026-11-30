<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Notification_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('path');
    }

    public function processNotification($data)
    {
        $type_id = $data['type_id'];
        $vars = isset($data['vars']) ? $data['vars'] : [];

        $this->db->where('id', $type_id);
        $query = $this->db->get('notification_master');

        if ($query->num_rows() == 0) {
            log_message('error', 'Notification failed: Invalid type_id ' . $type_id);
            return false;
        }

        $notification = $query->row();
        $content = $notification->content;
        $type_id = $notification->id;
        $title = isset($data['title']) && !empty($data['title']) ? $data['title'] : $notification->type;

        foreach ($vars as $value) {
            $content = preg_replace('/\{var\}/', (string)$value, $content, 1);
        }

        $created_by = isset($data['created_by']) ? $data['created_by'] : ($this->session->userdata('emp_id') ?: ($this->session->userdata('user_id') ?: 1));

        $log_data = [
            'date' => date('Y-m-d'),
            'type' => $type_id,
            'message' => $content,
            'read_status' => 0,
            'created_by' => $created_by,
            'created_at' => date('Y-m-d H:i:s'),
            'status' => 0
        ];

        $this->db->insert('notification_log', $log_data);
        $insert_id = $this->db->insert_id();

        log_message('info', 'Notification created: Type=' . $type_id . ', Message=' . $content);

        $this->send_notification_v1($content, $data, $title, $insert_id);

        return ($insert_id) ? true : false;
    }

    public function send_notification_v1($content, $data = [], $title = 'HHH Alert', $notification_id = 0) {
        $this->config->load('firebase', TRUE);
        $service_account_file = $this->config->item('firebase_service_account_key_file', 'firebase');
        if (empty($service_account_file) || !file_exists($service_account_file)) {
            $service_account_file = APPPATH . 'libraries/firebase_service_account.json';
        }
        $project_id = $this->config->item('firebase_project_id', 'firebase') ?: 'hhh-car-care';

        if (!file_exists($service_account_file)) {
            log_message('error', 'Firebase service account file not found at ' . $service_account_file);
            return false;
        }

        $server_key = file_get_contents($service_account_file);

        // Database query to get firebase_ids exclusively from mis_admin table
        $this->db->select('firebase_id');
        $this->db->from('mis_admin');
        $this->db->where('firebase_id IS NOT NULL', null, false);
        $this->db->where('firebase_id !=', '');
        $query = $this->db->get();

        if ($query && $query->num_rows() > 0) {
            foreach ($query->result_array() as $row) {
                if (!empty($row['firebase_id'])) {
                    $tokens[] = trim($row['firebase_id']);
                }
            }
        }

        $tokens = array_unique($tokens);

        if (empty($tokens)) {
            log_message('info', 'No active device tokens found for push notification.');
            return true;
        }

        $access_token = $this->get_access_token($server_key);
        if (!$access_token) {
            log_message('error', 'Failed to obtain access token for Firebase FCM.');
            return false;
        }

        $type_id = isset($data['type_id']) ? (string)$data['type_id'] : '0';

        foreach ($tokens as $device_token) {
            $message = [
                'message' => [
                    'token' => $device_token,
                    'notification' => [
                        'title' => $title,
                        'body' => $content,
                    ],
                    'data' => [
                        'notification_id' => (string)$notification_id,
                        'type_id' => (string)$type_id,
                        'title' => (string)$title,
                        'message' => (string)$content,
                        'created_at' => date('Y-m-d H:i:s'),
                    ],
                ],
            ];

            $headers = [
                'Authorization: Bearer ' . $access_token,
                'Content-Type: application/json',
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/' . $project_id . '/messages:send');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));

            $result = curl_exec($ch);
            $curl_err = curl_error($ch);
            curl_close($ch);

            if ($result === FALSE) {
                log_message('error', 'FCM Curl failed: ' . $curl_err);
            } else {
                $decodedResult = json_decode($result, true);
                if (isset($decodedResult['name'])) {
                    log_message('info', 'FCM Notification sent successfully to ' . substr($device_token, 0, 15) . '... Result: ' . $result);
                } else {
                    log_message('error', 'FCM Notification sending failed: ' . $result);
                }
            }
        }

        return true;
    }

    private function get_access_token($server_key) {
        $key_data = json_decode($server_key, true);
        if (!$key_data || !isset($key_data['client_email']) || !isset($key_data['private_key'])) {
            log_message('error', 'Invalid Firebase service account JSON key data.');
            return false;
        }

        $header = json_encode(['alg' => 'RS256', 'typ' => 'JWT']);
        $payload = json_encode([
            'iss' => $key_data['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'exp' => time() + 3600,
            'iat' => time(),
        ]);

        $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));

        $signature = '';
        openssl_sign($base64UrlHeader . '.' . $base64UrlPayload, $signature, $key_data['private_key'], 'SHA256');
        $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

        $jwt = $base64UrlHeader . '.' . $base64UrlPayload . '.' . $base64UrlSignature;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $result = curl_exec($ch);
        curl_close($ch);

        $response = json_decode($result, true);
        return isset($response['access_token']) ? $response['access_token'] : false;
    }
}
