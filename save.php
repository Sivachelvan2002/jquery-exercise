<?php
    if($_SERVER ["REQUEST_METHOD"] == "POST" )
    $fname=$_POST['fname'];
    $lname=$_POST['lname'];
    echo("$fname $lname Saved Successfully!")
?>