<?PHP
require_once("../Cnx/Cnx.php");
require_once("../Definicion/Titulo.php");
require_once("../Definicion/ThemePanel.php");
require_once("../Definicion/Cabecera.php");
require_once("../Definicion/PieJS.php");
require_once("../Definicion/Navbar.php");
require_once("../Definicion/Navside.php");
require_once("../Funciones/Funciones.php");

session_start();
$var_username=$_SESSION['SES_USERNAME'];
$var_password=$_SESSION['SES_PASSWORD'] ;
$var_tipo=$_SESSION['SES_TIPO'];

if(!isset($var_username) && !isset($var_password) )
{
    header("Location: ../");
}
else
{

$var_titulo_barra=titulo_barra;
$var_titulo_sistema=titulo_sistema;
$var_titulo=titulo_reporte_espacio;
$var_titulo_barra_grafico="ESPACIO CONSUMIDO";
$var_titulo_uso_disco="USO DEL DISCO";
$codigo = $_REQUEST['CODIGO'];

/////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////QUERY PARA DATOS COMPLEMENARIOS /////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////
$sql2 = "SELECT i.FECHA 
		,	    b.IP
		,	    f.CAPACIDAD
		,	    r.MOUNTED
		,	    f.CAPACITY
		,	    CONCAT('[',f.USED,' / ',f.SIZE,'] - ',MAX(f.CAPACITY)) USED_SIZE
		FROM fact_espacio f JOIN dim_fecha i ON f.ID_DIM_FECHA = i.ID_DIM_FECHA
							JOIN dim_bd b ON f.ID_DIM_BD= b.ID_DIM_BD
							JOIN dim_ruta r ON f.ID_DIM_RUTA = r.ID_DIM_RUTA
		WHERE b.ID_BD='$codigo'
		AND f.ID_DIM_FECHA=DATE_FORMAT(NOW(),'%Y%m%d')
		AND i.FECHA = DATE(NOW()) 
		GROUP BY 1,2,3,4,5,f.USED,f.SIZE";
$row_espacio2 = $cnx->prepare($sql2);
$row_espacio2->execute();
$row2 = $row_espacio2->fetch(PDO::FETCH_ASSOC);

$var_ip = $row2['IP'];
$var_mounted = $row2['MOUNTED'];
$var_used_size2 = $row2['USED_SIZE'];
$var_capacidad_usada = $row2['CAPACIDAD'];
$var_capacidad_libre = 100-$row2['CAPACIDAD'];
$var_fecha_control2 = fecha_dma($row2['FECHA']);
?>
<!DOCTYPE html>
<meta http-equiv='cache-control' content='no-cache'>
<html lang="es">
<!--REFRESCA LA PANTALLA CADA 60 SEGUNDOS equivale a 1 minuto
<meta http-equiv="Refresh" content="60">-->
	
<!-- <head> Cabecera.php -->
<?PHP Cabeza1($var_titulo);  ?>
<!-- Fin <head> Cabecera.php --> 
<body>
	<!-- BEGIN #app -->
	<!-- Para colapasar el menu añadir   app-sidebar-collapsed-->
	<div id="app" class="app app-sidebar-collapsed">
		<!-- BEGIN #header -->
			<?PHP //barra1($var_titulo_barra,$var_titulo_sistema); ?>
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
			
			<h3 class="page-header">
				<?PHP echo $var_titulo." ".$var_ip; ?> <!--<small>page header description goes here...</small>-->
			</h3>
			<!-- Start build your page here 
			<hr class="mb-4" />-->
			<!-- html -->
			<!-- BEGIN row -->
			<div class="row">
				<!-- BEGIN col-6 -->
				<div class="col-xl-9 col-lg-6">
					<!-- BEGIN card -->
					<div class="card mb-3">
						<!-- BEGIN card-body -->
						<div class="card-body">
							<!-- BEGIN title -->
							<div class="d-flex fw-bold small mb-3">
								<span class="flex-grow-1"><?PHP echo $var_titulo_barra_grafico; ?></span>
								<a href="#" data-toggle="card-expand" class="text-white text-opacity-50 text-decoration-none"><i class="bi bi-fullscreen"></i></a>
							</div>
							<!-- END title -->
							<ul class="nav nav-tabs">
								<li class="nav-item me-1"><a href="#hora" class="nav-link active" data-bs-toggle="tab">HORA</a></li>
								<li class="nav-item me-1"><a href="#dia" class="nav-link" data-bs-toggle="tab">DIA</a></li>
								<li class="nav-item me-1"><a href="#mes" class="nav-link" data-bs-toggle="tab">MES</a></li>
							</ul>
							<div class="tab-content pt-2">
								<div class="tab-pane fade show active" id="hora">
									<!-- BEGIN chart -->
									<div class="mb-2">
										<canvas id="GraficoBarrasHora"></canvas>
									</div>
									<!-- END chart -->
								</div>
								<div class="tab-pane" id="dia">
									<!-- BEGIN chart -->
									<div class="mb-2">
										<canvas id="GraficoBarrasDia"></canvas>
									</div>
									<!-- END chart -->
								</div>
								<div class="tab-pane" id="mes">
									<!-- BEGIN chart -->
									<div class="mb-2">
										<canvas id="GraficoBarrasMes"></canvas>
									</div>
									<!-- END chart -->
								</div>
							</div>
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
				<!-- END col-6 -->
			
				<!-- BEGIN col-3 -->
				<div class="col-xl-3 col-lg-6">
					<!-- BEGIN card -->
					<div class="card mb-3">
						<!-- BEGIN card-body -->
						<div class="card-body">
							
							<div class="d-flex align-items-center">
								<!-- BEGIN chart -->
								<div class="w-80px h-80px">
									<!--<div data-render="apexchart" data-type="donut" data-title="Visitors" data-height="50"></div>-->
									<canvas id="doughnutChart"></canvas>
								</div>
								<!-- END chart -->
								<!-- BEGIN info -->
								<div class="ps-3 flex-1">
									<div class="fs-10px fw-bold text-white text-opacity-50 mb-1"><?PHP echo $var_titulo_uso_disco; ?></div>
									<div class="mb-2 fs-5 text-truncate"><?PHP echo $var_used_size2; ?></div>
									<div class="progress h-3px bg-white-transparent-2 mb-1">
										<div class="progress-bar bg-theme" style="width: <?PHP echo $row2['CAPACIDAD'].'%'; ?>"></div>
									</div>
									<div class="fs-11px text-white text-opacity-50 mb-2 text-truncate">
										<?php echo "PORCENTAJE DE AVANCE ".$var_fecha_control2 ?>
									</div>
									<div class="d-flex align-items-center small">
										<i class="bi bi-circle-fill fs-6px me-2 text-theme"></i> 
										<div class="flex-1">MONTADO</div>
										<div><?PHP echo $var_mounted ?></div> 
									</div>
									<!-- <div class="d-flex align-items-center small">
										<i class="bi bi-circle-fill fs-6px me-2 text-theme text-opacity-50"></i> 
										<div class="flex-1">DISK D</div>
										<div>0.50GB</div> 
									</div> -->
								</div>
								<!-- END info -->
							</div>
							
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
				<!-- END col-3 -->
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
	<?PHP PieJS1();  ?>
	<!-- FIN PieJS.php -->

<!-- script GRAFICO DE BARRAS HORA-->
<?PHP require_once('RepEspacioDashboardHora.php') ?>

<!-- script GRAFICO DE BARRAS DIA-->
<?PHP require_once('RepEspacioDashboardDia.php') ?>

<!-- script GRAFICO DE BARRAS DIA-->
<?PHP require_once('RepEspacioDashboardMes.php') ?>

<!-- script GRAFICO DONA -->
<script>
  var var_capacidad_usada = <?PHP echo $var_capacidad_usada; ?>;
  var var_capacidad_libre = <?PHP echo $var_capacidad_libre; ?>;
  
  var ctx6 = document.getElementById('doughnutChart');
  var doughnutChart = new Chart(ctx6, {
    type: 'doughnut',
    data: {
      //labels: ['Total Visitor', 'New Visitor', 'Returning Visitor'],
      datasets: [{
        data: [var_capacidad_usada, var_capacidad_libre],
        backgroundColor: [app.color.theme, app.color.gray],
        hoverBackgroundColor: [app.color.theme, app.color.white],
        borderWidth: 0
      }]
    }
  });
</script>
</body>
</html>
<?PHP } ?>