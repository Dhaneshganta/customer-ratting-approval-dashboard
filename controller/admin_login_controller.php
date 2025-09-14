<?php
   session_start();
include_once '../config/database.php';

    include '../models/feedback.php';

class admin_login_controller {
  public function submitLogin() {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // echo "<h2>Admin Login</h2>";
    // echo "<p><strong>user:</strong> $username</p>";
    // echo "<p><strong>password:</strong> $password</p>";


    $model = new Feedback();
    $saved = $model->admin_select($username, $password);
    if ($saved) {
  header("Location: ../admin.php");
  exit();
} else {
      $_SESSION['msg'] = "Invalid Credentials Detailes.";
  header("Location: ../admin_login.php");

}


  }
}

// Call the method only if POST request is received
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $controller = new admin_login_controller();
  $controller->submitLogin();
}

?>