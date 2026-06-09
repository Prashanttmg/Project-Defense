<?php
    $conn = mysqli_connect("localhost","root","","kuma");
    if(!$conn){
        die("Connection failed: " . mysqli_connect_error());
    }
?>