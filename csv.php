<?php
include "db.php";
header("Content-Type:text/csv");
header("content-disposition:attachment; filename=emp.csv");
$output=fopen("php://output","w");
fputcsv($output,array("eid","ename","age","salary","department","designation"));
$result = $conn->query("select * from emp");
while($row = $result->fetch_assoc()){
fputcsv($output, $row);
}
?>
