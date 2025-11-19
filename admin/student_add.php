<?php
require 'header.php'; require 'sidebar.php'; require '../config/db.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
  $roll = $_POST['roll_no']; $name = $_POST['fullname']; $email = $_POST['email'];
  $phone = $_POST['phone']; $dept = $_POST['department']; $sem = $_POST['semester'];
  $stmt = $conn->prepare("INSERT INTO students (roll_no, fullname, email, phone, department, semester) VALUES (?,?,?,?,?,?)");
  $stmt->bind_param("ssssss",$roll,$name,$email,$phone,$dept,$sem);
  if($stmt->execute()){ header("Location: students.php"); exit; }
  else $err = "Failed to add";
}
?>
<form method="post" class="card p-3">
  <div class="mb-2"><input name="roll_no" required class="form-control" placeholder="Roll No"></div>
  <div class="mb-2"><input name="fullname" required class="form-control" placeholder="Full Name"></div>
  <div class="mb-2"><input name="email" class="form-control" placeholder="Email"></div>
  <div class="mb-2"><input name="phone" class="form-control" placeholder="Phone"></div>
  <div class="mb-2"><input name="department" class="form-control" placeholder="Department"></div>
  <div class="mb-2"><input name="semester" class="form-control" placeholder="Semester"></div>
  <button class="btn btn-success">Save</button>
</form>
<?php require 'footer.php'; ?>