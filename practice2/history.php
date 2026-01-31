<?php
include "db.php";

$q = mysqli_query($con,
 "SELECT students.name, books.title, issues.issue_date
  FROM issues
  JOIN students ON students.id = issues.student_id
  JOIN books ON books.book_id = issues.book_id");

echo "<h3>Borrow History</h3>";

while($row = mysqli_fetch_assoc($q)){
  echo "Student: ".$row['name']."<br>";
  echo "Book: ".$row['title']."<br>";
  echo "Issued On: ".$row['issue_date']."<hr>";
}
?>
