<?php
session_start();
include_once '../config/database.php';
include '../models/feedback.php';

class FeedbackController {
  public function submitFeedback() {
    $name = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $rating = trim($_POST['rating']);
    $message = trim($_POST['message']);

    $errors = [];

    // ✅ PHP validations (same as JS)
    if (strlen($name) < 3 || is_numeric($name)) {
      $errors['fullName'] = 'Full name must be at least 3 letters.';
    }

    if (strlen($email) < 5 || !str_contains($email, '@') || !str_contains($email, '.')) {
      $errors['email'] = 'Enter a valid email address.';
    }

    if ($rating === '' || !is_numeric($rating) || $rating < 1 || $rating > 5) {
      $errors['rating'] = 'Please select a rating between 1 and 5.';
    }

    if (strlen($message) === 0 || strlen($message) > 250) {
      $errors['message'] = 'Message should be 1 to 250 characters.';
    }

    // If errors, store them in session and redirect back
    if (!empty($errors)) {
      $_SESSION['errors'] = $errors;
      header("Location: ../index.php");
      exit;
    }

    // No errors - save to DB
    $created_date = date('Y-m-d H:i:s');
    $model = new Feedback();

    // Check for duplicate email
    if ($model->emailExists($email)) {
      $_SESSION['errors'] = ['Please use a different email address.'];
      header("Location: ../index.php");
      exit;
    }

    $saved = $model->save($name, $email, $rating, $message, $created_date);

    if ($saved) {
      $_SESSION['msg'] = "Feedback submitted successfully!";
    } else {
      $_SESSION['msg'] = "Failed to submit feedback.";
    }

    header("Location: ../index.php");
    exit;
  }
}

// Trigger on POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $controller = new FeedbackController();
  $controller->submitFeedback();
}
