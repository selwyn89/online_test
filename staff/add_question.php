<?php include "../db.php"; if(   isset( $_SESSION['uid'])){  ?>
<a href="../logout.php">Logout</a>
<form method="post">
<select name="subject">
<?php
$s = mysqli_query($conn,"SELECT * FROM subjects");
while($row=mysqli_fetch_assoc($s)){
  echo "<option value='$row[id]'>$row[subject_name]</option>";
}
?>


</select><br>

<textarea name="q" placeholder="Enter your question" required></textarea><br>
<input name="o1" placeholder="option 1" required>
<input name="o2" placeholder="option 2" required>
<input name="o3" placeholder="option 3" required>
<input name="o4" placeholder="option 4" required>
<input name="ans" placeholder="Correct Option (1-4)" required>
<button name="add">Save</button>
</form>

<?php
if(isset($_POST['add'])){
  mysqli_query($conn,"INSERT INTO questions
  VALUES(NULL,'$_POST[subject]','$_POST[q]','$_POST[o1]',
  '$_POST[o2]','$_POST[o3]','$_POST[o4]','$_POST[ans]')");
  echo "Question Added";
}

}
else{
   header("Location: ../login.php");
  
}
?>
    <link rel="stylesheet" href="../style.css">
