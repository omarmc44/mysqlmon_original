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
	    FROM bd b JOIN ruta r ON b.ID_BD = r.ID_BD
		WHERE b.ID_ESTADO_MONITOREO=1";
		//WHERE b.IP NOT IN ('10.40.3.219')";
		//WHERE b.IP NOT IN ('10.40.3.219')";
$row_sql = $cnx->prepare($sql);
$row_sql->execute();
$row = $row_sql->fetch(PDO::FETCH_ASSOC);

$sql2 = "SELECT IFNULL(MAX(NRO_LOTE),0) NRO_LOTE FROM lote";
$row_sql2 = $cnx->prepare($sql2);
$row_sql2->execute();
$row2 = $row_sql2->fetch(PDO::FETCH_ASSOC);

$var_nro_lote=$row2['NRO_LOTE'] + 1;

$sql3 = "INSERT INTO lote (NRO_LOTE, FECHA_CONTROL) VALUES('$var_nro_lote',NOW())";
$row_sql3 = $cnx->prepare($sql3);
$row_sql3->execute();
//$row = $row_sql->fetch(PDO::FETCH_ASSOC);
/*
$sql5 = "SELECT MAX(NRO_LOTE) NRO_LOTE FROM lote";
$row_sql5 = $cnx->prepare($sql2);
$row_sql5->execute();
$row5 = $row_sql5->fetch(PDO::FETCH_ASSOC);*/

$var_lote=$row2['NRO_LOTE'];
?>


