<?PHP 
require_once("../../Cnx/Cnx.php");
require_once('../../Definicion/Titulo.php');
require_once('../../Definicion/ThemePanel.php');
require_once('../../Definicion/Cabecera.php');
require_once('../../Definicion/PieJS.php');
require_once('../../Definicion/Navbar.php');
require_once('../../Definicion/Navside.php');
require_once('../../Funciones/Encriptado.php');

echo "</br>".$ip=$_REQUEST['IP'];
echo "</br>".$puerto=$_REQUEST['PUERTO'];
echo "</br>".$nombre_bd =$_REQUEST['NOMBRE_BD'];
echo "</br>".$user_so=$_REQUEST['USER_SO'];
echo "</br>".$pass_so=$_REQUEST['PASS_SO'];
echo "</br>".$user_bd=$_REQUEST['USER_BD'];
echo "</br>".$pass_db=$_REQUEST['PASS_BD'];
echo "</br>".$path =$_REQUEST['PATH'];
echo "</br>".$id_bd_tipo=$_REQUEST['ID_BD_TIPO'];
echo "</br>".$id_estado_monitoreo=$_REQUEST['ID_ESTADO_MONITOREO'];
// Hashear contraseña
$hashed_password_so = encrypt($pass_so);
$hashed_password_db = encrypt($pass_db);

$sql = "INSERT INTO BD ( IP
					   , PUERTO
					   , NOMBRE_BD
					   , USER_SO
					   , PASS_SO
					   , USER_BD
					   , CADENA
					   , PASSWORD_SO 
					   , PASSWORD_BD

					   , ID_BD_TIPO
					   , ID_ESTADO_MONITOREO) 
				VALUES (TRIM(:ip)
					   ,TRIM(:puerto)
					   ,TRIM(:nombre_bd)
					   ,TRIM(:user_so)
					   ,TRIM(:pass_so)
					   ,TRIM(:user_bd)
					   ,TRIM(:path)
					   ,TRIM(:hashed_password_so)
					   ,TRIM(:hashed_password_db)

					   ,TRIM(:id_bd_tipo)
					   ,TRIM(:id_estado_monitoreo)
				       )";
$row_insert = $cnx->prepare($sql);
$row_insert->bindValue(':ip',$ip,PDO::PARAM_STR);
$row_insert->bindValue(':puerto',$puerto,PDO::PARAM_INT);
$row_insert->bindValue(':nombre_bd',$nombre_bd,PDO::PARAM_STR);
$row_insert->bindValue(':user_so',$user_so,PDO::PARAM_STR);
$row_insert->bindValue(':pass_so',$pass_so,PDO::PARAM_STR);
$row_insert->bindValue(':user_bd',$user_bd,PDO::PARAM_STR);
$row_insert->bindValue(':path',$path,PDO::PARAM_STR);
$row_insert->bindValue(':hashed_password_so',$hashed_password_so,PDO::PARAM_STR);
$row_insert->bindValue(':hashed_password_db',$hashed_password_db,PDO::PARAM_STR);

$row_insert->bindValue(':id_bd_tipo',$id_bd_tipo,PDO::PARAM_STR);
$row_insert->bindValue(':id_estado_monitoreo',$id_estado_monitoreo,PDO::PARAM_INT);
$row_insert->execute();

$sql1=" SELECT b.ID_BD
		,	   b.CADENA
		FROM bd b
		ORDER BY 1 DESC LIMIT 1";
$row_sql1 = $cnx->prepare($sql1);
$row_sql1->execute();
$row1 = $row_sql1->fetch(PDO::FETCH_ASSOC);

$var_id_bd=$row1['ID_BD'];
$var_cadena=$row1['CADENA'];

$sql2 = "INSERT INTO ruta (MOUNTED
						, FILESYSTEM
						, ID_BD) 
				VALUES (TRIM(:var_cadena)
					   ,TRIM(:var_cadena)
				       ,:var_id_bd)";
$row_insert2 = $cnx->prepare($sql2);
$row_insert2->bindValue(':var_cadena',$var_cadena,PDO::PARAM_STR);
$row_insert2->bindValue(':var_id_bd',$var_id_bd,PDO::PARAM_INT);
$row_insert2->execute();

header("Location:BDTabla.php");
?>