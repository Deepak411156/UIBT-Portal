<?php
include("check_admin.php");
require 'header.php';
require 'sidebar.php';
require '../config/db.php';

// Cards numbers
$stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM students");
$stmt->execute(); $students = $stmt->get_result()->fetch_assoc()['cnt'];

$stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM courses");
$stmt->execute(); $courses = $stmt->get_result()->fetch_assoc()['cnt'];

$stmt = $conn->prepare("SELECT IFNULL(SUM(amount),0) as total_collected FROM payments WHERE payment_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
$stmt->execute(); $income = $stmt->get_result()->fetch_assoc()['total_collected'];

// Get payments grouped by date for last 15 days (for chart)
$stmt = $conn->prepare("
  SELECT DATE(payment_date) as d, SUM(amount) as total
  FROM payments
  WHERE payment_date >= DATE_SUB(CURDATE(), INTERVAL 15 DAY)
  GROUP BY DATE(payment_date)
  ORDER BY DATE(payment_date)
");
$stmt->execute(); $paymentsRes = $stmt->get_result();
$labels = []; $data = [];
while($r = $paymentsRes->fetch_assoc()){
  $labels[] = $r['d'];
  $data[] = (float)$r['total'];
}
?>
<div class="row">
  <div class="col-md-3 mb-3">
    <div class="card text-white bg-primary p-3">
      <h6>Students</h6><h3><?=$students?></h3>
    </div>
  </div>
  <div class="col-md-3 mb-3">
    <div class="card text-white bg-success p-3">
      <h6>Courses</h6><h3><?=$courses?></h3>
    </div>
  </div>
  <div class="col-md-6 mb-3">
    <div class="card p-3">
      <h6>Income (30 days)</h6>
      <h3>Rs. <?=number_format($income,2)?></h3>
    </div>
  </div>
</div>


 <!-- Calendar + Right Widgets -->
    <div class="row mt-4">

        <!-- Calendar -->
        <div class="col-md-8">
            <div class="card p-3">
                <h5 class="mb-3">School Calendar</h5>
                <div id="calendar"></div>
            </div>
        </div>

        <!-- Side Widgets -->
        <div class="col-md-4">
            <div class="card p-3 mb-3">
                <h5>Upcoming Birthdays</h5>
                <p>No birthdays this week.</p>
            </div>

            <div class="card p-3 mb-3">
                <h5>Staff on Leave</h5>
                <p>All staff present.</p>
            </div>
<?php
$sql = "SELECT id, title,description, posted_at FROM notices ORDER BY posted_at DESC LIMIT 10";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

?>
<div class="card p-3">
    <h5 class="mb-3">Notice Board</h5>

    <?php if ($result->num_rows > 0) : ?>
        <ul class="list-group list-group-flush">

            <?php while ($row = $result->fetch_assoc()) : ?>

                <li class="list-group-item notice-item"
                    data-bs-toggle="modal"
                    data-bs-target="#noticeModal"
                    data-title="<?= htmlspecialchars($row['title'] ?? '') ?>"
                    data-message="<?= htmlspecialchars($row['description'] ?? '') ?>"
                    data-date="<?= date("M d, Y", strtotime($row['posted_at'])) ?>">

                    <strong><?= htmlspecialchars($row['title'] ?? '') ?></strong><br>
                    <small class="text-muted">
                        <?= date("M d, Y", strtotime($row['posted_at'])) ?>
                    </small>
                </li>

            <?php endwhile; ?>

        </ul>
    <?php else : ?>
        <p class="text-muted">No new notices.</p>
    <?php endif; ?>

</div>

        </div>
    <!-- </div> -->

<!-- <div class="row mt-3"> -->
  <div class="col-md-8">
    <div class="card p-3">
      <div id="calendar"></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3">
      <canvas id="paymentsChart"></canvas>
    </div>
  </div>

</div>

<script>
const labels = <?= json_encode($labels) ?>;
const data = <?= json_encode($data) ?>;
const ctx = document.getElementById('paymentsChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: { labels: labels, datasets: [{ label: 'Fees Collected', data: data, tension: 0.3 }] },
  options: { responsive: true }
});

</script>

<div class="modal fade show-animate" id="noticeModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content animate__animated animate__zoomIn">
      
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Notice Title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p id="modalMessage"></p>
        <hr>
        <small class="text-muted" id="modalDate"></small>
      </div>

    </div>
  </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<script>
document.querySelectorAll(".notice-item").forEach(item => {
    item.addEventListener("click", function() {
        document.getElementById("modalTitle").innerText = this.dataset.title;
        document.getElementById("modalMessage").innerText = this.dataset.message;
        document.getElementById("modalDate").innerText = this.dataset.date;
    });
});
</script>

<?php require 'footer.php'; ?>