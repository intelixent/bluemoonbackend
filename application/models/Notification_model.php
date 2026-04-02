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
        $vars = $data['vars'];

        $this->db->where('id', $type_id);
        $query = $this->db->get('notification_master');

        if ($query->num_rows() == 0) {
            log_message('error', 'Notification failed: Invalid type_id ' . $type_id);
            return false;
        }

        $notification = $query->row();
        $content = $notification->content;
        $type_id = $notification->id;

        foreach ($vars as $value) {
            $content = preg_replace('/\{var\}/', $value, $content, 1);
        }

        $log_data = [
            'date' => date('Y-m-d'),
            'type' => $type_id,
            'message' => $content,
            'read_status' => 0,
            'created_by' => $this->session->userdata('user_id'),
            'created_at' => date('Y-m-d H:i:s'),
            'status' => 0
        ];

        $this->db->insert('notification_log', $log_data);
        $insert_id = $this->db->insert_id();

        log_message('error', 'Notification created: Type=' . $type_id . ', Message=' . $content);

        $this->send_notification_v1($content, $data);

        return ($insert_id) ? true : false;
    }

    public function send_notification_v1($content, $data) {
        // Load the firebase configuration
        $this->config->load('firebase');
    
        // Retrieve the configuration values
        $service_account_file = $this->config->item('firebase_service_account_key_file');
        $project_id = $this->config->item('firebase_project_id');
    
        // Read the service account key from the file
        $server_key = file_get_contents($service_account_file);
    
        // Database query to get firebase_ids
        $this->db->select('firebase_id');
        $this->db->from('login_master');
        $this->db->where('role', 'md');
        $this->db->where('firebase_id !=', '');
        $query = $this->db->get();
    
        if ($query->num_rows() > 0) {
            $results = $query->result_array();
    
            foreach ($results as $row) {
                $device_token = $row['firebase_id'];
    
                $message = array(
                    'message' => array(
                        'token' => $device_token,
                        'notification' => array(
                            'title' => 'Notification Title',
                            'body' => $content,
                        ),
                        'data' => array(
                            'key1' => 'value1',
                            'key2' => 'value2',
                        ),
                    ),
                );
    
                $headers = array(
                    'Authorization: Bearer ' . $this->get_access_token($server_key),
                    'Content-Type: application/json',
                );
    
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/' . $project_id . '/messages:send');
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Consider removing in production
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
    
                $result = curl_exec($ch);
                curl_close($ch);
    
                if ($result === FALSE) {
                    log_message('error', 'Curl failed: ' . curl_error($ch));
                } else {
                    $decodedResult = json_decode($result, true);
                    if (isset($decodedResult['name'])) {
                        log_message('error', 'Notification sent successfully! Result: ' . $result);
                    } else {
                        log_message('error', 'Notification sending failed: ' . $result);
                    }
                }
            }
        } else {
            log_message('error', 'No matching device tokens found.');
        }
    }

    private function get_access_token($server_key) {
        // Decode the service account private key JSON
        $key_data = json_decode($server_key, true);

        // JWT Header
        $header = json_encode(['alg' => 'RS256', 'typ' => 'JWT']);

        // JWT Payload
        $payload = json_encode([
            'iss' => $key_data['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'exp' => time() + 3600, // Token expires in 1 hour
            'iat' => time(),
        ]);

        // Base64 encode the header and payload
        $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));

        // Sign the JWT
        $signature = '';
        openssl_sign($base64UrlHeader . '.' . $base64UrlPayload, $signature, $key_data['private_key'], 'SHA256');
        $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

        // Create the JWT
        $jwt = $base64UrlHeader . '.' . $base64UrlPayload . '.' . $base64UrlSignature;

        // Get the access token
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Consider removing in production
        $result = curl_exec($ch);
        curl_close($ch);

        $response = json_decode($result, true);
        return $response['access_token'];
    }
}
