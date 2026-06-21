<?PHP 
require_once('Definicion/Titulo.php');
require_once('Definicion/ThemePanel.php');
require_once('Definicion/Cabecera.php');
require_once('Definicion/PieJS.php');
require_once('Definicion/Navbar.php');
require_once('Definicion/Navside.php');

$var_titulo_barra=titulo_barra;
$var_titulo_sistema=titulo_sistema;

?>
<!DOCTYPE html>
<html lang="en">
<!-- <head> Cabecera.php -->
<?PHP Cabeza1($var_titulo);  ?>
<!-- Fin <head> Cabecera.php --> 
<body>
	<!-- BEGIN #app -->
	<div id="app" class="app">
		<!-- BEGIN #header -->
			<?PHP barra1($var_titulo_barra,$var_titulo_sistema); ?>
		<!-- END #header -->
		
		<!-- BEGIN #sidebar -->
		<?PHP menu1(); ?>
		<!-- END #sidebar -->
			
		<!-- BEGIN mobile-sidebar-backdrop -->
		<button class="app-sidebar-mobile-backdrop" data-toggle-target=".app" data-toggle-class="app-sidebar-mobile-toggled"></button>
		<!-- END mobile-sidebar-backdrop -->
		
		<!-- BEGIN #content -->
		<div id="content" class="app-content">
			<ul class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">BREADCRUMB</a></li>
				<li class="breadcrumb-item active">HOME PAGE</li>
			</ul>
			
			<h1 class="page-header">
				Starter Page <small>page header description goes here...</small>
			</h1>
			
			<p>
				Start build your page here
			</p>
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
</body>
</html>