<table border="1" cellspacing="1" cellpadding="1">
<thead>
	<tr>
		<th>IP</th>
		<th>DATO 0</th>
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
			echo "</br>"."ERROR EN LINUX : REVISAR LA IP, PUERTO Y LAS CREDENCIALES DE CONEXION ".$var_ip;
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
			//echo print_r($data)."</br>";

			if($var_puerto=='3306')
			{		
				/* CONEXION A LAS BASES DE DATOS */
				try
				{
					$database;
					$username_bd;
					$password_bd;

					$cnx_replica = new PDO( $database, $username_bd, $password_bd );
					$cnx_replica->setAttribute( PDO::ATTR_PERSISTENT, true );
					$cnx_replica->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );

				}catch ( PDOException $e ) {
					do {?>
						
								<tr>
									<td><?PHP echo $var_ip;?></td>
									<td><?PHP echo $e->getFile(); ?></td>
									<td><?PHP echo $e->getLine(); ?></td>
									<td><?PHP echo $e->getMessage(); ?></td>
									<td><?PHP echo $e->getCode(); ?></td>
									<td><?PHP echo get_class($e); ?></td>
								</tr>
					<?PHP } while($e = $e->getPrevious());
				}

				$sql_control="SELECT TABLE_SCHEMA
							,		 TABLE_NAME
							,        IFNULL((SELECT VERSION()),'NN') VERSION_BD
							FROM information_schema.TABLES
							WHERE TABLE_NAME='global_variables'";
				$row_sql_control = $cnx_replica->prepare($sql_control);
				$row_sql_control->execute();
				$row_control = $row_sql_control->fetch(PDO::FETCH_ASSOC);
				
				$row_verision_bd=$row_control['VERSION_BD'];
				$row_schema_control =$row_control['TABLE_SCHEMA'];
				if($row_schema_control=='performance_schema')
				{

					$sql_cnx_actual="SELECT MAX(MAX_CNX) MAX_CNX
					,		 MAX(ACTUAL_CNX) ACTUAL_CNX
					FROM(
					SELECT VARIABLE_VALUE MAX_CNX
					,		 0 ACTUAL_CNX
					FROM performance_schema.global_variables WHERE VARIABLE_NAME='max_connections'
					UNION
					SELECT 0 MAX_CNX
					,		 VARIABLE_VALUE ACTUAL_CNX
					FROM performance_schema.global_status WHERE VARIABLE_NAME='Threads_connected') K";
					$row_sql_cnx_actual = $cnx_replica->prepare($sql_cnx_actual);
					$row_sql_cnx_actual->execute();
					$row_cnx_actual = $row_sql_cnx_actual->fetch(PDO::FETCH_ASSOC);
				}
				else if($row_schema_control=='information_schema')
				{

					$sql_cnx_actual="SELECT MAX(MAX_CNX) MAX_CNX
									,		 MAX(ACTUAL_CNX) ACTUAL_CNX
									FROM(
									SELECT VARIABLE_VALUE MAX_CNX
									,		 0 ACTUAL_CNX
									FROM information_schema.global_variables WHERE VARIABLE_NAME='max_connections'
									UNION
									SELECT 0 MAX_CNX
									,		 VARIABLE_VALUE ACTUAL_CNX
									FROM information_schema.global_status WHERE VARIABLE_NAME='Threads_connected') K";
					$row_sql_cnx_actual = $cnx_replica->prepare($sql_cnx_actual);
					$row_sql_cnx_actual->execute();
					$row_cnx_actual = $row_sql_cnx_actual->fetch(PDO::FETCH_ASSOC);
				}

				$var_cnx_max=$row_cnx_actual['MAX_CNX'];
				$var_cnx_actual=$row_cnx_actual['ACTUAL_CNX']; 

				if(!$data[2])
				{
					$var1 = $data[0];
					$var2 = $data[1];
					$var3 = $data[2];
					?>
							
							<tr> 
								<td><?PHP echo $var_ip; ?></td>
								<td><?PHP echo $row_verision_bd;?></td>
								<td><?PHP echo $var1; ?></td>
								<td><?PHP echo $var2; ?></td>
								<td><?PHP echo $var3; ?></td>
								<td><?PHP echo $var_cnx_max; ?></td>
								<td><?PHP echo $var_cnx_actual; ?></td>
							</tr>
							
				<?PHP
					$cadena = "INSERT INTO motor_espacio (FECHA_CONTROL, PERIODO,VERSION_BD,ID_RUTA, NRO_LOTE, FILESYSTEM, SIZE, USED, AVAILABLE,CAPACITY,MOUNTED)
												VALUES ( NOW(),DATE_FORMAT(NOW(),'%Y%m'),'$row_verision_bd',TRIM('$id_ruta'),'$var_lote',";
					$variable=preg_replace(['/\s+/','/^\s|\s$/'],["','",''],$data[1]);
					$cadena = $cadena."'".$variable."',";
					$cadena = $cadena.")";
					$cadena = str_replace(',)', ');',$cadena);
					//echo "RESULTADO DEL INSERT </br>".$cadena." ".$var_ip."</br>";
					$st = $cnx->prepare($cadena);
					$st->execute();// PARA VER EL ARMADO DEL INSERT, COMENTAR ESTA LINEA Y DESCOMENTAR LA LINEA //echo "RESULTADO DEL INSERT </br>"  
					
					//CERRAMOS CONEXION
					//$cnx=null;
				}
				else
				{
					$var1 = $data[0];
					$var2 = $data[1];
					$var3 = $data[2];
					?>
							<tr>
								<td><?PHP echo $var_ip;?></td>
								<td><?PHP echo $row_verision_bd;?></td>
								<td><?PHP echo $var1;?></td>
								<td><?PHP echo $var2;?></td>
								<td><?PHP echo $var3?></td>
								<td><?PHP echo $var_cnx_max; ?></td>
								<td><?PHP echo $var_cnx_actual; ?></td>
							</tr>
				<?PHP
				
				$cadena = "INSERT INTO motor_espacio (FECHA_CONTROL,  PERIODO,VERSION_BD,ID_RUTA, NRO_LOTE, FILESYSTEM, SIZE, USED, AVAILABLE,CAPACITY,MOUNTED)
											VALUES ( NOW(),DATE_FORMAT(NOW(),'%Y%m'),'$row_verision_bd',TRIM('$id_ruta'),'$var_lote',";
					$variable=preg_replace(['/\s+/','/^\s|\s$/'],["','",''],$data[1]." ".$data[2]);
					$cadena = $cadena."'".$variable."',";
					$cadena = $cadena.")";
					$cadena = str_replace(',)', ');',$cadena);
					//echo "RESULTADO DEL INSERT </br>".$cadena." ".$var_ip."</br>";
					$st = $cnx->prepare($cadena);
					$st->execute(); // PARA VER EL ARMADO DEL INSERT, COMENTAR ESTA LINEA Y DESCOMENTAR LA LINEA //echo "RESULTADO DEL INSERT </br>"  
									
					//CERRAMOS CONEXION
					//$cnx=null;
				}
			}
			else
			{ $var1 = $data[0];
					$var2 = $data[1];
					$var3 = $data[2];
					?>
							<tr>
								<td><?PHP echo $var_ip;?></td>
								<td><?PHP echo $row_verision_bd;?></td>
								<td><?PHP echo $var1;?></td>
								<td><?PHP echo $var2;?></td>
								<td><?PHP echo $var3?></td>
								<td><?PHP echo $var_cnx_max; ?></td>
								<td><?PHP echo $var_cnx_actual; ?></td>
							</tr>
				<?PHP
					$cadena = "INSERT INTO motor_espacio (FECHA_CONTROL, PERIODO,ID_RUTA, NRO_LOTE, FILESYSTEM, SIZE, USED, AVAILABLE,CAPACITY,MOUNTED)
												VALUES ( NOW(),DATE_FORMAT(NOW(),'%Y%m'),TRIM('$id_ruta'),'$var_lote',";
					$variable=preg_replace(['/\s+/','/^\s|\s$/'],["','",''],$data[1]);
					$cadena = $cadena."'".$variable."',";
					$cadena = $cadena.")";
					$cadena = str_replace(',)', ');',$cadena);
					//echo "RESULTADO DEL INSERT </br>".$cadena." ".$var_ip."</br>";
					$st = $cnx->prepare($cadena);
					$st->execute();// PARA VER EL ARMADO DEL INSERT, COMENTAR ESTA LINEA Y DESCOMENTAR LA LINEA //echo "RESULTADO DEL INSERT </br>"  
					
					//CERRAMOS CONEXION
					//$cnx=null;
			}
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
<meta http-equiv="refresh" content="300">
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
	