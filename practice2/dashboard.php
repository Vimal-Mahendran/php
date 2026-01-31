<?php
SESSION_START();
if(!isset($_SESSION['uid'])) header("location: login.php");
?>

<h2> Dashboard </h2>

<?php 
if($_SESSION['role']=="admin"){
?>
  <a href="add_book.php">Add Book</a><br>
  <a href="issue_book.php">Issue Book</a><br>
  <a href="material_upload.php">Upload Material</a><br>
<?php
}else{
?>
  <button style="border:1px solid; background-color:hsla(162, 100%, 50%, 0.20); box-shadow: 2px 2px 4px hsla(162, 100%, 50%, 0.20); width:100px; height:30px"><a href="search.php" style="color:red; font-family:minecraft; text-decoration:none;">Search Book</a></button><br>
  <a href="history.php">My Borrow History</a><br>
  <a href="material_search.php">Study Materials</a><br>
<?php
}
?>

<a href="logout.php">Logout</a>