<?PHP 
include_once('Cnx/config.php');
include_once('Cnx/Cnx.php');
include_once('Lin/Net/SSH2.php');

include_once('Email/Email2.php');

//$num_rows = count($row);

$sql = "SELECT b.ID_BD
        ,      b.ID_BD_TIPO
		,	   r.ID_RUTA
	    ,      b.IP
	    ,      r.MOUNTED
		,	   b.PUERTO
	    ,      b.USER_SO
	    ,      b.PASS_SO
	    ,	   b.USER_BD
	    ,	   b.PASS_BD
	    FROM BD b JOIN ruta r ON b.ID_BD = r.ID_BD";
$row_sql = $cnx->prepare($sql);
$row_sql->execute();
$row = $row_sql->fetch(PDO::FETCH_ASSOC);

$sql2 = "SELECT IFNULL(MAX(NRO_LOTE),0) NRO_LOTE FROM lote";
$row_sql2 = $cnx->prepare($sql2);
$row_sql2->execute();
$row2 = $row_sql2->fetch(PDO::FETCH_ASSOC);


$sql5 = "SELECT MAX(NRO_LOTE) NRO_LOTE FROM lote";
$row_sql5 = $cnx->prepare($sql2);
$row_sql5->execute();
$row5 = $row_sql5->fetch(PDO::FETCH_ASSOC);

