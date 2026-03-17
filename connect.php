<?php

$con = mysqli_connect("localhost","root","","sk-fashion");

if($con){
    echo "connected!";
}
else{
    echo "not connected!";

}

?>
