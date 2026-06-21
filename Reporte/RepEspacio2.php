<?PHP
require_once("../Cnx/Cnx.php");
require_once("../Definicion/Titulo.php");
require_once("../Definicion/ThemePanel.php");
require_once("../Definicion/Cabecera.php");
require_once("../Definicion/PieJS.php");
require_once("../Definicion/Navbar.php");
require_once("../Definicion/Navside.php");

session_start();
$var_username=$_SESSION['SES_USERNAME'];
$var_password=$_SESSION['SES_PASSWORD'] ;
$var_tipo=$_SESSION['SES_TIPO'];
$var_nombre=$_SESSION['SES_NOMBRE'];

if(!isset($var_username) && !isset($var_password) )
{
    header("Location: ../");
}
else
{

$var_titulo_barra=titulo_barra;
$var_titulo_sistema=titulo_sistema;
$var_titulo=titulo_reporte_espacio;

$sql = "SELECT FECHA_CONTROL
		,	   ID_BD
		,	   IP
		,	   SIZE
		,	   USED
		,	   AVAILABLE
		,	   CAPACITY
		,	   CAPACIDAD
		,	   MOUNTED
		FROM V_ESPACIO
		ORDER BY CAPACIDAD DESC LIMIT 10";
$row_espacio = $cnx->prepare($sql);
$row_espacio->execute();
$row = $row_espacio->fetch(PDO::FETCH_ASSOC);


$sql1 = "SELECT FECHA_CONTROL
		 ,	    ID_BD
		 ,		IP
		 ,		CNX_ACTUAL
		 ,		CNX_MAX
		 ,      PORCENTAJE
		 ,		PORCENTAJE_OCUPADO
		 FROM V_CONEXION
		 ORDER BY PORCENTAJE DESC LIMIT 10";
$row_cnx = $cnx->prepare($sql1);
$row_cnx->execute();
$row_cnexion = $row_cnx->fetch(PDO::FETCH_ASSOC);



$sql2 ="SELECT MAX(FECHA_REGISTRO) FECHA_REGISTRO
		,		 IP
		,		 LAST_SQL_ERRNO
		,		 LAST_IO_ERRNO
		FROM v_replica
		GROUP BY IP, LAST_SQL_ERRNO, LAST_IO_ERRNO";
$row_sql2 = $cnx->prepare($sql2);
$row_sql2->execute();
$row2 = $row_sql2->fetch(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<meta http-equiv='cache-control' content='no-cache'>
<html lang="es">
<!--REFRESCA LA PANTALLA CADA 60 SEGUNDOS equivale a 1 minuto-->
<meta http-equiv="Refresh" content="45">
	
<!-- <head> Cabecera.php -->
<?PHP Cabeza1($var_titulo_sistema);  ?>
<!-- Fin <head> Cabecera.php --> 
<body>
	<!-- BEGIN #app -->
	<!-- Para colapasar el menu añadir   app-sidebar-collapsed-->
	<div id="app" class="app app-sidebar-collapsed">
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

<!-- 
<div class="row">
	<div class="col-xl-3 col-lg-6">
		<div class="card mb-3">
			<div class="card-body">
				<div class="d-flex fw-bold small mb-3">
					<span class="flex-grow-1">SITE VISITORS</span>
					<a href="#" data-toggle="card-expand" class="text-white text-opacity-50 text-decoration-none"><i class="bi bi-fullscreen"></i></a>
				</div>
				<div class="row align-items-center mb-2">
					<div class="col-7">
						<h3 class="mb-0">4.2m</h3>
					</div>
				<div class="col-5">
					<div class="mt-n2" data-render="apexchart" data-type="bar" data-title="Visitors" data-height="30"></div>
					</div>
				</div>
				<div class="small text-white text-opacity-50 text-truncate">
					<i class="fa fa-chevron-up fa-fw me-1"></i> 33.3% more than last week<br />
					<i class="far fa-user fa-fw me-1"></i> 45.5% new visitors<br />
					<i class="far fa-times-circle fa-fw me-1"></i> 3.25% bounce rate
				</div>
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
					<span class="flex-grow-1">STORE SALES</span>
					<a href="#" data-toggle="card-expand" class="text-white text-opacity-50 text-decoration-none"><i class="bi bi-fullscreen"></i></a>
				</div>
				<div class="row align-items-center mb-2">
					<div class="col-7">
						<h3 class="mb-0">$35.2K</h3>
					</div>
					<div class="col-5">
						<div class="mt-n2" data-render="apexchart" data-type="line" data-title="Visitors" data-height="30"></div>
						</div>
					</div>
					<div class="small text-white text-opacity-50 text-truncate">
					<i class="fa fa-chevron-up fa-fw me-1"></i> 20.4% more than last week<br />
					<i class="fa fa-shopping-bag fa-fw me-1"></i> 33.5% new orders<br />
					<i class="fa fa-dollar-sign fa-fw me-1"></i> 6.21% conversion rate
					</div>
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
					<span class="flex-grow-1">NEW MEMBERS</span>
					<a href="#" data-toggle="card-expand" class="text-white text-opacity-50 text-decoration-none"><i class="bi bi-fullscreen"></i></a>
				</div>
				<div class="row align-items-center mb-2">
					<div class="col-7">
						<h3 class="mb-0">4,490</h3>
					</div>
					<div class="col-5">
						<div class="mt-n3 mb-n2" data-render="apexchart" data-type="pie" data-title="Visitors" data-height="45"></div>
					</div>
				</div>
				<div class="small text-white text-opacity-50 text-truncate">
					<i class="fa fa-chevron-up fa-fw me-1"></i> 59.5% more than last week<br />
					<i class="fab fa-facebook-f fa-fw me-1"></i> 45.5% from facebook<br />
					<i class="fab fa-youtube fa-fw me-1"></i> 15.25% from youtube
				</div>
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
					<span class="flex-grow-1">BANDWIDTH</span>
					<a href="#" data-toggle="card-expand" class="text-white text-opacity-50 text-decoration-none"><i class="bi bi-fullscreen"></i></a>
				</div>
				<div class="row align-items-center mb-2">
					<div class="col-7">
						<h3 class="mb-0">4.5TB</h3>
					</div>
					<div class="col-5">
						<div class="mt-n3 mb-n2" data-render="apexchart" data-type="donut" data-title="Visitors" data-height="45"></div>
						</div>
					</div>
					<div class="small text-white text-opacity-50 text-truncate">
						<i class="fa fa-chevron-up fa-fw me-1"></i> 5.3% more than last week<br />
						<i class="far fa-hdd fa-fw me-1"></i> 10.5% from total usage<br />
						<i class="far fa-hand-point-up fa-fw me-1"></i> 2MB per visit
					</div>
				</div>
				<div class="card-arrow">
				<div class="card-arrow-top-left"></div>
				<div class="card-arrow-top-right"></div>
				<div class="card-arrow-bottom-left"></div>
				<div class="card-arrow-bottom-right"></div>
			</div>
		</div>
	</div>-->

	<!-- -->
	
	<div class="row">
		<div class="col-xl-8">
			<div class="card mb-3">
				<div class="card-body">
					<div class="d-flex fw-bold small mb-3">
						<span class="flex-grow-1">ESAPCIO</span>
						<a href="#" data-toggle="card-expand" class="text-white text-opacity-50 text-decoration-none"><i class="bi bi-fullscreen"></i></a>
					</div>
					<div class="table-responsive">
						<!--<table id="datatableDefault2" class="table table-striped table-borderless mb-2px small text-nowrap">-->
						<table class="table text-nowrap w-100 table-striped table-bordered table-hover dataTables-example">
							<thead>
								<tr>
									<th>FECHA CONTROL</th>
									<th>IP</th>
									<th>ESTADO</th>
									<th>SIZE</th>
									<th>USED</th>
									<th>AVAILABLE</th>
									<th>CAPACITY</th>
									<!--<th>CONEXIONES A BD</th>
									<th>MONTADO:</th>-->
								</tr>     
							</thead>
							<tbody>
								<?PHP do{?>
									<tr>
										<td><?PHP echo $row['FECHA_CONTROL'] ; ?></td>
										<td><a href="RepEspacioDashboard.php?CODIGO=<?PHP echo $row['ID_BD']?>" target="_blank"><?PHP echo $row['IP'] ; ?></a></td>
										<td>
											<?PHP if($row['CAPACIDAD']>=95){?>
												<div class="alert-danger" align="center">
													ALERTA
												</div>
											<?PHP } else if($row['CAPACIDAD']>=90 && $row['CAPACIDAD']<=94 ){ ?>
												<div class="alert-warning" align="center">
													ADVERTENCIA
												</div>
											<?PHP } else{ ?>
												<div class="alert-success" align="center">
													CORRECTO
												</div>
											<?PHP } ?>
										</td>
										<td><?PHP echo $row['SIZE'] ; ?></td>
										<td><?PHP echo $row['USED'] ; ?></td>
										<td><?PHP echo $row['AVAILABLE'] ; ?></td>
										<td><?PHP echo $row['CAPACITY'] ; ?></td>
										<!--<td><?PHP //echo $row['CONEXIONES'] ; ?></td>
										
										<td><?PHP //echo $row['MOUNTED'] ; ?></td>-->
									</tr>
								<?PHP }while($row = $row_espacio->fetch(PDO::FETCH_ASSOC))?> 
							</tbody>
						</table>
					</div>
				</div>
				<div class="card-arrow">
					<div class="card-arrow-top-left"></div>
					<div class="card-arrow-top-right"></div>
					<div class="card-arrow-bottom-left"></div>
					<div class="card-arrow-bottom-right"></div>
				</div>
			</div>
		</div>

		<div class="col-xl-4">
			<div class="card mb-3">
				<div class="card-body">
					<div class="d-flex fw-bold small mb-3">
						<span class="flex-grow-1">CONTROL DE REPLICAS</span>
						<a href="#" data-toggle="card-expand" class="text-white text-opacity-50 text-decoration-none"><i class="bi bi-fullscreen"></i></a>
					</div>
					<div class="table-responsive">
						<table class="table text-nowrap w-100 table-striped table-bordered table-hover dataTables-example">
							<thead>
								<tr>
									<th>FECHA CONTROL</th>
									<th>IP</th>
									<th>ESTADO</th>
								</tr>     
							</thead>
							<tbody>
								<?PHP do{?>
									<tr>
										<td><?PHP echo $row2['FECHA_REGISTRO'] ; ?></td>
										<td><a href="RepEspacioDashboard.php?CODIGO=<?PHP echo $row2['ID_BD']?>" target="_blank"><?PHP echo $row2['IP'] ; ?></a></td>
										<td>
											<?PHP if($row2['LAST_SQL_ERRNO']>0||$row2['LAST_IO_ERRNO']>0){?>
												<div class="alert-danger" align="center">
													ALERTA
												</div>
											<?PHP } else{ ?>
												<div class="alert-success" align="center">
													CORRECTO
												</div>
											<?PHP } ?>
										</td>
										<!--<td><?PHP echo $row_cnexion['CNX_ACTUAL'] ; ?></td>
										<td><?PHP echo $row_cnexion['CNX_MAX'] ; ?></td>
										<td><?PHP echo $row_cnexion['PORCENTAJE_OCUPADO'] ; ?></td>-->
									</tr>
								<?PHP }while($row2 = $row_sql2->fetch(PDO::FETCH_ASSOC))?> 
							</tbody>
						</table>
					</div>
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
		<!-- END #content -->
		
		<!-- BEGIN btn-scroll-top -->
		<a href="#" data-toggle="scroll-to-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>
		<!-- END btn-scroll-top -->
		<!-- BEGIN theme-panel -->
		<?PHP //ThemePanel1(); ?>
		<!-- END theme-panel -->
	</div>
	<!-- END #app -->
	<!-- INICIO PieJS.php -->
	<?PHP 
		PieJS1();  
	?>
	<!-- FIN PieJS.php --> 
</body>
</html>
<?PHP } ?>