$var_lote=$row5['NRO_LOTE'];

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
	
			//echo $ssh->exec('pwd');
			$var_consulta = $ssh->exec($var_comando);
			$cadena = preg_replace('/\+/', ' ', $var_consulta); //remplaza todos los espacion de la cadena
			preg_match_all('/[[:print:]]+/', $cadena , $resultado_array); //convierte a array
			//echo print_r($resultado_array);
			$cadena = $resultado_array;
			$data=[]; //DATOS
			array_walk_recursive($cadena, function($k){global $data; $data[]=$k;});
			$keys = array_keys($data); //CABECERA
			//echo print_r($data);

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
					
					<table>
						<tbody>
							<tr>
								<td><?PHP echo $var_host;?></td>
								<td><?PHP echo $e->getFile(); ?></td>
								<td><?PHP echo $e->getLine(); ?></td>
								<td><?PHP echo $e->getMessage(); ?></td>
								<td><?PHP echo $e->getCode(); ?></td>
								<td><?PHP echo get_class($e); ?></td>
							</tr>
						</tbody>
					</table>
				<?PHP } while($e = $e->getPrevious());
			}

			
			$sql_cnx_actual="SELECT (SELECT @@max_connections) MAX_CNX
							,      COUNT(USER) ACTUAL_CNX
							,		 (COUNT(USER) / (SELECT @@max_connections))*100 PORCENTAJE_CNX
							FROM information_schema.PROCESSLIST";
			$row_sql_cnx_actual = $cnx_replica->prepare($sql_cnx_actual);
			$row_sql_cnx_actual->execute();
			$row_cnx_actual = $row_sql_cnx_actual->fetch(PDO::FETCH_ASSOC);

			$var_cnx_max=$row_cnx_actual['MAX_CNX'];
			$var_cnx_actual=$row_cnx_actual['ACTUAL_CNX'];
			$var_cnx_porcentaje=$row_cnx_actual['PORCENTAJE_CNX'];

			if(!$data[2])
			{?>

				<table border="1" cellspacing="1" cellpadding="1">
					<!--<thead>
						<tr>
							<th>IP</th>
							<th>DATO 0</th>
							<th>DATO 1</th>
							<th>DATO 2</th>
						</tr>
					</thead>-->
					<tbody>
						<tr>
							<td><?PHP echo $var_ip; ?></td>
							<td><?PHP echo $var_cnx_max; ?></td>
							<td><?PHP echo $var_cnx_actual; ?></td>
						</tr>
					</tbody>
				</table>
			<?PHP
				$cadena = "INSERT INTO motor_cnx (FECHA_CONTROL, CNX_MAX, CNX_ACTUAL, CNX_PORCENTAJE ,PERIODO,ID_RUTA, NRO_LOTE)
				                              VALUES ( NOW(),'$var_cnx_max','$var_cnx_actual','$var_cnx_porcentaje',DATE_FORMAT(NOW(),'%Y%m'),TRIM('$id_ruta'),$var_lote,";
				/*$variable=preg_replace(['/\s+/','/^\s|\s$/'],["','",''],$data[1]);
				$cadena = $cadena."'".$variable."',";*/
				$cadena = $cadena.")";
				$cadena = str_replace(',)', ');',$cadena);
				//echo "RESULTADO DEL INSERT </br>".$cadena."</br>";
				$st = $cnx->prepare($cadena);
				$st->execute();// PARA VER EL ARMADO DEL INSERT, COMENTAR ESTA LINEA Y DESCOMENTAR LA LINEA //echo "RESULTADO DEL INSERT </br>"  
			}
			else
			{?>
				
				<table border="1" cellspacing="1" cellpadding="1">
					<tbody>
						<tr>
							<td><?PHP echo $var_ip;?></td>
							<td><?PHP echo $var_cnx_max; ?></td>
							<td><?PHP echo $var_cnx_actual; ?></td>
						</tr>
					</tbody>
				</table>
			<?PHP
			
			$cadena = "INSERT INTO motor_cnx (FECHA_CONTROL, CNX_MAX, CNX_ACTUAL, PERIODO,ID_RUTA)
										  VALUES ( NOW(),'$var_cnx_max','$var_cnx_actual',DATE_FORMAT(NOW(),'%Y%m'),TRIM('$id_ruta'),";
				/*$variable=preg_replace(['/\s+/','/^\s|\s$/'],["','",''],$data[1]." ".$data[2]);
				$cadena = $cadena."'".$variable."',";*/
				$cadena = $cadena.")";
				$cadena = str_replace(',)', ');',$cadena);
				//echo "RESULTADO DEL INSERT </br>".$cadena."</br>";
				$st = $cnx->prepare($cadena);
				$st->execute(); // PARA VER EL ARMADO DEL INSERT, COMENTAR ESTA LINEA Y DESCOMENTAR LA LINEA //echo "RESULTADO DEL INSERT </br>"  
			}
			
			$sql0="SELECT ID
					,	  USER
					,	  HOST
					,	  DB
					,	  COMMAND
					,	  TIME
					,	  STATE
					,	  INFO
					FROM INFORMATION_SCHEMA.PROCESSLIST";
			$st0 = $cnx_replica->prepare($sql0);
			$st0->execute();
			$row_st0 = $st0->fetch(PDO::FETCH_ASSOC);
			
			do{
				$st0_id=$row_st0['ID'];
				$st0_user=$row_st0['USER'];
				$st0_host=$row_st0['HOST'];
				$st0_db=$row_st0['DB'];
				$st0_command=$row_st0['COMMAND'];
				$st0_time=$row_st0['TIME'];
				$st0_state=$row_st0['STATE'];
				$st0_info=$row_st0['INFO'];
	
				$sql1="INSERT INTO lista_procesos ( FECHA_REGISTRO
													, FECHA
													, PERIODO
													, ANIO
													, MES
													, DIA
												    , TIEMPO
													, HORA
													, MINUTO	
													, ID
													, USER
													, HOST
													, DB
													, COMMAND
													, TIME
													, STATE
													, INFO
													, NRO_LOTE
													, ID_BD)
											VALUES ( SYSDATE()
											       , DATE(SYSDATE())
											       , DATE_FORMAT(SYSDATE(),'%Y%m')
											       , YEAR(SYSDATE())
											       , MONTH(SYSDATE())
											       , DAY(SYSDATE())
											       , TIME(SYSDATE())
												   , HOUR(SYSDATE())
												   , MINUTE(SYSDATE())
													, '$st0_id'
													, '$st0_user'
													, '$st0_host'
													, '$st0_db'
													, '$st0_command'
													, '$st0_time'
													, '$st0_state'
													, '$st0_info'
													, '$var_lote'
													, '$id_bd')";
					
				try
				{
					$st1 = $cnx->prepare($sql1);
					$st1->execute();
	
				}catch ( PDOException $e ) {
					do {?>
						
						<table border="1" cellspacing="1" cellpadding="1">
							<tbody>
								<tr>
									<td><?PHP echo $var_host;?></td>
									<td><?PHP echo $e->getFile(); ?></td>
									<td><?PHP echo $e->getLine(); ?></td>
									<td><?PHP echo $e->getMessage(); ?></td>
									<td><?PHP echo $e->getCode(); ?></td>
									<td><?PHP echo get_class($e); ?></td>
								</tr>
							</tbody>
						</table>
					<?PHP } while($e = $e->getPrevious());
				}
			}while($row_st0 = $st0->fetch(PDO::FETCH_ASSOC));

			

	}catch (Exception $e) {
		do {
			echo $var_ip." <\br>";
			printf("%s:%d %s (%d) [%s]\n", $e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), get_class($e));
			//log_error($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), get_class($e),$id_bd);
		} while($e = $e->getPrevious());
	}

		
	

}while($row = $row_sql->fetch(PDO::FETCH_ASSOC));

?>

<!DOCTYPE html>
<!--REFRESCA LA PANTALLA CADA 300 SEGUNDOS equivale a 5 minutos-->
<meta http-equiv="Refresh" content="90">
<meta http-equiv='cache-control' content='no-cache'>
<html>
<!-- <head> Cabecera.php -->
<?PHP //Cabeza1($var_titulo); ?>
<?PHP 
	date_default_timezone_set('America/La_Paz');
	echo "MOTOR MYSQLMON HORA ".date("Y-m-d H:i:s");
	flush();
?>
<!-- Fin <head> Cabecera.php -->
<body>
</body>
	
</html>
	