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
		FROM v_espacio";
$row_espacio = $cnx->prepare($sql);
$row_espacio->execute();
$row = $row_espacio->fetch(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<meta http-equiv='cache-control' content='no-cache'>
<html lang="es">
	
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
<!--REFRESCA LA PANTALLA CADA 60 SEGUNDOS equivale a 1 minuto-->
<meta http-equiv="Refresh" content="45">
	
<!-- <head> Cabecera.php -->
<?PHP Cabeza1($var_titulo_sistema);  ?>
<!-- Fin <head> Cabecera.php --> 
<body>

		<!-- Luces navideñas superiores
    <div class="christmas-lights">
        <div class="light"></div>
        <div class="light"></div>
        <div class="light"></div>
        <div class="light"></div>
        <div class="light"></div>
    </div> -->

    <!-- Árbol en esquina -->
    <div class="christmas-tree">🎄</div>

	<!-- BEGIN #app -->
	<!-- Para colapasar el menu añadir   app-sidebar-collapsed-->
	<div id="app" class="app app-sidebar-collapsed">

		
        <h1>🎄 ¡Feliz Navidad! 🎅</h1>
        <!--<button class="btn-navidad">Botón Festivo</button>
         Resto de tu página PHP -->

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

	<script>
        // Generar nieve continua
        function createSnowflake() {
			const snowflake = document.createElement('div');
			snowflake.className = 'snowflake';
			snowflake.innerHTML = '❄';  // Blanco puro
			snowflake.style.color = '#FFFFFF';  // Refuerzo blanco (opcional)
			snowflake.style.textShadow = '0 0 5px rgba(255,255,255,0.8)';  // Brillo nevado
			snowflake.style.left = Math.random() * 100 + 'vw';
			snowflake.style.animationDuration = (Math.random() * 3 + 2) + 's';
			snowflake.style.opacity = Math.random();
			document.body.appendChild(snowflake);

			setTimeout(() => snowflake.remove(), 5000);
		}

        // Nieve cayendo cada 200ms
        setInterval(createSnowflake, 5);
    </script>
</body>
</html>
<?PHP } ?>