<?PHP 
include_once('../Cnx/config.php');
include_once('../Cnx/Cnx.php');
include_once('../Lin/Net/SSH2.php');
include_once('../Math/BigInteger.php');
include_once('../Crypt/Random.php');
include_once('../Crypt/Hash.php');
include_once('../Crypt/Base.php');
include_once('../Crypt/RC4.php');
include_once('../Crypt/Rijndael.php');
include_once('../Crypt/Twofish.php');
include_once('../Crypt/Blowfish.php');
include_once('../Crypt/TripleDES.php');
require_once('../Funciones/Encriptado.php');

date_default_timezone_set('America/La_Paz');
echo "<h2>MOTOR MYSQLMON HORA ".date("Y-m-d H:i:s")."</h2>";
// flush the buffer
flush();

//include_once('../Email/Email2.php');

//$num_rows = count($row);

$sql = "SELECT b.ID_BD
		,	   b.NOMBRE_BD
        ,	   r.ID_RUTA
        ,      b.IP
        ,      r.MOUNTED
        ,	   b.PUERTO
        ,      b.USER_SO
        ,      b.PASS_SO
        ,	   b.USER_BD
        ,	   b.PASS_BD
        , 	   b.CADENA
		,      b.PASSWORD_BD
		,      b.PASSWORD_SO
		,      ifnull( c.ESTADO_REPLICA_CANAL,'NO') ESTADO_REPLICA_CANAL
        FROM bd b JOIN ruta r ON b.ID_BD = r.ID_BD
        		  LEFT JOIN bd_replica_canal c ON b.ID_BD =c.ID_BD
		WHERE b.IP IN ('10.45.49.219'
		              ,'10.45.49.220'
					  ,'10.45.49.222'
					  ,'10.45.49.223'
					  ,'10.45.49.228'
					  ,'10.45.49.229'
					  ,'10.45.5.10'
					  ,'10.45.5.11'
					  ,'10.45.5.20'
		              ,'10.45.60.16'
					  ,'10.45.60.17'
		              ,'10.40.20.166'
					  ,'10.40.20.167','10.45.48.101','10.45.48.102','10.49.3.201','10.45.2.110','10.45.2.111','10.45.2.114','10.49.3.51')
		-- WHERE b.IP IN ('10.45.49.219','10.45.49.220','10.45.49.222','10.45.49.223','10.45.49.228','10.45.49.229','10.45.5.10','10.45.5.11','10.45.5.20'
		--              ,'10.40.20.166','10.40.20.167','10.45.48.101','10.45.48.102','10.49.3.201')
		-- WHERE b.IP IN ('10.45.49.219','10.45.49.220','10.45.49.222','10.45.49.223','10.45.49.228','10.45.49.229','10.45.5.10','10.45.5.11','10.45.5.20'
		-- ,'10.40.20.166','10.40.20.167','10.45.48.101','10.45.48.102','10.49.3.201')
		ORDER BY b.IP";
$row_sql = $cnx->prepare($sql);
$row_sql->execute();
$row = $row_sql->fetch(PDO::FETCH_ASSOC);

$var_lote=$row2['NRO_LOTE'];
?>
	<table border="1" cellspacing="1" cellpadding="1">
		<thead>
			<th>IP</th>
			<th>BD</th>
			<th>Slave_IO_Running</th>
			<th>Slave_SQL_Running</th>
			<th>Seconds_Behind_Master</th>
			<th>Last_IO_Errno</th>
			<th>Last_IO_Error</th>
			<th>Last_SQL_Errno</th>
			<th>Last_SQL_Error</th>
			<th>Last_IO_Error_Timestamp</th>
			<th>Last_SQL_Error_Timestamp</th>
		</thead>
