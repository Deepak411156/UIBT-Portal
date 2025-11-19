<?php
require 'header.php'; require 'sidebar.php'; require '../config/db.php';

if(isset($_GET['delete'])){
   $id = intval($_GET['delete']);
   $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
   $stmt->bind_param("i",$id); $stmt->execute();
   header("Location: students.php"); exit;
}

$stmt = $conn->prepare("SELECT id, roll_no, fullname, email, department, semester FROM students ORDER BY created_at DESC");
$stmt->execute(); $res = $stmt->get_result();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Students</h4>
  <a class="btn btn-primary" href="student_add.php">Add Student</a>
</div>

<table class="table table-striped">
  <thead><tr><th>#</th><th>Roll</th><th>Name</th><th>Email</th><th>Dept</th><th>Sem</th><th>Actions</th></tr></thead>
  <tbody>
    <?php while($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['roll_no']) ?></td>
      <td><?= htmlspecialchars($row['fullname']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= htmlspecialchars($row['department']) ?></td>
      <td><?= htmlspecialchars($row['semester']) ?></td>
      <td>
        <a class="btn btn-sm btn-info" href="student_edit.php?id=<?=$row['id']?>">Edit</a>
        <a class="btn btn-sm btn-danger" href="students.php?delete=<?=$row['id']?>" onclick="return confirm('Delete?')">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<?php require 'footer.php'; ?>