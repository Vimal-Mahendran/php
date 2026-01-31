<?php
session_start();
include('db.php');
?>

<h2>Register<h2>
<form method='post'>
  <input name='username' type='username' placeholder="Student Name" required><br>
  <input name='email' type='email' placeholder="Email" required><br>
  <input name='password' type='password' placeholder="Password" required><br>
  <button name='register'>Register</button>
</form>

<?php
if(isset($_POST['register'])){
  $hashed_password = password_hash($_POST['password'],PASSWORD_DEFAULT);
  mysqli_query($con,"INSERT INTO students(name,email,password,role)VALUES('$_POST[username]', '$_POST[email]', '$hashed_password','admin')");
  header('location:login.php');
}
?>