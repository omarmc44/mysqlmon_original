<?PHP 
require_once('../Definicion/Titulo.php');
require_once('../Definicion/ThemePanel.php');
require_once('../Definicion/Cabecera.php');
require_once('../Definicion/PieJS.php');
require_once('../Definicion/Navbar.php');
require_once('../Definicion/Navside.php');

$var_titulo_barra=titulo_barra;
$var_titulo_sistema=titulo_sistema;

?>
<!DOCTYPE html>
<html lang="en">
<!-- <head> Cabecera.php -->
<?PHP Cabeza1($var_titulo);  ?>
<!-- Fin <head> Cabecera.php --> 
<body class='pace-top'>
	<!-- BEGIN #app -->
	<div id="app" class="app app-full-height app-without-header">
		<!-- BEGIN error -->
		<div class="error-page">
			<!-- BEGIN error-page-content -->
			<div class="error-page-content">
				<div class="card mb-5 mx-auto" style="max-width: 320px;">
					<div class="card-body">
						<div class="card">
							<div class="error-code">400</div>
							<div class="card-arrow">
								<div class="card-arrow-top-left"></div>
								<div class="card-arrow-top-right"></div>
								<div class="card-arrow-bottom-left"></div>
								<div class="card-arrow-bottom-right"></div>
							</div>
						</div>
					</div>
					<div class="card-arrow">
						<div class="card-arrow-top-left"></div>
						<div class="card-arrow-top-right"></div>
						<div class="card-arrow-bottom-left"></div>
						<div class="card-arrow-bottom-right"></div>
					</div>
				</div>
				<h2>SU CUENTA ESTA BLOQUEADA</h2> 
				<h3>CONSULTE CON EL ADMINISTRADOR</h3>
				<hr />
				<!--<p class="mb-1">
					Here are some helpful links instead:
				</p>
				<p class="mb-5">
					<a href="index.html" class="text-decoration-none text-white text-opacity-50">Home</a>
					<span class="link-divider"></span>
					<a href="page_search_results.html" class="text-decoration-none text-white text-opacity-50">Search</a>
					<span class="link-divider"></span>
					<a href="email_inbox.html" class="text-decoration-none text-white text-opacity-50">Email</a>
					<span class="link-divider"></span>
					<a href="calendar.html" class="text-decoration-none text-white text-opacity-50">Calendar</a>
					<span class="link-divider"></span>
					<a href="settings.html" class="text-decoration-none text-white text-opacity-50">Settings</a>
					<span class="link-divider"></span>
					<a href="helper.html" class="text-decoration-none text-white text-opacity-50">Helper</a>
				</p>
				<a href="javascript:window.history.back();" class="btn btn-outline-theme px-3 rounded-pill"><i class="fa fa-arrow-left me-1 ms-n1"></i>REGRESAR</a>-->
				<a href="../index.php" class="btn btn-outline-theme px-3 rounded-pill"><i class="fa fa-arrow-left me-1 ms-n1"></i>REGRESAR</a>
			</div>
			<!-- END error-page-content -->
		</div>
		<!-- END error -->
		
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

