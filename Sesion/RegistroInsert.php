<?PHP 
require_once("../Cnx/Cnx.php");
require_once('../Definicion/Titulo.php');
require_once('../Definicion/ThemePanel.php');
require_once('../Definicion/Cabecera.php');
require_once('../Definicion/PieJS.php');
require_once('../Definicion/Navbar.php');
require_once('../Definicion/Navside.php');
require_once('../Funciones/Encriptado.php');

echo "</br>usuario: ".$usuario=$_REQUEST['USUARIO'];
echo "</br>password: ".$password =$_REQUEST['PASSWORD'];
echo "</br>email: ".$email=$_REQUEST['EMAIL'];
echo "</br>nombre: ".$nombre=$_REQUEST['NOMBRE'];
echo "</br>apellido: ".$apellido=$_REQUEST['APELLIDO'];
echo "</br>apellido: ".$id_tipo_usuario=$_REQUEST['ID_TIPO_USUARIO'];
echo "</br>apellido: ".$id_estado_usuario=$_REQUEST['ID_ESTADO_USUARIO'];
// Hashear contraseña
$hashed_password_so = encrypt($password);

$sql = "INSERT INTO usuario ( USUARIO
					   , PASS
					   , CORREO
					   , NOMBRES
					   , APELLIDOS
					   , FECHA_CREACION
					   , ID_TIPO_USUARIO
					   , ID_ESTADO_USUARIO)
				VALUES (TRIM(:usuario)
					   ,TRIM(:hashed_password_so)
					   ,TRIM(:email)
					   ,TRIM(:nombre)
					   ,TRIM(:apellido)
					   ,NOW()
					   ,TRIM(:id_tipo_usuario)
					   ,TRIM(:id_estado_usuario)
				       )";
$row_insert = $cnx->prepare($sql);
$row_insert->bindValue(':usuario',$usuario,PDO::PARAM_STR);
$row_insert->bindValue(':hashed_password_so',$hashed_password_so,PDO::PARAM_STR);
$row_insert->bindValue(':email',$email,PDO::PARAM_STR);
$row_insert->bindValue(':nombre',$nombre,PDO::PARAM_STR);
$row_insert->bindValue(':apellido',$apellido,PDO::PARAM_STR);
$row_insert->bindValue(':id_tipo_usuario',$id_tipo_usuario,PDO::PARAM_INT);
$row_insert->bindValue(':id_estado_usuario',$id_estado_usuario,PDO::PARAM_INT);
$row_insert->execute();
header("Location:RegistroTabla.php");
?>