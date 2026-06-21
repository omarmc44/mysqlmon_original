<?php
require_once('../Definicion/Titulo.php');
require_once('../Definicion/ThemePanel.php');
require_once('../Definicion/Cabecera.php');
require_once('../Definicion/PieJS.php');
require_once('../Definicion/Navbar.php');
require_once('../Definicion/Navside.php');
require_once('../Definicion/UrlRouter.php');
require_once('../Funciones/Router.php');
/*
REVISAR ESTE SITIO
https://stackoverflow.com/questions/55523177/php-json-to-array-values-into-html-table
*/ 

$sql = "SELECT c.FECHA_CONTROL
		,		date(c.FECHA_CONTROL) fecha
		,		day(c.FECHA_CONTROL) dia
		,		hour(c.FECHA_CONTROL) hora
		,		minute(c.FECHA_CONTROL) minuto
		,		c.CNX_ACTUAL
		,		c.CNX_MAX
		,		b.IP
		FROM motor_cnx c JOIN ruta r on c.ID_RUTA=r.ID_RUTA
							JOIN bd b on r.ID_BD=b.ID_BD
		WHERE b.ID_BD = 43 
		AND c.FECHA_CONTROL>= now() - INTERVAL 1 DAY";
		$row_sql = $cnx->prepare($sql);
		$row_sql->execute();
		$row = $row_sql->fetch(PDO::FETCH_ASSOC);

	//echo "METADATA"."</br>";
	$url_metadata = metadata;
	$var_metadata=getUrl($url_metadata);
	$json_metadata=json_decode($var_metadata,true); 
	$metadata_items=$json_metadata['items'];
	/*	
	foreach($metadata_items as $meta) {
		echo $meta['name'];
	}

	echo "</br> ";
	*/

	//echo "</br>"."METADATA CONFIG"."</br>";
	$url_metadata_config = metadata_config;
	$var_metadata_config=getUrl($url_metadata_config);
	$json_metadata_config=json_decode($var_metadata_config,true);
	$json_metadata_config['clusterName'];
	$metadata_config_items=$json_metadata_config['nodes'];
	/*
	foreach($metadata_config_items as $meta_config) {
		echo $meta_config['hostname'];
		echo $meta_config['port'];
	}

	echo "</br> ";
	*/

	//echo "</br>"."METADATA STATUS"."</br>";
	$url_metadata_status = metadata_status;
	$var_metadata_status=getUrl($url_metadata_status);
	$json_metadata_status=json_decode($var_metadata_status,true); 
	$json_metadata_status['lastRefreshHostname'];
	$json_metadata_status['lastRefreshPort'];

	//echo "</br> ";

	echo "</br>"."ROUTER STATUS"."</br>";
	$url_router_status = router_status;
	$var_router_status=getUrl($url_router_status);
	$json_router_status=json_decode($var_router_status,true); 
	$json_router_status['hostname']."</br>";
	$json_router_status['timeStarted'];

	echo "</br> ";
	/*	
	echo "</br>"."RUTAS"."</br>";
	$url_rutas = rutas;
	$var_rutas=getUrl($url_rutas);
	$json_rutas=json_decode($var_rutas,true); 
	$cada_fila=$json_rutas['items'];

	echo "</br> ";
	*/

	echo "</br>"."RUTAS CONECCIONES RO"."</br>";
	$url_rutas_cnx_ro = rutas_cnx_ro;
	$var_rutas_cnx_ro=getUrl($url_rutas_cnx_ro);
	$json_rutas_cnx_ro=json_decode($var_rutas_cnx_ro,true); 
	$rutas_cnx_ro=$json_rutas_cnx_ro['items'];

	/*foreach($rutas_cnx_ro as $cnx_ro) {
		echo $cnx_ro['sourceAddress'];
		echo $cnx_ro['destinationAddress'];
		echo $cnx_ro['timeStarted'];
		echo $cnx_ro['timeConnectedToServer'];
		echo $cnx_ro['timeLastSentToServer'];
		echo $cnx_ro['timeLastReceivedFromServer'];
	}*/

	echo "</br> ";

	echo "</br>"."RUTAS CONECCIONES RW"."</br>";
	$url_rutas_cnx_rw = rutas_cnx_rw;
	$var_rutas_cnx_rw=getUrl($url_rutas_cnx_rw);
	$json_rutas_cnx_rw=json_decode($var_rutas_cnx_rw,true); 
	$rutas_cnx_rw=$json_rutas_cnx_rw['items'];

	/*foreach($rutas_cnx_rw as $cnx_rw) {
		echo $cnx_rw['sourceAddress'];
		echo $cnx_rw['destinationAddress'];
		echo $cnx_rw['timeStarted'];
		echo $cnx_rw['timeConnectedToServer'];
		echo $cnx_rw['timeLastSentToServer'];
		echo $cnx_rw['timeLastReceivedFromServer'];
	}*/

	echo "</br> ";

	//echo "</br>"."RUTAS DESTINOS RO"."</br>";
	$url_rutas_destino_ro = rutas_destinos_ro;
	$var_rutas_destino_ro=getUrl($url_rutas_destino_ro);
	$json_rutas_destino_ro=json_decode($var_rutas_destino_ro,true); 
	$rutas_destino_ro=$json_rutas_destino_ro['items'];

	//echo "</br> ";

	//echo "</br>"."RUTAS DESTINOS RW"."</br>";
	$url_rutas_destino_rw = rutas_destinos_rw;
	$var_rutas_destino_rw=getUrl($url_rutas_destino_rw);
	$json_rutas_destino_rw=json_decode($var_rutas_destino_rw,true); 
	$rutas_destino_rw=$json_rutas_destino_rw['items'];

	//echo "TOTAL CONEXIONES"."</br>";

	$url_ro = status_ro;
	$var_ro=getUrl($url_ro);
	$json_ro=json_decode($var_ro,true); 
	$json_ro['activeConnections']."</br>";
	$json_ro['totalConnections']."</br>";

	//echo "</br> ";

	$url_rw = status_rw;
	$var_rw=getUrl($url_rw);
	$json_rw=json_decode($var_rw,true); 
	$json_rw['activeConnections']."</br>";
	$json_rw['totalConnections']."</br>";

	//echo "</br> ";

	//echo "SALUD CONEXIONES"."</br>";

	$url_salud_ro = salud_ro;
	$var_salud_ro=getUrl($url_salud_ro);
	$json_salud_ro=json_decode($var_salud_ro,true);
	$json_salud_ro['isAlive']."</br>";

	$url_salud_rw = salud_rw;
	$var_salud_rw=getUrl($url_salud_rw);
	$json_salud_rw=json_decode($var_salud_rw,true);
	$json_salud_rw['isAlive']."</br>";

