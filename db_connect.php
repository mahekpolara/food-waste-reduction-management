<?php
$servername="localhost";
$username="root";
$password="";
$dbname="myproject_db";
$conn=new mysqli($servername,$username,$password,$dbname);
$conn = new mysqli("localhost", "root", "", "myproject_db");
if($conn->connect_error)
{
    die("connection failed...".$conn->connect_error);
}
?>





