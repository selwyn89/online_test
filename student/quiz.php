<?php
include "../db.php";
if(   isset( $_SESSION['uid'])){
$sub = $_GET['sub'];
$qno = $_SESSION['qno'];

$q = mysqli_query($conn,"SELECT * FROM questions WHERE subject_id=$sub LIMIT $qno,1");
//$conn->query
if(mysqli_num_rows($q)==0){
  header("Location: result.php?sub=$sub");
  exit;
}

$row = mysqli_fetch_assoc($q);

?>

<form method="post">
<h3><?= $row['question'] ?></h3>
<label><?= $row['option1'] ?>   <input type="radio" name="ans" value="1"> </label><br>
<label> <pre> <?= $row['option2'] ?> </pre><input type="radio" name="ans" value="2"></label><br>
<label> <pre> <?= $row['option3'] ?> </pre><input type="radio" name="ans" value="3"> </label><br>
<label> <pre> <?= $row['option4'] ?> </pre><input type="radio" name="ans" value="4"> </label><br>
<button name="next">Next</button>
</form>

<script src="../js/timer.js"></script>
<link rel="stylesheet" href="../style.css">

<?php
if((isset($_POST['next'])) && !empty($_POST['ans'])){
  
  if(isset($_POST['ans']) &&  $_POST['ans']==$row['correct_option']){
    $_SESSION['score']++;
  }
  $_SESSION['qno']++;
  header("Refresh:0");

}
}
else{
   header("Location: ../login.php");
  
}
?>
