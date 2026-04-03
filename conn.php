<?php

$servername="localhost";
$uesrname="root";
$password="";
$database="tms";

$con=mysqli_connect($servername, $uesrname,$password,$database);

if(!$con)
{
    echo "error".mysqli_error($con);
}
else{
    echo " "; 
}
?>

