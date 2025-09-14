<?php
   session_start();
include_once '../config/database.php';
include '../models/feedback.php';

class admin_login_controller {
  public function submitLogin() {
    $feedback_id = $_POST['feedback_id'];
    $status = $_POST['status'];

    // echo "<h2>Admin Login</h2>";
    echo "<p><strong>Feedback ID:</strong> $feedback_id</p>";
    echo "<p><strong>Status:</strong> $status</p>";


    $model = new Feedback();
    $saved = $model->updateStatus($feedback_id, $status);
    if ($saved) {
            $_SESSION['msg'] = "Status Updated Successfully.";
        header("Location: ../admin.php");
        exit();
        } else {
            $_SESSION['msg'] = "Failed to update status.";
            header("Location: ../admin.php");
            exit();
        }


  }
}

// Call the method only if POST request is received
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $controller = new admin_login_controller();
  $controller->submitLogin();
}

?>