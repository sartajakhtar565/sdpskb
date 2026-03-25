<?php
ob_start(); 
include("../configuration/function-include.php");

$username=addslashes(trim($_POST['username']));
$password=addslashes(trim($_POST['password']));

$sql="select * from admin_login  where username='".$username."' and password='".$password."'";
$result=mysqli_query($conn, $sql);
$line=mysqli_fetch_array($result);
$num=mysqli_num_rows($result);



if($num>0){

	if($Remember_Me==1) {

	  setcookie("username",trim(stripslashes($_POST['username'])),time()+60*60*24*30);
 	  setcookie("password",trim(stripslashes($_POST['password'])),time()+60*60*24*30);

 	} else {

 	  setcookie("username","");
 	  setcookie("password","");
 	}

	$_SESSION["ADMIN"]=$line['username'];
	$_SESSION["ID"]=$line['id'];
	$_SESSION["TYPE"] = $line['type'];
	$t=time();
	$login_time= date("D, M d,Y g:i a",$t);

	$sql1="UPDATE admin_login  SET admin_last_login='".$login_time."' where username='$username' and password='$password'";
	mysqli_query($conn, $sql1);
	header("Location:dashboard.php");
	exit();

}else{

	$_SESSION['sess_msg']="Enter valid username and password";
	header("Location:index.php");
	exit();

}
?>