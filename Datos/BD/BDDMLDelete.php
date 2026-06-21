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

$sql="DELETE FROM ruta
      WHERE ID_BD=:codigo";
$row_delete = $cnx->prepare($sql);
$row_delete->bindValue(':codigo',$codigo,PDO::PARAM_INT);
$row_delete->execute();

$sql1="DELETE FROM bd
      WHERE ID_BD=:codigo";
$row_delete1 = $cnx->prepare($sql1);
$row_delete1->bindValue(':codigo',$codigo,PDO::PARAM_INT);
$row_delete1->execute();

header("Location:BDTabla.php");
?>