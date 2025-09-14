<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Review Submission</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #f8f9fa, #e0eafc);
      min-height: 100vh;
      font-family: 'Segoe UI', sans-serif;
    }

    .admin-btn {
      position: absolute;
      top: 20px;
      right: 30px;
    }

    .container {
      max-width: 600px;
      margin-top: 100px;
      background: white;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }

    h2 {
      font-weight: 600;
      color: #333;
    }

    .btn-primary {
      background-color: #4f46e5;
      border: none;
    }

    .btn-primary:hover {
      background-color: #4338ca;
    }

    .modal-content {
      border-radius: 20px;
    }

    .modal-header {
      background-color: #4f46e5;
      color: white;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
    }

    .form-label {
      font-weight: 500;
    }

    .error {
      color: #dc3545;
      font-size: 0.875em;
    }

    .alert-danger, .alert-success {
      font-size: 0.9rem;
      margin-top: 10px;
    }

    .btn-outline-dark {
      border-radius: 30px;
    }
  </style>
</head>
<body>

<!-- Admin Buttons -->
<div class="admin-btn">
  <a href="feedbacks.php" target="_blank" class="btn btn-outline-dark">
    <i class="fa-solid fa-star"></i> View Feedbacks
  </a>
  <a href="admin_login.php" target="_blank" class="btn btn-outline-dark">
    <i class="fas fa-user-shield"></i> Admin Login
  </a>
</div>

<div class="container text-center">
  <h2>Share Your Feedback</h2>
  <button class="btn btn-primary mt-4 px-4" data-bs-toggle="modal" data-bs-target="#reviewModal">
    Submit a Review
  </button>

  <?php
    session_start();
    if (isset($_SESSION['msg'])) {
        echo "<p class='mt-3 text-success fw-semibold'>" . $_SESSION['msg'] . "</p>";
        unset($_SESSION['msg']);
    }
    $errors = $_SESSION['errors'] ?? [];
    unset($_SESSION['errors']);

    if (!empty($errors)):
  ?>
</div>
<div class="alert alert-danger text-start mx-auto" style="max-width: 600px;">
  <ul class="mb-0">
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>

<!-- Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <!-- <form action="controller/feedback_controller.php" method="POST" > -->
        <form id="reviewForm" novalidate action="controller/feedback_controller.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="reviewModalLabel">Submit Your Review</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body px-4 py-3">
          <div class="mb-3">
            <label for="fullName" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="fullName" required name="fullName">
            <div class="error" id="fullNameError"></div>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" required name="email">
            <div class="error" id="emailError"></div>
          </div>
          <div class="mb-3">
            <label for="rating" class="form-label">Rating</label>
            <select class="form-select" id="rating" required name="rating">
              <option value="">Select rating</option>
              <option>1</option>
              <option>2</option>
              <option>3</option>
              <option>4</option>
              <option>5</option>
            </select>
            <div class="error" id="ratingError"></div>
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" rows="3" maxlength="250" required name="message"></textarea>
            <div class="error" id="messageError"></div>
          </div>
          <div id="formStatus" class="mt-2"></div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Submit</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- JS Validation -->
<script>
  const form = document.getElementById('reviewForm');
  form.addEventListener('submit', function (e) {
    e.preventDefault();

    let isValid = true;
    const fullName = document.getElementById('fullName').value.trim();
    const email = document.getElementById('email').value.trim();
    const rating = document.getElementById('rating').value;
    const message = document.getElementById('message').value.trim();

    document.querySelectorAll('.error').forEach(el => el.textContent = '');
    document.getElementById('formStatus').textContent = '';
    document.getElementById('formStatus').className = '';

    if (fullName.length < 3 || !isNaN(fullName)) {
      document.getElementById('fullNameError').textContent = 'Full name must be at least 3 letters.';
      isValid = false;
    }

    if (!email.includes('@') || !email.includes('.') || email.length < 5) {
      document.getElementById('emailError').textContent = 'Enter a valid email address.';
      isValid = false;
    }

    if (rating === '' || Number(rating) < 1 || Number(rating) > 5) {
      document.getElementById('ratingError').textContent = 'Please select a rating between 1 and 5.';
      isValid = false;
    }

    if (message.length === 0 || message.length > 250) {
      document.getElementById('messageError').textContent = 'Message should be 1 to 250 characters.';
      isValid = false;
    }

    if (isValid) {
      document.getElementById('formStatus').textContent = 'Review submitted successfully!';
      document.getElementById('formStatus').className = 'alert alert-success';
      form.submit();
    } else {
      document.getElementById('formStatus').textContent = 'Please correct the errors above.';
      document.getElementById('formStatus').className = 'alert alert-danger';
    }
  });
</script>

</body>
</html>
