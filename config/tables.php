<?php
require_once 'database.php';

$db = new Database();
$conn = $db->getConnection();

// SQL to create feedbacks table
$feedbacksTable = "
CREATE TABLE IF NOT EXISTS feedbacks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  rating INT(2) NOT NULL,
  message TEXT NOT NULL,
  status INT(1) DEFAULT 0,
  created_at DATETIME DEFAULT NULL,
  approved_status_date DATETIME DEFAULT NULL
)";

// SQL to create admins table
$adminsTable = "
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
)";

// Execute table creation queries
if ($conn->query($feedbacksTable) === TRUE) {
  echo "Table 'feedbacks' created successfully.<br>";
} else {
  echo "Error creating 'feedbacks' table: " . $conn->error . "<br>";
}

if ($conn->query($adminsTable) === TRUE) {
  echo "Table 'admins' created successfully.<br>";
} else {
  echo "Error creating 'admins' table: " . $conn->error . "<br>";
}
?>
