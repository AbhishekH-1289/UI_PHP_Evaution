<?php
include "db.php";
require "vendor/autoload.php";
$result = $conn->query("select * from users");
$pdf=new TCPDF();
$pdf->AddPage();
$pdf->setFont('times','I',12);
$pdf->Cell('0','10','Charge Point','0','1','C');
$html='
<table border="1" cellpadding="5" style="background-color:blue"> <tr style="color:white">
<td>Station NameID</td>
<td>Station Location</td>
<td>City</td>
<td>Connector Type</td>
<td>Charging Power (kW)</td>
<td>Station Status</td>
<td>Technician Name</td>
<td>Technician Email</td>
<td>Last Inspection Date</td>
</tr>
';
while($rows=$result->fetch_assoc()){
$html .='
<tr style="background-color:aqua">
<td>'.$rows["dashboard_id"].'</td>
<td>'.$rows["station_name"].'</td>
<td>'.$rows["station_location"].'</td>
<td>'.$rows["dashboard_city"].'</td>
<td>'.$rows["connector_type"].'</td>
<td>'.$rows["charging_power"].'</td>
<td>'.$rows["station_status"].'</td>
<td>'.$rows["technician_name"].'</td>
<td>'.$rows["technician_email"].'</td>
<td>'.$rows["last_inspection_date"].'</td>
</tr>
';
}
$html .='</table>';
$pdf -> writeHtml($html,true,false,true,false,true,'C');
$pdf->Output('Employee.pdf','D');
?>
