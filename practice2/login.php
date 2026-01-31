<?php
SESSION_start();
include('db.php');
?>

<h2>Login</h2>
<form method='post'>
  <input name='email' type='email' placeholder="Email" required><br>
  <input name='password' type='password' placeholder="Password" required><br>
  <button name='login'>Login</button>
</form>

<?php
if(isset($_POST['login'])){
  $q = mysqli_query($con,"SELECT * FROM students WHERE email='$_POST[email]'");
  $row = mysqli_fetch_assoc($q);
  if($row && password_verify($_POST['password'],$row['password'])){
    $_SESSION['uid']= $row['id'];
    $_SESSION['role']=$row['role'];
    header('location:dashboard.php');
  }else{
    echo "Invalid Email or Password";
  }
}