<?PHP
do{
	$id_bd=$row['ID_BD'];
	$nombre_bd=$row['NOMBRE_BD'];
	$id_ruta=$row['ID_RUTA'];
	$var_ip=$row['IP'];
	$var_path=$row['MOUNTED'];
	$var_puerto=$row['PUERTO'];
	$username=$row['USER_SO'];
	$password=$row['PASS_SO'];
	$username_bd=TRIM($row['USER_BD']);
	$password_bd=TRIM($row['PASS_BD']);
	$estado_replica_canal=$row['ESTADO_REPLICA_CANAL'];
	//$password_bd=TRIM(decrypt($row['PASSWORD_BD']));
	//$password_bd=TRIM(hash('sha256', $row['PASS_BD']));
	$database="mysql:host=".$var_ip.";port=".$var_puerto.";dbname=mysql";

	$var_comando = $row['CADENA'].' -u'.$username_bd.' -p'.$password_bd.' -Bse "show slave status\G" |  grep -E "Slave_SQL_Running:|Last_SQL_Error:|Last_SQL_Errno:|Last_SQL_Error_Timestamp:|Slave_IO_Running:|Last_IO_Errno:|Last_IO_Error:|Last_IO_Error_Timestamp:|Seconds_Behind_Master:"';
	$var_levantar_replica = $row['CADENA'].' -u'.$username_bd.' -p'.$password_bd.' -e "stop slave; set global SQL_SLAVE_SKIP_COUNTER = 1; start slave;"';
	$var_levantar_replica_canal = $row['CADENA'].' -u'.$username_bd.' -p'.$password_bd.' -e "STOP SLAVE FOR CHANNEL \'master23\'; SET GLOBAL sql_slave_skip_counter = 1;START SLAVE FOR CHANNEL \'master23\';"';

	// LINUX
	$ssh = new Net_SSH2($var_ip);
	try{
		if (!$ssh->login($username,$password)) {
			echo "ERROR DE CONEXION A LINEA DE COMANDO LINUX , IP: ".$var_ip;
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
			//echo implode(',',$data)."</br>";
			//IMPRIMR LA CADENA CON foreach
			/*foreach ( $data as $key => $value )
			{
				"$key=$value<br />";
			}*/
			// echo $var_ip;
			//echo "control_Slave_IO_Running 4= ".(int)$var_Last_IO_Errno = str_replace('Last_IO_Errno:','',$data[4])." </br> ";
		    //echo "control_Slave_SQL_Running 6= ".(int)$var_Last_SQL_Errno = str_replace('Last_SQL_Errno:','',$data[6])." </br> ";
			
			
				$var_Slave_IO_Running= trim(str_replace('Slave_IO_Running:','',trim($data[1])));
				$var_Slave_SQL_Running = trim(str_replace('Slave_SQL_Running:','',$data[2]));
				$var_Seconds_Behind_Master = intval(str_replace('Seconds_Behind_Master:','',trim($data[3])));
				$var_Last_IO_Errno = intval(str_replace('Last_IO_Errno:','',trim($data[4])));
				$var_Last_IO_Error = str_replace('\'','',str_replace('Last_IO_Error:','',trim($data[5])));
				$var_Last_SQL_Errno = intval(str_replace('Last_SQL_Errno:','',trim($data[6])));
				$var_Last_SQL_Error = str_replace('\'','',str_replace('Last_SQL_Error:','',trim($data[7])));
				$var_Last_IO_Error_Timestamp = str_replace('Last_IO_Error_Timestamp:','',trim($data[8]));
				$var_Last_SQL_Error_Timestamp = str_replace('Last_SQL_Error_Timestamp:','',trim($data[9]));

			

			/*echo "data[4]= ". $var4 = $data[4]."</br>";
			echo "data[6]= ". $var6 = $data[6]."</br>";

			echo "data[4]= ". $var4 = str_replace('Last_IO_Errno:',' ',$data[4])."</br>";
			echo "data[6]= ". $var6 = str_replace('Last_SQL_Errno:',' ',$data[6])."</br>";*/

			$var_cero=0;

			
			//if($var_Slave_SQL_Running!='Yes' || $var_Seconds_Behind_Master == 'NULL' || $var_Last_IO_Errno > $var_cero || $var_Last_SQL_Errno > $var_cero) //(int) CONVIERTE EN ENTERO AL CARACTER
			if($var_Slave_SQL_Running!='Yes' || $var_Last_IO_Errno > $var_cero || $var_Last_SQL_Errno > $var_cero) //(int) CONVIERTE EN ENTERO AL CARACTER
			//if($var_Last_IO_Errno > $var_cero || $var_Last_SQL_Errno > $var_cero) //(int) CONVIERTE EN ENTERO AL CARACTER
			{
				
				/*echo "data[1]= ". $var1 = $data[1]."</br>";
				echo "data[2]= ". $var2 = $data[2]."</br>";
				echo "data[3]= ". $var3 = $data[3]."</br>";
				echo "data[4]= ". $var4 = $data[4]."</br>";
				echo "data[5]= ". $var5 = $data[5]."</br>";
				echo "data[6]= ". $var6 = $data[6]."</br>";
				echo "data[7]= ". $var7 = $data[7]."</br>";
				echo "data[8]= ". $var8 = $data[8]."</br>";
				echo "data[9]= ". $var9 = $data[9]."</br>";*/

				/*$var_Slave_IO_Running= str_replace('Slave_IO_Running:','',$data[1]);
				$var_Slave_SQL_Running = str_replace('Slave_SQL_Running:','',$data[2]);
				$var_Seconds_Behind_Master = str_replace('Seconds_Behind_Master:','',$data[3]);
				$var_Last_IO_Errno = str_replace('Last_IO_Errno:','',$data[4]);
				$var_Last_IO_Error = str_replace('\'','',str_replace('Last_IO_Error:','',$data[5]));
				$var_Last_SQL_Errno = str_replace('Last_SQL_Errno:','',$data[6]);
				$var_Last_SQL_Error = str_replace('\'','',str_replace('Last_SQL_Error:','',$data[7]));
				$var_Last_IO_Error_Timestamp = str_replace('Last_IO_Error_Timestamp:','',$data[8]);
				$var_Last_SQL_Error_Timestamp = str_replace('Last_SQL_Error_Timestamp:','',$data[9]);*/
				?>
					<tbody>
						<tr>
							<td><?PHP echo $var_ip;?></td>
							<td><?PHP echo $nombre_bd;?></td>
							<td><?PHP echo trim($var_Slave_IO_Running)?></td>
							<td><?PHP echo $var_Slave_SQL_Running?></td>
							<td><?PHP echo $var_Seconds_Behind_Master?></td>
							<td><?PHP echo $var_Last_IO_Errno?></td>
							<td><?PHP echo $var_Last_IO_Error?></td>
							<td><?PHP echo $var_Last_SQL_Errno?></td>
							<td><?PHP echo $var_Last_SQL_Error?></td>
							<td><?PHP echo $var_Last_IO_Error_Timestamp?></td>
							<td><?PHP echo $var_Last_SQL_Error_Timestamp?></td>
						</tr>
					</tbody>
				
				<?PHP


				$cadena = "INSERT INTO replica ( FECHA_REGISTRO
												, ID_BD
												, SLAVE_SQL_RUNNING
												, LAST_SQL_ERRNO
												, LAST_SQL_ERROR
												, LAST_SQL_ERROR_TIMESTAMP
												, SLAVE_IO_RUNNING
												, LAST_IO_ERRNO
												, LAST_IO_ERROR
												, LAST_IO_ERROR_TIMESTAMP
												)
												VALUES ( NOW()
												,TRIM('$id_bd')
												,TRIM('$var_Slave_SQL_Running')
												,TRIM('$var_Last_SQL_Errno')
												,TRIM('$var_Last_SQL_Error')
												,TRIM('$var_Last_SQL_Error_Timestamp')
												,TRIM('$var_Slave_IO_Running')
												,TRIM('$var_Last_IO_Errno')
												,TRIM('$var_Last_IO_Error')
												,TRIM('$var_Last_IO_Error_Timestamp'))";
				$st = $cnx->prepare($cadena);
				//echo "RESULTADO DEL INSERT </br>".$cadena."</br>";
				$st->execute(); // PARA VER EL ARMADO DEL INSERT, COMENTAR ESTA LINEA Y DESCOMENTAR LA LINEA //echo "RESULTADO DEL INSERT </br>"  
				if($estado_replica_canal=='SI')
				{
					$var_linux_levanta_replica_canal = $ssh->exec($var_levantar_replica_canal);
					
				}
				else
				{
					$var_linux_levanta_replica = $ssh->exec($var_levantar_replica);
				}
				// echo $ssh->exec('pwd');
				echo "</br>";
				echo "AQUI PROBLEMA "."</br>"; 
				echo "LEVANTAR REPLICA......123";
				
				//CERRAMOS CONEXION
				//$cnx=null;
			}
		/*	else if($var_ip='10.49.3.51' and ($var_Slave_SQL_Running!='Yes' || $var_Last_IO_Errno > $var_cero || $var_Last_SQL_Errno > $var_cero))
			{
				
				/*echo "data[1]= ". $var1 = $data[1]."</br>";
				echo "data[2]= ". $var2 = $data[2]."</br>";
				echo "data[3]= ". $var3 = $data[3]."</br>";
				echo "data[4]= ". $var4 = $data[4]."</br>";
				echo "data[5]= ". $var5 = $data[5]."</br>";
				echo "data[6]= ". $var6 = $data[6]."</br>";
				echo "data[7]= ". $var7 = $data[7]."</br>";
				echo "data[8]= ". $var8 = $data[8]."</br>";
				echo "data[9]= ". $var9 = $data[9]."</br>";*/

				/*$var_Slave_IO_Running= str_replace('Slave_IO_Running:','',$data[1]);
				$var_Slave_SQL_Running = str_replace('Slave_SQL_Running:','',$data[2]);
				$var_Seconds_Behind_Master = str_replace('Seconds_Behind_Master:','',$data[3]);
				$var_Last_IO_Errno = str_replace('Last_IO_Errno:','',$data[4]);
				$var_Last_IO_Error = str_replace('\'','',str_replace('Last_IO_Error:','',$data[5]));
				$var_Last_SQL_Errno = str_replace('Last_SQL_Errno:','',$data[6]);
				$var_Last_SQL_Error = str_replace('\'','',str_replace('Last_SQL_Error:','',$data[7]));
				$var_Last_IO_Error_Timestamp = str_replace('Last_IO_Error_Timestamp:','',$data[8]);
				$var_Last_SQL_Error_Timestamp = str_replace('Last_SQL_Error_Timestamp:','',$data[9]);
				?>
					<tbody>
						<tr>
							<td><?PHP echo $var_ip;?></td>
							<td><?PHP echo $nombre_bd;?></td>
							<td><?PHP echo trim($var_Slave_IO_Running)?></td>
							<td><?PHP echo $var_Slave_SQL_Running?></td>
							<td><?PHP echo $var_Seconds_Behind_Master?></td>
							<td><?PHP echo $var_Last_IO_Errno?></td>
							<td><?PHP echo $var_Last_IO_Error?></td>
							<td><?PHP echo $var_Last_SQL_Errno?></td>
							<td><?PHP echo $var_Last_SQL_Error?></td>
							<td><?PHP echo $var_Last_IO_Error_Timestamp?></td>
							<td><?PHP echo $var_Last_SQL_Error_Timestamp?></td>
						</tr>
					</tbody>
				
				<?PHP


				$cadena = "INSERT INTO replica ( FECHA_REGISTRO
												, ID_BD
												, SLAVE_SQL_RUNNING
												, LAST_SQL_ERRNO
												, LAST_SQL_ERROR
												, LAST_SQL_ERROR_TIMESTAMP
												, SLAVE_IO_RUNNING
												, LAST_IO_ERRNO
												, LAST_IO_ERROR
												, LAST_IO_ERROR_TIMESTAMP
												)
												VALUES ( NOW()
												,TRIM('$id_bd')
												,TRIM('$var_Slave_SQL_Running')
												,TRIM('$var_Last_SQL_Errno')
												,TRIM('$var_Last_SQL_Error')
												,TRIM('$var_Last_SQL_Error_Timestamp')
												,TRIM('$var_Slave_IO_Running')
												,TRIM('$var_Last_IO_Errno')
												,TRIM('$var_Last_IO_Error')
												,TRIM('$var_Last_IO_Error_Timestamp'))";
				$st = $cnx->prepare($cadena);
				//echo "RESULTADO DEL INSERT </br>".$cadena."</br>";
				$st->execute(); // PARA VER EL ARMADO DEL INSERT, COMENTAR ESTA LINEA Y DESCOMENTAR LA LINEA //echo "RESULTADO DEL INSERT </br>"  
				$var_linux_levanta_replica = $ssh->exec($var_levantar_replica_canal);
				
				// echo $ssh->exec('pwd');
				echo "</br>";
				echo "AQUI PROBLEMA "."</br>"; 
				echo "LEVANTAR REPLICA......123";
				
				//CERRAMOS CONEXION
				//$cnx=null;
				
			}*/
			else
			{	
				
				/*echo "ELSE var_Last_IO_Errno =".$var_Last_IO_Errno."</br>";
				echo "ELSE var_Last_SQL_Errno =".$var_Last_SQL_Errno."</br>";
				echo "data[1]= ". $var1 = $data[1]."</br>";
				echo "data[2]= ". $var2 = $data[2]."</br>";
				echo "data[3]= ". $var3 = $data[3]."</br>";
				echo "data[4]= ". $var4 = $data[4]."</br>";
				echo "data[5]= ". $var5 = $data[5]."</br>";
				echo "data[6]= ". $var6 = $data[6]."</br>";
				echo "data[7]= ". $var7 = $data[7]."</br>";
				echo "data[8]= ". $var8 = $data[8]."</br>";
				echo "data[9]= ". $var9 = $data[9]."</br>";*/

				 /*$var_Slave_IO_Running= str_replace('Slave_IO_Running:','',$data[1]);
				 $var_Slave_SQL_Running = str_replace('Slave_SQL_Running:','',$data[2]);
				 $var_Seconds_Behind_Master = str_replace('Seconds_Behind_Master:','',$data[3]);
				 $var_Last_IO_Errno = str_replace('Last_IO_Errno:','',$data[4]);
				 $var_Last_IO_Error = str_replace('\'','',str_replace('Last_IO_Error:','',$data[5]));
				 $var_Last_SQL_Errno = str_replace('Last_SQL_Errno:','',$data[6]);
				 $var_Last_SQL_Error = str_replace('\'','',str_replace('Last_SQL_Error:','',$data[7]));
				 $var_Last_IO_Error_Timestamp = str_replace('Last_IO_Error_Timestamp:','',$data[8]);
				 $var_Last_SQL_Error_Timestamp = str_replace('Last_SQL_Error_Timestamp:','',$data[9]);*/
				?>
				
				<!--<table border="1" cellspacing="1" cellpadding="1">
					<thead>
						<th>IP</th>
						<th>Slave_IO_Running</th>
						<th>Slave_SQL_Running</th>
						<th>Seconds_Behind_Master</th>
						<th>Last_IO_Errno</th>
						<th>Last_IO_Error</th>
						<th>Last_SQL_Errno</th>
						<th>Last_SQL_Error</th>
						<th>Last_IO_Error_Timestamp</th>
						<th>Last_SQL_Error_Timestamp</th>
					</thead>-->
					<tbody>
						<tr>
							<td><?PHP echo $var_ip;?></td>
							<td><?PHP echo $nombre_bd;?></td>
							<td><?PHP echo $var_Slave_IO_Running?></td>
							<td><?PHP echo $var_Slave_SQL_Running?></td>
							<td><?PHP echo $var_Seconds_Behind_Master?></td>
							<td><?PHP echo $var_Last_IO_Errno?></td>
							<td><?PHP echo $var_Last_IO_Error?></td>
							<td><?PHP echo $var_Last_SQL_Errno?></td>
							<td><?PHP echo $var_Last_SQL_Error?></td>
							<td><?PHP echo $var_Last_IO_Error_Timestamp?></td>
							<td><?PHP echo $var_Last_SQL_Error_Timestamp?></td>
						</tr>
					</tbody>
				<?PHP
				
					$cadena = "INSERT INTO replica ( FECHA_REGISTRO
													, ID_BD
													, SLAVE_SQL_RUNNING
													, LAST_SQL_ERRNO
													, LAST_SQL_ERROR
													, LAST_SQL_ERROR_TIMESTAMP
													, SLAVE_IO_RUNNING
													, LAST_IO_ERRNO
													, LAST_IO_ERROR
													, LAST_IO_ERROR_TIMESTAMP
													)
													VALUES ( NOW()
													,TRIM('$id_bd')
													,TRIM('$var_Slave_SQL_Running')
													,TRIM('$var_Last_SQL_Errno')
													,TRIM('$var_Last_SQL_Error')
													,TRIM('$var_Last_SQL_Error_Timestamp')
													,TRIM('$var_Slave_IO_Running')
													,TRIM('$var_Last_IO_Errno')
													,TRIM('$var_Last_IO_Error')
													,TRIM('$var_Last_IO_Error_Timestamp'))";
					$st = $cnx->prepare($cadena);
					//echo "RESULTADO DEL INSERT </br>".$cadena."</br>";
					$st->execute(); // PARA VER EL ARMADO DEL INSERT, COMENTAR ESTA LINEA Y DESCOMENTAR LA LINEA //echo "RESULTADO DEL INSERT </br>"  
					// echo "ESTE ES EL ELSE "."</br>";	
					//CERRAMOS CONEXION
					//$cnx=null;
				//$var_linux_levanta_replica = $ssh->exec($var_levantar_replica);
			}
		}
	}catch (Exception $e) { ?>
		</table>
		</br>
		<table border="1" cellspacing="1" cellpadding="1">
			<thead>
				<th>IP</th>
				<th>ARCHIVO</th>
				<th>NRO LINEA</th>
				<th>MENSAJE</th>
				<th>CODIGO</th>
				<th>GET CLASS</th>
			</thead>
					
				<?PHP do { ?>
					<tbody>
						<tr>
							<td><?PHP echo $var_ip ?></td>
							<td><?PHP echo $e->getFile() ?></td>
							<td><?PHP echo $e->getLine() ?></td>
							<td><?PHP echo $e->getMessage() ?></td>
							<td><?PHP echo $e->getCode() ?></td>
							<td><?PHP echo get_class($e) ?></td>
						</tr>
					</tbody>

		<?PHP } while($e = $e->getPrevious()); ?>
		
		</table>

	<?PHP }
}while($row = $row_sql->fetch(PDO::FETCH_ASSOC));

//CERRAMOS CONEXION
$cnx=null;


?>

</table>
<!DOCTYPE html>
<!--REFRESCA LA PANTALLA CADA 300 SEGUNDOS equivale a 5 minutos-->
<meta http-equiv="refresh" content="30">
<meta http-equiv='cache-control' content='no-cache'>
<html>
<!-- <head> Cabecera.php -->
<?PHP //Cabeza1($var_titulo); ?>
<?PHP 
	/*date_default_timezone_set('America/La_Paz');
	echo "MOTOR MYSQLMON HORA ".date("Y-m-d H:i:s");
	// flush the buffer
	flush();*/
?>
<!-- Fin <head> Cabecera.php -->

<body>
</body>
	
</html>
	