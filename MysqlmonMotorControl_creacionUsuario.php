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
		WHERE b.IP IN ('10.40.3.219')";
		//WHERE b.ID_ESTADO_MONITOREO=1";
$row_sql = $cnx->prepare($sql);
$row_sql->execute();
$row = $row_sql->fetch(PDO::FETCH_ASSOC);

/*$sql2 = "SELECT IFNULL(MAX(NRO_LOTE),0) NRO_LOTE FROM lote";
$row_sql2 = $cnx->prepare($sql2);
$row_sql2->execute();
$row2 = $row_sql2->fetch(PDO::FETCH_ASSOC);

$var_nro_lote=$row2['NRO_LOTE'] + 1;

$sql3 = "INSERT INTO lote (NRO_LOTE) VALUES('$var_nro_lote')";
$row_sql3 = $cnx->prepare($sql3);
$row_sql3->execute();
//$row = $row_sql->fetch(PDO::FETCH_ASSOC);
/*
$sql5 = "SELECT MAX(NRO_LOTE) NRO_LOTE FROM lote";
$row_sql5 = $cnx->prepare($sql2);
$row_sql5->execute();
$row5 = $row_sql5->fetch(PDO::FETCH_ASSOC);*/

$var_lote=$row2['NRO_LOTE'];

do{
	echo $id_bd=$row['ID_BD'];
	echo $id_ruta=$row['ID_RUTA'];
	echo $var_ip=$row['IP'];
	echo $var_path=$row['MOUNTED'];
	echo $var_puerto=$row['PUERTO'];
	echo $username=$row['USER_SO'];
	echo $password=$row['PASS_SO'];
	echo $username_bd=TRIM($row['USER_BD']);
	echo $password_bd=TRIM($row['PASS_BD']);
	echo $database="mysql:host=".$var_ip.";port=".$var_puerto.";dbname=mysql";

	$var_comando = 'df -h '.$var_path;
	// LINUX
	$ssh = new Net_SSH2($var_ip);
	try{
		if (!$ssh->login($username,$password)) {
			echo "ERROR DE CONEXION A LINEA DE COMANDO LINUX ";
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
			//echo print_r($data);

			/* CONEXION A LAS BASES DE DATOS */
			try
			{
				/*$database;
				$username_bd;
				$password_bd;*/
				
				$cnx_replica = new PDO($database, $username_bd, $password_bd );
				$cnx_replica->setAttribute( PDO::ATTR_PERSISTENT, true );
        		$cnx_replica->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
						
				$sql_verifica="select user from user where user='bi_jpardo'";
				$row_sql_verifica = $cnx_replica->prepare($sql_verifica);
				$row_sql_verifica->execute();
				$var_verifica = $row_sql_verifica->fetch(PDO::FETCH_ASSOC);
				
				
				//echo "</br> IP: ".$var_ip." USER: ".$var_verifica['user']; ?>
				
				<table border="1">
					<tbody>
						<tr>
							<td><?PHP echo $var_ip;?></td>
							<td><?PHP echo $var_verifica['user']; ?></td>
						</tr>
					</tbody>
				</table>
<?php
/*
				$sql_verifica="GRANT SELECT, SHOW DATABASES, LOCK TABLES, EVENT ON *.* TO 'myback'@'%'";
					$row_sql_verifica = $cnx_replica->prepare($sql_verifica);
					$row_sql_verifica->execute();
					$var_verifica = $row_sql_verifica->fetch(PDO::FETCH_ASSOC);
				
				if($var_verifica==""||$var_verifica==null)
				{
					//echo "</br> IP: ".$var_ip." USUARIO NO EXISTE </br>";
					/*
					$sql_verifica="CREATE USER'myback'@'%' IDENTIFIED BY PASSWORD 'Myback.22'";
					$row_sql_verifica = $cnx_replica->prepare($sql_verifica);
					$row_sql_verifica->execute();
					$var_verifica = $row_sql_verifica->fetch(PDO::FETCH_ASSOC); 	
					/*
					$sql_verifica1="GRANT SELECT, SHOW DATABASES, LOCK TABLES, EVENT ON *.* TO 'myback'@'%'";
					$row_sql_verifica1 = $cnx_replica->prepare($sql_verifica1);
					$row_sql_verifica1->execute();
					$var_verifica1 = $row_sql_verifica1->fetch(PDO::FETCH_ASSOC); 
					
					$sql_verifica2="flush privileges";
					$row_sql_verifica2 = $cnx_replica->prepare($sql_verifica2);
					$row_sql_verifica2->execute();
					$var_verifica2 = $row_sql_verifica1->fetch(PDO::FETCH_ASSOC); 

					while($var_verifica2 = $row_sql_verifica2->fetch(PDO::FETCH_ASSOC)){
						echo $var_verifica2[0];
					} 
				}
				else
				{
					
					/*
					$sql_verifica="CREATE USER'myback'@'%' IDENTIFIED BY PASSWORD 'Myback.22'";
					$row_sql_verifica = $cnx_replica->prepare($sql_verifica);
					$row_sql_verifica->execute();
					$var_verifica = $row_sql_verifica->fetch(PDO::FETCH_ASSOC); 
					
					$sql_verifica1="show grants for 'myback'@'%'";
					$row_sql_verifica1 = $cnx_replica->prepare($sql_verifica1);
					$row_sql_verifica1->execute();
					$var_verifica1 = $row_sql_verifica1->fetch(PDO::FETCH_ASSOC); 

					while($var_verifica1 = $row_sql_verifica1->fetch(PDO::FETCH_ASSOC)){
						echo $var_verifica1[0];
					} 
					
				}*/
				

			}catch ( PDOException $e ) {
				do {?>
					
					<table>
						<tbody>
							<tr>
								<td><?PHP echo $var_ip;?></td>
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
			
			/*
			$sql_control="GRANT SELECT, SHOW DATABASES, LOCK TABLES, EVENT ON *.* TO 'myback'@'%' IDENTIFIED BY PASSWORD 'Myback.22'";
            $row_sql_control = $cnx_replica->prepare($sql_control);
            $row_sql_control->execute();
            $row_control = $row_sql_control->fetch(PDO::FETCH_ASSOC);
			
			
			$sql_control="show grants for 'myback'@'%'";
            $row_sql_control = $cnx_replica->prepare($sql_control);
            $row_sql_control->execute();
            $row_control = $row_sql_control->fetch(PDO::FETCH_ASSOC);*/

			
		}
	}catch (Exception $e) {
		do {
			echo $var_ip." <\br>";
			printf("%s:%d %s (%d) [%s]\n", $e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), get_class($e));
			//log_error($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), get_class($e),$id_bd);
		} while($e = $e->getPrevious());
	}
	

}while($row = $row_sql->fetch(PDO::FETCH_ASSOC));

//CERRAMOS CONEXION
$cnx=null;
?>

<!DOCTYPE html>
<meta http-equiv='cache-control' content='no-cache'>
<html>
<?PHP 
	date_default_timezone_set('America/La_Paz');
	echo "MOTOR MYSQLMON HORA ".date("Y-m-d H:i:s");
?>
<!-- Fin <head> Cabecera.php -->
</html>
	