<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "xy_shop";
$conn = new mysqli($servername, $username, $password, $dbname);

//Error Handling:
if($conn){
    echo "Database Connected!";
}
else{
    echo "Error!";
}
?>