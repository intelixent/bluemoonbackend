<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Python API Configuration
$config['python_api_url'] = 'http://localhost:8000';
$config['python_api_timeout'] = 30; // seconds

// Excel Generation Settings
$config['excel_storage_path'] = 'output';
$config['excel_retention_days'] = 90; // Keep files for 90 days

// Status Polling
$config['status_check_interval'] = 3000; // milliseconds
$config['auto_refresh_interval'] = 10000; // milliseconds