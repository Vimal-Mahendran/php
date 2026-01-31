<?php
session_start();
include('db.php');
?>

<h2>Add Book</h2>
<form method='post'>
  <input name='book_name' type='text' placeholder="Book Name" required><br>
  <input name='author' type='text' placeholder="Author" required><br>
  <input name='quantity' type='number' placeholder="Quantity" required><br>
  <button name='add_book'>Add Book</button>
</form>

<?php
if(isset($_POST['add_book'])){
  mysqli_query($con,"INSERT INTO books(title,author,quantity)VALUES('$_POST[book_name]', '$_POST[author]', '$_POST[quantity]')");
  echo "Book Added Successfully";
}
?>