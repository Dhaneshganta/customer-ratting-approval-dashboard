<?php
include_once './config/database.php';
include_once './models/feedback.php';
$fb = new Feedback();
$results = $fb->getAll();
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Feedback</title>

  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Admin Feedback Panel</h2>
        <?php
  
   session_start();
    if (isset($_SESSION['msg'])) {
        echo "<p class='mt-3 text-success fw-semibold'>" . $_SESSION['msg'] . "</p>";
        unset($_SESSION['msg']);
    } 
    ?>
      <a href="./index.php" class="btn btn-secondary">Back to Home</a>
    </div>

    <table id="feedbackTable" class="table table-striped table-bordered">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Rating</th>
          <th>Message</th>
          <th>Status</th>
          <th>Submitted At</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
  <?php while ($row = $results->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['full_name'] ?></td>
      <td><?= $row['email'] ?></td>
      <td><?= $row['rating'] ?></td>
      <td><?= $row['message'] ?></td>
      <td>
        <?php
          if ($row['status'] == 1) {
            echo '<span class="badge bg-success">Approved</span>';
          } else if ($row['status'] == 2) {
            echo '<span class="badge bg-danger">Rejected</span>';
          } else {
            echo '<span class="badge bg-secondary">Pending</span>';
          }
        ?>
      </td>
      <td><?= $row['created_at'] ?></td>
<td>
  <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#statusModal<?= $row['id'] ?>">
    Change Status
  </button>

  <!-- Modal -->
  <div class="modal fade" id="statusModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="statusModalLabel<?= $row['id'] ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="post" action="./controller/status_controller.php"> <!-- You can change this as needed -->
          <div class="modal-header">
            <h5 class="modal-title" id="statusModalLabel<?= $row['id'] ?>">Update Feedback Status</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="feedback_id" value="<?= $row['id'] ?>">
            <div class="mb-3">
              <label for="statusSelect<?= $row['id'] ?>" class="form-label">Select Status</label>
              <select class="form-select" id="statusSelect<?= $row['id'] ?>" name="status" required>
                <option value="">-- Select --</option>
                <option value="1">Approve</option>
                <option value="2">Reject</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Submit</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</td>
    </tr>
  <?php endwhile; ?>
</tbody>
    </table>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

  <script>
    $(document).ready(function () {
      $('#feedbackTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
          'copy', 'csv', 'excel', 'pdf', 'print'
        ]
      });
    });
  </script>
</body>
</html>
