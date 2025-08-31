<?php
// Run this file once to create the database and default admin user.
// After running, delete this file for security.

$host='localhost'; $user='root'; $pass=''; $dbname='bikerental';
$conn = new mysqli($host,$user,$pass);
if($conn->connect_error) die('Connection failed: '.$conn->connect_error);

$sql = file_get_contents('database.sql');
if($conn->multi_query($sql)){
    // wait for completion
    do { $conn->store_result(); } while ($conn->more_results() && $conn->next_result());
    echo '<p>Database and tables created.</p>';
} else {
    echo '<p>Error creating DB: ' . $conn->error . '</p>';
}

// Insert default admin using password_hash
$conn = new mysqli($host,$user,$pass,$dbname);
$adminUser = 'admin';
$adminPass = password_hash('admin123', PASSWORD_BCRYPT);

$check = $conn->query("SELECT id FROM admin WHERE username='admin' LIMIT 1");
if($check->num_rows == 0){
    $stmt = $conn->prepare('INSERT INTO admin (username,password) VALUES (?,?)');
    $stmt->bind_param('ss', $adminUser, $adminPass);
    $stmt->execute();
    echo '<p>Default admin created (username: admin, password: admin123).</p>';
} else {
    echo '<p>Admin already exists — no change.</p>';
}

echo '<p>Now go to <a href="index.php">Home</a>.</p>';
?>
