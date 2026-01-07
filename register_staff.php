<?php include "db.php"; ?>
<link rel="stylesheet" href="style.css">
<div class="container">
<form method="post">
<h2>Staff Registration</h2>
<input type="text" name="name" placeholder="Name" required><br>
<input type="email" name="email" placeholder="Email" required><br>
<input type="qualification" name="qualification" placeholder="qualification" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button name="reg">Register</button>
</form>
</div>
<?php
if(isset($_POST['reg'])){
  mysqli_query($conn,
  "INSERT INTO users(name,email,password,qualification,role)
   VALUES('$_POST[name]','$_POST[email]','$_POST[password]','$_POST[qualification]','staff')");
  echo "Staff Registered";
}
?>
