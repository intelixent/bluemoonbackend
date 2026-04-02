<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification_test extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('notification_model');
    }
    
    public function test() {
        // Sample test data
        $test_data = [
            'type_id' => 1, // Make sure this ID exists in your notification_master table
            'title' => 'Test Notification',
            'vars' => [
                '1' => 'Test Value 1',
                '2' => 'Test Value 2'
            ]
        ];
        
        // Process the notification
        $result = $this->notification_model->processNotification($test_data);
        
        // Output the result
        echo "<h2>Notification Test</h2>";
        echo "Result: " . ($result ? "SUCCESS" : "FAILED") . "<br>";
        echo "Check your logs for more details.";
    }
    
    public function manual_test() {
        // Load Firebase directly
        $this->load->library('firebase');
        
        // Sample message
        $message = "This is a test notification sent directly";
        
        // Firebase data structure
        $firebase_data = [
            'notification' => [
                'title' => 'Manual Test',
                'body' => $message,
                'sound' => 'default',
                'click_action' => 'NOTIFICATION_CLICK'
            ],
            'data' => [
                'notification_id' => '9999',
                'type_id' => '0',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        
        // For testing, you can use a hard-coded token
        $test_token = "YOUR_TEST_TOKEN"; // Replace with any token for testing
        
        // Send the notification
        $result = $this->firebase->sendToMultipleDevices([$test_token], $firebase_data);
        
        // Show the result
        echo "<h2>Manual Firebase Test</h2>";
        echo "<pre>";
        print_r($result);
        echo "</pre>";
    }
    
    public function add_test_token() {
        // For testing, add a token to a test user
        $token = $this->input->post('token');
        
        if (empty($token)) {
            // Show form if no token provided
            echo '<!DOCTYPE html>
            <html>
            <head>
                <title>Add Test Token</title>
            </head>
            <body>
                <h2>Add Test Firebase Token</h2>
                <form method="post">
                    <label>Firebase Token:</label><br>
                    <textarea name="token" rows="5" cols="50"></textarea><br><br>
                    <input type="submit" value="Save Token">
                </form>
            </body>
            </html>';
            return;
        }
        
        // Check if test user exists
        $this->db->where('email', 'test@example.com');
        $query = $this->db->get('users');
        
        if ($query->num_rows() > 0) {
            // Update existing test user
            $this->db->where('email', 'test@example.com');
            $this->db->update('users', ['cm_firebase_token' => $token]);
            $user_id = $query->row()->id;
        } else {
            // Create a test user
            $test_user = [
                'f_name' => 'Test',
                'l_name' => 'User',
                'email' => 'test@example.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'cm_firebase_token' => $token,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->insert('users', $test_user);
            $user_id = $this->db->insert_id();
        }
        
        echo "<h2>Test Token Added</h2>";
        echo "Token saved for test user ID: " . $user_id;
    }
    
    public function direct_api_test() {
        // This method tests the Firebase API directly without depending on your model
        
        // Your Firebase server key
        $api_key = 'YOUR_FIREBASE_SERVER_KEY'; // Replace with your actual key
        
        // Sample message
        $message = "This is a direct API test notification";
        
        // Test token
        $test_token = $this->input->get('token');
        
        if (empty($test_token)) {
            echo "Error: No token provided. Add ?token=YOUR_TOKEN to the URL.";
            return;
        }
        
        // Setup the request
        $url = 'https://fcm.googleapis.com/fcm/send';
        
        $fields = [
            'to' => $test_token,
            'notification' => [
                'title' => 'Direct API Test',
                'body' => $message,
                'sound' => 'default',
                'click_action' => 'NOTIFICATION_CLICK'
            ],
            'data' => [
                'notification_id' => '9999',
                'type_id' => '0',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        
        $headers = [
            'Authorization: key=' . $api_key,
            'Content-Type: application/json'
        ];
        
        // Send request
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        
        $result = curl_exec($ch);
        $err = curl_error($ch);
        
        curl_close($ch);
        
        echo "<h2>Direct Firebase API Test</h2>";
        
        if ($err) {
            echo "cURL Error: " . $err;
        } else {
            echo "<pre>";
            print_r(json_decode($result, true));
            echo "</pre>";
        }
    }
}