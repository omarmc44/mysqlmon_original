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
        FROM bd b JOIN ruta r ON b.ID_BD = r.ID_BD
		WHERE b.IP IN ('10.45.49.216','10.45.49.217','10.49.3.200')
        ORDER BY b.IP";
		//WHERE b.ID_BD_TIPO=1";
$row_sql = $cnx->prepare($sql);
$row_sql->execute();
$row = $row_sql->fetch(PDO::FETCH_ASSOC);

$var_lote=$row2['NRO_LOTE'];
?>
	<table border="1" cellspacing="1" cellpadding="1">
		<thead>
			<th>IP</th>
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
	$id_ruta=$row['ID_RUTA'];
	$var_ip=$row['IP'];
	$var_path=$row['MOUNTED'];
	$var_puerto=$row['PUERTO'];
	$username=$row['USER_SO'];
	//$password=$row['PASS_SO'];
	$password=decrypt($row['PASSWORD_SO']);
	//echo "Texto descifrado: " . $password1 . "\n";
	$username_bd=TRIM($row['USER_BD']);
	//$password_bd=TRIM($row['PASS_BD']);
	$password_bd=TRIM(decrypt($row['PASSWORD_BD']));
	//echo "Texto descifrado: " . $password_bd . "\n";
	//$password_bd=TRIM(hash('sha256', $row['PASS_BD']));
	$database="mysql:host=".$var_ip.";port=".$var_puerto.";dbname=mysql";

	$var_comando = $row['CADENA'].' -u'.$username_bd.' -p'.$password_bd.' -Bse "show slave status\G" |  grep -E "Slave_SQL_Running:|Last_SQL_Error:|Last_SQL_Errno:|Last_SQL_Error_Timestamp:|Slave_IO_Running:|Last_IO_Errno:|Last_IO_Error:|Last_IO_Error_Timestamp:|Seconds_Behind_Master:"';
	$var_levantar_replica = $row['CADENA'].' -u'.$username_bd.' -p'.$password_bd.' -e "stop slave; set global SQL_SLAVE_SKIP_COUNTER = 1; start slave;"';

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
			
			
				$var_Slave_SQL_Running = trim(str_replace('Slave_SQL_Running:','',$data[1]));
				$var_Seconds_Behind_Master = intval(str_replace('Seconds_Behind_Master:','',trim($data[2])));
				$var_Last_IO_Errno = intval(str_replace('Last_IO_Errno:','',trim($data[3])));
				$var_Last_IO_Error = str_replace('\'','',str_replace('Last_IO_Error:','',trim($data[4])));
				$var_Last_SQL_Errno = intval(str_replace('Last_SQL_Errno:','',trim($data[5])));
				$var_Last_SQL_Error = str_replace('\'','',str_replace('Last_SQL_Error:','',trim($data[6])));
				$var_Last_IO_Error_Timestamp = str_replace('Last_IO_Error_Timestamp:','',trim($data[7]));
				$var_Last_SQL_Error_Timestamp = str_replace('Last_SQL_Error_Timestamp:','',trim($data[8]));

			

			/*echo "data[4]= ". $var4 = $data[4]."</br>";
			echo "data[6]= ". $var6 = $data[6]."</br>";

			echo "data[4]= ". $var4 = str_replace('Last_IO_Errno:',' ',$data[4])."</br>";
			echo "data[6]= ". $var6 = str_replace('Last_SQL_Errno:',' ',$data[6])."</br>";*/

			$var_cero=0;

			
			//if($var_Slave_SQL_Running!='Yes' || $var_Seconds_Behind_Master == 'NULL' || $var_Last_IO_Errno > $var_cero || $var_Last_SQL_Errno > $var_cero) //(int) CONVERTE EN ENTERO AL CARACTER
			if($var_Slave_SQL_Running!='Yes' || $var_Last_IO_Errno > $var_cero || $var_Last_SQL_Errno > $var_cero) //(int) CONVERTE EN ENTERO AL CARACTER
			//if($var_Last_IO_Errno > $var_cero || $var_Last_SQL_Errno > $var_cero) //(int) CONVERTE EN ENTERO AL CARACTER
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
			$var_linux_levanta_replica = $ssh->exec($var_levantar_replica);
			
			// echo $ssh->exec('pwd');
			echo "</br>";
			echo "AQUI PROBLEMA "."</br>"; 
			echo "LEVANTAR REPLICA......123";
			
			//CERRAMOS CONEXION
			//$cnx=null;
			}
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
	 <style>
        /* Fondo nevado animado 
        body {
            background: linear-gradient(180deg, #87CEEB 0%, #98D8E8 50%, #E0F6FF 100%);
            position: relative;
            overflow-x: hidden;
        }*/

        /* Copos de nieve */
        .snowflake {
            position: absolute;
            color: #fff;
            font-size: 20px;
            animation: snowfall linear infinite;
            pointer-events: none;
        }

        @keyframes snowfall {
            0% { transform: translateY(-100vh) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(360deg); opacity: 0; }
        }

        /* Luces navideñas parpadeantes (barra superior) */
        .christmas-lights {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 40px;
            background: #000;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-around;
        }

        .light {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            animation: twinkle 1.5s infinite;
        }

        .light:nth-child(1) { background: #FF0000; animation-delay: 0s; }
        .light:nth-child(2) { background: #00FF00; animation-delay: 0.2s; }
        .light:nth-child(3) { background: #0000FF; animation-delay: 0.4s; }
        .light:nth-child(4) { background: #FFFF00; animation-delay: 0.6s; }
        .light:nth-child(5) { background: #FF00FF; animation-delay: 0.8s; }

        @keyframes twinkle {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.3; transform: scale(1.2); }
        }

        /* Árbol de Navidad flotante (esquina) */
        .christmas-tree {
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 40px;
            color: #228B22;
            animation: sway 3s ease-in-out infinite;
            z-index: 999;
        }

        @keyframes sway {
            0%, 100% { transform: rotate(-2deg); }
            50% { transform: rotate(2deg); }
        }

        /* Botón festivo */
        .btn-navidad {
            background: linear-gradient(45deg, #FF6B6B, #4ECDC4);
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            color: white;
            font-weight: bold;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(255,107,107,0.7); }
            70% { box-shadow: 0 0 0 10px rgba(255,107,107,0); }
            100% { box-shadow: 0 0 0 0 rgba(255,107,107,0); }
        }
    </style>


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
	<!-- Luces navideñas superiores -->
    <div class="christmas-lights">
        <div class="light"></div>
        <div class="light"></div>
        <div class="light"></div>
        <div class="light"></div>
        <div class="light"></div>
    </div>

    <!-- Árbol en esquina -->
    <div class="christmas-tree">🎄</div>

    <!-- Tu contenido PHP aquí -->
    <div style="margin-top: 50px; padding: 20px;">
        <h1>¡Feliz Navidad! 🎅</h1>
        <button class="btn-navidad">Botón Festivo</button>
        <!-- Resto de tu página PHP -->
    </div>
	
	<script>
        // Generar nieve continua
        function createSnowflake() {
            const snowflake = document.createElement('div');
            snowflake.className = 'snowflake';
            snowflake.innerHTML = '❄️';
            snowflake.style.left = Math.random() * 100 + 'vw';
            snowflake.style.animationDuration = (Math.random() * 3 + 2) + 's';
            snowflake.style.opacity = Math.random();
            document.body.appendChild(snowflake);

            setTimeout(() => snowflake.remove(), 5000);
        }

        // Nieve cayendo cada 200ms
        setInterval(createSnowflake, 200);
    </script>
</body>
	
</html>
	