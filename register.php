<?php
include('includes/db.php');
include('includes/header.php');

$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $phone = $conn->real_escape_string($_POST['phone']);
  $password = $_POST['password'];

  if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[]='Invalid email';
  if(strlen($password) < 6) $errors[]='Password must be at least 6 chars';

  if(empty($errors)){
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $sql = "INSERT INTO users (name,email,phone,password) VALUES ('{$name}','{$email}','{$phone}','{$hash}')";
    if($conn->query($sql)){
      echo '<div class="card">Registration successful. <a href="login.php">Login here</a></div>';
    } else {
      $errors[] = 'Error: ' . $conn->error;
    }
  }
}
?>
<div class="card">
  <h2>Register</h2>
  <?php if($errors): ?>
    <div style="color:red"><?php echo implode('<br>', $errors); ?></div>
  <?php endif; ?>
  <form method="post">
    <div class="form-group"><input type="text" name="name" placeholder="Full name" required></div>
    <div class="form-group"><input type="email" name="email" placeholder="Email" required></div>
    <div class="form-group"><input type="text" name="phone" placeholder="Phone"></div>
    <div class="form-group"><input type="password" name="password" placeholder="Password" required></div>
    <button class="btn" type="submit">Register</button>
  </form>
</div>
<?php include('includes/footer.php'); ?>
