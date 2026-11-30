<?php
$servername = "localhost";
$username = "root";
$password = "password";
$dbname="lunchesc126";
try
{
    $conn=new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo("connected ok");
}
catch (PDOException $e)
{
    echo("Connection failed ".$e->getMessage()."<br>");
}
?>
