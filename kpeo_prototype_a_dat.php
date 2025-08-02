<?php

// Configuration
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASSWORD = '';
const DB_NAME = 'pipeline_tracker';

// Connect to database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Define data pipeline stages
$data_stages = [
    'INGESTION',
    'PROCESSING',
    'TRANSFORMATION',
    'LOADING',
    'VALIDATION',
    'COMPLETION'
];

// Define data pipeline tracker table structure
$data_tracker_table = '
CREATE TABLE IF NOT EXISTS data_tracker (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pipeline_name VARCHAR(255),
    data_stage VARCHAR(255),
    data_status VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)';

// Create data pipeline tracker table
$conn->query($data_tracker_table);

// Function to track data pipeline progress
function track_data_pipeline($pipeline_name, $data_stage, $data_status) {
    $query = "INSERT INTO data_tracker (pipeline_name, data_stage, data_status) VALUES ('$pipeline_name', '$data_stage', '$data_status')";
    $conn->query($query);
}

// Example usage
track_data_pipeline('my_pipeline', 'INGESTION', 'IN_PROGRESS');

// Function to get data pipeline progress
function get_data_pipeline_progress($pipeline_name) {
    $query = "SELECT * FROM data_tracker WHERE pipeline_name = '$pipeline_name' ORDER BY created_at DESC";
    $result = $conn->query($query);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Example usage
$progress = get_data_pipeline_progress('my_pipeline');
print_r($progress);

?>