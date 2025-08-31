<?php
include('includes/db.php');
include('includes/header.php');

$res = $conn->query("SELECT * FROM bikes ORDER BY created_at DESC");
?>
<h2>Available Bikes</h2>
<?php while($bike = $res->fetch_assoc()): ?>
  <div class="card bike">
    <div>
      <h3><?php echo htmlspecialchars($bike['bike_name']); ?> <small>(<?php echo htmlspecialchars($bike['model']); ?>)</small></h3>
      <p>Number: <?php echo htmlspecialchars($bike['number_plate']); ?></p>
      <p>Rent per day: ₹<?php echo number_format($bike['rent_per_day'],2); ?></p>
      <p>Status: <?php echo $bike['status']; ?></p>
    </div>
    <div>
      <?php if($bike['status'] === 'available'): ?>
        <a class="btn" href="booking.php?bike_id=<?php echo $bike['id']; ?>">Book Now</a>
      <?php else: ?>
        <span class="btn" style="opacity:0.6;pointer-events:none">Not available</span>
      <?php endif; ?>
    </div>
  </div>
<?php endwhile; ?>

<?php include('includes/footer.php'); ?>
