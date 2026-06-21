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
		,      NOMBRE_BD
		,	   ID_BD
		,	   IP
		,	   SIZE
		,	   USED
		,	   AVAILABLE
		,	   CAPACITY
		,	   CAPACIDAD
		,	   MOUNTED
		FROM v_espacio";
$row_espacio = $cnx->prepare($sql);
$row_espacio->execute();
$row = $row_espacio->fetch(PDO::FETCH_ASSOC);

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
		<?PHP menu1(); ?>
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
			
			<div class="table-responsive">
				<table id="datatableDefault" class="table text-nowrap w-100 table-striped table-bordered table-hover dataTables-example">
					<thead>
						<tr>
							<th>FECHA CONTROL</th>
							<th>BD</th>
							<th>IP</th>
							<th>SIZE</th>
							<th>USED</th>
							<th>AVAILABLE</th>
							<th>CAPACITY</th>
							<!-- <th>CONEXIONES A BD</th> -->
							<th>ESTADO</th>
							<th>MONTADO:</th>
						</tr>     
					</thead>
					<tbody>
						<?PHP do{?>
							<tr>
								<td><?PHP echo $row['FECHA_CONTROL'] ; ?></td>
								<td><?PHP echo $row['NOMBRE_BD'] ; ?></td>
								<td><a href="RepEspacioDashboard.php?CODIGO=<?PHP echo $row['ID_BD']?>" target="_blank"><?PHP echo $row['IP'] ; ?></a></td>
								
								<td><?PHP echo $row['SIZE'] ; ?></td>
								<td><?PHP echo $row['USED'] ; ?></td>
								<td><?PHP echo $row['AVAILABLE'] ; ?></td>
								<td><?PHP echo $row['CAPACITY'] ; ?></td>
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
								<!-- <td><?PHP echo $row['CONEXIONES'] ; ?></td> -->
								<td><?PHP echo $row['MOUNTED'] ; ?></td>
							</tr>
						<?PHP }while($row = $row_espacio->fetch(PDO::FETCH_ASSOC))?> 
					</tbody>
				</table>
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