<?PHP 
require_once("../Cnx/Cnx.php");
session_start();
/*require_once("../Definicion/Titulo.php");
require_once("../Definicion/ThemePanel.php");
require_once("../Definicion/Cabecera.php");
require_once("../Definicion/Footer.php");
require_once("../Definicion/PieJS.php");
require_once("../Definicion/Navbar.php");
require_once("../Definicion/Navside.php");*/

/*//Inicio de variables de sesión
if (!isset($_SESSION)) {
  session_start();
}
*/
//Recibir los datos ingresados en el formulario
echo " USER: ".$username= $_POST['USERNAME'];
echo " PASS: ".$password= $_POST['PASSWORD'];
$rol=1;

$sql="SELECT ID_USUARIO
	  ,	     USUARIO
	  ,		 PASSWORD
	  ,      CONCAT(NOMBRES,' ',APELLIDOS) NOMBRE
	  ,	     ID_TIPO_USUARIO
	  ,		 ID_ESTADO_USUARIO
	  FROM USUARIO
	  WHERE USUARIO='$username' 
	  AND PASSWORD='$password'";
$row_acceso = $cnx->prepare($sql);
$row_acceso->execute();
$row = $row_acceso->fetch(PDO::FETCH_ASSOC);


$var_username= $row['USUARIO'];
$var_password= $row['PASSWORD'];
$var_tipo=$row['ID_TIPO_USUARIO'];
$var_estado=$row['ID_ESTADO_USUARIO'];
$var_nombre=$row['NOMBRE'];


if($var_username == $username && $var_password == $password)
{
	if($rol==$var_estado)
	{
		if($var_tipo==1) //ADMINISTRADOR
		{
			session_start();
			$_SESSION['SES_USERNAME'] = $var_username;
			$_SESSION['SES_PASSWORD'] = $var_password;
			$_SESSION['SES_TIPO'] = $var_tipo;
			$_SESSION['SES_NOMBRE']= $var_nombre;

			header("Location: ../Reporte/RepEspacio.php");
		}
		else
		if($var_tipo==2) //NOMINAL 
		{
			session_start();
			$_SESSION['SES_USERNAME'] = $var_username;
			$_SESSION['SES_PASSWORD'] = $var_password;
			$_SESSION['SES_TIPO'] = $var_tipo;
			$_SESSION['SES_NOMBRE']= $var_nombre;

			header("Location: ../Datos/BDRegistro/BDRegistroTabla.php");
		}
	}
	else
	{	//ERROR BLOQUEO
		header("Location: ErrorBloqueo.php");
	}
}
else
{ 	//ERROR CREDENCIALES
	header("Location: ErrorDatos.php");  
}





?>