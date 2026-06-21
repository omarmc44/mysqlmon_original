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
        FROM BD b JOIN ruta r ON b.ID_BD = r.ID_BD
		-- WHERE b.IP IN ('10.49.3.51')
		-- WHERE b.IP IN ('10.45.49.219','10.45.49.220','10.45.49.222','10.45.49.223','10.45.49.228','10.45.49.229')
		/*WHERE b.IP IN ('10.45.49.219','10.45.49.220','10.45.49.222','10.45.49.223','10.45.49.228','10.45.49.229','10.45.5.10','10.45.5.11','10.45.5.20'
		              ,'10.40.20.166','10.40.20.167','10.45.48.101','10.45.48.102')*/
		WHERE b.IP IN ('10.45.49.219','10.45.49.220','10.45.49.222','10.45.49.223','10.45.49.228','10.45.49.229','10.45.5.10','10.45.5.11','10.45.5.20'
		              ,'10.40.20.166','10.40.20.167','10.45.48.101','10.45.48.102','10.49.3.51')
		/*WHERE b.IP IN ('10.45.49.219','10.45.49.220','10.45.49.222','10.45.49.223','10.45.49.228','10.45.49.229','10.45.5.10','10.45.5.11','10.45.5.20'
		              ,'10.40.20.166','10.40.20.167','10.45.48.101','10.45.48.102','10.49.3.200','10.49.3.201')*/
		-- WHERE b.IP IN ('10.49.3.51','10.45.49.219','10.45.49.220','10.45.49.222','10.45.49.223','10.45.49.228','10.45.49.229','10.45.5.20','10.45.3.114','10.49.3.200','10.49.3.201','10.45.2.110','10.45.2.114')
		-- WHERE b.IP IN ('10.49.3.51','10.45.49.219','10.45.49.220','10.45.49.222','10.45.49.223','10.45.49.228','10.45.49.229','10.45.5.20','10.45.49.216','10.45.49.217')
		-- WHERE b.IP IN ('10.49.3.51','10.45.49.219','10.45.49.220','10.45.49.222','10.45.49.223','10.45.49.228','10.45.49.229','10.45.5.20','10.49.3.200','10.45.3.114')
		ORDER BY b.IP";
		//WHERE b.ID_BD_TIPO=1";
$row_sql = $cnx->prepare($sql);
$row_sql->execute();
$row = $row_sql->fetch(PDO::FETCH_ASSOC);

?>

