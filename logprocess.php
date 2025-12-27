<?php
session_start();
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body> 
<?php 
 	$un=$_POST['txtUN']; 
 	$pw=$_POST['txtPW']; 
 	 
 	$conn=mysqli_connect('localhost','root','','malcom_photo'); 
 	 
 	if($conn){ 
 	 	$queLog="SELECT * FROM usertbl WHERE Username='$un' AND Password='$pw'"; 
 	 	 
 	 	if(mysqli_query($conn,$queLog)){ 
 	 	 	$rest=mysqli_query($conn,$queLog); 
 	 	 	 
 	 	 	if(mysqli_num_rows($rest)>0){ 
 	 	 	 	$val=mysqli_fetch_assoc($rest); 
 	 	 	 	 
 	 	 	 	if($val["Password"]==$pw){ 
 	 	 	 	 	$_SESSION['RName']=$val["RealName"]; 
 	 	 	 	 	$rN=$_SESSION['RName']; 
 	 	 	 	 	 
 	 	 	 	$queSave="INSERT INTO logsch(RealName,LIN) VALUES('$rN',(now()))"; 
 	 	 	 	 	 
 	 	 	 	 	if(mysqli_query($conn,$queSave))
					{  header("Location:adminds.php");  	} 
 	 	 	 	 	 	 	 	 	 	 } 
 	 	 	 	 	 	 	 	 	 	 } 
 	 	 	else{ 
 	 	 	 	echo 'Incorrect Username or Password!<br> 
 	 	 	<a href="login.php"><img src="img/back.jpg" width="50" height="50"></a>'; 
 	 	 	 	} 
 	 	 	 	 	 	 	 	 	 	} 
 	 	else{ 
 	 	 	echo 'Login Query Not execute!'.mysqli_error($conn); 
 	 	 	} 
 	} 
 	else{ 
 	 	echo 'Database is NOT Connected!'.mysqli_error($conn); 
 	} 
?> 
</body> 
</html> 
