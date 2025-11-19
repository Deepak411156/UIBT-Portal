<?php
require 'header.php'; require 'sidebar.php'; require '../config/db.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
  $student_id = intval($_POST['student_id']);
  $amount = (float)$_POST['amount'];
  $method = $_POST['method'];
  $collected_by = $_SESSION['admin_id'];

  $conn->begin_transaction();
  try {
    // insert payment
    $stmt = $conn->prepare("INSERT INTO payments (student_id, amount, payment_method, collected_by) VALUES (?,?,?,?)");
    $stmt->bind_param("sdsi",$student_id,$amount,$method,$collected_by);
    $stmt->execute();

    // update fees table: subtract due amount
    $stmt2 = $conn->prepare("INSERT INTO fees (student_id,total_fee,due_amount) 
      SELECT s.id, 0, -? FROM students s WHERE s.id = ? 
      ON DUPLICATE KEY UPDATE due_amount = GREATEST(0, due_amount - ?)");
    // simpler approach: attempt to update existing row if exists
    $stmtUpdate = $conn->prepare("UPDATE fees SET due_amount = GREATEST(0, due_amount - ?) WHERE student_id = ?");
    $stmtUpdate->bind_param("di",$amount,$student_id);
    $stmtUpdate->execute();

    $conn->commit();
    header("Location: fees.php");
  } catch(Exception $e){
    $conn->rollback();
    echo "Error: ".$e->getMessage();
  }
}
// show form
$student_id = intval($_GET['student_id'] ?? 0);
$stmt = $conn->prepare("SELECT id, fullname FROM students WHERE id = ?");
$stmt->bind_param("i",$student_id);
$stmt->execute(); $student = $stmt->get_result()->fetch_assoc();
?>
<form method="post" class="card p-3">
  <input type="hidden" name="student_id" value="<?=$student['id']?>">
  <h5>Collect Fee from <?=htmlspecialchars($student['fullname'])?></h5>
  <div class="mb-2">
    <input name="amount" required class="form-control" placeholder="Amount">
  </div>
  <div class="mb-2">
    <select name="method" class="form-control">
      <option>Cash</option>
      <option>Online</option>
    </select>
  </div>
  <button class="btn btn-primary">Collect</button>
</form>
<?php require 'footer.php'; ?>