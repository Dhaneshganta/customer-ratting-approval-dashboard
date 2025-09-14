<?php
include_once './config/database.php';
include_once './models/feedback.php';

$fb = new Feedback();
$results = $fb->getApproved();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Approved Feedback</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      background-color: #f8f9fa;
    }
    .feedback-card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      transition: transform 0.2s ease-in-out;
    }
    .feedback-card:hover {
      transform: translateY(-5px);
    }
    .rating-badge {
      font-size: 1rem;
      background: #ffc107;
      color: #000;
      padding: 5px 10px;
      border-radius: 20px;
    }
        .admin-btn {
      position: absolute;
      top: 20px;
      right: 30px;
    }
  </style>
</head>
<body>
<div class="container my-5">
    <!-- Admin Login Button -->
 <div class="admin-btn">
 

<a href="index.php" target="_blank" class="btn btn-outline-dark ">
  <i class="fa-solid fa-star"></i> Back To Home
</a>
   <a href="admin_login.php" target="_blank" class="btn btn-outline-dark  ">
  <i class="fas fa-user-shield"></i> Admin Login
</a>
 </div>
  <h2 class="mb-4 text-center">💬 Approved Feedback</h2>

  <?php if ($results && count($results) > 0): ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
      <?php foreach ($results as $row): ?>
        <div class="col">
          <div class="card feedback-card h-100">
            <div class="card-body">
              <h5 class="card-title"><?= $row['full_name'] ?></h5>
              <h6 class="card-subtitle mb-2 text-muted"><?= $row['email'] ?></h6>
              <p class="card-text"><?= $row['message'] ?></p>
              <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="rating-badge">⭐ <?= $row['rating'] ?>/5</span>
                <small class="text-muted">Approved: <?= date('d M Y', strtotime($row['approved_status_date'])) ?></small>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-info text-center">No approved feedback found.</div>
  <?php endif; ?>
</div>
</body>
</html>
