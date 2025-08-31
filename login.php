<?php
include('includes/db.php');
include('includes/header.php');

$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email = $conn->real_escape_string($_POST['email']);
  $password = $_POST['password'];
  $res = $conn->query("SELECT * FROM users WHERE email='{$email}' LIMIT 1");
  if($res->num_rows){
    $user = $res->fetch_assoc();
    if(password_verify($password, $user['password'])){
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['name'];
      header('Location: index.php'); exit;
    } else { $err='Invalid credentials'; }
  } else { $err='Invalid credentials'; }
}
?>
<div class="card">
  <h2>Login</h2>
  <?php if($err) echo '<div style="color:red">'.$err.'</div>'; ?>
  <form method="post">
    <div class="form-group"><input type="email" name="email" placeholder="Email" required></div>
    <div class="form-group"><input type="password" name="password" placeholder="Password" required></div>
    <button class="btn" type="submit">Login</button>
  </form>
</div>
<?php include('includes/footer.php'); ?>
