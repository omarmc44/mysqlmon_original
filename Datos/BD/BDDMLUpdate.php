<?PHP 
require_once("../../Cnx/Cnx.php");
require_once('../../Definicion/Titulo.php');
require_once('../../Definicion/ThemePanel.php');
require_once('../../Definicion/Cabecera.php');
require_once('../../Definicion/PieJS.php');
require_once('../../Definicion/Navbar.php');
require_once('../../Definicion/Navside.php');
require_once('../../Funciones/Encriptado.php');

$codigo=$_REQUEST['CODIGO'];
$nombre_bd =$_REQUEST['NOMBRE_BD'];
$ip=$_REQUEST['IP'];
$puerto=$_REQUEST['PUERTO'];
$user_so=$_REQUEST['USER_SO'];
$pass_so=$_REQUEST['PASS_SO'];
$user_bd=$_REQUEST['USER_BD'];
$pass_bd=$_REQUEST['PASS_BD'];
$path =$_REQUEST['PATH'];
$id_estado_monitoreo =$_REQUEST['ID_ESTADO_MONITOREO'];
$id_bd_tipo =$_REQUEST['ID_BD_TIPO'];

// Hashear contraseña
$encrypt_password_so = encrypt($pass_so);
$encrypt_password_bd = encrypt($pass_bd);

$sql="UPDATE bd
      SET   NOMBRE_BD = :nombre_bd
      ,     IP = :ip
      ,     PUERTO = :puerto
      ,     USER_SO = :user_so
      ,     PASSWORD_SO = :encrypt_password_so
      ,     USER_BD = :user_bd
      ,     PASSWORD_BD = :encrypt_password_bd
      ,     CADENA = :path
      ,     ID_ESTADO_MONITOREO = :id_estado_monitoreo
      ,     ID_BD_TIPO = :id_bd_tipo
      WHERE ID_BD=:codigo";
$row_update = $cnx->prepare($sql);
$row_update->bindValue(':codigo',$codigo,PDO::PARAM_INT);
$row_update->bindValue(':nombre_bd',$nombre_bd,PDO::PARAM_STR);
$row_update->bindValue(':ip',$ip,PDO::PARAM_STR); 
$row_update->bindValue(':puerto',$puerto,PDO::PARAM_STR);
$row_update->bindValue(':user_so',$user_so,PDO::PARAM_STR);
$row_update->bindValue(':encrypt_password_so',$encrypt_password_so,PDO::PARAM_STR);
$row_update->bindValue(':user_bd',$user_bd,PDO::PARAM_STR);
$row_update->bindValue(':encrypt_password_bd',$encrypt_password_bd,PDO::PARAM_STR);
$row_update->bindValue(':path',$path,PDO::PARAM_STR);
$row_update->bindValue(':id_estado_monitoreo',$id_estado_monitoreo,PDO::PARAM_INT);
$row_update->bindValue(':id_bd_tipo',$id_bd_tipo,PDO::PARAM_INT);
$row_update->execute();

header("Location:BDTabla.php");
?>