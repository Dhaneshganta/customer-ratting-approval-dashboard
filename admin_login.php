<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow">
          <div class="card-header text-center fw-bold">Admin Login</div>
          <div class="card-body">
            <form id="loginForm" action="controller/admin_login_controller.php" method="POST">
              <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text"  name="username" class="form-control" required />
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required />
              </div>
              <div id="errorMsg" class="text-danger mb-2" style="display: none;"></div>
              <button type="submit" class="btn btn-primary w-100">Login</button>
<?php
    session_start();
    if (isset($_SESSION['msg'])) {
        echo "<p class='mt-3 text-success fw-semibold'>" . $_SESSION['msg'] . "</p>";
        unset($_SESSION['msg']);
    }
  ?>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>

  
</body>
</html>
