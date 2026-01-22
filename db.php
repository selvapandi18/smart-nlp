<?php
$conn = new mysqli('localhost','root','','smartcom',3306);
if($conn->connect_error){ die('DB Error' .$conn->connect_error); }
?>