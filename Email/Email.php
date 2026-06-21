<?php
require_once("../Cnx/Cnx.php");
require_once("../Definicion/Titulo.php");
require_once("../Definicion/ThemePanel.php");
require_once("../Definicion/Cabecera.php");
require_once("../Definicion/PieJS.php");
require_once("../Definicion/Navbar.php");
require_once("../Definicion/Navside.php");

$var_titulo_barra=titulo_barra;
$var_titulo_sistema=titulo_sistema;
$var_titulo=titulo_reporte_espacio;

$sql = "SELECT FECHA_CONTROL
		,      IP
		,	   SIZE
		,	   USED
		,	   AVAILABLE
		,	   CAPACITY
		,	   CAPACIDAD
		FROM email_log
		WHERE NRO_LOTE = (SELECT MAX(NRO_LOTE) LOTE FROM email_log)
		ORDER BY CAPACIDAD DESC LIMIT 10";
$row_espacio = $cnx->prepare($sql);
$row_espacio->execute();
$row = $row_espacio->fetch(PDO::FETCH_ASSOC);

do{
$cadena.='<tr>';
$cadena.='<td>'.$row['FECHA_CONTROL'].'</td>';
$cadena.='<td>'.$row['IP'].'</td>';
$cadena.='<td>'.$row['SIZE'].'</td>';
$cadena.='<td>'.$row['USED'].'</td>';
$cadena.='<td>'.$row['AVAILABLE'].'</td>';
$cadena.='<td>'.$row['CAPACITY'].'</td>';
	if($row['CAPACIDAD']>=95){
		$cadena.='<td><div class="danger" align="center">ALERTA</div></td>';
	}else if($row['CAPACIDAD']>=90 && $row['CAPACIDAD']<=94 ){
		$cadena.='<td><div class="warning" align="center">ADVERTENCIA</div></td>';
	}else{
		$cadena.='<td><div class="success" align="center">CORRECTO</div></td>';
	}
}while($row = $row_espacio->fetch(PDO::FETCH_ASSOC));

$cadena.='</tr>';


// multiple recipients
$to  = 'Db.Admin@nuevatel.com' . ', '; // note the comma
$to .= 'omiranda@nuevatel.com' . ', '; // note the comma
$to .= 'omarmc44@hotmail.com'; // note the comma

// subject
$subject = 'TOP TEN ESPACIO SERVIDORES MySQL';

// message
$message = '
<html>
<head>
    <style>
		#control td, #control th {
		  border-collapse: collapse;
		  border: 1px solid #ddd;
		  padding: 5px;
		}
		#control th {
		  text-align: center;
		  background-color: #4CAF50;
		  font-family: Arial, Helvetica, sans-serif;
		  font-size: 13px;
		  color: white;
		}
		#control tr, #control td, h4{
		  text-align: left;
		  font-family: Arial, Helvetica, sans-serif;
		  font-size: 13px;
		  color: black;
		}
		
		.warning {
			background-color: #FBD603;
		}
		
		.danger {
			background-color: red;
			color: white;
		}
		
		.success {
			background-color: #4CAF50;
			color: white;
		}
	</style>
</head>

<body>
	<table id="control" border="1" cellspacing="1" cellpadding="1">
		<thead>
			<tr>
				<th>FECHA CONTROL</th>
				<th>IP</th>
				<th>SIZE</th>
				<th>USED</th>
				<th>AVAILABLE</th>
				<th>CAPACITY</th>
				<th>ESTADO</th>
			</tr>     
		</thead>
		<tbody>'.$cadena.'</tbody>
	</table>
</body>
</html>
';

// To send HTML mail, the Content-type header must be set
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

// Additional headers
$headers .= 'To: Db.Admin@nuevatel.com' . "\r\n";
//$headers .= 'To: omiranda@bussarf.com' . "\r\n";
//$headers .= 'From: Db.Admin@nuevatel.com' . "\r\n";
$headers .= 'From: omarmc44@hotmail.com' . "\r\n";
//$headers .= 'Cc: omiranda@bussarf.com' . "\r\n";
//$headers .= 'Bcc: omiranda@bussarf.com' . "\r\n";


// Change the line below to your timezone!
date_default_timezone_set('America/La_Paz');
$hora_actual = date('H:i', time());

$hora_min0800='09:15';
$hora_max0803='12:00';//='08:03';

$hora_min1400='14:00';
$hora_max1403='14:03';

$hora_min2000='20:00';
$hora_max2003='20:03';

if (($hora_actual>=$hora_min0800 and $hora_actual<=$hora_max0803) ||($hora_actual>=$hora_min1400 and $hora_actual<=$hora_max1403)|| ($hora_actual>=$hora_min2000 and $hora_actual<=$hora_max2003))
{	// Mail it
	//$success = mail($to, $subject, $message, $headers);
	if (mail($to, $subject, $message, $headers)) {
		echo "EL CORREO FUE ENVIADO A HORAS ".date("Y-m-d H:i:s");
	}
	else{
		$errorMessage = error_get_last()['message'];
	}
}
else
{
	echo "LA HORA ACTUAL ES: ".date("Y-m-d H:i:s")."</br>";
	echo "EL CORREO SE ENVIA A Hrs. 08:00 , 14:00 Y A Hrs. 20:00";
}
?>


<!DOCTYPE html>
<meta http-equiv='cache-control' content='no-cache'>
<html>
<!-- <head> Cabecera.php -->
<?PHP //Cabeza1($var_titulo); ?>

<!--REFRESCA LA PANTALLA CADA 300 SEGUNDOS equivale a 5 minutos-->
<meta http-equiv="Refresh" content="30">
<?PHP 
	//echo "HORA ACTUAL: ".date("Y-m-d H:i:s");
?>
<!-- Fin <head> Cabecera.php -->
<body>
</body>
	
</html>