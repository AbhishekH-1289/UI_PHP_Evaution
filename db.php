<?php
 $conn = new mysqli("localhost","root","","chargepoint","3307");

 if(!$conn){
    echo"DB is not connected";
 }
?>