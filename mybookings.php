<?php
include('includes/db.php');
include('includes/header.php');
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$uid = (int)$_SESSION['user_id'];
$res = $conn->query("SELECT b.*, bk.bike_name, bk.number_plate FROM bookings b
  JOIN bikes bk ON b.bike_id = bk.id WHERE b.user_id={$uid} ORDER BY b.created_at DESC");
?>
<div class="card">
  <h2>My Bookings</h2>
  <table class="table">
    <tr><th>#</th><th>Bike</th><th>From</th><th>To</th><th>Amount</th><th>Status</th></tr>
    <?php while($r=$res->fetch_assoc()): ?>
      <tr>
        <td><?php echo $r['id']; ?></td>
        <td><?php echo htmlspecialchars($r['bike_name'])." (".htmlspecialchars($r['number_plate']).")"; ?></td>
        <td><?php echo $r['start_date']; ?></td>
        <td><?php echo $r['end_date']; ?></td>
        <td>₹<?php echo number_format($r['total_amount'],2); ?></td>
        <td><?php echo $r['status']; ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include('includes/footer.php'); ?>
