<?php 
 	session_start();  	if(isset($_SESSION['RName'])){ 
?> 
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body> 
<?php 
 
 	$user=$_SESSION['RName']; 
 	$conn=mysqli_connect('localhost','root','','malcom_photo'); 
 	if($conn){ 
 	 	$queMax="SELECT MAX(LogSerial) FROM logsch GROUP BY RealName HAVING 
RealName='$user' ORDER BY LogSerial DESC LIMIT 1"; 
 	 	if(mysqli_query($conn,$queMax)){  	 	 	$data=mysqli_query($conn,$queMax); 
 	 	 	echo 'Awo...'; 
 	 	 	$val=mysqli_fetch_assoc($data); 
 	 	 	$se=$val["MAX(LogSerial)"]; 
 	 	 	 
 	 	 	$queUp="UPDATE logsch SET LOUT=(now()) WHERE LogSerial='$se'";  	 	 	
			if(mysqli_query($conn,$queUp)){  	 	 	 	
			header("Location:home.php"); 
 	 	 	 	 	 	 	 	 	 	 	} 
 	 	 	else{ 
 	 	 	 	echo 'Login Schedule is NOT Updated!'.mysqli_error($conn); 
 	 	 	 	} 
 	 	 	 	 	 	 	 	 	 	} 
 	 	 	 } 
 	else{ 
 	 	echo 'Database is NOT Connected!'.mysqli_error($conn); 
 	 	} 
 	 	 	 	 	 	 	 	  } 
?> 
</body> 
</html> 