?>
<!DOCTYPE html>
<html lang="en">
<!-- <head> Cabecera.php -->
<?PHP Cabeza1($var_titulo);  ?>
<!-- Fin <head> Cabecera.php --> 
<meta http-equiv="Refresh" content="120">
<body>
	<!-- BEGIN #app -->
	<div id="app" class="app app-full-height app-without-header">

		<!-- BEGIN #header -->
		<?PHP barra1($var_titulo_barra,$var_titulo_sistema,$var_nombre); ?>
		<!-- END #header -->
		
		<!-- BEGIN #sidebar -->
		<?PHP //menu1(); ?>
		<!-- END #sidebar -->
			
		<!-- BEGIN mobile-sidebar-backdrop -->
		<button class="app-sidebar-mobile-backdrop" data-toggle-target=".app" data-toggle-class="app-sidebar-mobile-toggled"></button>
		<!-- END mobile-sidebar-backdrop -->
		
		<!-- BEGIN #content -->
		<div id="content" class="app-content">
			<!-- <ul class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">BREADCRUMB</a></li>
				<li class="breadcrumb-item active">HOME PAGE</li>
			</ul> -->
			
			<h1 class="page-header">
				<?PHP echo $var_titulo; ?> <!--<small>page header description goes here...</small>-->
			</h1>
			<!-- Start build your page here -->
			<hr class="mb-4" />
			<!-- html -->
			
			<div id="content" class="app-content">
				<div class="row">
					<div class="col-xl-3 col-lg-6">
						<div class="card mb-3">
							<div class="card-body">
								<div class="d-flex fw-bold small mb-3">
									<span class="flex-grow-1">NODO ESCRITURA</span>
									<a href="#" data-toggle="card-expand" class="text-white text-opacity-50 text-decoration-none"><i class="bi bi-fullscreen"></i></a>
								</div>
								<div class="row align-items-center mb-2">
									<div class="col-7">
										<h3 class="mb-0"><?PHP echo $json_rw['activeConnections'] ?></h3>
									</div>
								<div class="col-5">
									<div class="mt-n2" data-render="apexchart" data-type="bar" data-title="Visitors" data-height="30"></div>
									</div>
								</div>
								<div class="small text-white text-opacity-50 text-truncate">
									<?php foreach($rutas_destino_rw as $destino_rw) {?>
										<i class="fa fa-chevron-up fa-fw me-1"></i> <?PHP echo $destino_rw['address']; ?><br />
										<i class="far fa-user fa-fw me-1"></i><?PHP echo $destino_rw['port']; ?><br />
									<?php } ?>
								</div>
								
								<?PHP if ($json_salud_rw['isAlive']==1){ ?>
									<div class="alert alert-success">
										<strong>ARRIBA</strong>
									</div>
								<?PHP } else { ?>
									<div class="alert alert-danger">
										<strong>PROBLEMA</strong>
									</div>
								<?PHP } ?>
							</div>
							<div class="card-arrow">
								<div class="card-arrow-top-left"></div>
								<div class="card-arrow-top-right"></div>
								<div class="card-arrow-bottom-left"></div>
								<div class="card-arrow-bottom-right"></div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-lg-6">
						<div class="card mb-3">
							<div class="card-body">
								<div class="d-flex fw-bold small mb-3">
									<span class="flex-grow-1">NODOS LECTURA</span>
									<a href="#" data-toggle="card-expand" class="text-white text-opacity-50 text-decoration-none"><i class="bi bi-fullscreen"></i></a>
								</div>
								<div class="row align-items-center mb-2">
									<div class="col-7">
										<h3 class="mb-0"><?PHP echo $json_ro['activeConnections'] ?></h3>
									</div>
									<div class="col-5">
										<div class="mt-n2" data-render="apexchart" data-type="line" data-title="Visitors" data-height="30"></div>
										</div>
									</div>
									<div class="small text-white text-opacity-50 text-truncate">
										<?php foreach($rutas_destino_ro as $destino_ro) {?>
											<i class="fa fa-chevron-up fa-fw me-1"></i> <?PHP echo $destino_ro['address']; ?><br />
											<i class="far fa-user fa-fw me-1"></i><?PHP echo $destino_ro['port']; ?><br />
										<?php } ?>
									</div>
								
									<?PHP if ($json_salud_ro['isAlive']==1){ ?>
										<div class="alert alert-success">
											<strong>ARRIBA</strong>
										</div>
									<?PHP } else { ?>
										<div class="alert alert-danger">
											<strong>PROBLEMA</strong>
										</div>
									<?PHP } ?>
								</div>
								<div class="card-arrow">
									<div class="card-arrow-top-left"></div>
									<div class="card-arrow-top-right"></div>
									<div class="card-arrow-bottom-left"></div>
									<div class="card-arrow-bottom-right"></div>
							</div>
						</div>
					</div>



				</div>
			</div>


		<?PHP 
		
		

		
		?>

		<!--<table id="datatableDefault" class="table text-nowrap w-100 table-striped table-bordered table-hover dataTables-example">
			<thead>
				<tr>
					<th>CNX ACTIVAS R/W</th>
					<th>CNX ACTIVAS R/O</th>
					<th>TOTAL CNX ACTIVAS</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><?PHP echo $json_rw['activeConnections'] ?></td>
					<td><?PHP echo $json_ro['activeConnections'] ?></td>
					<td><?PHP echo $json_ro['activeConnections']+$json_rw['activeConnections'] ?></td>
				</tr>
			</tbody>
		</table>

		<table id="datatableDefault" class="table text-nowrap w-100 table-striped table-bordered table-hover dataTables-example">
			<thead>
			</thead>
			<tbody>
				<tr>
					<?PHP 
						foreach($cada_fila as $fila) { ?>	
						<td><?PHP echo $fila['name'] ?></td>;
					<?PHP } ?>
				</tr>
			</tbody>
		</table>-->

		

		<!--<table id="datatableDefault" class="table text-nowrap w-100 table-striped table-bordered table-hover dataTables-example">
			<thead>
				<tr>
					<th>ORIGEN</th>
					<th>DESTINO</th>
					<th>TIEMPO INICIO</th>
					<th>TIEMPO CONECTADO AL SERVIDOR</th>
					<th>TIEMPO ULTIMO ENVIO AL SERVIDOR</th>
					<th>TIEMPO ULTIMO RECIBIDO DEL SERVIDOR</th>
				</tr>
			</thead>
			<tbody>
				<?PHP 
					foreach($rutas_cnx_ro as $cnx_ro) { ?>
					<tr>
						<td><?PHP echo $cnx_ro['sourceAddress'] ?></td>;
						<td><?PHP echo $cnx_ro['destinationAddress'] ?></td>;
						<td><?PHP echo $cnx_ro['timeStarted'] ?></td>;
						<td><?PHP echo $cnx_ro['timeConnectedToServer'] ?></td>;
						<td><?PHP echo $cnx_ro['timeLastSentToServer'] ?></td>;
						<td><?PHP echo $cnx_ro['timeLastReceivedFromServer'] ?></td>;
					</tr>
				<?PHP } ?>
			</tbody>
		</table>

		

		<table id="datatableDefault2" class="table text-nowrap w-100 table-striped table-bordered table-hover dataTables-example">
			<thead>
				<tr>
					<th>ORIGEN</th>
					<th>DESTINO</th>
					<th>TIEMPO INICIO</th>
					<th>TIEMPO CONECTADO AL SERVIDOR</th>
					<th>TIEMPO ULTIMO ENVIO AL SERVIDOR</th>
					<th>TIEMPO ULTIMO RECIBIDO DEL SERVIDOR</th>
				</tr>
			</thead>
			<tbody>
				<?PHP 
					foreach($rutas_cnx_rw as $cnx_rw) { ?>
					<tr>
						<td><?PHP echo $cnx_rw['sourceAddress'] ?></td>;
						<td><?PHP echo $cnx_rw['destinationAddress'] ?></td>;
						<td><?PHP echo $cnx_rw['timeStarted'] ?></td>;
						<td><?PHP echo $cnx_rw['timeConnectedToServer'] ?></td>;
						<td><?PHP echo $cnx_rw['timeLastSentToServer'] ?></td>;
						<td><?PHP echo $cnx_rw['timeLastReceivedFromServer'] ?></td>;
					</tr>
				<?PHP } ?>
			</tbody>
		</table> -->
		
		<!-- BEGIN btn-scroll-top -->
		<a href="#" data-toggle="scroll-to-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>
		<!-- END btn-scroll-top -->
		<!-- BEGIN theme-panel -->
		<?PHP //ThemePanel0(); ?>
		<!-- END theme-panel -->
	</div>
	<!-- END #app -->
	<!-- INICIO PieJS.php -->
	<?PHP PieJS1();  ?>
	<!-- FIN PieJS.php --> 
</body>
</html>


