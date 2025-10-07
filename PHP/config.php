<?php
// the initial iformations to be passed to the connection
$serverHostName "localhost";
$dbUsername "root";
$dbPassword= " ";
$dbName "ecommerce_demo";
// create a connection
$dbConnection = new mysqli($serverHostName, $dbUsername, $dbPassword, $dbName);

// check the connection
if($dbConnection->connect_error) {
die("the Conection has failed" $dbConnection->connect_error);
}
else{
    echo("the database and the server has successfully been connected");
}
