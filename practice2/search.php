<?php
session_start();
include('db.php');
?>

<h2>Search Books</h2>
<form method='post'>
  <input name='book_name' type='text' placeholder="Book Name" required><br>
  <input name='author' type='text' placeholder="Author" required><br>
  <button name='search'>Search</button>
</form>

<?php
if(isset($_POST['search'])){
  $q = mysqli_query($con,"SELECT * FROM books WHERE title LIKE '%$_POST[book_name]%' AND author LIKE '%$_POST[author]%'");
  if(mysqli_num_rows($q)>0){
    echo "<h3>Search Results:</h3>";
    while($row = mysqli_fetch_assoc($q)){
      echo "Book Name: ".$row['title']."<br>";
      echo "Author: ".$row['author']."<br>";
      echo "Available Copies: ".$row['quantity']."<br>";
    }
  }else{
      echo "No books found"."<br>";
  }
}
?>

<a href="dashboard.php">Back to Dashboard</a>