<div class="col-xl-12">
	<!-- BEGIN card -->
	<div class="card mb-3">
		<!-- BEGIN card-body -->
		<div class="card-body">
			<!-- BEGIN title -->
			<div class="d-flex fw-bold small mb-3">
				<span class="flex-grow-1">TOP PRODUCTS</span>
				<a href="#" data-toggle="card-expand" class="text-inverse text-opacity-50 text-decoration-none"><i class="bi bi-fullscreen"></i></a>
			</div>
			<!-- END title -->
			<!-- BEGIN table -->

			<div class="table-responsive">
				<table id="datatableDefault" class="table text-nowrap w-100 table-striped table-bordered table-hover dataTables-example">
					<thead>
						<tr>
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
								//$password_bd=TRIM($row['PASS_BD']);
								$password_bd=TRIM(hash('sha256', $row['PASS_BD_SHA']));
								$database="mysql:host=".$var_ip.";port=".$var_puerto.";dbname=mysql";

								$var_comando = $row['CADENA'].' -u'.$row['USER_BD'].' -p'.$row['PASS_BD'].' -Bse "show slave status\G" |  grep -E "Slave_SQL_Running:|Last_SQL_Error:|Last_SQL_Errno:|Last_SQL_Error_Timestamp:|Slave_IO_Running:|Last_IO_Errno:|Last_IO_Error:|Last_IO_Error_Timestamp:|Seconds_Behind_Master:"';
								$var_levantar_replica = $row['CADENA'].' -u'.$row['USER_BD'].' -p'.$row['PASS_BD'].' -e "stop slave; set global SQL_SLAVE_SKIP_COUNTER = 1; start slave;"';

								// LINUX
								$ssh = new Net_SSH2($var_ip);

								try {
										if (!$ssh->login($username,$password)) 
										{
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
											foreach ( $data as $key => $value )
											{
												"$key=$value<br />";
											}
											$var_Slave_IO_Running= trim(str_replace('Slave_IO_Running:','',trim($data[1])));
											$var_Slave_SQL_Running = trim(str_replace('Slave_SQL_Running:','',$data[2]));
											$var_Seconds_Behind_Master = intval(str_replace('Seconds_Behind_Master:','',trim($data[3])));
											$var_Last_IO_Errno = intval(str_replace('Last_IO_Errno:','',trim($data[4])));
											$var_Last_IO_Error = str_replace('\'','',str_replace('Last_IO_Error:','',trim($data[5])));
											$var_Last_SQL_Errno = intval(str_replace('Last_SQL_Errno:','',trim($data[6])));
											$var_Last_SQL_Error = str_replace('\'','',str_replace('Last_SQL_Error:','',trim($data[7])));
											$var_Last_IO_Error_Timestamp = str_replace('Last_IO_Error_Timestamp:','',trim($data[8]));
											$var_Last_SQL_Error_Timestamp = str_replace('Last_SQL_Error_Timestamp:','',trim($data[9]));

											$var_cero=0;

											//if($var_Slave_SQL_Running!='Yes' || $var_Seconds_Behind_Master == 'NULL' || $var_Last_IO_Errno > $var_cero || $var_Last_SQL_Errno > $var_cero) //(int) CONVERTE EN ENTERO AL CARACTER
											if($var_Slave_SQL_Running!='Yes' || $var_Last_IO_Errno > $var_cero || $var_Last_SQL_Errno > $var_cero) //(int) CONVERTE EN ENTERO AL CARACTER
											//if($var_Last_IO_Errno > $var_cero || $var_Last_SQL_Errno > $var_cero) //(int) CONVERTE EN ENTERO AL CARACTER
											{?>
												<tr>
													<td><?PHP echo $var_ip;?></td>
													<td>
																		<?PHP if($var_Slave_IO_Running!="Yes"){?>
																			<div class="alert-danger" align="center">
																				<?PHP echo $var_Slave_IO_Running?>
																			</div>
																		<?PHP } else{ ?>
																			<div class="alert-success" align="center">
																				<?PHP echo $var_Slave_IO_Running?>
																			</div>
																		<?PHP } ?>
																	</td>
																	<td>
																		<?PHP if($var_Slave_SQL_Running!="Yes"){?>
																			<div class="alert-danger" align="center">
																				<?PHP echo $var_Slave_SQL_Running?>
																			</div>
																		<?PHP } else{ ?>
																			<div class="alert-success" align="center">
																				<?PHP echo $var_Slave_SQL_Running?>
																			</div>
																		<?PHP } ?>
																	</td>
																	<td>
																		<?PHP if($var_Seconds_Behind_Master>=500){?>
																			<div class="alert-danger" align="center">
																				ALERTA
																			</div>
																		<?PHP } else if($var_Seconds_Behind_Master>=101 && $var_Seconds_Behind_Master<=499 ){ ?>
																			<div class="alert-warning" align="center">
																				ADVERTENCIA
																			</div>
																		<?PHP } else{ ?>
																			<div class="alert-success" align="center">
																			<?PHP echo $var_Seconds_Behind_Master?>
																			</div>
																		<?PHP } ?>
																	</td>
													<td><?PHP echo $var_Last_IO_Errno?></td>
													<td><?PHP echo $var_Last_IO_Error?></td>
													<td><?PHP echo $var_Last_SQL_Errno?></td>
													<td><?PHP echo $var_Last_SQL_Error?></td>
													<td><?PHP echo $var_Last_IO_Error_Timestamp?></td>
													<td><?PHP echo $var_Last_SQL_Error_Timestamp?></td>
												</tr>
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
													{ ?>
																<tr>
																	<td><?PHP echo $var_ip;?></td>
																	<td>
																		<?PHP if($var_Slave_IO_Running!="Yes"){?>
																			<div class="alert-danger" align="center">
																				<?PHP echo $var_Slave_IO_Running?>
																			</div>
																		<?PHP } else{ ?>
																			<div class="alert-success" align="center">
																				<?PHP echo $var_Slave_IO_Running?>
																			</div>
																		<?PHP } ?>
																	</td>
																	<td>
																		<?PHP if($var_Slave_SQL_Running!="Yes"){?>
																			<div class="alert-danger" align="center">
																				<?PHP echo $var_Slave_SQL_Running?>
																			</div>
																		<?PHP } else{ ?>
																			<div class="alert-success" align="center">
																				<?PHP echo $var_Slave_SQL_Running?>
																			</div>
																		<?PHP } ?>
																	</td>
																	<td>
																		<?PHP if($var_Seconds_Behind_Master>=500){?>
																			<div class="alert-danger" align="center">
																				<?PHP echo $var_Seconds_Behind_Master?>
																			</div>
																		<?PHP } else if($var_Seconds_Behind_Master>=101 && $var_Seconds_Behind_Master<=499 ){ ?>
																			<div class="alert-warning" align="center">
																				<?PHP echo $var_Seconds_Behind_Master?>
																			</div>
																		<?PHP } else{ ?>
																			<div class="alert-success" align="center">
																			<?PHP echo $var_Seconds_Behind_Master?>
																			</div>
																		<?PHP } ?>
																	</td>
																	<td><?PHP echo $var_Last_IO_Errno?></td>
																	<td><?PHP echo $var_Last_IO_Error?></td>
																	<td><?PHP echo $var_Last_SQL_Errno?></td>
																	<td><?PHP echo $var_Last_SQL_Error?></td>
																	<td><?PHP echo $var_Last_IO_Error_Timestamp?></td>
																	<td><?PHP echo $var_Last_SQL_Error_Timestamp?></td>
																</tr>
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
			</div>
		<!-- END table -->
		</div>
		<!-- END card-body -->
		
		<!-- BEGIN card-arrow -->
		<div class="card-arrow">
			<div class="card-arrow-top-left"></div>
			<div class="card-arrow-top-right"></div>
			<div class="card-arrow-bottom-left"></div>
			<div class="card-arrow-bottom-right"></div>
		</div>
		<!-- END card-arrow -->
	</div>
	<!-- END card -->
</div>						