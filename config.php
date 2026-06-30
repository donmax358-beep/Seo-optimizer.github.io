
<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "seo_game";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if(!$conn)
{
    die("Database Connection Failed");
}


?>