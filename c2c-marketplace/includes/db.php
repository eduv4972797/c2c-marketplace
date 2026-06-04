<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "c2c_platform"
);

if(!$conn){
    die("Connection Failed");
}

echo "Database Connected Successfully";

?>
