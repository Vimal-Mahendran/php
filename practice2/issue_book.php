<?php
session_start();
include('db.php');
?>

<h2>Issue Book</h2>
<form method='post'>
  <input name='student_id' type='text' placeholder="Student ID" required><br>
  <input name='book_id' type='text' placeholder="Book ID" required><br>
  <button name='issue'>Issue Book</button>
</form>

<?php
if(isset($_POST['issue'])){
  mysqli_query($con,"INSERT INTO issues(STUDENT_ID, BOOK_ID, issue_date, return_date) VALUES('$_POST[student_id]', '$_POST[book_id]', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 15 DAY))");

  mysqli_query($con,"UPDATE books SET quantity = quantity -1 WHERE book_id = '$_POST[book_id]'");

  echo "Book issued successfully.<br>";

}
?>