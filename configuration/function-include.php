<?php
ob_start();
session_start();

//Website Domain Name....................
$websitedname = "www.sdpskb.com";

//Website Name..........................
$websitename = "S. D. Public";

date_default_timezone_set('Asia/Kolkata'); 

//GLobal variable...........................
global $DB;

//DataBase PHP 7 Connection Start.................................
/*$DB["dbName"] ='sdpublic';   
$DB["host"] = 'localhost'; 
$DB["user"] = 'root';
$DB["pass"] = '';*/

$DB["dbName"] ='school_db';   
$DB["host"] = 'localhost'; 
$DB["user"] = 'root';	
$DB["pass"] = '';
//$local_mode = false;
$conn = mysqli_connect($DB["host"], $DB["user"], $DB["pass"], $DB["dbName"]);
?>