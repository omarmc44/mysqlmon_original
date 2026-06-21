<?php
//header("Location: Reporte/RepEspacio.php");
//exit();
?>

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
<?PHP Cabeza0($var_titulo);  ?>
<!-- Fin <head> Cabecera.php --> 
<body>
	<!-- BEGIN #app -->
	<div id="app" class="app app-full-height app-without-header">
		<!-- BEGIN login -->
		<div class="login">
			<!-- BEGIN login-content -->
			<div class="login-content">
				<form method="POST" method="post" action="Sesion/Acceso.php">
					<h2 class="text-center">BD-NT</h2>
                    <h3 class="text-center">MYSQLMON</h3>
                    <!-- <h6 class="text-center">MONITOR DE BASES DE DATOS MySQL</h6> -->
					<div class="text-white text-opacity-50 text-center mb-4">
                        MONITOR DE BASES DE DATOS MySQL
					</div>
					<div class="mb-3">
						<label class="form-label">USUARIO</label>
						<input type="text" id="USERNAME" name="USERNAME" class="form-control form-control-lg bg-white bg-opacity-5" autocomplete="off" required="" />
					</div>
					<div class="mb-3">
						<div class="d-flex">
							<label class="form-label">CLAVE</label>
							<!-- <a href="#" class="ms-auto text-white text-decoration-none text-opacity-50">Forgot password?</a>-->
						</div>
						<input type="password" id="PASSWORD" name="PASSWORD" class="form-control form-control-lg bg-white bg-opacity-5" autocomplete="off" required="" />
					</div>
					<!-- <div class="mb-3">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" value="" id="customCheck1" />
							<label class="form-check-label" for="customCheck1">Remember me</label>
						</div>
					</div>-->
					<button type="submit" class="btn btn-outline-theme btn-lg d-block w-100 fw-500 mb-3">INGRESAR</button>
					<!--<div class="text-center text-white text-opacity-50">
						Don't have an account yet? <a href="page_register.html">Sign up</a>.
					</div>-->
				</form>
			</div>
			<!-- END login-content -->
		</div>
		<!-- END login -->
		
		<!-- BEGIN btn-scroll-top -->
		<a href="#" data-toggle="scroll-to-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>
		<!-- END btn-scroll-top -->
		<!-- BEGIN theme-panel -->
		<?PHP //ThemePanel0(); ?>
		<!-- END theme-panel -->
	</div>
	<!-- END #app -->
	<!-- INICIO PieJS.php -->
	<?PHP PieJS0();  ?>
	<!-- FIN PieJS.php --> 
</body>
</html>
