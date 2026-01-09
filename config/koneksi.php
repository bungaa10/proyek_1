<?php
$hostname="localhost";
$username="root";
$password="";
$db="proyek";


$connt=new mysqli($hostname,$username,$password,$db);
if ($connt->connect_error){
    die("connection failed: ". $connt->connect_error);
}
//echo "connected successfully";
?>