<?php

$host = "localhost";
$user = "root";
$pass = "root";
$db   = "precdata";

$conn = mysql_connect($host,$user,$pass);

mysql_select_db($db,$conn);

mysql_query("SET NAMES UTF8");
?>