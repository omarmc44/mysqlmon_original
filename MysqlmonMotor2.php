<?PHP 
include_once('Cnx/config.php');
include_once('Cnx/Cnx.php');
include_once('Lin/Net/SSH2.php');

include_once('Email/Email2.php');

//$num_rows = count($row);

$sql = "SELECT b.ID_BD
		,	   r.ID_RUTA
	    ,      b.IP
	    ,      r.MOUNTED
		,	   b.PUERTO
	    ,      b.USER_SO
	    ,      b.PASS_SO
	    ,	   b.USER_BD
	    ,	   b.PASS_BD
	    FROM BD b JOIN ruta r ON b.ID_BD = r.ID_BD
		WHERE b.ID_ESTADO_MONITOREO=1";
		//WHERE b.IP NOT IN ('10.40.3.219')";
$row_sql = $cnx->prepare($sql);
$row_sql->execute();
$row = $row_sql->fetch(PDO::FETCH_ASSOC);

$sql2 = "SELECT IFNULL(MAX(NRO_LOTE),0) NRO_LOTE FROM lote";
$row_sql2 = $cnx->prepare($sql2);
$row_sql2->execute();
$row2 = $row_sql2->fetch(PDO::FETCH_ASSOC);

$var_nro_lote=$row2['NRO_LOTE'] + 1;

$sql3 = "INSERT INTO lote (NRO_LOTE) VALUES('$var_nro_lote')";
$row_sql3 = $cnx->prepare($sql3);
$row_sql3->execute();

$var_lote=$row2['NRO_LOTE'];
?>


<table border="1" cellspacing="1" cellpadding="1">
<thead>
	<tr>
		<th>IP</th>
		<th>DATO 0</th>
		<th>DATO 1</th>
		<th>DATO 2</th>
		<th>DATO 3</th>
		<th>DATO 4</th>
	</tr>
</thead>
<tbody>


<?PHP
do{
	$id_bd=$row['ID_BD'];
	$id_ruta=$row['ID_RUTA'];
	$var_ip=$row['IP'];
	$var_path=$row['MOUNTED'];
	$var_puerto=$row['PUERTO'];
	$username=$row['USER_SO'];
	$password=$row['PASS_SO'];
	$username_bd=TRIM($row['USER_BD']);
	$password_bd=TRIM($row['PASS_BD']);
	$database="mysql:host=".$var_ip.";port=".$var_puerto.";dbname=mysql";

	$var_comando = 'df -h '.$var_path;
	// LINUX
	$ssh = new Net_SSH2($var_ip);
	try{
		if (!$ssh->login($username,$password)) {
			echo "ERROR EN LINUX : REVISAR LA IP, PUERTO Y LAS CREDENCIALES DE CONEXION ";
		}
		else
		{
			//echo $ssh->exec('pwd');
			$var_consulta = $ssh->exec($var_comando);
			$cadena = preg_replace('/\+/', ' ', $var_consulta); //remplaza todos los espacion de la cadena
			preg_match_all('/[[:print:]]+/', $cadena , $resultado_array); //convierte a array
			//echo print_r($resultado_array);
			$cadena = $resultado_array;
			$data=[]; //DATOS
			array_walk_recursive($cadena, function($k){global $data; $data[]=$k;});
			$keys = array_keys($data); //CABECERA
			echo print_r($data)."\n";

			
			
		}
	}catch (Exception $e) {
		do {
			echo $var_ip." <\br>";
			printf("%s:%d %s (%d) [%s]\n", $e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), get_class($e));
			//log_error($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), get_class($e),$id_bd);
		} while($e = $e->getPrevious());
	}
	

}while($row = $row_sql->fetch(PDO::FETCH_ASSOC)); ?>

					</tbody>
				</table>
<?PHP
//CERRAMOS CONEXION
$cnx=null;
?>

<!DOCTYPE html>
<!--REFRESCA LA PANTALLA CADA 300 SEGUNDOS equivale a 5 minutos-->
<meta http-equiv="refresh" content="240">
<meta http-equiv="cache-control" content="no-cache">
<html>
<!-- <head> Cabecera.php -->
<?PHP //Cabeza1($var_titulo); ?>

<?PHP 
	date_default_timezone_set('America/La_Paz');
	echo "MOTOR MYSQLMON HORA ".date("Y-m-d H:i:s");
?>
<!-- Fin <head> Cabecera.php -->

<body>
</body>
	
</html>
	