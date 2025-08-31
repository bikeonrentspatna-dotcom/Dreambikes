<?php
include('includes/db.php');
include('includes/header.php');
if(!isset($_GET['bike_id'])){ echo '<div class="card">Invalid bike</div>'; include('includes/footer.php'); exit; }
$bike_id = (int)$_GET['bike_id'];
$bike_res = $conn->query("SELECT * FROM bikes WHERE id={$bike_id} LIMIT 1");
if(!$bike_res->num_rows){ echo '<div class="card">Bike not found</div>'; include('includes/footer.php'); exit; }
$bike = $bike_res->fetch_assoc();

if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
  $start = $conn->real_escape_string($_POST['start_date']);
  $end = $conn->real_escape_string($_POST['end_date']);
  $d1 = new DateTime($start); $d2 = new DateTime($end);
  $diff = $d2->diff($d1)->days + 1;
  if($diff <= 0) { $err='Invalid date range'; }
  else {
    $total = $diff * $bike['rent_per_day'];
    $uid = (int)$_SESSION['user_id'];
    $stmt = $conn->prepare("INSERT INTO bookings (user_id,bike_id,start_date,end_date,total_amount,status) VALUES (?,?,?,?,?,?)");
    $status='pending';
    $stmt->bind_param('iissds', $uid, $bike_id, $start, $end, $total, $status);
    if($stmt->execute()){
      // mark bike as booked
      $conn->query("UPDATE bikes SET status='booked' WHERE id={$bike_id}");
      echo '<div class="card">Booking successful! Total: ₹'.number_format($total,2).'</div>';
    } else { $err='Could not place booking'; }
  }
}
?>
<div class="card">
  <h2>Booking: <?php echo htmlspecialchars($bike['bike_name']); ?></h2>
  <?php if(!empty($err)) echo '<div style="color:red">'.$err.'</div>'; ?>
  <form method="post">
    <div class="form-group"><label>Start date</label><input type="date" name="start_date" required></div>
    <div class="form-group"><label>End date</label><input type="date" name="end_date" required></div>
    <button class="btn" type="submit">Confirm Booking</button>
  </form>
</div>
<?php include('includes/footer.php'); ?>
