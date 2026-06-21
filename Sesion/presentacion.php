<?PHP 
require_once('../Definicion/Titulo.php');
require_once('../Definicion/ThemePanel.php');
require_once('../Definicion/Cabecera.php');
require_once('../Definicion/Footer.php');
require_once('../Definicion/PieJS.php');
require_once('../Definicion/Navbar.php');
require_once('../Definicion/Navside.php');

$var_titulo_barra=titulo_barra;
$var_titulo_sistema=titulo_sistema;

session_start();
echo " USER: ".$var_username=$_SESSION['SES_USERNAME'];
echo " PASS: ".$var_password=$_SESSION['SES_PASSWORD'] ;
echo " TIPO: ".$var_tipo=$_SESSION['SES_TIPO'];

if(!isset($var_username) && !isset($var_password) )
{
    header("Location: ../");
}
else
{?>

<!DOCTYPE html>
<html>

<!--Cabacera-->
<?PHP Cabeza1($var_titulo_sistema) ?>
<!--END Cabacera-->

<body>

<div id="wrapper">

	<!--Navside-->
	<?PHP menu1() ?>
	<!--END Navside-->

    <div id="page-wrapper" class="gray-bg">
        <div class="row border-bottom">
			<!--Navbar-->
			<?PHP barra1() ?>
			<!--END Navbar-->
        </div>
        <div class="wrapper wrapper-content animated fadeInRight">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center m-t-lg">
                        <h1><strong>NUEVATEL</strong></h1>
                      	<h1><strong>BASES DE DATOS</strong></h1>
                        <h3>
							<p>DICCIONARIO DE DATOS Y MODELO ENTIDAD RELACIÓN</p>
							<p>DEL NUEVO CRM</p>
						</h3>
                    </div>
                </div>
            </div>
        </div>
		
		<!--Footer-->
		<?PHP foot1() ?>
		<!--END Footer-->

    </div>
</div>

<!--PieJS-->
<?PHP PieJS1() ?>
<!--END PieJS-->
	
</body>

</html>


<?PHP 
}
?>
