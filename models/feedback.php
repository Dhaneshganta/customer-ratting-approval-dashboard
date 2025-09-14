<?php
class Feedback {
  private $db;

  public function __construct() {
    $database = new Database();
    $this->db = $database->getConnection(); // ✅ now it works
  }

  public function save($name, $email, $rating, $message, $created_date) {
    $stmt = $this->db->prepare("INSERT INTO feedbacks (full_name, email, rating, message, created_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $name, $email, $rating, $message, $created_date);
    return $stmt->execute();
  }

public function getApproved() {
  $stmt = $this->db->prepare("SELECT * FROM feedbacks WHERE status = 1 ORDER BY approved_status_date DESC");
  $stmt->execute();
  $result = $stmt->get_result();
  
  $feedbacks = [];
  while ($row = $result->fetch_assoc()) {
    $feedbacks[] = $row;
  }

  return $feedbacks;
}

public function emailExists($email) {
    $stmt = $this->db->prepare("SELECT id FROM feedbacks WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    return $stmt->num_rows > 0;
}



  public function getAll() {
    return $this->db->query("SELECT * FROM feedbacks");
  }



  public function updateStatus($id, $status) {
    $created_date = date('Y-m-d H:i:s');

    // Use prepared statement
    $stmt = $this->db->prepare("UPDATE feedbacks SET status = ?, approved_status_date = ? WHERE id = ?");
    $stmt->bind_param("isi", $status, $created_date, $id);

    return $stmt->execute();
}

  public function admin_select($username,$password) {
    $stmt = $this->db->query("select * from admins where username = '$username' and password = '$password'");
    return $stmt->fetch_assoc();
  }


}
