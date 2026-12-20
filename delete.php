delete.php
<?php
session_start();
include "db.php";
echo "1";
if(isset($_GET["user_id"])){


if($sql->execute()){
header("Location:home.php");
}
}
?>