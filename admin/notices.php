<?php
session_start();
require 'header.php'; 
require 'sidebar.php'; 
require '../config/db.php';
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['post_notice'])){
  $title = $_POST['title']; 
  $desc = $_POST['description']; 
  $posted_by = $_SESSION['Ad_id'];
  $stmt = $conn->prepare("INSERT INTO notices (title, description, posted_by) VALUES (?,?,?)");
  $stmt->bind_param("ssi",$title,$desc,$posted_by); $stmt->execute();
}
$stmt = $conn->prepare("SELECT n.*, a.fullname as admin_name FROM notices n LEFT JOIN tbl_admins a ON n.posted_by=a.id ORDER BY n.posted_at DESC");
$stmt->execute(); $res = $stmt->get_result();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Notices</h4>
  <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#postForm">Post Notice</button>
</div>
<div id="postForm" class="collapse mb-3">
  <form method="post" class="card p-3">
    <input name="title" class="form-control mb-2" placeholder="Title" required>
    <textarea name="description" class="form-control mb-2" placeholder="Description" rows="4" required></textarea>
    <button class="btn btn-success" name="post_notice">Post</button>
  </form>
</div>

<?php while($n = $res->fetch_assoc()): ?>
  <div class="card mb-2">
    <div class="card-body">
      <h5><?=htmlspecialchars($n['title'])?></h5>
      <small class="text-muted">By <?=htmlspecialchars($n['admin_name'])?> on <?=$n['posted_at']?></small>
      <p><?=nl2br(htmlspecialchars($n['description']))?></p>
    </div>
  </div>
<?php endwhile; ?>

<?php require 'footer.php'; ?>