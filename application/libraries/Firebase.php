<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Firebase {
    
    private $api_key = 'AIzaSyCQw3haj9p9rXmGoRszRnIYJv2LMiKZJk0'; 
    private $firebase_url = 'https://fcm.googleapis.com/fcm/send';
    
    public function __construct() {
    }
    
    public function sendToMultipleDevices($registration_ids, $data) {
        $fields = [
            'registration_ids' => $registration_ids,
        ];
        
        $fields = array_merge($fields, $data);
        
        return $this->sendRequest($fields);
    }
    
    private function sendRequest($fields) {
        $headers = [
            'Authorization: key=' . $this->api_key,
            'Content-Type: application/json'
        ];
        
        log_message('debug', 'Firebase request payload: ' . json_encode($fields));
        
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, $this->firebase_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Consider enabling in production
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        
        $result = curl_exec($ch);
        
        $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        log_message('debug', 'Firebase HTTP response code: ' . $http_status);
        
        if ($result === FALSE) {
            log_message('error', 'Firebase cURL error: ' . curl_error($ch));
            return [
                'success' => false,
                'error' => curl_error($ch)
            ];
        }
        
        curl_close($ch);
        
        log_message('debug', 'Firebase response: ' . $result);
        
        return json_decode($result, true);
    }
}