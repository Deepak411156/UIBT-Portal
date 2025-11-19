<?php
require 'header.php'; require 'sidebar.php'; require '../config/db.php';

// fetch students with fee info
$stmt = $conn->prepare("
  SELECT s.id, s.fullname, s.roll_no, IFNULL(f.total_fee,0) AS total_fee, IFNULL(f.due_amount,0) AS due_amount
  FROM students s
  LEFT JOIN fees f ON f.student_id = s.id
  ORDER BY s.fullname
");
$stmt->execute(); $res = $stmt->get_result();
?>
<h4>Fees</h4>
<table class="table">
<thead><tr><th>#</th><th>Roll</th><th>Name</th><th>Total</th><th>Due</th><th>Action</th></tr></thead>
<tbody>
<?php while($r = $res->fetch_assoc()): ?>
<tr>
  <td><?=$r['id']?></td>
  <td><?=$r['roll_no']?></td>
  <td><?=$r['fullname']?></td>
  <td><?=number_format($r['total_fee'],2)?></td>
  <td><?=number_format($r['due_amount'],2)?></td>
  <td><a class="btn btn-sm btn-success" href="collect_fee.php?student_id=<?=$r['id']?>">Collect</a></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<?php require 'footer.php'; ?>